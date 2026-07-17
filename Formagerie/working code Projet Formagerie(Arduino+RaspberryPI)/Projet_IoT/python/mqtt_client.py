import paho.mqtt.client as mqtt
import json
import os
import relay_manager
import storage 
import socket      # AJOUTÉ : Pour récupérer l'adresse IP de la machine
import subprocess  # AJOUTÉ : Pour lancer le serveur PHP en tâche de fond

# --- Définition Stricte des Topics Officiels ---
TOPIC_DHT        = "iot/formagerie/esp32/dht22"
TOPIC_LED_R      = "iot/formagerie/esp32/led_R"
TOPIC_LED_G      = "iot/formagerie/esp32/led_G"
TOPIC_RELAIS1    = "iot/formagerie/rpi/relais1"
TOPIC_RELAIS2    = "iot/formagerie/rpi/relais2"
TOPIC_CONFIG     = "iot/formagerie/config"
TOPIC_SYS_STATUS = "iot/formagerie/rpi/status"

MQTT_BROKER = "test.mosquitto.org"
MQTT_PORT = 1883

BASE_DIR = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
CONFIG_FILE = os.path.join(BASE_DIR, "data", "config.json")

def charger_configuration():
    if os.path.exists(CONFIG_FILE):
        try:
            with open(CONFIG_FILE, 'r', encoding="utf-8") as f:
                return json.load(f)
        except Exception as e:
            print(f"[MQTT Client] Erreur lecture config.json: {e}")
    return {"mode": "auto", "seuil_temp": 30.0, "relais_1": "off", "relais_2": "off", "led_R": "off", "led_G": "on"}

def sauvegarder_configuration(config):
    try:
        with open(CONFIG_FILE, 'w', encoding="utf-8") as f:
            json.dump(config, f, indent=4)
    except Exception as e:
        print(f"[MQTT Client] Erreur écriture config.json: {e}")

# MODIFIÉ : Utilise le PHP de XAMPP sur Windows et le PHP système sur Raspberry Pi
def demarrer_serveur_php():
    dossier_web = os.path.join(BASE_DIR, "web")
    
    # 1. On tente d'abord avec le chemin XAMPP standard de Windows
    chemin_php = r"C:\xampp\php\php.exe"
    
    # 2. Si le fichier n'existe pas (on est sur Raspberry Pi), on utilise la commande globale 'php'
    if not os.path.exists(chemin_php):
        chemin_php = "php"
        
    try:
        subprocess.Popen(
            [chemin_php, "-S", "0.0.0.0:8000"],
            cwd=dossier_web,
            stdout=subprocess.DEVNULL,
            stderr=subprocess.DEVNULL
        )
        print(f"[SERVEUR] Serveur Web PHP démarré avec succès sur le port 8000.")
        return True
    except Exception as e:
        print(f"[SERVEUR] Impossible de lancer PHP : {e}")
        return False

def afficher_adresse_locale():
    try:
        s = socket.socket(socket.AF_INET, socket.SOCK_DGRAM)
        s.connect(("8.8.8.8", 80))
        ip_locale = s.getsockname()[0]
        s.close()
        
        demarrer_serveur_php()
        
        print("\n" + "="*70)
        print(" 🧀 INTERFACE SCADA INITIALISÉE (PHP) 🧀")
        print(" Pour ouvrir le tableau de bord, accédez à :")
        print(f" 👉 http://localhost:8000/index.php")
        print(f" Depuis tes autres appareils (réseau local) :")
        print(f" 👉 http://{ip_locale}:8000/index.php")
        print("="*70 + "\n")
    except Exception:
        print("\n[SCADA] Impossible de récupérer l'IP locale automatiquement.\n")

def on_connect(client, userdata, flags, rc):
    if rc == 0:
        print(f"[MQTT Client] Connecté au Broker. Statut -> ONLINE")
        client.publish(TOPIC_SYS_STATUS, "online", retain=True)
        client.subscribe(TOPIC_DHT)
        client.subscribe(TOPIC_CONFIG)
        
        # 🛠️ SYNCHRONISATION INITIALE : Publie l'état actuel au démarrage pour rafraîchir le SCADA
        config = charger_configuration()
        client.publish(TOPIC_RELAIS1, config.get("relais_1", "off"), retain=True)
        client.publish(TOPIC_RELAIS2, config.get("relais_2", "off"), retain=True)
        client.publish(TOPIC_LED_R, config.get("led_R", "off"), retain=True)
        client.publish(TOPIC_LED_G, config.get("led_G", "on"), retain=True)
        
        afficher_adresse_locale()
    else:
        print(f"[MQTT Client] Échec de connexion : {rc}")

def on_message(client, userdata, msg):
    payload_str = msg.payload.decode("utf-8")
    topic = msg.topic
    
    # 🛠️ CORRIGÉ : Interception et publication instantanée pour les commandes de l'interface web
    if topic == TOPIC_CONFIG:
        try:
            nouvelle_config = json.loads(payload_str)
            config_actuelle = charger_configuration()
            config_actuelle.update(nouvelle_config)
            
            # Application physique immédiate si on est en mode manuel
            if config_actuelle.get("mode") == "manuel":
                relay_manager.forcer_relais_manuel(1, config_actuelle.get("relais_1", "off"))
                relay_manager.forcer_relais_manuel(2, config_actuelle.get("relais_2", "off"))
                
                # Alignement logique des LEDs en fonction des relais forcés manuellement
                config_actuelle["led_R"] = config_actuelle.get("relais_1", "off")
                config_actuelle["led_G"] = "off" if config_actuelle.get("relais_1") == "on" else "on"

            sauvegarder_configuration(config_actuelle)
            
            # Publication immédiate des nouveaux états sur le broker MQTT
            client.publish(TOPIC_RELAIS1, config_actuelle.get("relais_1", "off"), retain=True)
            client.publish(TOPIC_RELAIS2, config_actuelle.get("relais_2", "off"), retain=True)
            client.publish(TOPIC_LED_R, config_actuelle.get("led_R", "off"), retain=True)
            client.publish(TOPIC_LED_G, config_actuelle.get("led_G", "on"), retain=True)
            
            print(f"[MQTT Client] Commande traitée et publiée instantanément : {nouvelle_config}")
        except Exception as e:
            print(f"[MQTT Client] Erreur parsing config MQTT : {e}")
        return

    if topic == TOPIC_DHT:
        try:
            donnees = json.loads(payload_str)
            temperature = float(donnees.get("temperature"))
            humidity = float(donnees.get("humidity"))
        except Exception:
            try:
                temperature, humidity = map(float, payload_str.split(","))
            except Exception as e:
                print(f"[MQTT Client] Format DHT22 non valide : {e}")
                return

        print(f"\n--- Cycle Thermique | Temp: {temperature}°C | Hum: {humidity}% ---")
        storage.sauvegarder_mesure(temperature, humidity)
        
        config = charger_configuration()
        mode = config.get("mode", "auto")
        seuil_temp = config.get("seuil_temp", 30.0)

        if mode == "manuel":
            relay_manager.forcer_relais_manuel(1, config.get("relais_1", "off"))
            relay_manager.forcer_relais_manuel(2, config.get("relais_2", "off"))

        v1, v2, lr, lg = relay_manager.controler_systeme(temperature, humidity, mode, seuil_temp)
        
        config["relais_1"] = v1
        config["relais_2"] = v2
        config["led_R"] = lr
        config["led_G"] = lg
        sauvegarder_configuration(config)

        client.publish(TOPIC_RELAIS1, v1, retain=True)
        client.publish(TOPIC_RELAIS2, v2, retain=True)
        client.publish(TOPIC_LED_R, lr, retain=True)
        client.publish(TOPIC_LED_G, lg, retain=True)

client = mqtt.Client()
client.on_connect = on_connect
client.on_message = on_message
client.will_set(TOPIC_SYS_STATUS, "offline", retain=True)

relay_manager.initialiser_systeme()
client.connect(MQTT_BROKER, MQTT_PORT, 60)
client.loop_forever()