import json
import os
import sys
import paho.mqtt.client as mqtt

# Add the current directory to path to import save and relay_manager
sys.path.append(os.path.dirname(os.path.abspath(__file__)))
from save import save_reading
from relay_manager import evaluate_relay

# --- Configuration ---
MQTT_BROKER = "test.mosquitto.org"
MQTT_PORT = 1883
TOPIC_DHT = "iot/mesure/esp32/dht22"

def on_connect(client, userdata, flags, rc):
    """Callback when client connects to the broker successfully."""
    if rc == 0:
        print(f"[MQTT] Successfully connected to broker: {MQTT_BROKER}")
        # Subscribe to the ESP32 sensor topic
        client.subscribe(TOPIC_DHT)
        print(f"[MQTT] Subscribed to topic: {TOPIC_DHT}")
    else:
        print(f"[MQTT] Connection failed with code {rc}")

def on_message(client, userdata, msg):
    """Callback when a message is received from the broker."""
    try:
        # Decode the payload
        payload = msg.payload.decode("utf-8")
        print(f"\n[MQTT] Received payload on {msg.topic}: {payload}")
        
        # Parse JSON data
        data = json.loads(payload)
        temperature = float(data.get("temperature"))
        humidity = float(data.get("humidity"))
        
        # 1. Save data to history.txt (FIFO circular buffer of 10 lines max)
        save_reading(temperature, humidity)
        
        # 2. Evaluate and control the relay on GPIO 14 (auto threshold or manual check)
        evaluate_relay(temperature, client)
        
    except json.JSONDecodeError:
        print("[ERROR] Failed to parse JSON payload.")
    except ValueError as e:
        print(f"[ERROR] Value mismatch: {e}")
    except Exception as e:
        print(f"[ERROR] An unexpected error occurred: {e}")

def main():
    # Setup client
    client = mqtt.Client()
    client.on_connect = on_connect
    client.on_message = on_message

    # Auto-reconnection logic
    client.reconnect_delay_set(min_delay=1, max_delay=120)
    
    print("[SYSTEM] Starting Python MQTT Subscriber Client...")
    try:
        client.connect(MQTT_BROKER, MQTT_PORT, 60)
        client.loop_forever() # Blocks and handles reconnections automatically
    except KeyboardInterrupt:
        print("\n[SYSTEM] Disconnecting and stopping...")
        client.disconnect()
    except Exception as e:
        print(f"[SYSTEM] Connection error: {e}")

if __name__ == "__main__":
    main()