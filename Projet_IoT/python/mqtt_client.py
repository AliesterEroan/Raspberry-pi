import json
import paho.mqtt.client as mqtt
import storage
import relay_manager

# --- Configuration des canaux et serveurs ---
MQTT_BROKER      = "test.mosquitto.org"
MQTT_PORT        = 1883

TOPIC_DHT        = "iot/formagerie/esp32/dht22"
TOPIC_LED_R      = "iot/formagerie/esp32/led_R"
TOPIC_LED_G      = "iot/formagerie/esp32/led_G"
TOPIC_RELAIS1    = "iot/fomagerie/rpi/relais1"
TOPIC_RELAIS2    = "iot/fomagerie/rpi/relais2"
TOPIC_CONFIG     = "iot/fomagerie/config"
TOPIC_SYS_STATUS = "iot/fomagerie/rpi/status"

def dispatch_network_states(client, config):
    """Envoie les configurations et statuts calculés sur le réseau MQTT."""
    client.publish(TOPIC_RELAIS1, str(config.get("relais_1", 0)), retain=True)
    client.publish(TOPIC_RELAIS2, str(config.get("relais_2", 0)), retain=True)
    client.publish(TOPIC_LED_R, str(config.get("led_R", 0)), retain=True)
    client.publish(TOPIC_LED_G, str(config.get("led_G", 1)), retain=True)
    
    # Format global JSON pour d'autres clients abonnés
    client.publish(TOPIC_CONFIG, json.dumps({
        "mode": config.get("mode"),
        "seuil_temp": config.get("seuil_temp"),
        "relais_1": config.get("relais_1"),
        "relais_2": config.get("relais_2")
    }), retain=True)
    
    client.publish(TOPIC_SYS_STATUS, "SYS_ACTIVE", retain=True)

def on_connect(client, userdata, flags, rc):
    print(f"[MQTT] Connecté au broker public {MQTT_BROKER} (Code: {rc})")
    print(f"[MQTT] Écoute du topic : {TOPIC_DHT}")
    client.subscribe(TOPIC_DHT)
    client.publish(TOPIC_SYS_STATUS, "SYS_ONLINE", retain=True)

def on_message(client, userdata, msg):
    if msg.topic == TOPIC_DHT:
        try:
            payload = json.loads(msg.payload.decode())
            temp = float(payload.get("temperature", 0))
            hum = float(payload.get("humidity", 0))
            
            print(f"[MQTT Recv] T:{temp}°C | H:{hum}%")
            
            # Étape 1 : Enregistrement de l'historique dans data/history.txt via storage
            storage.append_history(temp, hum)
            
            # Étape 2 : Traitement de la logique (seuils/modes) via le Manager Dédié
            updated_config = relay_manager.process_automation_logic(temp)
            
            # Étape 3 : Dispatching immédiat sur le réseau MQTT mondial
            dispatch_network_states(client, updated_config)
            
        except Exception as e:
            print(f"[MQTT Error] Échec de la routine de message: {e}")

# Initialisation du client MQTT
client = mqtt.Client()
client.on_connect = on_connect
client.on_message = on_message

# Configuration LWT (Message d'adieu si déconnexion brutale)
client.will_set(TOPIC_SYS_STATUS, "SYS_OFFLINE", retain=True)

# Connexion au broker public global
print(f"Connexion en cours à {MQTT_BROKER}...")
client.connect(MQTT_BROKER, MQTT_PORT, 60)

# Lancement de la boucle d'écoute permanente
client.loop_forever()