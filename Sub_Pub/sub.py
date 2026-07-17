import paho.mqtt.client as mqtt

# This function triggers automatically whenever a new message arrives
def on_message(client, userdata, msg):
    # Decodes the payload from bytes to a readable string
    payload = msg.payload.decode()
    print(f"[RECEIVED] Topic: {msg.topic} | Temperature: {payload}°C")

client = mqtt.Client()

# Core requirement: provide your credentials
client.username_pw_set(username="admin", password="MonMotDePasse")

# Attach the callback function to the client
client.on_message = on_message

client.connect("localhost", 1883, 60)

# The '#' wildcard listens to everything under the "factory/" prefix
client.subscribe("factory/#") 
print("Subscriber started. Listening for data... Press Ctrl+C to exit.")

try:
    # This keeps the network loop running indefinitely in the background
    client.loop_forever()

except KeyboardInterrupt:
    print("\nStopping subscriber...")
    client.disconnect()
    print("Disconnected cleanly.")