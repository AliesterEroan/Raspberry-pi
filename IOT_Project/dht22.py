import adafruit_dht
import board
import json
import time
dht = adafruit_dht.DHT22(board.D2)
while True:
    try:
        temperature = dht.temperature
        humidity = dht.humidity
        data = {
            "temperature": temperature,
            "humidity": humidity,
            "timestamp": time.strftime("%Y-%m-%d %H:%M:%S")
        }
        with open("/var/www/html/data/sensor.json","w") as f:
            json.dump(data, f)
        print(data)
    except Exception as e:
        print(e)
    time.sleep(2)
