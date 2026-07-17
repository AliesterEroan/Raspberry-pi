<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: GET, POST");

$history_file = __DIR__ . "/../data/history.txt";
$status_file = __DIR__ . "/../data/status.json";

// Default status if JSON is missing
$default_status = [
    "mode" => "auto",
    "status" => "off",
    "threshold" => 30.0
];

// Helper to get configuration
function get_status($file, $default) {
    if (!file_exists($file)) {
        file_put_contents($file, json_encode($default, JSON_PRETTY_PRINT));
        return $default;
    }
    $content = file_get_contents($file);
    $data = json_decode($content, true);
    return $data ? $data : $default;
}

// Handle REST requests
$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if ($action === 'get_current') {
        // Read last line of history.txt for current values
        if (file_exists($history_file) && filesize($history_file) > 0) {
            $lines = file($history_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            $last_line = end($lines);
            $parts = explode(",", $last_line);
            if (count($parts) === 4) {
                echo json_encode([
                    "date" => $parts[0],
                    "time" => $parts[1],
                    "temperature" => floatval($parts[2]),
                    "humidity" => floatval($parts[3])
                ]);
                exit;
            }
        }
        echo json_encode(["temperature" => 0.0, "humidity" => 0.0]);
        
    } elseif ($action === 'get_history') {
        // Read all 10 lines of history
        $history = [];
        if (file_exists($history_file)) {
            $lines = file($history_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                $parts = explode(",", $line);
                if (count($parts) === 4) {
                    $history[] = [
                        "date" => $parts[0],
                        "time" => $parts[1],
                        "temperature" => floatval($parts[2]),
                        "humidity" => floatval($parts[3])
                    ];
                }
            }
        }
        echo json_encode($history);
        
    } elseif ($action === 'get_status') {
        // Read configurations/status of relay
        echo json_encode(get_status($status_file, $default_status));
    } else {
        echo json_encode(["error" => "Action non spécifiée ou invalide"]);
    }
} 

elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Read raw incoming POST JSON data
    $raw_input = file_get_contents("php://input");
    $input_data = json_decode($raw_input, true);
    
    if (!$input_data) {
        echo json_encode(["error" => "Payload JSON invalide"]);
        exit;
    }

    $current_settings = get_status($status_file, $default_status);

    // Endpoint to update thresholds and control mode/relais values
    if (isset($input_data['mode'])) {
        $current_settings['mode'] = $input_data['mode']; // "auto" or "manuel"
    }
    if (isset($input_data['status'])) {
        $current_settings['status'] = $input_data['status']; // "on" or "off"
    }
    if (isset($input_data['threshold'])) {
        $current_settings['threshold'] = floatval($input_data['threshold']);
    }

    // Save changes back to status.json so python can react
    file_put_contents($status_file, json_encode($current_settings, JSON_PRETTY_PRINT));
    echo json_encode(["success" => true, "updated_status" => $current_settings]);
}
?>
