// Global Chart references
let tempChart = null;
let humChart = null;

// Initialization
document.addEventListener("DOMContentLoaded", () => {
    initCharts();
    fetchData(); // First load
    setInterval(fetchData, 5000); // Poll server every 5s
});

// Initialize Chart.js configuration
function initCharts() {
    const tempCtx = document.getElementById('tempChart').getContext('2d');
    tempChart = new Chart(tempCtx, {
        type: 'line',
        data: { labels: [], datasets: [{ label: 'Température (°C)', data: [], borderColor: '#ff7675', backgroundColor: 'rgba(255, 118, 117, 0.1)', borderWidth: 2, fill: true, tension: 0.3 }] },
        options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: false } } }
    });

    const humCtx = document.getElementById('humChart').getContext('2d');
    humChart = new Chart(humCtx, {
        type: 'line',
        data: { labels: [], datasets: [{ label: 'Humidité (%)', data: [], borderColor: '#74b9ff', backgroundColor: 'rgba(116, 185, 255, 0.1)', borderWidth: 2, fill: true, tension: 0.3 }] },
        options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: false } } }
    });
}

// Fetch all metrics and status configs
async function fetchData() {
    try {
        // Fetch Current Metrics
        const currentRes = await fetch('api.php?action=get_current');
        const currentData = await currentRes.json();
        
        if (currentData.temperature) {
            document.getElementById('live-temp').innerText = currentData.temperature.toFixed(1);
            document.getElementById('live-hum').innerText = currentData.humidity.toFixed(1);
        }

        // Fetch System Configuration & Relay State
        const statusRes = await fetch('api.php?action=get_status');
        const statusData = await statusRes.json();
        updateUIControls(statusData);

        // Fetch Logs and Update Charts
        const historyRes = await fetch('api.php?action=get_history');
        const historyData = await historyRes.json();
        updateChartsAndTable(historyData);

    } catch (err) {
        console.error("Error communicating with API:", err);
    }
}

function updateUIControls(config) {
    const isAuto = config.mode === 'auto';
    
    // Toggle active mode state buttons CSS
    document.getElementById('btn-mode-auto').className = isAuto ? 'active' : '';
    document.getElementById('btn-mode-manual').className = !isAuto ? 'active' : '';

    // Conditionally show/hide sections
    document.getElementById('manual-controls-section').style.display = isAuto ? 'none' : 'block';
    document.getElementById('auto-controls-section').style.display = isAuto ? 'block' : 'none';

    // Update threshold slider
    document.getElementById('threshold-val').innerText = parseFloat(config.threshold).toFixed(1);
    document.getElementById('threshold-slider').value = config.threshold;

    // Update physical relay indicator badge
    const badge = document.getElementById('relay-indicator');
    badge.innerText = config.status.toUpperCase();
    badge.className = 'badge ' + config.status; // "on" or "off" css styling
}

function updateThresholdDisplay(val) {
    document.getElementById('threshold-val').innerText = parseFloat(val).toFixed(1);
}

function updateChartsAndTable(history) {
    const tableBody = document.getElementById('history-table-body');
    
    if (history.length === 0) {
        tableBody.innerHTML = `<tr><td colspan="4" class="text-center">Aucun enregistrement</td></tr>`;
        return;
    }

    // Populate Table body
    tableBody.innerHTML = history.map(item => `
        <tr>
            <td>${item.date}</td>
            <td>${item.time}</td>
            <td>${item.temperature.toFixed(1)}</td>
            <td>${item.humidity.toFixed(1)}</td>
        </tr>
    `).join('');

    // Prepare chart labels and points (X & Y axis maps)
    const labels = history.map(item => item.time);
    const tempPoints = history.map(item => item.temperature);
    const humPoints = history.map(item => item.humidity);

    // Swap data pointers in charts
    tempChart.data.labels = labels;
    tempChart.data.datasets[0].data = tempPoints;
    tempChart.update();

    humChart.data.labels = labels;
    humChart.data.datasets[0].data = humPoints;
    humChart.update();
}

// POST update helpers
async function postConfig(payload) {
    await fetch('api.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
    });
    fetchData(); // Re-sync states immediately
}

function setMode(mode) {
    postConfig({ mode: mode });
}

function toggleRelay(status) {
    postConfig({ status: status });
}

function sendThreshold(val) {
    postConfig({ threshold: parseFloat(val) });
}