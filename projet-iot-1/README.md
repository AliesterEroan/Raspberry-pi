# 🏠 Projet IoT 1 - Smart Environment Control

> Complete IoT system with MQTT, web dashboard, and relay control! 🌡️

## ✨ Features

- 🌡️ DHT22 temperature and humidity monitoring
- 📡 MQTT integration for real-time data
- 🎨 Modern web dashboard with Chart.js
- 💡 Automatic relay control based on temperature
- 📊 Data logging and history
- 🌐 REST API for data access
- 📱 Responsive web interface

## 🛠️ Requirements

- Raspberry Pi with web server
- MQTT broker (test.mosquitto.org or local)
- DHT22 sensor
- Relay module
- Python 3 with required libraries
- PHP for web interface

## 🔧 Installation

```bash
# Install Python dependencies
pip3 install paho-mqtt

# Install web server (Apache)
sudo apt-get install apache2 php libapache2-mod-php

# Enable GPIO access
sudo usermod -a -G gpio www-data
```

## 📋 Project Structure

```
projet-iot-1/
├── python/
│   ├── mqtt_client.py      # MQTT subscriber and relay control
│   ├── relay_manager.py    # Relay control logic
│   └── save.py             # Data logging utility
├── web/
│   ├── index.php           # Main dashboard
│   ├── api.php             # REST API endpoint
│   ├── css/
│   │   └── style.css       # Dashboard styling
│   └── js/
│       └── script.js       # Dashboard JavaScript
└── data/
    └── history.txt         # Sensor data log
```

## 🚀 Getting Started

### 1. Hardware Setup

**DHT22 Sensor:**
- Connect to GPIO pin (configured in mqtt_client.py)
- Power: 3.3V or 5V
- Ground to GND

**Relay:**
- Connect to GPIO 14
- Control your device (fan, heater, etc.)

### 2. Python MQTT Client

```bash
cd python
python3 mqtt_client.py
```

**Features:**
- Subscribes to `iot/mesure/esp32/dht22`
- Automatic relay control based on temperature
- Data logging to history.txt
- MQTT broker: test.mosquitto.org

### 3. Web Dashboard

**Deploy web files:**
```bash
sudo cp -r web/* /var/www/html/iot-dashboard/
```

**Access dashboard:**
```
http://your-raspberry-pi-ip/iot-dashboard/
```

## 🔧 Configuration

**MQTT Settings (python/mqtt_client.py):**
```python
MQTT_BROKER = "test.mosquitto.org"
MQTT_PORT = 1883
TOPIC_DHT = "iot/mesure/esp32/dht22"
```

**Relay Threshold (python/relay_manager.py):**
```python
TEMP_THRESHOLD = 25.0  # Temperature to trigger relay
```

**Web API (web/api.php):**
```php
$data_file = '../data/history.txt';
```

## 📱 Web Dashboard Features

**Real-time Monitoring:**
- Live temperature display
- Live humidity display
- Auto-refresh data
- Historical charts

**Controls:**
- Manual relay override
- Temperature threshold adjustment
- System status indicators

## 🎯 API Endpoints

```
GET /api.php?data=current     # Current sensor readings
GET /api.php?data=history     # Historical data
GET /api.php?relay=on         # Turn relay ON
GET /api.php?relay=off        # Turn relay OFF
```

## ⚡ Relay Control Logic

**Automatic Mode:**
- Temperature > threshold → Relay ON
- Temperature ≤ threshold → Relay OFF

**Manual Override:**
- Web dashboard buttons
- API commands
- State persistence

## ⚠️ Notes

- Requires MQTT broker connectivity
- Web server needs proper permissions
- GPIO access for relay control
- Data file needs write permissions

## 🎓 Learning Objectives

- MQTT integration with Python
- Web dashboard development
- REST API creation
- Hardware control logic
- Data logging and visualization

---

**Made with ❤️ by AliesterEroan**