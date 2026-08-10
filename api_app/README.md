# 🌐 MES Energy & Control Dashboard

> Complete web-based control system with authentication and real-time monitoring! ⚡

## ✨ Features

- 🔐 User authentication system with login/logout
- 📊 Real-time data visualization with Chart.js
- 💡 Relay control via REST API
- 🌡️ Temperature and humidity monitoring
- 🎨 Dark/Light mode interface
- 📱 Responsive web design
- 🗄️ SQLite database for user management

## 🛠️ Requirements

- Raspberry Pi with web server (Apache/Nginx)
- PHP 7.4 or higher
- SQLite database support
- MQTT broker (optional)
- GPIO access for relay control

## 🔧 Configuration

### Database Setup
```bash
# The project includes users.db with user authentication
# Default credentials can be configured in login.php
```

### Hardware Configuration
```php
// relay_api.php - Configure GPIO pins
$relay_pin = 14;  // Default relay GPIO pin
```

## 📋 File Structure

```
api_app/
├── index.html          # Main dashboard
├── login.php           # Authentication page
├── logout.php          # Logout handler
├── mes.html            # MES interface
├── relay_api.php       # Relay control API
├── telemetry_api.php   # Sensor data API
├── fix_db.php          # Database utilities
├── chart.json          # Chart configuration
├── relay_state.json    # Relay state storage
├── users.db            # User database
└── images/             # Static assets
```

## 🚀 Getting Started

1. **Deploy to web server**
   ```bash
   # Copy files to /var/www/html/ or your web directory
   sudo cp -r api_app/* /var/www/html/
   ```

2. **Set permissions**
   ```bash
   sudo chown -R www-data:www-data /var/www/html/
   sudo chmod -R 755 /var/www/html/
   ```

3. **Configure database**
   ```bash
   # Ensure users.db has proper permissions
   sudo chmod 666 /var/www/html/users.db
   ```

4. **Access dashboard**
   ```
   http://your-raspberry-pi-ip/
   ```

## 📱 API Endpoints

### Relay Control
```
GET /relay_api.php?action=on
GET /relay_api.php?action=off
GET /relay_state.json
```

### Telemetry Data
```
GET /telemetry_api.php
```

## 🎯 Features Overview

**Authentication:**
- Secure login system
- Session management
- Logout functionality

**Dashboard:**
- Real-time sensor data
- Interactive charts
- Relay status indicators
- Dark/Light theme toggle

**Control:**
- Remote relay switching
- State persistence
- API integration

## ⚠️ Notes

- Requires web server with PHP support
- GPIO access needs proper permissions
- Database file needs write permissions
- MQTT integration optional but recommended

---

**Made with ❤️ by AliesterEroan**