<?php
header('Content-Type: application/json; charset=utf-8');

$stateFile = __DIR__ . '/relay_state.json';
$chartFile = __DIR__ . '/chart.json';

// 1. Lecture de l'état réel des moteurs/relais
$states = ["1" => "off", "2" => "off", "3" => "off"];
if (file_exists($stateFile) && filesize($stateFile) > 0) {
    $decoded = json_decode(file_get_contents($stateFile), true);
    if (is_array($decoded)) { $states = $decoded; }
}

// Données nominales industrielles pour le calcul de la puissance active
$vNominal = 230; 
$motorSpecs = [
    "1" => ["iNominal" => 4.5, "cosPi" => 0.82], // Convoyeur (~850W)
    "2" => ["iNominal" => 6.0, "cosPi" => 0.85], // Ventilation (~1170W)
    "3" => ["iNominal" => 3.2, "cosPi" => 0.78]  // Pompe (~570W)
];

$telemetry = [
    "global" => ["tension" => 0, "intensity" => 0, "puissance" => 0, "cosPi" => 0],
    "motors" => []
];

$totalPuissanceActive = 0;
$totalPuissanceReactive = 0;
$activeMotorsCount = 0;

// 2. Génération des valeurs électriques simulées selon l'état des moteurs
foreach ($states as $id => $status) {
    if ($status === 'on') {
        $activeMotorsCount++;
        $spec = $motorSpecs[$id];
        
        // Micro-variations de courant (bruit réseau)
        $bruit = 1 + (rand(-20, 20) / 1000);
        $vActual = $vNominal * (1 + (rand(-10, 10) / 1000));
        
        $intensity = $spec['iNominal'] * $bruit;
        $cosPi = $spec['cosPi'] * (1 + (rand(-5, 5) / 1000));
        if ($cosPi > 1) $cosPi = 1.0;
        
        $pActive = $vActual * $intensity * $cosPi; // P = V * I * cos(phi)
        $pReactive = $vActual * $intensity * sin(acos($cosPi)); // Q = V * I * sin(phi)
        
        $totalPuissanceActive += $pActive;
        $totalPuissanceReactive += $pReactive;
        
        $telemetry["motors"][$id] = [
            "status" => "on",
            "tension" => round($vActual, 1),
            "intensity" => round($intensity, 2),
            "puissance" => round($pActive, 1),
            "cosPi" => round($cosPi, 2)
        ];
    } else {
        $telemetry["motors"][$id] = [
            "status" => "off", "tension" => 0, "intensity" => 0, "puissance" => 0, "cosPi" => 0
        ];
    }
}

// 3. Calcul de la charge Globale de l'usine
if ($activeMotorsCount > 0) {
    $telemetry["global"]["tension"] = round($vNominal + (rand(-5, 5) / 10), 1);
    $telemetry["global"]["puissance"] = round($totalPuissanceActive, 1);
    
    $apparentPower = sqrt(pow($totalPuissanceActive, 2) + pow($totalPuissanceReactive, 2));
    $telemetry["global"]["cosPi"] = $apparentPower > 0 ? round($totalPuissanceActive / $apparentPower, 2) : 0;
    $telemetry["global"]["intensity"] = round($apparentPower / $telemetry["global"]["tension"], 2);
} else {
    $telemetry["global"]["tension"] = round($vNominal + (rand(-5, 5) / 10), 1);
    $telemetry["global"]["puissance"] = 0;
    $telemetry["global"]["intensity"] = 0;
    $telemetry["global"]["cosPi"] = 0;
}

// 4. PERSISTANCE : Sauvegarde automatique de l'historique dans chart.json
$history = [];
if (file_exists($chartFile) && filesize($chartFile) > 0) {
    $historyDecoded = json_decode(file_get_contents($chartFile), true);
    if (is_array($historyDecoded)) { $history = $historyDecoded; }
}

// Insertion du nouveau point généré
$history[] = [
    "time" => date('H:i:s'),
    "global" => $telemetry["global"]["puissance"],
    "1" => $telemetry["motors"]["1"]["puissance"],
    "2" => $telemetry["motors"]["2"]["puissance"],
    "3" => $telemetry["motors"]["3"]["puissance"]
];

// On garde une fenêtre glissante de 25 points maximum pour le graphique
if (count($history) > 25) { array_shift($history); }

// Écriture sur le disque (silencieux si OK, capture si erreur de droits)
if (@file_put_contents($chartFile, json_encode($history)) === false) {
    $telemetry["system_error"] = "Droits d'ecriture refuses sur chart.json. Executez chmod/chown.";
}

// Envoi de l'historique complet au JavaScript
$telemetry["history"] = $history;

echo json_encode($telemetry);
