# Raspberry Pi — IoT Projects Collection

<div align="center">
  <img src="assets/icon.png" alt="Raspberry pi Icon" width="128">
</div>


> A set of Raspberry Pi / ESP32 IoT experiments: a greenhouse automation system (MQTT telemetry → relay control → web SCADA dashboard), sensor scripts, MQTT pub/sub tests, a MES-style PHP dashboard, and PLC/PlatformIO side projects — personal lab folder.

The centerpiece is **Projet_IoT** ("Formagerie"/greenhouse): an ESP32 edge node streams DHT22 temperature/humidity over MQTT to a public broker; a Python daemon on the Pi subscribes, applies threshold logic, drives two GPIO relays via `pinctrl`, keeps a rolling history file, and serves a PHP/JS SCADA dashboard. The repo also holds earlier iterations of the same project, standalone sensor scripts, and unrelated experiments.

---

## 📜 Table of Contents

- [✨ Features](#-features)
- [🚀 Installation](#-installation)
- [📖 Usage](#-usage)
- [🏗️ Architecture](#-architecture)
- [🛠️ Technologies Used](#-technologies-used)
- [⚠️ Limitations](#-limitations)
- [🔒 Privacy](#-privacy)
- [📜 License](#-license)
- [📧 Contact](#-contact)

---

## ✨ Features

### Projet_IoT — greenhouse automation (main project)
- **MQTT telemetry pipeline** — `python/mqtt_client.py` subscribes to `iot/formagerie/esp32/dht22` on `test.mosquitto.org:1883`, parses the JSON payload, appends to a rolling 10-line `data/history.txt` (via `storage.py`), and republishes retained config/state topics.
- **Automation logic** — `python/relay_manager.py` compares temperature against `data/config.json`'s `seuil_temp`, computes LED states and relay states (auto mode alternates `relais_1`/`relais_2` around the threshold), and drives **GPIO 14/15 directly via the `pinctrl` CLI** (no gpiozero in the production path).
- **Self-healing storage** — `storage.py` recreates `data/` if missing, truncates `history.txt` to a 10-line FIFO, and persists `config.json`.
- **SCADA web dashboard** — `web/` contains `index.php` + `app.js` + `style.css` + `api.php`, a dashboard served locally (PHP built-in server on port 8000 per `Structure.txt`), with screenshots (`Dashboard functioning.PNG`, `Terminal 1/2.PNG`, `config.json functionning.PNG`) documenting it working.
- **Retained MQTT state** — all config/relay/status publishes use `retain=True` plus an LWT `SYS_OFFLINE` message so clients resync after reboots.

### Other components
- **`api_app/`** — a separate MES-style dashboard: `index.html` (dark/light theme, Chart.js, FR/RTL support, login via `login.php`/`users.db`), `telemetry_api.php` (computes motor voltage/current/power figures from `relay_state.json`), `relay_api.php`, `mes.html`, and a bundled ESP32 `MQTT_Weather_Logger` sketch + `Projet_IoT.rar` archive.
- **`IOT_Project/`** — standalone DHT22 scripts using `adafruit_dht`/`board` (`IOT.py`, `dht22.py`, `dht_reader.py`, `IOT2.py`, `test.py`); `dht22.py` writes readings to `/var/www/html/data/sensor.json`.
- **`Sub_Pub/`** — minimal paho-mqtt pub/sub pair against a localhost broker (`factory/temperature`, `factory/#`) with username/password auth.
- **`exp/`** — five `gpiozero` experiments toggling relay GPIO 14 (`exp1.py`–`exp5.py`).
- **`projet-iot-1/`, `Projet_IoT/`, `Formagerie/working code…/Projet_IoT/`** — successive copies/iterations of the same greenhouse project (the Formagerie copy adds docs: `Structure.txt`, functional-description guide, ecosystem guide, screenshots, and a `watch me first.mp4`).
- **`Formagerie/simulator ESP project (platformIO+wokwi)/`** — a PlatformIO + Wokwi simulator version of the MQTT Weather Logger (`platformio.ini`, `src/main.cpp`, `wokwi.toml`, `diagram.json`).
- **`projet_MQTT/`** — Beremiz-generated IEC 61131-3 Structured Text project artifacts (`plc.xml`, `build/*.st`, compiled `projet_MQTT.dll`) — PLC logic experimentation, not Python.

---

## 🚀 Installation

### Prerequisites (Projet_IoT, per its own `Structure.txt`)
- Raspberry Pi OS (tested on Pi 5 per the docs) with Python 3
- Packages: `php-cli`, `python3-gpiozero`, `python3-paho-mqtt` (`sudo apt install php-cli python3-gpiozero python3-paho-mqtt`)
- An ESP32 running the companion firmware publishing to `iot/formagerie/esp32/dht22`

### Steps
1. `cd Projet_IoT` (or the `Formagerie/.../Projet_IoT` copy).
2. `python3 python/mqtt_client.py` — connects to the broker, subscribes to telemetry, applies automation logic, and launches the PHP dashboard as a background process.
3. Open the dashboard in a browser (PHP server on port 8000 per the docs).
4. For Windows development, `Structure.txt` documents `$env:GPIOZERO_PIN_FACTORY="mock"` to run gpiozero logic without hardware.

For the other folders, each is standalone — see Usage.

---

## 📖 Usage

### Greenhouse automation
- Configure `Projet_IoT/data/config.json` (`mode`, `seuil_temp`, relay/LED states); the daemon reads it each telemetry cycle.
- Telemetry arrives every ~5 s from the ESP32; each reading is appended to `data/history.txt` (max 10 lines) and triggers relay evaluation.
- The web UI (`web/index.php`) shows live state via `api.php`; the Python side also publishes retained MQTT topics for other clients.

### Sensor experiments
- `IOT_Project/IOT.py` / `dht22.py` — run on the Pi with `adafruit-circuitpython-dht` installed; DHT22 on GPIO/D2, ~2 s read interval.
- `Sub_Pub/` — `python pub.py` / `python sub.py` against a local Mosquitto broker (credentials are hardcoded in the files).
- `exp/` — `python exp1.py` etc. toggle GPIO 14 via gpiozero (requires `gpiozero`, Pi hardware or mock factory).

### api_app dashboard
- PHP app (`index.html`, `*.php`) — deploy under a PHP-capable web root; `telemetry_api.php` serves computed motor telemetry as JSON, `relay_api.php` handles relay commands, `login.php`/`users.db` gate access.

---

## 🏗️ Architecture

```
Raspberry pi/
├── Projet_IoT/                     # current greenhouse project
│   ├── python/
│   │   ├── mqtt_client.py          # MQTT daemon: subscribe → logic → dispatch
│   │   ├── relay_manager.py        # threshold logic + GPIO 14/15 via pinctrl
│   │   └── storage.py              # config.json + 10-line history.txt FIFO
│   ├── web/                        # SCADA dashboard (PHP + JS + CSS)
│   └── data/                       # config.json, history.txt (runtime)
├── Formagerie/                     # docs, screenshots, video, working copy
│   ├── *.txt / *.mp4               # guides & demo recordings
│   ├── working code Projet Formagerie(Arduino+RaspberryPI)/
│   │   ├── Projet_IoT/             # documented working copy (+ Structure.txt)
│   │   ├── Projet_IoT_ESP32/       # ESP32 edge firmware (.ino) + notes
│   │   └── simulator ESP project (platformIO+wokwi)/   # PlatformIO/Wokwi sim
├── IOT_Project/                    # standalone DHT22 → JSON/console scripts
├── api_app/                        # MES-style PHP dashboard + APIs + users.db
├── Sub_Pub/                        # paho MQTT pub/sub test scripts
├── exp/                            # gpiozero relay experiments (exp1–exp5)
├── projet-iot-1/                   # earlier iteration of Projet_IoT
└── projet_MQTT/                    # Beremiz IEC 61131 ST project + build output
```

### Data Flow (Projet_IoT)
1. ESP32 publishes `{"temperature":…,"humidity":…}` to `iot/formagerie/esp32/dht22` every 5 s.
2. `mqtt_client.py` receives it → `storage.append_history()` → `relay_manager.process_automation_logic(temp)`.
3. Logic updates `config.json`, computes LED states, drives GPIO 14/15 via `pinctrl set <pin> op|dh|dl`.
4. `dispatch_network_states()` republishes retained config/status topics; the PHP dashboard reads state via `api.php`.

---

## 🛠️ Technologies Used

### Core (Projet_IoT)
- **Python 3** - MQTT daemon and automation logic
- **paho-mqtt** - broker client with LWT and retained messages
- **PHP (CLI built-in server)** - SCADA web dashboard backend
- **Vanilla JS/CSS** - dashboard frontend
- **`pinctrl` CLI** - direct GPIO control on Pi (no gpiozero in production path)

### Other components
- **Adafruit CircuitPython DHT** (`adafruit_dht`, `board`) - `IOT_Project/` sensor reads
- **gpiozero** - `exp/` relay experiments and documented Windows mock mode
- **Chart.js** - `api_app` telemetry charts
- **SQLite (`users.db`, `lab.db`-style files)** - `api_app` auth/state
- **PlatformIO + Wokwi** - ESP32 simulator project
- **Beremiz / IEC 61131-3 Structured Text** - `projet_MQTT/` PLC experiment

---

## ⚠️ Limitations

### Architecture / duplication
- **Many copies of the same project** — `Projet_IoT/`, `projet-iot-1/`, and the `Formagerie/.../Projet_IoT/` copy overlap; it is not labeled which is canonical (the Formagerie copy is the documented "working" one).
- **No requirements.txt / dependency manifest** — packages are listed only in `Structure.txt` prose.
- **Mixed languages** — code comments and docs are mostly French; UI strings are French with some English.

### Security / configuration
- **Public broker, plaintext** — everything uses `test.mosquitto.org:1883` (no TLS/auth); telemetry and commands are world-readable.
- **Hardcoded credentials** — `Sub_Pub/pub.py`/`sub.py` embed `admin`/`MonMotDePasse`; WiFi credentials live in the ESP32 sketches.
- **GPIO via `pinctrl` subprocess** — works on Pi OS but bypasses gpiozero abstractions; pin states are not tracked by the library.
- **`api_app` telemetry is simulated** — `telemetry_api.php` generates voltage/current/power values with `rand()` noise around nominal specs; it is not real measurement data.
- **Committed artifacts** — `users.db`, `relay_state.json`, `Projet_IoT.rar`, `__pycache__/`, compiled Beremiz `.dll`/`.o` files are checked in.

### Testing Limitations
- **What a clone can re-check**: `Sub_Pub` scripts run against any local Mosquitto; `IOT_Project` scripts need a DHT22; `api_app` PHP files can be linted/served locally.
- **What a clone cannot re-check**: the full Projet_IoT loop needs an ESP32 publisher, a reachable broker, physical GPIO relays, and the PHP dashboard — end-to-end behavior was validated on the author's hardware (screenshots/video in `Formagerie/`), not reproducible from the repo alone.

---

## 🔒 Privacy

Sensor telemetry (temperature/humidity) transits the **public `test.mosquitto.org` broker in plaintext** and retained config/status topics are visible to anyone subscribed. `api_app` stores a `users.db` credential file in the repo. No analytics or external telemetry beyond the MQTT broker exist in the code.

---

## 📜 License

Raspberry Pi is proprietary software — see [LICENSE](LICENSE) for the full terms.

**Copyright © 2026 AliesterEroan. All rights reserved.**

This software is provided for personal, non-commercial use only. Commercial use, redistribution, modification, and sublicensing are prohibited without explicit written permission. The copyright holder may distribute copies through the project's official GitHub Releases page; third parties may not host, mirror, or redistribute this software.

For licensing inquiries, open an issue at <https://github.com/AliesterEroan/Raspberry-pi/issues>.

---

## 📧 Contact

- **GitHub**: [AliesterEroan/Raspberry-pi](https://github.com/AliesterEroan/Raspberry-pi)
- **Issues**: [Create an issue](https://github.com/AliesterEroan/Raspberry-pi/issues)

---

*Built with ❤️ by AliesterEroan*
