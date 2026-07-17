let chart;
let timeLabels = [];
let tempHistoryData = [];
let humHistoryData = [];

function initChart() {
    const ctx = document.getElementById('iotChart').getContext('2d');
    chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: timeLabels,
            datasets: [
                {
                    label: 'Temp (°C)',
                    data: tempHistoryData,
                    borderColor: '#66fcf1',
                    backgroundColor: 'rgba(102, 252, 241, 0.05)',
                    tension: 0.2,
                    yAxisID: 'y-temp'
                },
                {
                    label: 'Humidité (%)',
                    data: humHistoryData,
                    borderColor: '#ff007f',
                    backgroundColor: 'rgba(255, 0, 127, 0.05)',
                    tension: 0.2,
                    yAxisID: 'y-hum'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                'y-temp': { type: 'linear', position: 'left', grid: { color: '#2f3e46' }, ticks: { color: '#c5c6c7' } },
                'y-hum': { type: 'linear', position: 'right', grid: { drawOnChartArea: false }, ticks: { color: '#c5c6c7' } },
                x: { grid: { color: '#2f3e46' }, ticks: { color: '#c5c6c7' } }
            },
            plugins: { legend: { labels: { color: '#c5c6c7', font: { family: 'monospace' } } } }
        }
    ]);
}

async function cyclePolling() {
    try {
        const response = await fetch('api.php');
        const data = await response.json();
        
        if (data.config) parseSystemConfig(data.config);
        if (data.history) parseSystemLogs(data.history);
        
    } catch (e) {
        console.error("Échec appel API REST local:", e);
        document.getElementById('system-heartbeat').textContent = "SYS_OFFLINE_ERR";
        document.getElementById('system-heartbeat').style.borderColor = "red";
    }
}

function parseSystemConfig(config) {
    document.getElementById('sys-mode').value = config.mode || 'auto';
    document.getElementById('temp-threshold').value = config.seuil_temp || 30;
    
    const isAuto = config.mode === 'auto';
    document.getElementById('btn-relais1').disabled = isAuto;
    document.getElementById('btn-relais2').disabled = isAuto;
    
    setLightIndicator('status-led-r', config.led_R === 1, 'on-red');
    setLightIndicator('status-led-g', config.led_G === 1, 'on-green');
    setLightIndicator('status-r1', config.relais_1 === 1, 'on-green');
    setLightIndicator('status-r2', config.relais_2 === 1, 'on-green');
    
    document.getElementById('system-heartbeat').textContent = isAuto ? "SYS_RUNNING (AUTO)" : "SYS_RUNNING (MANUAL)";
    document.getElementById('system-heartbeat').style.borderColor = "#00ff66";
}

function setLightIndicator(id, isActive, stylingClass) {
    const element = document.getElementById(id);
    element.className = isActive ? `indicator ${stylingClass}` : 'indicator';
}

function parseSystemLogs(history) {
    const listElement = document.getElementById('history-log');
    listElement.innerHTML = '';
    
    if (history.length === 0) {
        listElement.innerHTML = '<li>Aucun log disponible</li>';
        return;
    }

    timeLabels = [];
    tempHistoryData = [];
    humHistoryData = [];

    const orderedHistory = [...history].reverse();

    orderedHistory.forEach(entry => {
        if (!entry.trim()) return;
        
        const node = document.createElement('li');
        node.textContent = entry;
        listElement.appendChild(node);

        try {
            const fragments = entry.split('|');
            const extractedTime = fragments[0].trim().split(' ')[1];
            const extractedTemp = parseFloat(fragments[1].replace('Temp:', '').replace('°C', '').trim());
            const extractedHum = parseFloat(fragments[2].replace('Hum:', '').replace('%', '').trim());

            timeLabels.push(extractedTime);
            tempHistoryData.push(extractedTemp);
            humHistoryData.push(extractedHum);
        } catch (err) {}
    });

    if (tempHistoryData.length > 0) {
        document.getElementById('temp-val').textContent = tempHistoryData[tempHistoryData.length - 1].toFixed(1) + " °C";
        document.getElementById('hum-val').textContent = humHistoryData[humHistoryData.length - 1].toFixed(1) + " %";
    }

    chart.data.labels = timeLabels;
    chart.data.datasets[0].data = tempHistoryData;
    chart.data.datasets[1].data = humHistoryData;
    chart.update();
}

async function updateConfig() {
    const m = document.getElementById('sys-mode').value;
    const t = parseFloat(document.getElementById('temp-threshold').value);
    
    await fetch('api.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ mode: m, seuil_temp: t })
    });
}

async function toggleRelay(index) {
    const check = await fetch('api.php');
    const state = await check.json();
    const config = state.config;

    const targetKey = `relais_${index}`;
    const invertedBit = config[targetKey] === 1 ? 0 : 1;

    let payload = {};
    payload[targetKey] = invertedBit;

    await fetch('api.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
    });
    cyclePolling();
}

window.onload = () => {
    initChart();
    cyclePolling();
    setInterval(cyclePolling, 2000);
};