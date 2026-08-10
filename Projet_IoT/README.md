# 🧀 Formagerie IoT Station

> Professional cheese factory monitoring system with industrial styling! 🏭

## ✨ Features

- 🌡️ Temperature and humidity monitoring
- 📡 MQTT integration for real-time data
- 🎨 Industrial cyberpunk web interface
- 💡 Relay control for equipment
- 📊 Advanced data visualization
- 🌐 REST API with JSON responses
- 📱 Responsive design with neon styling

## 🛠️ Requirements

- Raspberry Pi with web server
- MQTT broker
- DHT22 sensor
- Relay modules
- Python 3 with required libraries
- PHP for web interface

## 🔧 Installation

```bash
# Install Python dependencies
pip3 install paho-mqtt

# Install web server
sudo apt-get install apache2 php libapache2-mod-php

# Enable GPIO access
sudo usermod -a -G gpio www-data
```

## 📋 Project Structure

```
Projet_IoT/
├── python/
│   ├── mqtt_client.py      # MQTT subscriber
│   ├── relay_manager.py    # Relay control logic
│   └── storage.py         # Data storage utility
├── web/
│   ├── index.php           # Main dashboard
│   ├── api.php             # REST API
│   ├── app.js              # Dashboard JavaScript
│   └── style.css           # Industrial styling
└── data/
    └── sensor_data.json    # Sensor data storage
```

## 🚀 Getting Started

### 1. Hardware Setup

**DHT22 Sensor:**
- Connect to configured GPIO pin
- Power: 3.3V or 5V
- Ground to GND

**Relays:**
- Multiple relay support
- Industrial equipment control
- GPIO configuration in relay_manager.py

### 2. Python MQTT Client

```bash
cd python
python3 mqtt_client.py
```

**Features:**
- Subscribes to MQTT topics
- Relay control logic
- Data storage management
- Industrial monitoring

### 3. Web Dashboard

**Deploy web files:**
```bash
sudo cp -r web/* /var/www/html/formagerie/
```

**Access dashboard:**
```
http://your-raspberry-pi-ip/formagerie/
```

## 🔧 Configuration

**MQTT Settings (python/mqtt_client.py):**
```python
MQTT_BROKER = "your-broker-address"
MQTT_PORT = 1883
TOPICS = ["formagerie/temperature", "formagerie/humidity"]
```

**Relay Configuration (python/relay_manager.py):**
```python
RELAY_PINS = {
    "ventilation": 14,
    "heating": 15,
    "cooling": 18
}
```

## 📱 Web Dashboard Features

**Industrial Interface:**
- Neon cyberpunk styling
- Real-time gauges and displays
- System heartbeat indicator
- Dark mode industrial theme

**Monitoring:**
- Live temperature readings
- Live humidity readings
- Historical data charts
- Equipment status

**Controls:**
- Manual relay control
- Automated threshold control
- System configuration
- Alert management

## 🎯 API Endpoints

```
GET /api.php?sensor=temp      # Temperature data
GET /api.php?sensor=hum       # Humidity data
GET /api.php?relay=ventilation_on
GET /api.php?relay=heating_off
GET /api.php?status           # System status
```

## 🎨 Design Features

**Color Scheme:**
- Neon cyan for data
- Neon magenta for alerts
- Industrial dark theme
- High contrast displays

**Typography:**
- Monospace technical fonts
- Industrial labeling
- Clear status indicators

## ⚡ System Features

**Automatic Control:**
- Temperature-based relay activation
- Humidity monitoring
- Equipment protection
- Alert generation

**Data Management:**
- JSON data storage
- Historical tracking
- Data export capabilities
- Backup and restore

## ⚠️ Notes

- Designed for industrial environments
- Requires proper cooling for Raspberry Pi
- MQTT broker connectivity essential
- Regular data backup recommended

## 🎓 Learning Objectives

- Industrial IoT system design
- Professional dashboard development
- MQTT in industrial applications
- Equipment control systems
- Data visualization techniques

---

**Made with ❤️ by AliesterEroan**