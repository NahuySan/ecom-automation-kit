import os
import shutil
from datetime import datetime
from PIL import Image
from PIL.ExifTags import TAGS

# --- CONFIGURACIÓN ---
CONFIG = {
    "SOURCE_DIR": "fotos_crudeza",      # Carpeta donde tirás las fotos de la SD
    "BACKUP_DIR": "backups_ordenados",  # Donde se va a armar la estructura
    "RENAME_FORMAT": "%Y-%m-%d_%H-%M-%S", # Ejemplo: 2024-05-20_14-30-05
}

def obtener_fecha_exif(ruta_imagen):
    """Extrae la fecha original de la metadata de la foto."""
    try:
        with Image.open(ruta_imagen) as img:
            exif_data = img._getexif()
            if not exif_data:
                return None
            
            for tag, value in exif_data.items():
                tag_name = TAGS.get(tag, tag)
                if tag_name == "DateTimeOriginal":
                    return datetime.strptime(value, "%Y:%m:%d %H:%M:%S")
    except Exception:
        return None
    return None

def organizar_fotos():
    base_path = os.path.dirname(__file__)
    source = os.path.join(base_path, CONFIG["SOURCE_DIR"])
    dest_base = os.path.join(base_path, CONFIG["BACKUP_DIR"])

    if not os.path.exists(source):
        os.makedirs(source)
        print(f"[*] Carpeta '{CONFIG['SOURCE_DIR']}' creada. Meté tus fotos ahí.")
        return

    fotos = [f for f in os.listdir(source) if f.lower().endswith(('.jpg', '.jpeg', '.png', '.cr2', '.arw'))]
    
    if not fotos:
        print("[-] No hay fotos para organizar.")
        return

    print(f"[+] Organizando {len(fotos)} imágenes...")

    for nombre in fotos:
        ruta_orig = os.path.join(source, nombre)
        fecha = obtener_fecha_exif(ruta_orig)
        
        # Si no tiene EXIF, usamos la fecha de modificación del archivo
        if not fecha:
            fecha = datetime.fromtimestamp(os.path.getmtime(ruta_orig))

        # Crear estructura de carpetas: BACKUP/AÑO/MES
        anio = fecha.strftime("%Y")
        mes = fecha.strftime("%m-%B") # Ejemplo: 05-May
        ruta_destino_folder = os.path.join(dest_base, anio, mes)
        os.makedirs(ruta_destino_folder, exist_ok=True)

        # Nuevo nombre de archivo
        extension = os.path.splitext(nombre)[1].lower()
        nuevo_nombre = fecha.strftime(CONFIG["RENAME_FORMAT"]) + extension
        ruta_destino_final = os.path.join(ruta_destino_folder, nuevo_nombre)

        # Evitar sobreescribir si dos fotos se sacaron en el mismo segundo (ráfaga)
        contador = 1
        while os.path.exists(ruta_destino_final):
            nuevo_nombre = fecha.strftime(CONFIG["RENAME_FORMAT"]) + f"_{contador}" + extension
            ruta_destino_final = os.path.join(ruta_destino_folder, nuevo_nombre)
            contador += 1

        # Copiamos el archivo (shutil.copy2 mantiene los metadatos)
        shutil.copy2(ruta_orig, ruta_destino_final)
        print(f"  -> {nombre} organizado en {anio}/{mes}")

if __name__ == "__main__":
    organizar_fotos()
    print("\n[✔] Backup terminado. Tus fotos están a salvo y ordenaditas.")