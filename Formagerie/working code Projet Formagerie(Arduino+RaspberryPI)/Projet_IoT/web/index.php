<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Station SCADA - Fromagerie</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://unpkg.com/mqtt/dist/mqtt.min.js"></script>
</head>
<body>
    <div class="scada-container">
        <header class="scada-header">
            <div class="header-title">
                <h1>STATION_IOT // <span class="neon-cyan">FORMAGERIE_CONTROL</span></h1>
                <p class="sub-title">Broches : Relais 1 (GPIO 14) | Relais 2 (GPIO 15)</p>
            </div>
            <div class="system-status-badge">
                <span class="pulse-icon"></span> COUCHE_APPLICATIVE_ONLINE
            </div>
        </header>

        <main class="scada-layout">
            <section class="scada-card panel-monitoring">
                <div class="card-header"><h2>[01] TÉLÉMÉTRIE_TEMPS_RÉEL</h2></div>
                <div class="gauges-wrapper">
                    <div class="gauge-display temp-gauge">
                        <span class="gauge-label">TEMPÉRATURE_AIR</span>
                        <div class="gauge-value"><span id="current-temp">--.-</span> <span class="unit">°C</span></div>
                        <div class="gauge-footer">SEUIL MAX : <span id="view-seuil-temp" class="neon-amber">--</span>°C</div>
                    </div>
                    <div class="gauge-display hum-gauge">
                        <span class="gauge-label">HUMIDITÉ_AMBIANTE</span>
                        <div class="gauge-value"><span id="current-hum">--.-</span> <span class="unit">%</span></div>
                        <div class="gauge-footer">FLUX_NOMINAL</div>
                    </div>
                </div>
            </section>

            <section class="scada-card panel-controls">
                <div class="card-header"><h2>[02] PARAMÈTRES_ET_LOGIQUE</h2></div>
                <div class="control-row">
                    <label class="field-label">MODE_OPÉRATOIRE :</label>
                    <div class="mode-toggle-group">
                        <button id="btn-mode-auto" class="btn-scada" onclick="changerMode('auto')">AUTOMATIQUE</button>
                        <button id="btn-mode-manuel" class="btn-scada" onclick="changerMode('manuel')">MANUEL</button>
                    </div>
                </div>
                <div id="manual-controls" class="control-row manual-actions-block hidden">
                    <label class="field-label">FORÇAGE_MATÉRIEL :</label>
                    <div class="action-buttons-group">
                        <button id="btn-ventilo1" class="btn-action" onclick="basculerRelais(1)">VENTILATEUR_1</button>
                        <button id="btn-ventilo2" class="btn-action" onclick="basculerRelais(2)">VENTILATEUR_2</button>
                    </div>
                </div>
                <div class="control-row">
                    <label class="field-label" for="input-seuil">CONSIGNE_THERMIQUE :</label>
                    <div class="slider-container">
                        <input type="range" id="input-seuil" min="10" max="40" step="0.5" value="30" oninput="mettreAJourValeurSlider(this.value)" onchange="sauvegarderSeuilSlider(this.value)">
                        <div class="slider-numeric-badge"><span id="slider-val">30.0</span><span class="unit">°C</span></div>
                    </div>
                </div>
            </section>

            <section class="scada-card panel-hardware">
                <div class="card-header"><h2>[03] STATUT_DIAGNOSTIC_PHYSIQUE (INDICATION ESP32)</h2></div>
                <div class="diagnostic-grid">
                    <div class="diag-item">
                        <span class="diag-text">LED VERTE (SYSTEME OK)</span>
                        <div id="led-green-indicator" class="indicator icon-off"></div>
                    </div>
                    <div class="diag-item">
                        <span class="diag-text">LED ROUGE (ALERTE CRITIQUE)</span>
                        <div id="led-red-indicator" class="indicator icon-off"></div>
                    </div>
                </div>
            </section>

            <section class="scada-card panel-history">
                <div class="card-header"><h2>[04] HISTORIQUE_DENTRÉES_SÉQUENTIELLES</h2></div>
                <div class="table-scroll">
                    <table class="scada-table">
                        <thead>
                            <tr>
                                <th>HORODATAGE</th>
                                <th>HEURE</th>
                                <th>TEMPÉRATURE</th>
                                <th>HUMIDITÉ</th>
                            </tr>
                        </thead>
                        <tbody id="history-table-body">
                            <tr><td colspan="4" class="table-loading">En attente des trames dht22...</td></tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
    <script src="app.js"></script>
</body>
</html>