import json
from gpiozero import OutputDevice

# Configuration stricte sur les broches spécifiées : GPIO 14 (Relais 1) et GPIO 15 (Relais 2)
relay_ventilo1 = OutputDevice(14, active_high=False, initial_value=False) 
relay_ventilo2 = OutputDevice(15, active_high=False, initial_value=False) 

def initialiser_systeme():
    relay_ventilo1.off()
    relay_ventilo2.off()
    print("[Relay Manager] Relais configurés sur GPIO 14 & 15. État initial : OFF")

def controler_systeme(temperature, humidite, mode, seuil_temp):
    """
    Logique centrale thermique. Calcule les états relais (RPi) et LEDs (ESP32).
    Retourne : (relais_1, relais_2, led_R, led_G)
    """
    if mode == "auto":
        print(f"[Relay Manager] Mode AUTO | Temp: {temperature}°C | Seuil: {seuil_temp}°C")
        if temperature > seuil_temp:
            relay_ventilo1.on()
            relay_ventilo2.on()
            return "on", "on", "on", "off"
        else:
            relay_ventilo1.off()
            relay_ventilo2.off()
            return "off", "off", "off", "on"
            
    elif mode == "manuel":
        print("[Relay Manager] Mode MANUEL actif.")
        v1_state = "on" if relay_ventilo1.is_active else "off"
        v2_state = "on" if relay_ventilo2.is_active else "off"
        
        if relay_ventilo1.is_active or relay_ventilo2.is_active:
            return v1_state, v2_state, "on", "off"
        else:
            return v1_state, v2_state, "off", "on"

def forcer_relais_manuel(ventilo_id, etat):
    relais = relay_ventilo1 if ventilo_id == 1 else relay_ventilo2
    if str(etat).lower() == "on":
        relais.on()
        print(f"[Relay Manager] Commande Manuelle : Ventilateur {ventilo_id} -> ON")
    else:
        relais.off()
        print(f"[Relay Manager] Commande Manuelle : Ventilateur {ventilo_id} -> OFF")