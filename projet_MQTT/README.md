# 🏭 Beremiz MQTT PLC Project

> Industrial automation project with Beremiz and MQTT integration! ⚙️

## ✨ Features

- 🏭 Beremiz PLC programming
- 📡 MQTT integration for industrial communication
- ⚡ Real-time control and monitoring
- 🔧 Industrial automation logic
- 📊 Data exchange capabilities

## 🛠️ Requirements

- Beremiz automation software
- MQTT broker
- PLC hardware or simulation
- Industrial network setup

## 📋 Project Files

### beremiz.xml
Beremiz project configuration file.

**Contains:**
- Project settings
- Hardware configuration
- Network parameters
- MQTT connection settings

### plc.xml
PLC program logic and configuration.

**Contains:**
- Control logic programs
- I/O configuration
- Communication modules
- Automation sequences

### build/
Build output directory for compiled PLC code.

## 🔧 Configuration

**Beremiz Setup:**
1. Open Beremiz software
2. Load `beremiz.xml`
3. Configure hardware settings
4. Set up MQTT parameters
5. Compile and deploy

**MQTT Configuration:**
```xml
<!-- Configure in beremiz.xml -->
<MQTTBroker>
    <Host>localhost</Host>
    <Port>1883</Port>
    <Topics>
        <Topic>factory/sensor/data</Topic>
        <Topic>factory/control/commands</Topic>
    </Topics>
</MQTTBroker>
```

## 🚀 Getting Started

1. **Install Beremiz**
   ```bash
   # Download from Beremiz website
   # Follow installation instructions
   ```

2. **Open Project**
   - Launch Beremiz
   - Open `beremiz.xml`
   - Review configuration

3. **Configure Hardware**
   - Set up PLC I/O
   - Configure network
   - Test connections

4. **Build and Deploy**
   - Build project
   - Deploy to PLC
   - Monitor operation

## 🎯 Industrial Applications

**Manufacturing:**
- Production line control
- Quality monitoring
- Equipment automation

**Process Control:**
- Temperature regulation
- Pressure control
- Flow management

**Building Automation:**
- HVAC control
- Lighting systems
- Security systems

## ⚠️ Notes

- Requires Beremiz software knowledge
- Industrial safety protocols required
- Proper testing before deployment
- Backup configuration regularly

## 🎓 Learning Objectives

- Beremiz PLC programming
- Industrial automation concepts
- MQTT in industrial settings
- PLC hardware configuration
- Safety-critical system design

---

**Made with ❤️ by AliesterEroan**