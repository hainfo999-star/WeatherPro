# 🌤️ WeatherPro

A dynamic weather dashboard built with PHP, JavaScript, MySQL, and the OpenWeather API.

## About the Project

WeatherPro is a web-based weather application that allows users to search for cities, view current weather conditions, explore forecasts, and manage their favorite cities.

## Features

- 🌡️ Real-time weather information
- 🌍 Search weather by city
- 📍 Current location weather
- ⏰ Weather forecast
- 🔎 Recent search history
- ⭐ Favorite cities
- 🌙 Dark and light mode
- 🛡️ Input validation and API error handling
- 💾 MySQL database integration

## Technologies Used

- PHP
- JavaScript
- HTML5
- CSS3
- MySQL
- OpenWeather API
- XAMPP

## Project Structure

```text
WeatherPro/
├── api/
│   ├── weather.php
│   └── favorites.php
├── assets/
│   ├── css/
│   └── js/
├── config/
│   ├── config.example.php
│   ├── database.php
│   └── .htaccess
├── index.php
├── .gitignore
└── README.md
```

## Installation

1. Install XAMPP and Git.
2. Clone this repository into your XAMPP `htdocs` directory.
3. Create a MySQL database named `weatherpro`.
4. Create the required database tables: `search_history` and `favorite_cities`.
5. Copy `config/config.example.php` to `config/config.php`.
6. Add your own OpenWeather API key to `config/config.php`.
7. Configure your MySQL connection in `config/database.php`.
8. Start Apache and MySQL from XAMPP.
9. Open `http://localhost/weatherpro/` in your browser.

## API

Weather data is provided by the [OpenWeather API](https://openweathermap.org/api).

## Developer

GitHub: [@hainfo999-star](https://github.com/hainfo999-star)

## License

This project is available for learning and portfolio purposes.

## Screenshots

### Weather Dashboard

![WeatherPro Dashboard](screenshots/weatherpro-dashboard.png)