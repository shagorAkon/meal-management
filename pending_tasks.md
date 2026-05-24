# Pending Tasks

## Phase 1 — Foundation (Completed)
- [x] Database migrations (roles, permissions, messes, rooms, seats, members, users)
- [x] Eloquent models & relations (User, Role, Permission, Mess, Room, Seat, Member)
- [x] Authentication Module (Login, Register, Logout, Custom middleware)
- [x] View Layer (Base Blade Layout with Bootstrap 5 & Vue 3 + Pinia, Login, Register, Dashboard)
- [x] Testing & Verification (Unit + Feature Auth Tests)

## Phase 2 — Core Operations (Completed)
- [x] Mess & Room Management (CRUD endpoints & UI views)
- [x] Member Management (Add members, assign seats/rooms, activate/deactivate members)
- [x] State Transitions (Seat automatic toggle occupied/vacant on deactivation/delete)
- [x] Daily Meal Sheet Management (decimal entries support + lock/unlock sheet mechanism)
- [x] Guest Meals logging (integrated with daily member meals table)
- [x] Bazaar & Expense Tracking (custom category slugs + auto-seeded default categories)
- [x] Test suite verification (CRUD + seat allocation + meal/expense verification tests)

## Phase 3 — Accounting (Completed)
- [x] Payments & Due tracking database schema (payments, dues, monthly_closings tables)
- [x] Meal Rate Calculation logic & metrics controller
- [x] Deposit Collection & Due ledger entries
- [x] Monthly closing report (lock entire month, compile rates, generate printable invoices)

## Phase 4 — Professional Features (Completed)
- [x] Notices & complaints board
  - [x] Noticeboard CRUD (Managers write notices, members read)
  - [x] Complaints system (Members log complaints, managers update status e.g. Pending/Resolved)
- [x] Pantry/Bazaar Inventory
  - [x] Inventory items model and migration (name, unit, stock_quantity)
  - [x] Inventory transaction logging (restock/consume)
  - [x] Dashboard view of current pantry stocks

## Phase 5 — Optimization (Completed)
- [x] Query tuning, security hardening, caching, and UI polish
