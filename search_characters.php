<?php
require_once 'api.php';

header('Content-Type: application/json');

$api = new StrawHatPiratesAPI();
$allCrew = $api->getStrawHatCrew();

if (isset($_GET['q'])) {
    $query = trim($_GET['q']);
    if (!empty($query)) {
        $queryLower = strtolower($query);

        // Filter the crew based on the search query
        $matches = array_filter($allCrew, function($character) use ($queryLower) {
            return (
                stripos($character['name'], $queryLower) !== false ||
                stripos($character['role'], $queryLower) !== false ||
                stripos($character['position'], $queryLower) !== false ||
                array_reduce($character['nicknames'], function($carry, $nickname) use ($queryLower) {
                    return $carry || stripos($nickname, $queryLower) !== false;
                }, false)
            );
        });

        echo json_encode(array_values($matches));
    } else {
        echo json_encode(['error' => 'Empty search query']);
    }
} else {
    echo json_encode(['error' => 'Missing search query']);
}