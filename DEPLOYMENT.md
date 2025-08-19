# Deployment Guide

This guide will help you deploy your Tourism API package to GitHub and make it available via Composer.

## Prerequisites

- GitHub account
- Packagist account (optional, for public distribution)
- Composer installed locally

## Step 1: Initialize Git Repository

```bash
# Initialize git repository
git init

# Add all files
git add .

# Make initial commit
git commit -m "Initial commit: Tourism API package for Laravel 12"

# Add remote origin (replace with your GitHub repository URL)
git remote add origin https://github.com/your-username/tourism-api.git

# Push to GitHub
git push -u origin main
```

## Step 2: Create GitHub Repository

1. Go to [GitHub](https://github.com) and create a new repository
2. Name it `tourism-api`
3. Make it public (for open source) or private
4. Don't initialize with README, .gitignore, or license (we already have them)

## Step 3: Update Package Information

Before publishing, update the following files with your information:

### composer.json
- Change `your-vendor` to your actual vendor name
- Update author information
- Update package description if needed

### README.md
- Update installation instructions with your actual repository URL
- Update your name/username in examples

### LICENSE
- Update copyright holder name

## Step 4: Create GitHub Release

1. Go to your repository on GitHub
2. Click on "Releases" → "Create a new release"
3. Tag version: `v1.0.0`
4. Release title: `Version 1.0.0`
5. Description: Copy content from CHANGELOG.md
6. Publish release

## Step 5: Publish to Packagist (Optional)

If you want your package to be available via `composer require`, you can publish it to Packagist:

1. Go to [Packagist](https://packagist.org)
2. Click "Submit Package"
3. Enter your GitHub repository URL
4. Follow the verification process
5. Your package will be automatically updated when you create new releases

## Step 6: Testing Installation

Test your package installation in a new Laravel project:

```bash
# Create new Laravel project
laravel new test-project
cd test-project

# Add your package repository to composer.json
composer config repositories.tourism-api vcs https://github.com/your-username/tourism-api

# Install your package
composer require your-vendor/tourism-api:dev-main

# Publish configuration
php artisan vendor:publish --tag=tourism-api

# Run migrations
php artisan migrate
```

## Step 7: Continuous Integration

The GitHub Actions workflow will automatically:
- Run tests on PHP 8.2 and 8.3
- Test with Laravel 12
- Generate coverage reports

## Maintenance

### Updating Package

1. Make your changes
2. Update CHANGELOG.md
3. Commit and push changes
4. Create new release tag
5. Update version in composer.json

### Versioning

Follow [Semantic Versioning](https://semver.org/):
- MAJOR version for incompatible API changes
- MINOR version for backwards-compatible functionality
- PATCH version for backwards-compatible bug fixes

## Troubleshooting

### Common Issues

1. **Package not found**: Ensure your repository is public or you've configured authentication
2. **Version conflicts**: Check Laravel version compatibility
3. **Autoloading issues**: Run `composer dump-autoload`

### Getting Help

- Check GitHub Issues for known problems
- Create new issue for bugs
- Use GitHub Discussions for questions
