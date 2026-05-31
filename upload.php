<?php

$uploadDir = "songs/";
$baseUrl = "https://www.baogdpssdata.x10.mx/dashboard/songs/";

if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$allowedExtensions = ["mp3", "ogg", "mpeg"];

if (isset($_FILES["file"])) {

    $file = $_FILES["file"];
    $extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));

    if (!in_array($extension, $allowedExtensions)) {
        die("Only MP3, OGG, and MPEG files are allowed.");
    }

    // Generate unique numeric ID
    do {
        $numericID = random_int(1000000000, 9999999999);
        $newName = $numericID . "." . $extension;
    } while (file_exists($uploadDir . $newName));

    $newName = $numericID . "." . $extension;
    $destination = $uploadDir . $newName;

    if (move_uploaded_file($file["tmp_name"], $destination)) {
        echo json_encode([
            "success" => true,
            "id" => $numericID,
            "filename" => $newName
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "error" => "Upload failed"
        ]);
    }
}
?>