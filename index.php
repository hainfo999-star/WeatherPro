
<?php
$title = "WeatherPro - Smart Weather Forecast";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo $title; ?></title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <!-- Navigation -->
   <header class="site-header">
    <h1>WeatherPro</h1>

    <button id="themeToggle" class="theme-toggle" type="button">
        🌙 Dark Mode
    </button>
</header>


    <!-- Main Dashboard -->
    <main class="container">

        <!-- Search Section -->
        <section class="search-section">

            <h1>Weather Forecast</h1>

            <p>Discover the weather conditions around the world.</p>
            <button
    id="currentLocationBtn"
    class="location-btn"
    type="button"
>
    📍 Use My Current Location
</button>

            <div class="search-box">
                
                <input
                    type="text"
                    placeholder="Search city..."
                    id="citySearch"
                >

                <button id="searchBtn">Search</button>
                
            </div>
            <p id="searchMessage" class="search-message" aria-live="polite"></p>

        </section>


<!-- Recent Searches -->

<section class="recent-section">

    <h2>Recent Searches</h2>

    <div id="recentSearches" class="recent-searches">

        <p>No recent searches yet.</p>

    </div>

</section>

<!-- Favorite Cities -->

<section class="favorites-section">

    <h2>My Favorite Cities</h2>

    <div id="favoriteCities" class="favorite-cities">

        <p>No favorite cities yet.</p>

    </div>

</section>



        
        <!-- Current Weather -->
        <section class="current-weather">

            <div class="weather-info">

                <h2 id="cityName">Quetta, Pakistan</h2>

                <button id="favoriteBtn" class="favorite-btn" type="button">
    ☆ Add to Favorites
</button>

                <p class="date">Current Weather</p>

                <h1 class="temperature" id="temperature">24°C</h1>

                <h3 id="description">Sunny</h3>

                <p id="feelsLike">Feels like 26°C</p>

            </div>

            <div class="weather-icon">
                <img
                    id="weatherIcon"
                    src="https://openweathermap.org/img/wn/01d@2x.png"
                    alt="Weather condition"
                >
            </div>

        </section>



        
<!-- Weather Details -->
<section class="weather-details">

    <div class="weather-card">
        <span>💧</span>
        <h3>Humidity</h3>
        <p id="humidity">45%</p>
    </div>

    <div class="weather-card">
        <span>💨</span>
        <h3>Wind Speed</h3>
        <p id="windSpeed">12 km/h</p>
    </div>

    <div class="weather-card">
        <span>🌡️</span>
        <h3>Pressure</h3>
        <p id="pressure">1013 hPa</p>
    </div>

    <div class="weather-card">
        <span>👁️</span>
        <h3>Visibility</h3>
        <p id="visibility">10 km</p>
    </div>

</section>


        
<!-- 3-Hour Forecast -->

<section class="forecast-section">

    <h2>Upcoming Forecast (3-Hour Intervals)</h2>

    <div class="forecast-grid" id="forecastGrid">

        <!-- JavaScript will insert forecast cards here -->

    </div>

</section>



        
<!-- Five-Day Forecast -->

<section class="forecast-section">

    <h2>5-Day Forecast</h2>

    <div class="weekly-forecast" id="weeklyForecast">

        <!-- JavaScript will insert daily forecast cards here -->

    </div>

</section>

    </main>


    <!-- Footer -->
    <footer>
        <p>© 2026 WeatherPro. All Rights Reserved.</p>
    </footer>

    <script src="assets/js/script.js"></script>

</body>
</html>
