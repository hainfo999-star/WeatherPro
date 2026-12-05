
<?php


header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';

function response($status, $data) {
    http_response_code($status);
    echo json_encode($data);
    exit;
}

// Retrieve favorites
if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    $result = $conn->query(
        "SELECT id, city, country
         FROM favorite_cities
         ORDER BY created_at DESC"
    );

    if (!$result) {
        error_log("Favorites query failed: " . $conn->error);

        response(500, [
            'success' => false,
            'error' => 'Unable to retrieve favorites.'
        ]);
    }

    $favorites = [];

    while ($row = $result->fetch_assoc()) {
        $favorites[] = $row;
    }

    $result->free();

    response(200, [
        'success' => true,
        'favorites' => $favorites
    ]);
}


// Only POST is allowed for adding and removing
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    response(405, ['error' => 'Method not allowed.']);
}

$action = $_POST['action'] ?? null;
$cityInput = $_POST['city'] ?? null;
$countryInput = $_POST['country'] ?? null;

// Validate input types
if (
    !is_string($action) ||
    !is_string($cityInput) ||
    !is_string($countryInput)
) {
    response(400, ['error' => 'Invalid input data.']);
}

$city = trim($cityInput);
$country = strtoupper(trim($countryInput));

if (!in_array($action, ['add', 'remove'], true)) {
    response(400, ['error' => 'Invalid action.']);
}

if ($city === '' || $country === '') {
    response(400, ['error' => 'City and country are required.']);
}

if (
    mb_strlen($city, 'UTF-8') > 100 ||
    mb_strlen($country, 'UTF-8') > 10
) {
    response(400, ['error' => 'Invalid city or country.']);
}

if (
    preg_match('/[\x00-\x1F\x7F]/u', $city) ||
    preg_match('/[\x00-\x1F\x7F]/u', $country)
) {
    response(400, ['error' => 'Invalid characters in input.']);
}


// Add favorite
if ($action === 'add') {

    $stmt = $conn->prepare(
    "INSERT INTO favorite_cities (city, country)
     VALUES (?, ?)
     ON DUPLICATE KEY UPDATE id = id"
);

if (!$stmt) {
    error_log("Favorite insert preparation failed: " . $conn->error);
    response(500, ['error' => 'Unable to save favorite.']);
}

    $stmt->bind_param("ss", $city, $country);

    if (!$stmt->execute()) {
        $stmt->close();
        response(500, ['error' => 'Unable to save favorite.']);
    }

    $stmt->close();

    response(200, [
        'success' => true,
        'message' => 'City saved to favorites.'
    ]);
}


// Remove favorite
if ($action === 'remove') {

    $stmt = $conn->prepare(
        "DELETE FROM favorite_cities
         WHERE city = ? AND country = ?"
    );

    $stmt->bind_param("ss", $city, $country);

    if (!$stmt->execute()) {
        $stmt->close();
        response(500, ['error' => 'Unable to remove favorite.']);
    }

    $stmt->close();

    response(200, [
        'success' => true,
        'message' => 'City removed from favorites.'
    ]);
}

?>
