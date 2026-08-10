# 🔬 Raspberry Pi GPIO Experiments

> Collection of GPIO control experiments for learning and testing! ⚡

## ✨ Features

- 🎛️ Relay control experiments
- 🚦 Traffic light simulation
- ⚡ Simple GPIO control examples
- 📚 Educational code samples
- 🎯 Easy to understand and modify

## 🛠️ Requirements

- Raspberry Pi (any model)
- GPIO pins access
- Python 3 with gpiozero library
- Hardware components (relays, LEDs)

## 🔧 Installation

```bash
# Install gpiozero library
sudo apt-get update
sudo apt-get install python3-gpiozero
```

## 📋 Experiments Included

### exp1.py - Basic Relay Control
Simple relay on/off control with timing.

```python
from gpiozero import OutputDevice
import time
relay = OutputDevice(14)
while True:
    relay.on()
    time.sleep(2)
    relay.off()
    time.sleep(2)
```

**Usage:**
- Controls relay on GPIO 14
- 2 seconds ON, 2 seconds OFF
- Basic timing experiment

### exp2.py - Traffic Light Simulation
Three-color traffic light with proper timing sequence.

```python
from gpiozero import OutputDevice
import time
red = OutputDevice(14, active_high=False, initial_value=False)
yellow = OutputDevice(15, active_high=False, initial_value=False)
green = OutputDevice(18, active_high=False, initial_value=False)
```

**Sequence:**
- 🔴 Red: 6 seconds
- 🟡 Yellow: 2 seconds  
- 🟢 Green: 5 seconds

### exp3.py - Advanced GPIO Control
Extended GPIO control experiment.

### exp4.py - Sensor Integration
GPIO with sensor integration examples.

### exp5.py - Complex Logic
Advanced control logic and state management.

## 🚀 Getting Started

1. **Connect hardware**
   - Relay/LEDs to specified GPIO pins
   - Ensure proper grounding

2. **Run experiment**
   ```bash
   python3 exp1.py
   ```

3. **Stop experiment**
   - Press Ctrl+C to stop

## 🎯 Hardware Connections

**exp1.py:**
- GPIO 14 → Relay control

**exp2.py:**
- GPIO 14 → Red LED/Relay
- GPIO 15 → Yellow LED/Relay
- GPIO 18 → Green LED/Relay

## ⚠️ Safety Notes

- Always check GPIO pin assignments
- Use appropriate resistors for LEDs
- Ensure proper power supply
- Be careful with relay switching voltages

## 🎓 Learning Objectives

- Understanding GPIO basics
- Timing and delays in Python
- Hardware control logic
- Sequential programming
- State management

---

**Made with ❤️ by AliesterEroan**