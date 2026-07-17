import os
import json
from datetime import datetime

BASE_DIR = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
CONFIG_PATH = os.path.join(BASE_DIR, 'data', 'config.json')
HISTORY_PATH = os.path.join(BASE_DIR, 'data', 'history.txt')

def load_config():
    try:
        if os.path.exists(CONFIG_PATH):
            with open(CONFIG_PATH, 'r') as f:
                return json.load(f)
    except Exception as e:
        print(f"[Storage Error] Lecture config failed: {e}")
    return {"mode": "auto", "seuil_temp": 30.0, "relais_1": 0, "relais_2": 0, "led_R": 0, "led_G": 1}

def save_config(config_data):
    try:
        with open(CONFIG_PATH, 'w') as f:
            json.dump(config_data, f, indent=4)
    except Exception as e:
        print(f"[Storage Error] Écriture config failed: {e}")

def append_history(temp, hum):
    try:
        now = datetime.now().strftime("%Y-%m-%d %H:%M:%S")
        line = f"{now} | Temp: {temp}°C | Hum: {hum}%\n"
        
        lines = []
        if os.path.exists(HISTORY_PATH):
            with open(HISTORY_PATH, 'r') as f:
                lines = f.readlines()
                
        lines = lines[-9:] if len(lines) >= 10 else lines
        lines.append(line)
        
        with open(HISTORY_PATH, 'w') as f:
            f.writelines(lines)
    except Exception as e:
        print(f"[Storage Error] Écriture historique failed: {e}")