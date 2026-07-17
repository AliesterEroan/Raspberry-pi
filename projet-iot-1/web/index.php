<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Projet IoT 1</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="container">
        <header>
            <h1>Projet IoT 1 Dashboard</h1>
            <p>Station de Contrôle d'Ambiance et de Ventilateur</p>
        </header>

        <main class="grid-layout">
            
            <section class="card metrics-container">
                <div class="metric-card temp-card">
                    <h3>Température</h3>
                    <div class="value"><span id="live-temp">--</span> °C</div>
                </div>
                <div class="metric-card hum-card">
                    <h3>Humidité</h3>
                    <div class="value"><span id="live-hum">--</span> %</div>
                </div>
            </section>

            <section class="card controls-card">
                <h2>Gestion du Relais (Ventilateur)</h2>
                
                <div class="status-indicator">
                    <span>État Physique: </span>
                    <strong id="relay-indicator" class="badge off">OFF</strong>
                </div>

                <div class="control-group">
                    <label>Mode de fonctionnement:</label>
                    <div class="btn-group">
                        <button id="btn-mode-auto" onclick="setMode('auto')">Auto</button>
                        <button id="btn-mode-manual" onclick="setMode('manuel')">Manuel</button>
                    </div>
                </div>

                <div id="manual-controls-section" class="control-group">
                    <label>Commande manuelle:</label>
                    <div class="btn-group">
                        <button id="btn-relay-on" class="btn-success" onclick="toggleRelay('on')">Démarrer (ON)</button>
                        <button id="btn-relay-off" class="btn-danger" onclick="toggleRelay('off')">Arrêter (OFF)</button>
                    </div>
                </div>

                <div id="auto-controls-section" class="control-group">
                    <label for="threshold-slider">Seuil Température: <strong id="threshold-val">--</strong> °C</label>
                    <input type="range" id="threshold-slider" min="15" max="45" step="0.5" oninput="updateThresholdDisplay(this.value)" onchange="sendThreshold(this.value)">
                </div>
            </section>

            <section class="card chart-card">
                <h2>Graphique de Température (°C)</h2>
                <div class="chart-container">
                    <canvas id="tempChart"></canvas>
                </div>
            </section>

            <section class="card chart-card">
                <h2>Graphique d'Humidité (%)</h2>
                <div class="chart-container">
                    <canvas id="humChart"></canvas>
                </div>
            </section>

            <section class="card history-card full-width">
                <h2>Dernières Mesures (Historique max 10)</h2>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Heure</th>
                                <th>Température (°C)</th>
                                <th>Humidité (%)</th>
                            </tr>
                        </thead>
                        <tbody id="history-table-body">
                            <tr>
                                <td colspan="4" class="text-center">En attente des données...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>

    <script src="js/app.js"></script>
</body>
</html>
