# VisionPlus - Agent Customization Guide

This file helps AI coding agents understand the VisionPlus project structure, conventions, and workflows for immediate productivity.

## 🎯 Project Overview

**VisionPlus** is an educational mines prediction game application built with Laravel. It uses advanced algorithms (Bayesian, Markov chains, and heatmap analysis) to help users understand game patterns and probabilities.

- **Type**: Educational game platform (not for gambling)
- **Framework**: Laravel 13.8 + PHP 8.3
- **Frontend**: Tailwind CSS 4.0 + Vite + Alpine.js
- **Testing**: Pest 4.7 (modern PHP testing framework)
- **Database**: Supports SQLite, MySQL (via Eloquent ORM)

**Key Documentation**: See [VISIONPLUS.md](VISIONPLUS.md) for detailed architecture, algorithms, and API documentation.

---

## ⚡ Build & Development Commands

### Setup (first time)
```bash
composer setup
```
This runs: install deps, copy `.env.example`, generate app key, run migrations, install npm deps, build assets.

### Development (3 concurrent services)
```bash
composer dev
```
Starts:
- PHP dev server (port 8000)
- Queue listener
- Vite watch for assets
Use `Ctrl+C` to stop all.

### Individual commands
```bash
php artisan serve              # Start server only
npm run dev                    # Vite dev watch
php artisan queue:listen       # Background job listener
php artisan migrate            # Run database migrations
```

### Testing
```bash
composer test                  # Run all Pest tests
php artisan test --filter=GameTest   # Run specific test
php artisan test --parallel    # Parallel execution (faster)
php artisan tinker             # Interactive REPL for debugging
```

### Building
```bash
npm run build                  # Production CSS/JS build
php artisan config:clear      # Clear config cache before deploy
```

---

## 🏗️ Architecture Patterns

### Directory Structure
```
app/
├── Http/Controllers/          # Request handlers
├── Models/                    # Eloquent ORM models
├── Services/                  # Business logic layer
├── Algorithms/                # Prediction algorithms
└── Middleware/                # Request filtering
routes/
├── web.php                    # Web UI routes
└── api.php                    # RESTful API routes
resources/
├── views/                     # Blade templates
└── js/                        # Frontend Alpine.js
config/
├── mines.php                  # Game algorithm parameters
└── [other configs...]
```

### Key Models
- **User**: Authentication, roles (admin/player)
- **Game**: Mines game instance (status, grid, mines count)
- **GameCell**: Individual cell state (position, revealed, type)
- **Prediction**: Algorithm results (probabilities, confidence)
- **UserStats**: Aggregated player statistics

### Core Services
- **MinesPredictorService**: Orchestrates analysis workflow
- **ProbabilityEngine**: Runs Bayesian + Markov calculations
- **PatternAnalyzer**: Historical pattern recognition

### Algorithms (in `app/Algorithms/`)
- **BayesianCalculator**: P(Mine|Observations) calculations (40% weight)
- **MarkovChain**: State transition predictions (30% weight)
- **HeatmapGenerator**: Historical position distribution (30% weight)

---

## 📡 API Routes & Patterns

### Game Management (`/api/game/`)
```
POST   /start      → Create new game session
GET    /current    → Get active game state
POST   /reveal     → Reveal a cell (row, col)
POST   /cashout    → End game and calculate winnings
POST   /import     → Import external game data
```

### Predictions (`/api/prediction/`)
```
POST   /start      → Analyze current game state
GET    /latest     → Get most recent prediction
POST   /mark-mine  → Mark cell as mine (for refinement)
GET    /heatmap    → Get historical distribution
```

### Credits System (`/api/credits/`)
```
GET    /           → Get user credit balance
POST   /buy        → Purchase credit packages
POST   /use        → Deduct credits for game
```

All routes use `['web']` middleware (session-based auth).

---

## 🔑 Development Conventions

### Model Conventions
- Use **constants** for statuses: `STATUS_ACTIVE`, `STATUS_PENDING`, `STATUS_WON`, `STATUS_LOST`
- Define **relations** via `HasMany`, `BelongsTo` methods
- Use **scopes** for common queries: `->active()`, `->bySession($id)`
- Cast attributes: integers, decimals, arrays, datetimes

Example:
```php
const STATUS_ACTIVE = 'active';

public function cells(): HasMany {
    return $this->hasMany(GameCell::class);
}

public function scopeActive($query) {
    return $query->where('status', self::STATUS_ACTIVE);
}
```

### Service Layer
- Services handle **business logic** (algorithm execution, data coordination)
- Inject dependencies via **constructor** (dependency injection)
- Services call **multiple models/algorithms** to produce results
- Return **associative arrays** with clear keys

Example:
```php
public function __construct(
    private readonly ProbabilityEngine $engine,
    private readonly HeatmapGenerator $heatmap
) {}
```

### Request Handling
- Store **status codes** as constants
- Validate **user ownership** (sessions, auth checks)
- **Sanitize array indices** (Pest/PHP notices)
- Return **consistent JSON** responses

### Configuration-Driven
Algorithm weights and thresholds are in [config/mines.php](config/mines.php):
- `bayesian_weight`, `pattern_weight` (algorithm tuning)
- `danger_threshold`, `safe_threshold` (cell classification)
- `history_limit` (games used for heatmap)
- `grid.rows`, `grid.cols` (5x5 current)

When modifying algorithms, **update config**, not hardcoded values.

---

## 🧪 Testing Practices

### Pest Test Setup
Tests use `RefreshDatabase` trait (see [tests/Pest.php](tests/Pest.php)). Factory methods available:
```php
User::factory()->create()
Game::factory()->create(['num_mines' => 5])
```

### Test Structure
```php
it('creates a game with correct grid', function () {
    // Arrange
    $user = User::factory()->create();
    
    // Act
    $response = $this->post('/api/game/start', ['mines' => 3]);
    
    // Assert
    expect($response->status())->toBe(200);
});
```

### Run Tests
```bash
php artisan test                 # All tests
php artisan test --filter=Game   # Specific feature
php artisan test --parallel      # Faster
```

---

## 🔐 Security & Authentication

### User Roles
- **admin**: Access to admin panel, user management
- **player**: Regular game access

### Middleware
- `auth`: Protect routes (check session)
- `admin`: Ensure user has `role === 'admin'` (in development)
- `guest`: Redirect if already authenticated

### Common Patterns
```php
// Protect a route
Route::post('/admin/users', [AdminController::class, 'store'])->middleware('auth');

// Check role in controller
if (auth()->user()->role !== 'admin') {
    abort(403);
}

// Check session ownership
if ($game->session_id !== session()->getId()) {
    abort(403);
}
```

---

## 📁 File Organization Tips

### When Adding Features
1. **Database**: Create migration in `database/migrations/`
2. **Model**: Add in `app/Models/`, define relations
3. **Controller**: Add in `app/Http/Controllers/`
4. **Routes**: Register in `routes/web.php` or `routes/api.php`
5. **Views**: Create in `resources/views/` (Blade templates)
6. **Tests**: Add in `tests/Feature/` or `tests/Unit/`

### Naming Conventions
- Controllers: `GameController`, `PredictionController` (plural resource)
- Models: `User`, `Game` (singular)
- Database tables: `users`, `games` (plural, snake_case)
- Methods: `revealCell()`, `calculateProbability()` (camelCase)
- Config keys: `bayesian_weight` (snake_case)

---

## 🐛 Debugging Tips

### Using Tinker (REPL)
```bash
php artisan tinker
> $user = User::first()
> $user->games()->count()
> User::where('role', 'admin')->pluck('email')
```

### Check Database State
```bash
php artisan migrate:fresh --seed   # Reset DB
php artisan db:show                 # Quick peek
```

### API Debugging
```javascript
// In browser console
fetch('/api/game/current').then(r => r.json()).then(console.log)
```

### Logs
```bash
tail -f storage/logs/laravel.log    # Live logs
```

---

## 📋 Common Tasks for Agents

### Add a New Prediction Algorithm
1. Create `app/Algorithms/YourAlgorithm.php`
2. Implement calculation logic
3. Inject into `ProbabilityEngine`
4. Update weight in `config/mines.php`
5. Test with `php artisan test`

### Add an Admin Feature
1. Create migration: `php artisan make:migration add_feature_to_users`
2. Create middleware: `php artisan make:middleware IsAdmin`
3. Create controller: `php artisan make:controller Admin/FeatureController`
4. Register routes in `routes/web.php`
5. Create views in `resources/views/admin/`

### Modify Game Rules
1. Update `config/mines.php` (algorithm weights, grid size)
2. Update migrations if schema changes
3. Update model casts and relations
4. Update controllers to reflect new logic
5. Add tests for new behavior

### Deploy to Production
```bash
composer install --no-dev
php artisan config:clear
npm run build
php artisan migrate --force
```

---

## 🔗 Key Files Reference

| File | Purpose |
|------|---------|
| [config/mines.php](config/mines.php) | Algorithm tuning & game params |
| [app/Services/MinesPredictorService.php](app/Services/MinesPredictorService.php) | Main analysis orchestration |
| [routes/api.php](routes/api.php) | RESTful API endpoints |
| [VISIONPLUS.md](VISIONPLUS.md) | Detailed architecture & algorithms |
| [routes/web.php](routes/web.php) | Web UI routes & redirects |
| [tests/Pest.php](tests/Pest.php) | Test configuration |

---

## 💡 Project-Specific Notes

- **Language**: Code is in English, some comments in French (French developer)
- **Grid**: Currently 5x5 fixed (extensible via config)
- **Database**: Uses Laravel migrations; seeders available
- **Frontend**: Blade templates + Alpine.js (lightweight, no Node bundling needed)
- **Testing**: Pest is preconfigured; use `RefreshDatabase` for isolation
- **Admin**: Recently added (IsAdmin middleware, admin routes being built)

---

## ❓ Quick Reference: Stuck?

- **Can't run tests?** → `composer test` requires `./tests` folder, check [tests/Pest.php](tests/Pest.php)
- **Algorithm not updating?** → Check `config/mines.php` weights, restart server
- **Database issues?** → Run `php artisan migrate:fresh --seed`
- **Frontend not loading?** → Run `npm run build`, check `public/build/manifest.json`
- **Auth failing?** → Ensure `.env` has correct `APP_KEY` (`php artisan key:generate`)
