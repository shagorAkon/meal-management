# MessMeal - Student Mess Meal Management Software

MessMeal is a production-ready, feature-rich Meal Management and Billing Software tailored specifically for student messes and shared apartments in Bangladesh. It simplifies daily meal tracking, bazaar expenses, member deposits, noticeboards, complaints, and pantry inventories with a premium dark-mode interface.

Built using **Laravel 10**, **MySQL**, **Bootstrap 5**, and **Vue 3 (via CDN)** for zero Vite/Node dependency requirements.

---

## Key Features

1. **Mess & Room Configurations**:
   - Visual green/red seat grids to assign members to rooms and seats.
   - Database transaction safety for seat vacancy transitions.

2. **Daily Meal Logging**:
   - Date picker to browse and edit daily sheets.
   - Interactive `+`/`-` buttons with 0.5 decimal increments (ideal for breakfast, lunch, and dinner settings).
   - Locking status toggles to freeze edits.

3. **Bazaar & Expenses**:
   - Record daily bazaar purchases, rent, utilities, and general items.
   - Auto-seeded expenditure categories.

4. **Accounting & Monthly Closings**:
   - Live meal rate estimation: `Rate = Total Expenses / Total Meals`.
   - Immutable historical statements compiled into a static `dues` table upon month closure.
   - High-fidelity printable invoice ledger showing individual costs, bazaar offsets, deposits, and final balances.

5. **Notices Board**:
   - Post announcements and toggle pin-to-top status.

6. **Complaints and Suggestions**:
   - General members file complaints and view their own reports.
   - Managers audit the complaints board and update resolution statuses and notes.

7. **Pantry Inventory Manager**:
   - Track bulk pantry items (rice, oil, lentils) and prevent consuming more stock than available.
   - Full transaction auditing logs.

8. **Audit Activity Log**:
   - Real-time logging of crucial actions visible directly on the manager's dashboard.

---

## Technical Stack
- **Backend**: PHP 8.2+ / Laravel 10
- **Database**: MySQL / MariaDB (optimized with database indexing on dates and timestamp columns)
- **Frontend**: Blade, Bootstrap 5 CSS, FontAwesome 6, Vue 3 & Pinia via CDN (no compilation required)
- **Testing**: PHPUnit feature tests (32 test cases verifying full system behavior)

---

## Installation & Setup

### Prerequisites
- PHP 8.2 or higher (with `ext-curl` enabled)
- Composer
- MySQL Database

### Installation Steps

1. **Clone & Install Dependencies**:
   ```bash
   composer install
   ```

2. **Environment Configuration**:
   Copy `.env.example` to `.env` and configure your database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=meal
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. **Generate Application Key**:
   ```bash
   php artisan key:generate
   ```

4. **Run Migrations & Seed Default Permissions**:
   ```bash
   php artisan migrate --seed
   ```

5. **Seed Realistic Sample Data (Highly Recommended)**:
   Seeding the sample database creates a realistic student mess with active rooms, members, meals, deposits, notice boards, complaints, and pantry stocks:
   ```bash
   php artisan db:seed --class=SampleDataSeeder
   ```

6. **Start Local Server**:
   ```bash
   php artisan serve
   ```
   Navigate to `http://127.0.0.1:8000` in your web browser.

---

## Software Access Credentials (Sample Data)

When the `SampleDataSeeder` is executed, the following default accounts are created for testing access. All accounts use the password **`password123`**:

| Name | Role | Email | Status | Accessible Panels |
| :--- | :--- | :--- | :--- | :--- |
| **Super Admin** | Super Admin | `superadmin@test.com` | Active | **Global Access**: All settings, modules, system configurations, and permissions bypassed. |
| **Arafat Rahman** | Mess Manager | `manager@test.com` | Active | Full Access, Settings, Room Config, Members, Meals, Expenses, Deposits, Accounting, Notices, Complaints, Pantry, Dashboard Logs. |
| **Sajid Islam** | Assistant Manager | `assistant@test.com` | Active | Daily Meals, Bazaar & Expenses, Notices, Complaints, Pantry Inventory (Restock/Consume). |
| **Imran Khan** | General Member | `member1@test.com` | Active | Personal Dashboard, Notices, Personal Complaints, Pantry Stocks levels. |
| **Tanvir Ahmed** | General Member | `member2@test.com` | Active | Personal Dashboard, Notices, Personal Complaints, Pantry Stocks levels. |
| **Fahim Faisal** | General Member | `member3@test.com` | Active | Personal Dashboard, Notices, Personal Complaints, Pantry Stocks levels. |

---

## Verification & Testing

Verify system functionalities and endpoints by running the automated feature test suite:
```bash
php artisan test
```
*(All 32 test cases cover authentication, seat allocations, daily meals lockouts, closing invoice balances, noticeboard, complaints status, and inventory limits).*
