<?php
header('Content-Type: application/json; charset=utf-8');

// Configuration des GPIO pour le Raspberry Pi 5
$relayMap = [
    1 => 14, // Moteur 1 -> GPIO 14
    2 => 15, // Moteur 2 -> GPIO 15
    3 => 18  // Moteur 3 -> GPIO 18
];

$stateFile = __DIR__ . '/relay_state.json';

// Mode LECTURE (Appelé par l'index et le MES)
if (isset($_GET['action']) && $_GET['action'] === 'status') {
    if (!file_exists($stateFile) || filesize($stateFile) === 0) {
        $default = json_encode(["1" => "off", "2" => "off", "3" => "off"]);
        file_put_contents($stateFile, $default);
        echo $default;
    } else {
        echo file_get_contents($stateFile);
    }
    exit;
}

// Mode COMMANDE (Clic sur un bouton)
$relay = isset($_GET['relay']) ? (int)$_GET['relay'] : null;
$state = isset($_GET['state']) ? strtolower($_GET['state']) : null;

if (!$relay || !in_array($relay, [1, 2, 3]) || !in_array($state, ['on', 'off'])) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Usage requis: ?relay=1|2|3&state=on|off']);
    exit;
}

$pin = $relayMap[$relay];

// Commande matérielle RPi 5
if ($state === 'on') {
    $cmd = "sudo pinctrl set {$pin} op dl";
} else {
    $cmd = "sudo pinctrl set {$pin} op dh";
}
shell_exec($cmd);

// --- SAUVEGARDE STRICTE ET SÉCURISÉE ---
$data = ["1" => "off", "2" => "off", "3" => "off"]; // Valeurs de secours

if (file_exists($stateFile) && filesize($stateFile) > 0) {
    $content = file_get_contents($stateFile);
    $decoded = json_decode($content, true);
    if (is_array($decoded)) {
        $data = $decoded; // On récupère l'état existant des autres moteurs
    }
}

// On force l'écriture du moteur cliqué (en convertissant l'ID en chaîne de caractères)
$data[(string)$relay] = $state;

// Écriture physique sur le disque
if (file_put_contents($stateFile, json_encode($data)) === false) {
    // Si l'écriture échoue à cause des permissions Linux, on le signale clairement dans la console
    echo json_encode([
        'ok' => false,
        'error' => "Erreur critique : Droits d'écriture refusés sur relay_state.json"
    ]);
    exit;
}

// Succès
echo json_encode([
    'ok'    => true,
    'relay' => $relay,
    'state' => $state
]);
