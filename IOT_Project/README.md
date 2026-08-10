# 🌡️ Raspberry Pi DHT Sensor Reader

> Temperature and humidity monitoring with DHT sensors! 🌡️

## ✨ Features

- 🌡️ DHT22 temperature and humidity reading
- 📊 Real-time sensor data display
- ⚡ Error handling and retry logic
- 🔄 Continuous monitoring
- 🎯 Simple and reliable implementation

## 🛠️ Requirements

- Raspberry Pi (any model)
- DHT22 or DHT11 sensor
- Python 3 with CircuitPython libraries
- GPIO connections for sensor

## 🔧 Installation

```bash
# Install required libraries
sudo apt-get update
sudo apt-get install python3-pip
pip3 install adafruit-circuitpython-dht
```

## 📋 Project Files

### IOT.py - Main Sensor Reader
Primary script for continuous DHT sensor monitoring.

**Features:**
- DHT22 sensor initialization
- Temperature and humidity reading
- Error handling for sensor failures
- Automatic retry on read errors
- 2-second sampling interval

### dht22.py - Sensor Interface
DHT22 specific sensor interface.

### dht_reader.py - Reading Logic
Core reading and parsing logic.

### test.py - Testing Script
Simple sensor testing utility.

## 🚀 Getting Started

1. **Hardware Setup**
   - Connect DHT22 to GPIO 2 (or modify as needed)
   - Ensure proper power (3.3V/5V)
   - Add pull-up resistor if required

2. **Run the script**
   ```bash
   python3 IOT.py
   ```

3. **Monitor output**
   ```
   Température: 24.5°C | Humidité: 60%
   ```

## 🔧 Configuration

**Sensor Pin (IOT.py):**
```python
# Change GPIO pin as needed
dht_device = adafruit_dht.DHT22(board.D2)  # GPIO 2
# For DHT11:
# dht_device = adafruit_dht.DHT11(board.D2)
```

**Reading Interval:**
```python
time.sleep(2.0)  # 2 seconds between readings
```

## 📱 Output Format

**Successful Reading:**
```
Température: 24.5°C | Humidité: 60%
```

**Error Handling:**
```
Erreur de lecture passagère (DHT sensor not found). On réessaie...
```

## 🎯 Technical Details

**Sensor Types Supported:**
- DHT22 (Blue/White) - More accurate
- DHT11 (Blue/White) - Basic model

**Error Handling:**
- Runtime errors (common with DHT sensors)
- Empty value detection
- Proper cleanup on exit

**Timing:**
- Minimum 2 seconds between readings
- Automatic retry on failure
- Graceful error recovery

## ⚠️ Notes

- DHT sensors require 2+ seconds between readings
- Runtime errors are normal and handled automatically
- Ensure proper GPIO pin configuration
- Check sensor wiring if readings fail consistently

## 🎓 Learning Objectives

- Sensor integration with Raspberry Pi
- Error handling in sensor applications
- Python hardware programming
- Continuous monitoring systems
- Debugging hardware issues

---

**Made with ❤️ by AliesterEroan**