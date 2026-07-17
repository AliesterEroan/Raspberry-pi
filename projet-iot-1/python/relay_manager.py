import os
import json
from gpiozero import OutputDevice

# Path to the JSON status file
STATUS_FILE = os.path.join(os.path.dirname(__file__), "../data/status.json")

# Initialize physical Relay on GPIO 14
# Active high or low depending on your relay module (default: active_high=True)
relay = OutputDevice(14, active_high=True, initial_value=False)

def load_status():
    """Loads settings and status from status.json. Creates default if missing."""
    default_status = {
        "mode": "auto",
        "status": "off",
        "threshold": 30.0
    }
    
    os.makedirs(os.path.dirname(STATUS_FILE), exist_ok=True)
    
    if not os.path.exists(STATUS_FILE):
        write_status(default_status)
        return default_status
        
    try:
        with open(STATUS_FILE, "r") as file:
            return json.load(file)
    except (json.JSONDecodeError, IOError):
        return default_status

def write_status(data):
    """Writes updated settings/status dictionary to status.json."""
    with open(STATUS_FILE, "w") as file:
        json.dump(data, file, indent=4)

def update_relay_state(target_state, mqtt_client=None):
    """
    Toggles the physical relay pin on the Pi 5 and 
    publishes the updated status to the MQTT broker.
    """
    current_settings = load_status()
    
    # Check if the state actually needs to change
    if current_settings["status"] != target_state:
        current_settings["status"] = target_state
        write_status(current_settings)
        
        # Physical GPIO control
        if target_state == "on":
            relay.on()
            print("[RELAY] Physical Relay turned ON (GPIO 14)")
        else:
            relay.off()
            print("[RELAY] Physical Relay turned OFF (GPIO 14)")
            
        # Publish change to the broker
        if mqtt_client and mqtt_client.is_connected():
            topic = "iot/mesure/rpi/relais1"
            mqtt_client.publish(topic, target_state, retain=True)
            print(f"[MQTT] Published state '{target_state}' to '{topic}'")

def evaluate_relay(current_temp, mqtt_client=None):
    """
    Called whenever new DHT22 data is received.
    Determines if the relay should toggle based on the mode.
    """
    settings = load_status()
    mode = settings.get("mode", "auto")
    threshold = settings.get("threshold", 30.0)
    
    print(f"[CONTROL] Mode: {mode.upper()} | Current Temp: {current_temp}°C | Threshold: {threshold}°C")
    
    if mode == "auto":
        # Automatic Mode: Trigger relay if temp exceeds threshold
        if current_temp >= threshold:
            update_relay_state("on", mqtt_client)
        else:
            update_relay_state("off", mqtt_client)
            
    elif mode == "manuel":
        # Manual Mode: Just enforce the state saved in status.json
        manual_target = settings.get("status", "off")
        update_relay_state(manual_target, mqtt_client)