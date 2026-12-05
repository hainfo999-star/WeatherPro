
<?php

header('Content-Type: application/json');

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

// Send JSON response and stop execution
function sendResponse($status, $data) {
    http_response_code($status);
    echo json_encode($data);
    exit;
}

// Make a secure API request using cURL
function makeApiRequest($url) {

    $curl = curl_init();

    curl_setopt_array($curl, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2
    ]);

    $response = curl_exec($curl);

    // Check cURL errors
    if ($response === false) {

        $error = curl_error($curl);

        error_log("OpenWeather API cURL error: " . $error);

        curl_close($curl);

        return [
            'error' => 'Weather service connection failed.'
        ];
    }

    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

    curl_close($curl);

    // Decode JSON response
    $data = json_decode($response, true);

    // Check invalid JSON
    if (!is_array($data)) {

        error_log("OpenWeather API returned invalid JSON.");

        return [
            'error' => 'Invalid response from weather service.'
        ];
    }

    // Check HTTP response
    if ($httpCode !== 200) {

        error_log(
            "OpenWeather API HTTP error: " . $httpCode .
            " - " . ($data['message'] ?? 'Unknown error')
        );

        return [
            'error' => $data['message'] ?? 'Weather service error.'
        ];
    }

    return $data;
}


// Accept only POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(405, [
        'error' => 'Method not allowed.'
    ]);
}


// Step 1: Determine whether the request uses GPS coordinates or a city name

$hasLatitude = isset($_POST['latitude']);
$hasLongitude = isset($_POST['longitude']);

if ($hasLatitude || $hasLongitude) {

    // Both coordinates must be provided
    if (
        !$hasLatitude ||
        !$hasLongitude ||
        !is_numeric($_POST['latitude']) ||
        !is_numeric($_POST['longitude'])
    ) {
        sendResponse(400, [
            'error' => 'Valid latitude and longitude are required.'
        ]);
    }

   $latitudeInput = $_POST['latitude'];
$longitudeInput = $_POST['longitude'];

// Validate coordinate formats
if (
    !is_scalar($latitudeInput) ||
    !is_scalar($longitudeInput) ||
    !is_numeric($latitudeInput) ||
    !is_numeric($longitudeInput)
) {
    sendResponse(400, [
        'error' => 'Invalid location coordinates.'
    ]);
}

$latitude = (float) $latitudeInput;
$longitude = (float) $longitudeInput;

// Validate coordinate ranges
if (
    $latitude < -90 || $latitude > 90 ||
    $longitude < -180 || $longitude > 180
) {
    sendResponse(400, [
        'error' => 'Coordinates are outside the valid range.'
    ]);
}

    // Validate coordinate ranges
    if (
        $latitude < -90 || $latitude > 90 ||
        $longitude < -180 || $longitude > 180
    ) {
        sendResponse(400, [
            'error' => 'Invalid location coordinates.'
        ]);
    }

} else {

    // Get and validate city input

if (!isset($_POST['city']) || !is_string($_POST['city'])) {
    sendResponse(400, [
        'error' => 'Invalid city name.'
    ]);
}

$city = trim($_POST['city']);

// Check empty input
if ($city === '') {
    sendResponse(400, [
        'error' => 'Please enter a city name.'
    ]);
}

// Check city length
if (mb_strlen($city, 'UTF-8') > 100) {
    sendResponse(400, [
        'error' => 'City name is too long.'
    ]);
}

// Reject control characters
if (preg_match('/[\x00-\x1F\x7F]/u', $city)) {
    sendResponse(400, [
        'error' => 'City name contains invalid characters.'
    ]);
}

    // Get city coordinates using Geocoding API
    $geoUrl = 'https://api.openweathermap.org/geo/1.0/direct?' .
        http_build_query([
            'q' => $city,
            'limit' => 1,
            'appid' => WEATHER_API_KEY
        ]);

    $location = makeApiRequest($geoUrl);

    if (isset($location['error'])) {
        sendResponse(502, [
            'error' => 'Unable to find the location: ' . $location['error']
        ]);
    }

    if (empty($location)) {
        sendResponse(404, [
            'error' => 'City not found. Please try another city.'
        ]);
    }

    $latitude = (float) $location[0]['lat'];
    $longitude = (float) $location[0]['lon'];
}

// Step 2: Get current weather

$weatherUrl = 'https://api.openweathermap.org/data/2.5/weather?' .
    http_build_query([
        'lat' => $latitude,
        'lon' => $longitude,
        'units' => 'metric',
        'appid' => WEATHER_API_KEY
    ]);

$weather = makeApiRequest($weatherUrl);

if (isset($weather['error'])) {

    error_log("Weather API error: " . $weather['error']);

    sendResponse(502, [
        'success' => false,
        'error' => 'Unable to retrieve current weather. Please try again later.'
    ]);
}


// Step 3: Get 5-day forecast data

$forecastUrl = 'https://api.openweathermap.org/data/2.5/forecast?' .
    http_build_query([
        'lat' => $latitude,
        'lon' => $longitude,
        'units' => 'metric',
        'appid' => WEATHER_API_KEY
    ]);

$forecast = makeApiRequest($forecastUrl);

if (isset($forecast['error'])) {

    error_log("Forecast API error: " . $forecast['error']);

    sendResponse(502, [
        'success' => false,
        'error' => 'Unable to retrieve the weather forecast. Please try again later.'
    ]);
}


// Step 4: Prepare upcoming 3-hour forecast

$hourlyForecast = [];

foreach (array_slice($forecast['list'], 0, 5) as $item) {

    $localTimestamp = $item['dt'] + $forecast['city']['timezone'];

    $hourlyForecast[] = [
        'time' => gmdate('g:i A', $localTimestamp),
        'temperature' => round($item['main']['temp']),
        'description' => $item['weather'][0]['description'],
        'icon' => $item['weather'][0]['icon']
    ];
}


// Step 5: Group forecast data by local date

$dailyGroups = [];

foreach ($forecast['list'] as $item) {

    $localTimestamp = $item['dt'] + $forecast['city']['timezone'];

    $date = gmdate('Y-m-d', $localTimestamp);

    if (!isset($dailyGroups[$date])) {

        $dailyGroups[$date] = [
            'timestamp' => $localTimestamp,
            'min' => $item['main']['temp_min'],
            'max' => $item['main']['temp_max'],
            'icon' => $item['weather'][0]['icon'],
            'description' => $item['weather'][0]['description']
        ];

    } else {

        $dailyGroups[$date]['min'] = min(
            $dailyGroups[$date]['min'],
            $item['main']['temp_min']
        );

        $dailyGroups[$date]['max'] = max(
            $dailyGroups[$date]['max'],
            $item['main']['temp_max']
        );
    }
}


// Step 6: Prepare five-day forecast

$dailyForecast = [];

foreach (array_slice($dailyGroups, 0, 5, true) as $date => $day) {

    $dailyForecast[] = [
        'day' => gmdate('l', $day['timestamp']),
        'date' => $date,
        'min' => round($day['min']),
        'max' => round($day['max']),
        'icon' => $day['icon'],
        'description' => $day['description']
    ];
}


// Save searched city in MySQL

$searchedCity = $weather['name'];
$searchedCountry = $weather['sys']['country'];

$stmt = $conn->prepare(
    "INSERT INTO search_history (city, country)
     VALUES (?, ?)"
);

$stmt->bind_param(
    "ss",
    $searchedCity,
    $searchedCountry
);

if (!$stmt->execute()) {
    error_log("Search history error: " . $stmt->error);
}

$stmt->close();


// Retrieve the five most recent unique cities

$recentQuery = $conn->query(
    "SELECT city, country, MAX(searched_at) AS searched_at
     FROM search_history
     GROUP BY city, country
     ORDER BY searched_at DESC
     LIMIT 5"
);

$recentSearches = [];

while ($row = $recentQuery->fetch_assoc()) {

    $recentSearches[] = [
        'city' => $row['city'],
        'country' => $row['country']
    ];

}

// Step 3: Prepare clean data for JavaScript

$weatherData = [
    'city' => $weather['name'],
    'country' => $weather['sys']['country'],
    'temperature' => round($weather['main']['temp']),
    'feels_like' => round($weather['main']['feels_like']),
    'description' => ucfirst($weather['weather'][0]['description']),
    'icon' => $weather['weather'][0]['icon'],
    'humidity' => $weather['main']['humidity'],
    'wind_speed' => round($weather['wind']['speed'] * 3.6, 1),
    'pressure' => $weather['main']['pressure'],
    'visibility' => round($weather['visibility'] / 1000, 1),
    // Forecast data
    'hourly_forecast' => $hourlyForecast,
    'daily_forecast' => $dailyForecast,

    'recent_searches' => $recentSearches
];

sendResponse(200, $weatherData);

?>
