# 📡 MQTT Publisher & Subscriber

> Simple MQTT publish/subscribe examples for IoT messaging! 🔄

## ✨ Features

- 📤 MQTT Publisher with random data generation
- 📥 MQTT Subscriber with wildcard topic listening
- 🔐 Authentication support
- ⚡ Real-time message handling
- 🎯 Clean connection management

## 🛠️ Requirements

- MQTT broker (local or remote)
- Python 3 with paho-mqtt library
- Network connectivity

## 🔧 Installation

```bash
# Install paho-mqtt library
pip3 install paho-mqtt
```

## 📋 Project Files

### pub.py - MQTT Publisher
Publishes random temperature data to MQTT broker.

**Features:**
- Random temperature generation (20.0-35.0°C)
- 5-second publishing interval
- Authentication support
- Clean shutdown handling

**Configuration:**
```python
client.username_pw_set(username="admin", password="MonMotDePasse")
client.connect("localhost", 1883, 60)
client.publish("factory/temperature", str(random_temp))
```

### sub.py - MQTT Subscriber
Subscribes to MQTT topics and displays received messages.

**Features:**
- Wildcard topic subscription
- Real-time message display
- Authentication support
- Clean connection handling

**Configuration:**
```python
client.subscribe("factory/#")  # Listens to all factory/* topics
```

## 🚀 Getting Started

### Publisher Setup

1. **Configure broker credentials**
   ```python
   client.username_pw_set(username="admin", password="MonMotDePasse")
   client.connect("localhost", 1883, 60)
   ```

2. **Run publisher**
   ```bash
   python3 pub.py
   ```

3. **Output**
   ```
   Publisher started. Press Ctrl+C to stop.
   Published: 24.5 to factory/temperature
   Published: 31.2 to factory/temperature
   ```

### Subscriber Setup

1. **Configure broker credentials**
   ```python
   client.username_pw_set(username="admin", password="MonMotDePasse")
   client.connect("localhost", 1883, 60)
   ```

2. **Run subscriber**
   ```bash
   python3 sub.py
   ```

3. **Output**
   ```
   Subscriber started. Listening for data... Press Ctrl+C to exit.
   [RECEIVED] Topic: factory/temperature | Temperature: 24.5°C
   [RECEIVED] Topic: factory/temperature | Temperature: 31.2°C
   ```

## 🔧 Configuration

**Broker Settings:**
```python
# Change broker address and port
client.connect("your-broker-address", 1883, 60)
```

**Authentication:**
```python
# Update credentials
client.username_pw_set(username="your_user", password="your_password")
```

**Topics:**
```python
# Publisher: Change topic
client.publish("your/topic", str(data))

# Subscriber: Change topic pattern
client.subscribe("your/#")  # Wildcard
client.subscribe("specific/topic")  # Specific topic
```

## 🎯 Use Cases

**Publisher:**
- Sensor data simulation
- Test data generation
- System monitoring
- Load testing

**Subscriber:**
- Data monitoring
- System logging
- Real-time alerts
- Data collection

## ⚠️ Notes

- Ensure MQTT broker is running
- Use correct credentials for authentication
- Wildcard '#' subscribes to all subtopics
- Press Ctrl+C for clean shutdown

## 🎓 Learning Objectives

- MQTT publish/subscribe pattern
- Python MQTT client implementation
- Real-time data streaming
- Authentication in IoT systems
- Network programming basics

---

**Made with ❤️ by AliesterEroan**