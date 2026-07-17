import storage
import subprocess

GPIO_R1 = 14
GPIO_R2 = 15

def set_gpio_state(pin, state):
    """Envoie une commande système directe pour modifier l'état du GPIO."""
    try:
        # Étape 1 : Configurer le pin en mode sortie (opéré une seule fois à la volée)
        subprocess.run(["pinctrl", "set", str(pin), "op"], check=True, capture_output=True)
        
        # Étape 2 : Appliquer la valeur (1 pour HIGH, 0 pour LOW)
        val = "dh" if state == 1 else "dl"  # dh = drive high, dl = drive low
        subprocess.run(["pinctrl", "set", str(pin), val], check=True, capture_output=True)
    except Exception as e:
        print(f"[Hardware] Impossible de basculer le GPIO {pin}: {e}")

def apply_physical_states(r1_state, r2_state):
    """Applique les états électriques sur les broches 14 et 15."""
    set_gpio_state(GPIO_R1, r1_state)
    set_gpio_state(GPIO_R2, r2_state)

def process_automation_logic(temp):
    """Calcule la logique automatique et pilote le matériel."""
    config = storage.load_config()
    seuil = float(config.get("seuil_temp", 30.0))
    mode = config.get("mode", "auto")
    
    # 1. Logique des LEDs (Pour l'ESP32 via MQTT)
    if temp > seuil:
        config["led_R"] = 1
        config["led_G"] = 0
    else:
        config["led_R"] = 0
        config["led_G"] = 1
        
    # 2. Logique des Relais selon le Mode
    if mode == "auto":
        if temp > seuil:
            config["relais_1"] = 1  # ON
            config["relais_2"] = 0  # OFF
        else:
            config["relais_1"] = 0  # OFF
            config["relais_2"] = 1  # ON
            
    # 3. Application PHYSIQUE directe sans bibliothèque externe
    apply_physical_states(config["relais_1"], config["relais_2"])
            
    # 4. Sauvegarde dans le fichier JSON pour le Web
    storage.save_config(config)
    return config