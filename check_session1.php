<?php
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header('Content-Type: application/json');

$response = [
    'active' => isset($_SESSION['ID_USUARIO']) && (time() - $_SESSION['LAST_ACTIVITY'] <= 1200)
];

echo json_encode($response);
?>