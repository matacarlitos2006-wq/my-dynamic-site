<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['item_title'] ?? '');
    $desc = trim($_POST['item_desc'] ?? '');
    $imagePath = '';

    if (!empty($title) && !empty($desc)) {
        // Handle optional image file upload
        if (isset($_FILES['item_image']) && $_FILES['item_image']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['item_image']['tmp_name'];
            $fileName = $_FILES['item_image']['name'];
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

            // Set allowed extensions
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

            if (in_array($fileExtension, $allowedExtensions)) {
                // Generate a unique file name to avoid overlaps
                $newFileName = uniqid('img_', true) . '.' . $fileExtension;
                $uploadFileDir = './uploads/';
                $dest_path = $uploadFileDir . $newFileName;

                if (move_uploaded_file($fileTmpPath, $dest_path)) {
                    $imagePath = 'uploads/' . $newFileName;
                }
            }
        }

        $jsonFile = 'data/items.json';
        $items = [];
        
        if (file_exists($jsonFile)) {
            $jsonData = file_get_contents($jsonFile);
            $items = json_decode($jsonData, true) ?? [];
        }

        // Setup unique profile configuration array mapping details
        $newItem = [
            'id' => uniqid(), // Critical for knowing which item to delete later
            'title' => $title,
            'desc' => $desc,
            'image' => $imagePath,
            'date' => date('Y-m-d H:i')
        ];

        $items[] = $newItem;
        file_put_contents($jsonFile, json_encode($items, JSON_PRETTY_PRINT));
    }
}

header('Location: index.php');
exit;
?>