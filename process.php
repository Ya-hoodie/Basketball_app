<?php
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate inputs
    $name = htmlspecialchars(strip_tags($_POST['player-name'] ?? 'Unknown'));
    $type = htmlspecialchars(strip_tags($_POST['shot-type'] ?? 'Unknown'));
    $made = filter_var($_POST['shots-made'], FILTER_VALIDATE_INT);
    $attempted = filter_var($_POST['shots-attempted'], FILTER_VALIDATE_INT);

    if ($made === false || $attempted === false || $attempted == 0 || $made > $attempted) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid data submitted.']);
        exit;
    }

    $percentage = round(($made / $attempted) * 100);
    $date = date('Y-m-d H:i');

    $new_entry = [
        'id' => uniqid(),
        'name' => $name,
        'type' => $type,
        'made' => $made,
        'attempted' => $attempted,
        'percentage' => $percentage,
        'date' => $date
    ];

    $file = 'stats.json';
    $current_data = [];

    // Read existing data
    if (file_exists($file)) {
        $json_data = file_get_contents($file);
        $decoded = json_decode($json_data, true);
        if (is_array($decoded)) {
            $current_data = $decoded;
        }
    }

    // Append new entry
    $current_data[] = $new_entry;

    // Save back to file
    if (file_put_contents($file, json_encode($current_data, JSON_PRETTY_PRINT))) {
        echo json_encode(['status' => 'success', 'data' => $current_data]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to save data.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
}
?>
