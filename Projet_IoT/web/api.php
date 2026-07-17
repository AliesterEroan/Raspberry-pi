<?php
header('Content-Type: application/json');

$baseDir = dirname(__DIR__);
$configPath = $baseDir . '/data/config.json';
$historyPath = $baseDir . '/data/history.txt';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $config = file_exists($configPath) ? json_decode(file_get_contents($configPath), true) : [];
    $history = file_exists($historyPath) ? array_reverse(array_filter(explode("\n", file_get_contents($historyPath)))) : [];
    
    echo json_encode([
        "config" => $config,
        "history" => array_slice($history, 0, 10)
    ]);
} 
elseif ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    if ($input) {
        $currentConfig = file_exists($configPath) ? json_decode(file_get_contents($configPath), true) : [];
        $newConfig = array_merge($currentConfig, $input);
        
        file_put_contents($configPath, json_encode($newConfig, JSON_PRETTY_PRINT));
        echo json_encode(["status" => "success", "config" => $newConfig]);
    } else {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Données invalides"]);
    }
}
?>
