const API_URL = 'api.php';

let currentMode = 'auto';
let ventilo1State = 'off';
let ventilo2State = 'off';

// --- DIRECT MQTT BROKER CONNECTION (WEBSOCKETS) ---
const brokerUrl = 'ws://test.mosquitto.org:8080'; 
const dhtTopic = 'iot/formagerie/esp32/dht22'; 

const mqttClient = mqtt.connect(brokerUrl);

mqttClient.on('connect', () => {
    console.log('Connected directly to MQTT Broker via WebSockets!');
    mqttClient.subscribe(dhtTopic);
});

mqttClient.on('message', (topic, payload) => {
    if (topic === dhtTopic) {
        try {
            const rawData = JSON.parse(payload.toString());
            
            // Directly pull temperature and humidity from broker into UI elements [cite: 28]
            if (rawData.temperature !== undefined) {
                document.getElementById('current-temp').textContent = parseFloat(rawData.temperature).toFixed(1);
            }
            if (rawData.humidity !== undefined) {
                document.getElementById('current-hum').textContent = parseFloat(rawData.humidity).toFixed(1);
            }
        } catch (e) {
            console.error("Error parsing MQTT payload", e);
        }
    }
});

// --- REST OF SCADA DASHBOARD UTILITIES ---
async function actualiserTableauDeBord() {
    try {
        const response = await fetch(`${API_URL}?action=get_data`);
        if (!response.ok) throw new Error("Erreur liaison API");
        const data = await response.json();
        
        if (data.config) {
            currentMode = data.config.mode || 'auto';
            ventilo1State = data.config.relais_1 || 'off';
            ventilo2State = data.config.relais_2 || 'off';
            
            maquetterInterfaceBoutons();
            
            if (data.config.seuil_temp) {
                const seuilActuel = data.config.seuil_temp;
                document.getElementById('view-seuil-temp').textContent = seuilActuel;
                
                if (document.activeElement !== document.getElementById('input-seuil')) {
                    document.getElementById('input-seuil').value = seuilActuel;
                    document.getElementById('slider-val').textContent = parseFloat(seuilActuel).toFixed(1);
                }
            }
            
            gererAffichageComposant('led-green-indicator', data.config.led_G === 'on', 'led-glow-green');
            gererAffichageComposant('led-red-indicator', data.config.led_R === 'on', 'led-active-red');
        }

        // Keeps your table component updated via your standard log sync history
        if (data.history && data.history.length > 0) {
            const tbody = document.getElementById('history-table-body');
            tbody.innerHTML = '';
            
            [...data.history].reverse().forEach(ligne => {
                const colonnes = ligne.split(' | ');
                if (colonnes.length === 4) {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td><span class="table-date">${colonnes[0]}</span></td>
                        <td><span class="table-time">${colonnes[1]}</span></td>
                        <td><span class="table-temp">${colonnes[2]}</span></td>
                        <td><span class="table-hum">${colonnes[3]}</span></td>
                    `;
                    tbody.appendChild(tr);
                }
            });
        }
    } catch (error) {
        console.error("Erreur synchro SCADA :", error);
    }
}

function mettreAJourValeurSlider(valeur) {
    document.getElementById('slider-val').textContent = parseFloat(valeur).toFixed(1);
}

function sauvegarderSeuilSlider(valeur) {
    const valeurSeuil = parseFloat(valeur);
    if (!isNaN(valeurSeuil)) {
        envoyerConfiguration('seuil_temp', valeurSeuil);
    }
}

function maquetterInterfaceBoutons() {
    const btnAuto = document.getElementById('btn-mode-auto');
    const btnManuel = document.getElementById('btn-mode-manuel');
    const blocManuel = document.getElementById('manual-controls');

    if (currentMode === 'auto') {
        btnAuto.classList.add('mode-active-green');
        btnManuel.classList.remove('mode-active-amber');
        blocManuel.classList.add('hidden');
    } else {
        btnAuto.classList.remove('mode-active-green');
        btnManuel.classList.add('mode-active-amber');
        blocManuel.classList.remove('hidden');
        maquetterBoutonActionneur('btn-ventilo1', ventilo1State);
        maquetterBoutonActionneur('btn-ventilo2', ventilo2State);
    }
}

function maquetterBoutonActionneur(idBouton, etat) {
    const btn = document.getElementById(idBouton);
    if(etat === 'on') {
        btn.classList.add('action-active-blue');
        btn.textContent = idBouton === 'btn-ventilo1' ? "VENTILATEUR 1 : RUN" : "VENTILATEUR 2 : RUN";
    } else {
        btn.classList.remove('action-active-blue');
        btn.textContent = idBouton === 'btn-ventilo1' ? "VENTILATEUR 1 : STOP" : "VENTILATEUR 2 : STOP";
    }
}

function gererAffichageComposant(idElement, statutActif, classeRayonnement) {
    const indicateur = document.getElementById(idElement);
    if (indicateur) {
        if (statutActif) {
            indicateur.classList.remove('icon-off');
            indicateur.classList.add(classeRayonnement);
        } else {
            indicateur.classList.remove('led-glow-green', 'led-active-red');
            indicateur.classList.add('icon-off');
        }
    }
}

async function envoyerConfiguration(cle, valeur) {
    const payload = {};
    payload[cle] = valeur;
    try {
        const response = await fetch(`${API_URL}?action=save_config`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        const result = await response.json();
        if (result.status === 'success') actualiserTableauDeBord();
    } catch (error) {
        console.error("Erreur transfert commande :", error);
    }
}

function changerMode(modeChoisi) { envoyerConfiguration('mode', modeChoisi); }
function basculerRelais(ventiloId) {
    const etatActuel = (ventiloId === 1) ? ventilo1State : ventilo2State;
    envoyerConfiguration(`relais_${ventiloId}`, etatActuel === 'on' ? 'off' : 'on');
}

actualiserTableauDeBord();
setInterval(actualiserTableauDeBord, 2000);