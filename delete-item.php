<?php
session_start();

// Protection layer barrier check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $itemId = $_POST['item_id'] ?? '';

    if (!empty($itemId)) {
        $jsonFile = 'data/items.json';

        if (file_exists($jsonFile)) {
            $jsonData = file_get_contents($jsonFile);
            $items = json_decode($jsonData, true) ?? [];

            // Filter out the item and drop its linked image file
            $updatedItems = [];
            foreach ($items as $item) {
                if ($item['id'] === $itemId) {
                    // Delete the physical file asset if it exists
                    if (!empty($item['image']) && file_exists($item['image'])) {
                        unlink($item['image']);
                    }
                } else {
                    $updatedItems[] = $item;
                }
            }

            // Save the updated list back to the JSON file
            file_put_contents($jsonFile, json_encode($updatedItems, JSON_PRETTY_PRINT));
        }
    }
}

header('Location: index.php');
exit;
?>