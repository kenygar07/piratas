<?php
require_once 'api.php';

header('Content-Type: application/json');

$api = new StrawHatPiratesAPI();

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $character = $api->getCharacterById($id);

    if ($character) {
        echo json_encode($character);
    } else {
        echo json_encode(['error' => 'Character not found']);
    }
} else {
    echo json_encode(['error' => 'Missing character ID']);
}