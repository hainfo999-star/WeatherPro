
let currentCity = null;
let currentCountry = null;
// Get HTML elements
const citySearch = document.getElementById("citySearch");
const searchBtn = document.getElementById("searchBtn");
const searchMessage = document.getElementById("searchMessage");


// Search weather function
async function searchWeather() {

    const city = citySearch.value.trim();

    // Validate input
    if (city === "") {
        searchMessage.textContent = "Please enter a city name.";
        return;
    }

    // Show loading message
    searchMessage.textContent = "Loading weather information...";

    searchBtn.disabled = true;
    searchBtn.textContent = "Loading...";



    try {


        // Send city name to PHP
        const formData = new FormData();

        formData.append("city", city);

        const response = await fetch("api/weather.php", {
            method: "POST",
            body: formData
        });

        const data = await response.json();

        // Handle errors
        if (!response.ok) {
            throw new Error(data.error || "Something went wrong.");
        }

        // Update the dashboard using reusable function
        displayWeather(data);

        searchMessage.textContent =
            "Weather information updated successfully!";

    } catch (error) {

        searchMessage.textContent = error.message;

        console.error("Weather Error:", error);

    } finally {

        searchBtn.disabled = false;
        searchBtn.textContent = "Search";

    }


}
// =================================
// DISPLAY WEATHER ON THE DASHBOARD
// =================================

function displayWeather(data) {

    // Update current weather
    document.getElementById("cityName").textContent =
        `${data.city}, ${data.country}`;

    document.getElementById("temperature").textContent =
        `${data.temperature}°C`;

    document.getElementById("description").textContent =
        data.description;

    document.getElementById("feelsLike").textContent =
        `Feels like ${data.feels_like}°C`;

    // Update weather icon
    document.getElementById("weatherIcon").src =
        `https://openweathermap.org/img/wn/${data.icon}@2x.png`;

    // Update weather details
    document.getElementById("humidity").textContent =
        `${data.humidity}%`;

    document.getElementById("windSpeed").textContent =
        `${data.wind_speed} km/h`;

    document.getElementById("pressure").textContent =
        `${data.pressure} hPa`;

    document.getElementById("visibility").textContent =
        `${data.visibility} km`;

    // Update forecast sections
    displayHourlyForecast(data.hourly_forecast);

    displayDailyForecast(data.daily_forecast);

    displayRecentSearches(data.recent_searches);

    // Store currently displayed city
    currentCity = data.city;
    currentCountry = data.country;

    // Update favorite button
    updateFavoriteButton();

}



// Search button click
searchBtn.addEventListener("click", searchWeather);


// Search using Enter key
citySearch.addEventListener("keydown", function (event) {

    if (event.key === "Enter") {
        searchWeather();
    }

});


// Display upcoming 3-hour forecast

function displayHourlyForecast(forecast) {

    const forecastGrid = document.getElementById("forecastGrid");

    forecastGrid.replaceChildren();

    forecast.forEach(item => {

        const card = document.createElement("div");
        card.className = "forecast-card";

        const time = document.createElement("p");
        time.textContent = item.time;

        const icon = document.createElement("img");
        icon.src = `https://openweathermap.org/img/wn/${item.icon}.png`;
        icon.alt = item.description;

        const temperature = document.createElement("h3");
        temperature.textContent = `${item.temperature}°C`;

        card.append(time, icon, temperature);

        forecastGrid.appendChild(card);

    });

}


// Display five-day forecast

function displayDailyForecast(forecast) {

    const weeklyForecast = document.getElementById("weeklyForecast");

    weeklyForecast.replaceChildren();

    forecast.forEach(item => {

        const card = document.createElement("div");
        card.className = "day-card";

        const day = document.createElement("h3");
        day.textContent = item.day;

        const icon = document.createElement("img");
        icon.src = `https://openweathermap.org/img/wn/${item.icon}.png`;
        icon.alt = item.description;

        const temperature = document.createElement("p");

        temperature.textContent =
            `${item.max}°C / ${item.min}°C`;

        card.append(day, icon, temperature);

        weeklyForecast.appendChild(card);

    });

}


// Display recent searches

function displayRecentSearches(searches) {

    if (!Array.isArray(searches)) {
    console.error("Invalid recent searches data.");
    return;
}

    const container = document.getElementById("recentSearches");

    container.replaceChildren();

    if (!searches || searches.length === 0) {

        const message = document.createElement("p");

        message.textContent = "No recent searches yet.";

        container.appendChild(message);

        return;
    }

    searches.forEach(item => {

        const button = document.createElement("button");

        button.className = "recent-city";

        button.textContent = `${item.city}, ${item.country}`;

        button.addEventListener("click", function () {

            citySearch.value = item.city;

            searchWeather();

        });

        container.appendChild(button);

    });

}


// Get saved favorite cities

async function loadFavorites() {

    try {

        const response = await fetch("api/favorites.php");

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.error || "Unable to load favorites.");
        }

        displayFavorites(data.favorites);

        updateFavoriteButton();

    } catch (error) {

        console.error("Favorites Error:", error);

    }

}


// Display favorite cities

function displayFavorites(favorites) {

    if (!Array.isArray(favorites)) {
    console.error("Invalid favorites data.");
    return;
}

    const container = document.getElementById("favoriteCities");

    container.replaceChildren();

    if (!favorites || favorites.length === 0) {

        const message = document.createElement("p");

        message.textContent = "No favorite cities yet.";

        container.appendChild(message);

        return;
    }

    favorites.forEach(item => {

        const card = document.createElement("div");

        card.className = "favorite-card";

        const cityButton = document.createElement("button");

        cityButton.className = "favorite-city-name";

        cityButton.textContent = `${item.city}, ${item.country}`;

        cityButton.addEventListener("click", () => {

            citySearch.value = item.city;

            searchWeather();

        });

        const removeButton = document.createElement("button");

        removeButton.className = "remove-favorite";

        removeButton.textContent = "Remove";

        removeButton.addEventListener("click", () => {

            removeFavorite(item.city, item.country);

        });

        card.append(cityButton, removeButton);

        container.appendChild(card);

    });

}


// Add or remove a favorite

async function saveFavorite(action, city, country) {

    const formData = new FormData();

    formData.append("action", action);
    formData.append("city", city);
    formData.append("country", country);

    const response = await fetch("api/favorites.php", {
        method: "POST",
        body: formData
    });

    const data = await response.json();

    if (!response.ok) {
        throw new Error(data.error || "Favorite operation failed.");
    }

    await loadFavorites();

}


// Update favorite button text

async function updateFavoriteButton() {

    const button = document.getElementById("favoriteBtn");

    if (!currentCity || !currentCountry) {
        button.textContent = "☆ Add to Favorites";
        button.disabled = true;
        return;
    }

    button.disabled = false;

    try {

        const response = await fetch("api/favorites.php");

        const data = await response.json();

        if (!response.ok) {
            throw new Error("Unable to check favorites.");
        }

        const isFavorite = data.favorites.some(item =>
            item.city.toLowerCase() === currentCity.toLowerCase() &&
            item.country.toUpperCase() === currentCountry.toUpperCase()
        );

        button.textContent = isFavorite
            ? "★ Saved to Favorites"
            : "☆ Add to Favorites";

    } catch (error) {

        console.error(error);

    }

}


// Remove favorite city

async function removeFavorite(city, country) {

    try {

        await saveFavorite("remove", city, country);

        searchMessage.textContent = "City removed from favorites.";

    } catch (error) {

        searchMessage.textContent = error.message;

    }

}


// Favorite button click

document.getElementById("favoriteBtn").addEventListener("click", async function () {

    if (!currentCity || !currentCountry) return;

    try {

        const response = await fetch("api/favorites.php");

        const data = await response.json();

        if (!response.ok) {
            throw new Error("Unable to check favorites.");
        }

        const isFavorite = data.favorites.some(item =>
            item.city.toLowerCase() === currentCity.toLowerCase() &&
            item.country.toUpperCase() === currentCountry.toUpperCase()
        );

        await saveFavorite(
            isFavorite ? "remove" : "add",
            currentCity,
            currentCountry
        );

        searchMessage.textContent = isFavorite
            ? "City removed from favorites."
            : "City added to favorites.";

    } catch (error) {

        searchMessage.textContent = error.message;

    }

});


// Load favorites when the page opens

loadFavorites();

// =========================
// DARK AND LIGHT MODE
// =========================

const themeToggle = document.getElementById("themeToggle");

// Apply saved theme when the page loads
function loadTheme() {
    const savedTheme = localStorage.getItem("weatherproTheme");

    if (savedTheme === "dark") {
        document.body.classList.add("dark-mode");
        themeToggle.textContent = "☀️ Light Mode";
    } else {
        document.body.classList.remove("dark-mode");
        themeToggle.textContent = "🌙 Dark Mode";
    }
}

// Toggle between dark and light themes
themeToggle.addEventListener("click", function () {

    document.body.classList.toggle("dark-mode");

    if (document.body.classList.contains("dark-mode")) {
        localStorage.setItem("weatherproTheme", "dark");
        themeToggle.textContent = "☀️ Light Mode";
    } else {
        localStorage.setItem("weatherproTheme", "light");
        themeToggle.textContent = "🌙 Dark Mode";
    }

});

// Load theme
loadTheme();

// ===============================
// CURRENT LOCATION WEATHER
// ===============================

const currentLocationBtn = document.getElementById("currentLocationBtn");

currentLocationBtn.addEventListener("click", function () {

    // Check browser geolocation support
    if (!navigator.geolocation) {
        searchMessage.textContent =
            "Your browser does not support location services.";
        return;
    }

    currentLocationBtn.disabled = true;
    currentLocationBtn.textContent = "📍 Detecting Location...";

    // Ask the browser for the user's location
    navigator.geolocation.getCurrentPosition(

        async function (position) {

            const latitude = position.coords.latitude;
            const longitude = position.coords.longitude;

            try {

                const formData = new FormData();

                formData.append("latitude", latitude);
                formData.append("longitude", longitude);

                const response = await fetch("api/weather.php", {
                    method: "POST",
                    body: formData
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(
                        data.error || "Unable to retrieve local weather."
                    );
                }

                // Update the existing dashboard
                displayWeather(data);

                // Update search input with detected city
                citySearch.value = data.city;

                searchMessage.textContent =
                    "Weather for your current location loaded successfully.";

            } catch (error) {

                searchMessage.textContent = error.message;

            } finally {

                currentLocationBtn.disabled = false;
                currentLocationBtn.textContent =
                    "📍 Use My Current Location";

            }
        },

        function (error) {

            let message = "Unable to access your location.";

            if (error.code === error.PERMISSION_DENIED) {
                message =
                    "Location permission was denied. Please allow location access in your browser.";
            } else if (error.code === error.POSITION_UNAVAILABLE) {
                message =
                    "Your location information is currently unavailable.";
            } else if (error.code === error.TIMEOUT) {
                message =
                    "Location request timed out. Please try again.";
            }

            searchMessage.textContent = message;

            currentLocationBtn.disabled = false;
            currentLocationBtn.textContent =
                "📍 Use My Current Location";

        },

        {
            enableHighAccuracy: false,
            timeout: 15000,
            maximumAge: 60000
        }

    );

});

