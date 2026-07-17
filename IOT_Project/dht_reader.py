# dht_reader.py
import sys
import json
import board
import adafruit_dht

# Configured for GPIO 2 (Physical Pin 3)
dhtDevice = adafruit_dht.DHT22(board.D2, use_pulseio=False)

try:
    temperature = dhtDevice.temperature
    humidity = dhtDevice.humidity
    if temperature is not None and humidity is not None:
        print(json.dumps({"status": "success", "temperature": round(temperature, 1), "humidity": round(humidity, 1)}))
    else:
        print(json.dumps({"status": "error", "message": "Failed to read data"}))
except Exception as e:
    print(json.dumps({"status": "error", "message": str(e)}))
finally:
    dhtDevice.exit()