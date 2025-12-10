# Project Structure

## Core Laravel Directories

### `/app`
- **Actions/Fortify/**: Authentication action classes (CreateNewUser, UpdateUserPassword, etc.)
- **Http/Controllers/**: HTTP controllers (currently minimal, using Livewire approach)
- **Models/**: Eloquent models (User model with Fortify integration)
- **Providers/**: Service providers (AppServiceProvider, FortifyServiceProvider)

### `/config`
- Laravel configuration files
- **fortify.php**: Authentication configuration with 2FA enabled
- **database.php**: SQLite as default connection

### `/database`
- **migrations/**: Database schema files including Fortify 2FA columns
- **factories/**: Model factories for testing
- **seeders/**: Database seeders
- **database.sqlite**: SQLite database file

### `/resources`
- **css/**: Stylesheets (app.css with Tailwind)
- **js/**: JavaScript files (app.js, bootstrap.js)
- **views/**: Blade templates (minimal, using Livewire components)

### `/routes`
- Web routes (authentication handled by Fortify)

## Architecture Patterns

### Authentication
- Uses Laravel Fortify for all authentication features
- Custom Action classes in `app/Actions/Fortify/` for user management
- Two-factor authentication enabled by default
- Profile management through Fortify actions

### Frontend Architecture
- **Livewire + Volt**: Full-stack reactive components
- **Tailwind CSS**: Utility-first styling
- **Vite**: Modern build tooling with hot reload
- Minimal traditional Blade views, prefer Livewire components

### Code Organization
- Follow Laravel conventions and PSR-4 autoloading
- Use Action classes for complex business logic
- Keep controllers thin, business logic in Actions/Services
- Database interactions through Eloquent models

## File Naming Conventions
- **Models**: PascalCase (User.php)
- **Controllers**: PascalCase with Controller suffix
- **Actions**: PascalCase describing the action (CreateNewUser.php)
- **Migrations**: Snake_case with timestamp prefix
- **Views**: Kebab-case for Blade files

## Development Workflow
- Use `composer run dev` for full development environment
- Migrations should be created via `php artisan make:migration`
- Use Pest for testing with feature and unit test separation
- Code style enforced by Laravel Pint