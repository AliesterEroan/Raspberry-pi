<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IoT Formagerie Station</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="container">
        <header>
            <h1>PROJET_IOT // <span class="neon-text">FORMAGERIE_STATION</span></h1>
            <div id="system-heartbeat" class="system-status">SYS_CONNECTING</div>
        </header>

        <main class="grid-layout">
            <section class="card live-data">
                <h2>MONITORING LIVE</h2>
                <div class="gauges">
                    <div class="gauge-box">
                        <span class="label">TEMPÉRATURE_AIR</span>
                        <div class="value neon-cyan" id="temp-val">--.- °C</div>
                    </div>
                    <div class="gauge-box">
                        <span class="label">HUMIDITÉ_AMBIANTE</span>
                        <div class="value neon-magenta" id="hum-val">--.- %</div>
                    </div>
                </div>
            </section>

            <section class="card controls">
                <h2>RÉGLAGES ET PARAMÈTRES</h2>
                <div class="control-group">
                    <label>MODE_OPÉRATOIRE :</label>
                    <select id="sys-mode" onchange="updateConfig()">
                        <option value="auto">AUTOMATIQUE (SEUILS)</option>
                        <option value="manuel">MANUEL (USER)</option>
                    </select>
                </div>
                <div class="control-group">
                    <label>CONSIGNE_SEUIL (°C) :</label>
                    <input type="number" id="temp-threshold" step="0.5" onchange="updateConfig()">
                </div>
                <div class="relay-actions">
                    <button id="btn-relais1" onclick="toggleRelay(1)">FORCE RELAIS 1</button>
                    <button id="btn-relais2" onclick="toggleRelay(2)">FORCE RELAIS 2</button>
                </div>
            </section>

            <section class="card hardware-status">
                <h2>ÉTATS ACTIONS PHYSIQUES</h2>
                <div class="status-grid">
                    <div class="status-item">LED SPÉCIFIQUE (ROUGE): <span id="status-led-r" class="indicator"></span></div>
                    <div class="status-item">LED SPÉCIFIQUE (VERTE): <span id="status-led-g" class="indicator"></span></div>
                    <div class="status-item">RELAIS THERMIQUE 1: <span id="status-r1" class="indicator"></span></div>
                    <div class="status-item">RELAIS THERMIQUE 2: <span id="status-r2" class="indicator"></span></div>
                </div>
            </section>

            <section class="card chart-container">
                <h2>GRAPHES CHRONOLOGIQUES (ANALYSE DATA)</h2>
                <div style="position: relative; height:250px; width:100%">
                    <canvas id="iotChart"></canvas>
                </div>
            </section>

            <section class="card history">
                <h2>REGISTRE LOG SYSTEM (10 DERNIERS TRAITEMENTS)</h2>
                <ul id="history-log">
                    <li>En attente des données de l'ESP32...</li>
                </ul>
            </section>
        </main>
    </div>
    <script src="app.js"></script>
</body>
</html>
