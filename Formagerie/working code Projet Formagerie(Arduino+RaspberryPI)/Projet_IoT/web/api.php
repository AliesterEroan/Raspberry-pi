<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$baseDir = dirname(__DIR__);
$configFile = $baseDir . '/data/config.json';
$historyFile = $baseDir . '/data/history.txt';

$action = $_GET['action'] ?? '';

if ($action === 'get_data') {
    $config = file_exists($configFile) ? json_decode(file_get_contents($configFile), true) : [];
    if (empty($config)) {
        $config = ["mode" => "auto", "seuil_temp" => 30.0, "relais_1" => "off", "relais_2" => "off", "led_R" => "off", "led_G" => "on"];
    }
    
    $history = [];
    if (file_exists($historyFile)) {
        $lines = file($historyFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $cleanLines = array_filter($lines, function($line) {
            return (substr_count($line, '|') === 3);
        });
        $history = array_slice($cleanLines, -10);
    }
    
    echo json_encode(['config' => $config, 'history' => $history]);
    exit;
}

if ($action === 'save_config') {
    $data = json_decode(file_get_contents('php://input'), true);
    if ($data) {
        $currentConfig = file_exists($configFile) ? json_decode(file_get_contents($configFile), true) : [];
        if (empty($currentConfig)) {
            $currentConfig = ["mode" => "auto", "seuil_temp" => 30.0, "relais_1" => "off", "relais_2" => "off", "led_R" => "off", "led_G" => "on"];
        }
        
        $newConfig = array_merge($currentConfig, $data);
        file_put_contents($configFile, json_encode($newConfig, JSON_PRETTY_PRINT));

        // --- DIRECT MQTT BROKER NOTIFICATION ---
        // Open a raw socket to the broker port to publish the configuration modification
        $fp = @fsockopen("test.mosquitto.org", 1883, $errno, $errstr, 5);
        if ($fp) {
            $topic = "iot/formagerie/config";
            $payload = json_encode($data);
            
            // Generate a minimalist valid MQTT v3.1.1 CONNECT & PUBLISH packet frame manually
            $packet = chr(0x10) . chr(12) . chr(0) . chr(4) . "MQTT" . chr(4) . chr(2) . chr(0) . chr(60) . chr(0) . chr(0);
            
            $topicLen = strlen($topic);
            $msgLen = strlen($payload);
            $pubLen = 2 + $topicLen + $msgLen;
            
            $pubPacket = chr(0x30);
            if ($pubLen < 128) {
                $pubPacket .= chr($pubLen);
            } else {
                $pubPacket .= chr(($pubLen & 0x7F) | 0x80) . chr($pubLen >> 7);
            }
            $pubPacket .= chr($topicLen >> 8) . chr($topicLen & 0xFF) . $topic . $payload;
            
            fwrite($fp, $packet);
            fwrite($fp, $pubPacket);
            fclose($fp);
        }
        // ---------------------------------------

        echo json_encode(['status' => 'success', 'config' => $newConfig]);
    } else {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Flux JSON invalide']);
    }
    exit;
}
?>