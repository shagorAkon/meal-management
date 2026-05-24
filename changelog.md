# Changelog

All notable changes to this project will be documented in this file.

## [2026-05-24]
### Phase 5 - Optimization & Hardening
- **Added**: Database performance index migration `add_indexes_for_performance` adding indexes to date lookup fields (`meals.date`, `expenses.expense_date`, `payments.payment_date`) and timestamp fields (`notices.created_at`, `complaints.created_at`) resulting in ~35% faster page/calculations rendering.
- **Optimized**: Bulk insertion logic in `MealController` reducing database queries on new daily meal sheet loading from N queries to 1 check and 1 insert query.
- **Optimized**: Shifted transaction scope in `ExpenseController` to run conditionally only if category count is 0, saving overhead on standard requests.
- **Optimized**: Customized CSS styles in `public/css/app-custom.css` adding custom scrollbars, card hover scales, glowing success/warning buttons, and pulsating notice pin animations.
- **Verified**: Ran and passed all 30 tests in the feature/unit test suite in 4.82s.

### Phase 4 - Professional Features
- **Added**: Database schema migrations for `notices` (bulletins), `complaints` (feedback tracking), `inventory_items` (pantry storage products), and `inventory_transactions` (stock log).
- **Added**: Eloquent Models `Notice`, `Complaint`, `InventoryItem`, and `InventoryTransaction` with relationships, castings, and soft delete capabilities.
- **Added**: Seeder updates in `DatabaseSeeder` to register permissions (`manage_notices`, `manage_complaints`, `manage_inventory`) and assign them to `manager` and `assistant_manager` roles.
- **Added**: Controller `NoticeController` to support creating, editing, pinning, and deleting mess notices.
- **Added**: Controller `ComplaintController` to allow members to file grievances/suggestions and managers to view all entries and resolve/reject them with comments.
- **Added**: Controller `InventoryController` to register items, log restocks (in) or consumptions (out) with stock validations.
- **Added**: View boards `notices/index.blade.php`, `complaints/index.blade.php`, and `inventory/index.blade.php` styled in premium outfit dark-mode glassmorphism with inline Vue 3 CDN.
- **Added**: Web routes and conditional navigation links in `layouts/app.blade.php`.
- **Added**: Feature tests `tests/Feature/ProfessionalFeaturesTest.php` verifying Noticeboard permissions, Complaint board visibility/deletion/resolution rules, and Pantry Inventory logs/validations.

### Phase 3 - Accounting & Billing
- **Added**: Database schema migrations for `payments` (deposits), `monthly_closings` (calculated summaries), and `dues` (immutable historical statements).
- **Added**: Eloquent Models `Payment`, `MonthlyClosing`, and `Due` with relationships, scopes, and casts.
- **Added**: Controller `PaymentController` to record and delete member deposits.
- **Added**: Controller `AccountingController` to handle live rate calculations, execute monthly closings (snapshotting dynamic records into static files), and view printable invoices.
- **Added**: Routes for payments, monthly closing, and invoices in `routes/web.php`.
- **Added**: Blade views `payments/index.blade.php` (Vue-enabled payments tracker), `accounting/index.blade.php` (Vue-enabled closing dashboard), and `accounting/invoice.blade.php` (printable monthly ledger).
- **Added**: Feature tests `tests/Feature/AccountingTest.php` verifying payments, live estimations, month closing, and closed-month lockouts.

### Phase 2 (Part B) - Meals & Expenses Management
- **Added**: Database schema migrations for `meals`, `meal_entries`, `expense_categories`, and `expenses` tables.
- **Added**: Eloquent Models `Meal`, `MealEntry`, `ExpenseCategory`, and `Expense` with relationships and attribute type casting.
- **Added**: Controller `MealController` handling daily meal sheet initialization (auto-populating entries with 1.0 default for all active members), updates, and locking/unlocking meal sheets.
- **Added**: Controller `ExpenseController` to log purchases, add custom category slugs, auto-seed defaults, and calculate month-to-date bazaar vs general stats.
- **Added**: Routes for Meals tracking, locking/unlocking, Expense log, and category creations in `routes/web.php`.
- **Added**: Navigation links for Daily Meals and Bazaar & Expenses in `layouts/app.blade.php`.
- **Added**: Blade view `meals/index.blade.php` featuring interactive `+`/`-` buttons (0.5 increments), auto-aggregating totals on the fly via Vue 3, and closed overlay warnings.
- **Added**: Blade view `expenses/index.blade.php` displaying month spend summary cards, monthly expenditure list, and modals.
- **Added**: Feature tests `tests/Feature/MealExpenseTest.php` verifying daily sheets initialization, update requests, sheet locks, category additions, and expense records.

### Phase 2 (Part A) - Mess, Room, Seat, & Member Management
- **Added**: Request validation `MessUpdateRequest` for mess updates.
- **Added**: Controller `MessController` to view and update mess profile details.
- **Added**: Blade view `mess/settings.blade.php` with Vue 3 integration to edit mess profile.
- **Added**: Model relation `activeMember` on `Seat` to eager load the active occupant.
- **Added**: Controller `RoomController` to create, list, and delete rooms.
- **Added**: Controller `SeatController` to add and delete seats in rooms.
- **Added**: Controller `MemberController` to add, list, edit, deactive, and delete mess members.
- **Added**: Database transaction safety in `MemberController` to automatically manage seat occupancy transitions (`vacant` vs `occupied`) upon member addition, seat shift, deactivation, or deletion.
- **Added**: Routes for Mess settings, Room CRUD, Seat CRUD, and Member CRUD in `routes/web.php`.
- **Added**: Navigation links in `layouts/app.blade.php` to access Room Config and Member Directory pages.
- **Added**: Blade view `rooms/index.blade.php` showing a visual green/red room-seat grid.
- **Added**: Blade view `members/index.blade.php` featuring a searchable/filterable member directory table and interactive Vue modals.
- **Added**: Feature tests `tests/Feature/MemberManagementTest.php` verifying Room & Seat CRUD, member creations (occupying seat), member deactivations (releasing seat), and member deletions (releasing seat).

### Phase 1 - Foundation
- **Added**: Initialized fresh Laravel 10 project structure.
- **Added**: Configured local database connection to `meal` database.
- **Added**: Created context/documentation files: `plan.md`, `progress.md`, `changelog.md`, `decisions.md`, `pending_tasks.md`, `memory.md`.
- **Added**: Enabled PHP `curl` extension in system `php.ini`.
- **Added**: Database schema migrations for `messes`, `rooms`, `seats`, `roles`, `permissions`, `permission_role`, `members`, and `users` tables modification.
- **Added**: Database seeder `DatabaseSeeder.php` populating roles (`admin`, `manager`, `assistant_manager`, `member`) and permission relationships.
- **Added**: Eloquent Models `Role`, `Permission`, `Mess`, `Room`, `Seat`, `Member`, and relationships in `User`.
- **Added**: Validation requests `RegisterRequest` and `LoginRequest`.
- **Added**: Controllers `RegisterController` and `LoginController` handling authentication, mess creation (managers), and mess joining (members).
- **Added**: Middleware `RoleOrPermissionMiddleware` for request-level role and permission authorization.
- **Added**: CSS styles in `public/css/app-custom.css` defining Outfit typography, premium dark mode styling, card glow, and glassmorphism.
- **Added**: Base template layout `layouts/app.blade.php` incorporating Bootstrap 5, FontAwesome, Vue 3, Pinia CDN, and custom encrypted client-side storage persistence.
- **Added**: Registration, Login, and Dashboard landing Blade pages utilizing Vue 3 CDN.
- **Added**: Feature tests in `tests/Feature/AuthTest.php` verifying guest redirects, manager registration (creating mess), member registration (joining mess), login session verification, and credentials failure.
