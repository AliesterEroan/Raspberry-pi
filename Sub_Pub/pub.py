import paho.mqtt.client as mqtt
import random  # Required for generating random numbers
import time  # Required for the 5-second delay

client = mqtt.Client()

# Core requirement: provide your credentials
client.username_pw_set(username="admin", password="MonMotDePasse")

client.connect("localhost", 1883, 60)

print("Publisher started. Press Ctrl+C to stop.")

try:
    while True:
        # Generate a random temperature between 20.0 and 35.0
        random_temp = round(random.uniform(20.0, 35.0), 1)

        # Publish the random value (converted to a string)
        client.publish("factory/temperature", str(random_temp))
        print(f"Published: {random_temp} to factory/temperature")

        # Wait for 5 seconds before looping again
        time.sleep(5)

except KeyboardInterrupt:
    print("\nStopping publisher...")
    client.disconnect()
    print("Disconnected successfully.")