# Technology Stack

## Backend
- **PHP**: ^8.2
- **Laravel Framework**: ^12.0
- **Laravel Fortify**: ^1.32 (Authentication)
- **Livewire**: ^3.7 (Full-stack framework)
- **Livewire Volt**: ^1.10 (Single-file components)

## Frontend
- **Vite**: ^7.0.7 (Build tool)
- **Tailwind CSS**: ^4.0.0 (Utility-first styling)
- **Tabler Core**: ^1.4.0 (UI framework and components)
- **Tabler Icons**: ^3.35.0 (SVG icon library)
- **Axios**: ^1.11.0 (HTTP client)

## Database
- **SQLite**: Default for development
- **Migrations**: Located in `database/migrations/`

## Testing
- **Pest PHP**: ^4.1 (Testing framework)
- **Laravel Pint**: ^1.24 (Code style fixer)

## Development Tools
- **Laravel Sail**: ^1.41 (Docker development environment)
- **Laravel Pail**: ^1.2.2 (Log viewer)
- **Concurrently**: ^9.0.1 (Run multiple commands)

## Common Commands

### Setup
```bash
composer run setup
```

### Development
```bash
composer run dev
# Runs: php artisan serve + queue:listen + npm run dev concurrently
```

### Testing
```bash
composer run test
# Runs: config:clear + artisan test
```

### Frontend
```bash
npm run dev    # Development server
npm run build  # Production build
```

### Laravel Artisan
```bash
php artisan serve           # Start development server
php artisan migrate         # Run migrations
php artisan queue:work      # Process queue jobs
php artisan tinker          # Interactive shell
```