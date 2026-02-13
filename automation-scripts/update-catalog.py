import os
import pandas as pd
import json

# --- CONFIGURACIÓN DE RUTAS ---
BASE_PATH = os.path.dirname(__file__)
CONFIG_FILE = os.path.join(BASE_PATH, 'catalog_config.json')
# Ajustamos la salida para que sea relativa a la carpeta del script
OUTPUT_FILE = os.path.join(BASE_PATH, 'public/data/products.json')

def cargar_configuracion():
    if not os.path.exists(CONFIG_FILE):
        print(f"❌ ERROR: No se encontró el archivo {CONFIG_FILE}")
        return None
    with open(CONFIG_FILE, 'r', encoding='utf-8') as f:
        return json.load(f)

def limpiar_precio(valor):
    if pd.isna(valor) or str(valor).strip() in ['', '0', '0.0', '0,0']: 
        return 0
    limpio = str(valor).replace('$', '').replace('.', '').replace(',', '.').strip()
    try:
        return float(limpio)
    except:
        return 0

def sincronizar():
    config_hojas = cargar_configuracion()
    if not config_hojas:
        return

    todos_los_productos = []
    current_id = 1

    print("--- 🚀 INICIANDO SINCRONIZACIÓN DESDE GOOGLE DRIVE ---")
    
    # --- TODO ESTE BLOQUE TIENE QUE ESTAR IDENTADO (CON TAB O 4 ESPACIOS) ---
    for hoja in config_hojas:
        url = f'https://docs.google.com/spreadsheets/d/{hoja["file_id"]}/export?format=csv&gid={hoja["gid"]}'
        
        try:
            df = pd.read_csv(url)
            print(f"\n📂 Procesando: [{hoja['name'].upper()}]")

            for _, row in df.iterrows():
                nombre = str(row.get('titulo', '')).strip()
                if not nombre or nombre.lower() in ['nan', 'sin nombre', '']:
                    continue

                img_raw = row.get('@imagen')
                img_path = os.path.splitext(str(img_raw).strip())[0].lstrip('/') + ".jpg" if not pd.isna(img_raw) else ""

                desc_raw = row.get('subCategoria')
                description = str(desc_raw).strip() if not pd.isna(desc_raw) else hoja['cat']

                producto = {
                    "id": current_id,
                    "name": nombre,
                    "priceUnidad": limpiar_precio(row.get('precioUnitario')),
                    "priceCantidad": limpiar_precio(row.get('precioCantidad')),
                    "priceOferta": limpiar_precio(row.get('precioOferta')) or None,
                    "description": description,
                    "image": img_path,
                    "category": hoja['cat'],
                    "stock": 0 if str(row.get('stock')).lower() == "sin stock" else 10
                }
                todos_los_productos.append(producto)
                current_id += 1
                
            print(f"   ✅ OK: {len(df)} filas procesadas.")

        except Exception as e:
            print(f"   ❌ ERROR en '{hoja['name']}': {e}")

    # GUARDADO FINAL (También adentro de la función)
    os.makedirs(os.path.dirname(OUTPUT_FILE), exist_ok=True)
    with open(OUTPUT_FILE, 'w', encoding='utf-8') as f:
        json.dump(todos_los_productos, f, indent=2, ensure_ascii=False)

    print(f"\n==========================================")
    print(f"✅ SINCRONIZACIÓN EXITOSA")
    print(f"Total de productos en el catálogo: {len(todos_los_productos)}")
    print(f"==========================================")

# --- ESTA LÍNEA ES LA QUE DISPARA TODO ---
if __name__ == "__main__":
    sincronizar()