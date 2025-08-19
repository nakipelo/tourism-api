# Development Guide

## Code Quality Tools

### Testing
```bash
# Run all tests
composer test

# Run tests with coverage
composer test-coverage

# Run specific test suite
./vendor/bin/phpunit tests/Unit/
./vendor/bin/phpunit tests/Feature/
```

### Code Style
```bash
# Check code style
composer pint

# Fix code style automatically
composer pint-fix
```

### Static Analysis
```bash
# Run PHPStan analysis
composer phpstan

# Alternative command
composer analyse
```

## DTO Structure

All DTO classes are located in `src/DTO/` namespace and follow these naming conventions:

- **HotelShowcase** - Main hotels list response
- **Hotel** - Individual hotel data
- **Status** - Hotel status information
- **Region** - Geographic region data
- **Category** - Hotel category classification
- **HotelType** - Type of accommodation
- **Address** - Physical address information
- **Service** - Individual service item
- **ServiceList** - Collection of services
- **ReferenceData** - Generic reference data wrapper
- **ReferenceItem** - Individual reference item

## Testing Strategy

- **Unit Tests**: Test individual components in isolation
- **Feature Tests**: Test integration with real external API
- **Integration Tests**: Test complete workflows

### Running Integration Tests

Integration tests connect to the real `tourism.fsa.gov.ru` API:

```bash
# Run only integration tests
./vendor/bin/phpunit tests/Feature/

# Skip integration tests (set environment variable)
SKIP_INTEGRATION_TESTS=true ./vendor/bin/phpunit
```

## GitHub Actions

The CI/CD pipeline includes:

1. **PHP 8.3** compatibility testing
2. **Unit and Feature tests** execution
3. **Code coverage** analysis (optional)
4. **Code style** checking with Laravel Pint
5. **Static analysis** with PHPStan
6. **Composer dependency caching** for faster builds

## Contributing

1. Ensure all tests pass: `composer test`
2. Check code style: `composer pint`
3. Run static analysis: `composer phpstan`
4. Create a pull request with clear description
