import os
from rembg import remove
from PIL import Image

# --- CONFIGURACIÓN ---
CONFIG = {
    "CANVAS_SIZE": 1181,
    "MAX_WIDTH": 1004,
    "MAX_HEIGHT": 768,
    "INPUT_FOLDER": "fotos_crudas",
    "OUTPUT_FOLDER": "fotos_finales",
    "JPG_QUALITY": 95,
    "ALPHA_THRESHOLD": 100  # <--- SENSIBILIDAD: 0 a 255. 
}                           # Valores más altos borran más "basurita" o texto tenue.

def clean_noise(img, threshold):
    """Limpia píxeles con baja opacidad para mejorar el centrado."""
    if img.mode != 'RGBA':
        img = img.convert('RGBA')
    
    # Separamos los canales
    r, g, b, a = img.split()
    
    # Si el píxel es muy transparente (menor al threshold), lo hacemos 0 (transparente total)
    # Esto elimina el "ruido" y textos fantasmales que dejan rembg
    a = a.point(lambda p: p if p > threshold else 0)
    
    # Recomponemos la imagen
    img.putalpha(a)
    return img

def process_catalog():
    base_path = os.path.dirname(__file__)
    input_dir = os.path.join(base_path, CONFIG["INPUT_FOLDER"])
    output_dir = os.path.join(base_path, CONFIG["OUTPUT_FOLDER"])

    os.makedirs(input_dir, exist_ok=True)
    os.makedirs(output_dir, exist_ok=True)

    archivos = [f for f in os.listdir(input_dir) if f.lower().endswith(('.png', '.jpg', '.jpeg', '.webp'))]

    if not archivos:
        print(f"[*] Carpeta '{CONFIG['INPUT_FOLDER']}' vacía.")
        return

    print(f"[+] Procesando {len(archivos)} imágenes con limpieza de ruido...")

    for nombre in archivos:
        try:
            with Image.open(os.path.join(input_dir, nombre)) as img:
                # 1. Borramos fondo
                img_no_bg = remove(img)
                
                # 2. LIMPIEZA DE RUIDO (Paso nuevo)
                # Esto ayuda a que el getbbox ignore basuritas y textos tenues
                img_no_bg = clean_noise(img_no_bg, CONFIG["ALPHA_THRESHOLD"])
                
                # 3. Recorte inteligente
                bbox = img_no_bg.getbbox()
                if not bbox: continue
                obj = img_no_bg.crop(bbox)

                # 4. Redimensión
                obj.thumbnail((CONFIG["MAX_WIDTH"], CONFIG["MAX_HEIGHT"]), Image.Resampling.LANCZOS)

                # 5. Composición en Blanco
                final_image = Image.new("RGB", (CONFIG["CANVAS_SIZE"], CONFIG["CANVAS_SIZE"]), (255, 255, 255))
                offset = (
                    (CONFIG["CANVAS_SIZE"] - obj.width) // 2,
                    (CONFIG["CANVAS_SIZE"] - obj.height) // 2
                )
                
                # Pegamos usando el canal alfa como máscara
                final_image.paste(obj, offset, mask=obj.split()[3])

                # 6. Guardado
                nombre_final = f"std_{os.path.splitext(nombre)[0]}.jpg"
                final_image.save(os.path.join(output_dir, nombre_final), "JPEG", quality=CONFIG["JPG_QUALITY"])
                print(f"    - Ok: {nombre_final}")

        except Exception as e:
            print(f"[!] Error en {nombre}: {e}")

if __name__ == "__main__":
    process_catalog()