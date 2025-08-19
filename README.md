# Tourism API Package for Laravel 12

A comprehensive Laravel package for building tourism-related APIs with destinations, attractions, and hotels management.

## Features

- 🗺️ **Destinations Management** - Manage tourist destinations with location data
- 🏛️ **Attractions Management** - Handle tourist attractions and points of interest
- 🏨 **Hotels Management** - Manage hotel information and ratings
- 🌍 **Multi-language Support** - Built-in internationalization support
- 📍 **Geolocation** - Latitude/longitude coordinates for mapping
- 🔒 **Rate Limiting** - Configurable API rate limiting
- 💾 **Caching** - Built-in caching support for better performance

## Requirements

- PHP 8.2+
- Laravel 12.0+

## Installation

### Via Composer

```bash
composer require your-vendor/tourism-api
```

### Manual Installation

1. Clone the repository:
```bash
git clone https://github.com/your-username/tourism-api.git
```

2. Install dependencies:
```bash
composer install
```

3. Publish the configuration:
```bash
php artisan vendor:publish --tag=tourism-api
```

4. Run migrations:
```bash
php artisan migrate
```

## Configuration

The package configuration file will be published to `config/tourism-api.php`. You can modify the following settings:

```php
return [
    'api_version' => env('TOURISM_API_VERSION', 'v1'),
    'rate_limit' => env('TOURISM_API_RATE_LIMIT', 60),
    'cache_ttl' => env('TOURISM_API_CACHE_TTL', 3600),
    'default_locale' => env('TOURISM_API_LOCALE', 'en'),
    'supported_locales' => ['en', 'ru', 'es', 'fr', 'de'],
    'pagination' => [
        'per_page' => env('TOURISM_API_PER_PAGE', 15),
        'max_per_page' => env('TOURISM_API_MAX_PER_PAGE', 100),
    ],
];
```

## Usage

### API Endpoints

The package provides the following API endpoints:

- `GET /tourism/destinations` - Get all destinations
- `GET /tourism/destinations/{id}` - Get specific destination
- `GET /tourism/attractions` - Get all attractions
- `GET /tourism/attractions/{id}` - Get specific attraction
- `GET /tourism/hotels` - Get all hotels
- `GET /tourism/hotels/{id}` - Get specific hotel

### Models

```php
use YourVendor\TourismApi\Models\Destination;
use YourVendor\TourismApi\Models\Attraction;
use YourVendor\TourismApi\Models\Hotel;

// Get all active destinations
$destinations = Destination::where('is_active', true)->get();

// Get attractions for a destination
$attractions = $destination->attractions;

// Get hotels for a destination
$hotels = $destination->hotels;
```

## Testing

Run the test suite:

```bash
composer test
```

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## License

This package is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Support

If you encounter any issues or have questions, please open an issue on GitHub.

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.
