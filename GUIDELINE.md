# MessMeal User Guidelines & Operational Guide

This document serves as the complete operational handbook for managing a student mess or shared apartment in Bangladesh using **MessMeal**.

---

## 1. System Roles & Access Control

MessMeal divides access privileges based on student mess hierarchy:

### A. Super Admin
- **Account**: `superadmin@test.com` (seeding default)
- **Role Summary**: The global system administrator with full system-wide access.
- **Responsibilities**:
  - Global system monitoring.
  - Full access to all settings, configurations, and data across the system.
  - Complete bypass of standard role and permission boundaries (automatically resolves all permissions to true).

### B. Mess Manager
- **Account**: `manager@test.com` (seeding default)
- **Role Summary**: The administrator of the mess.
- **Responsibilities**:
  - Setting up mess profile details.
  - Setting up rooms and seat maps.
  - Registering members and assigning them seats.
  - Toggling daily meal sheets lock.
  - Recording deposits collected from members.
  - Triggering the **Monthly Closing** to freeze calculations and generate invoices.
  - Posting and pinning notices.
  - Auditing and resolving complaints.
  - Auditing and managing pantry stock levels.

### C. Assistant Manager
- **Account**: `assistant@test.com` (seeding default)
- **Role Summary**: Supports the manager, usually in charge of bazaar and meal sheet entry.
- **Responsibilities**:
  - Updating daily breakfast/lunch/dinner meal entries for all members.
  - Recording daily bazaar shopping expenses.
  - Posting notices.
  - Viewing stocks and logging pantry transactions (buying rice/oil or logging daily usage).
  - Filing and resolving complaints.

### D. General Member
- **Accounts**: `member1@test.com`, `member2@test.com`, etc.
- **Role Summary**: Resident of the mess.
- **Responsibilities**:
  - Viewing their personal dashboard (shows live estimated rate and status).
  - Viewing the notices board.
  - Submitting complaints (e.g. Wi-Fi down, water plumbing leaks) and checking resolution status.
  - Checking pantry stock availability levels.
  - Viewing accounting invoices of closed months.

---

## 2. Setup & Room/Seat Configuration

Before starting daily operations, the Manager must configure the mess blueprint:

1. **Mess Settings**: Navigate to **Mess Settings** under user profile dropdown. Define the mess name and details.
2. **Rooms Setup**: Go to the **Rooms & Seats** tab. Create rooms by entering Room Numbers (e.g., Room 101, Room 102).
3. **Seats Setup**: For each room, add Seats (e.g., Seat 101-A, Seat 101-B).
4. **Visual Seat Grid**:
   - Red seats represent **occupied** spaces. Hovering/clicking lists the occupant.
   - Green seats represent **vacant** spaces, ready for member assignment.

---

## 3. Member Directory & Status Management

Managers handle room allocation under the **Members** tab:

1. **Adding Members**: Input their name, phone, email, and choose a vacant seat from the dynamically populated dropdown.
2. **Occupancy Automations**: Assigning a seat automatically flips its status from vacant (green) to occupied (red) inside the database.
3. **Deactivating Members**: If a member leaves or goes inactive (e.g., semester break):
   - Set status to **Inactive**.
   - Their seat is automatically released and made vacant, and they are omitted from future daily meal sheets initialization.
4. **Deleting Members**: Soft-deletes the member and automatically releases their seat. Their historical meal records remain preserved.

---

## 4. Daily Meals Tracking & Guest Meals

Daily meals logging supports decimal values for flexibility:

1. **Eager Loading**: Click **Daily Meals**. A date picker lets you browse sheets. Visiting a new date automatically initializes a sheet.
2. **Default Values**: Daily sheets pre-populate active members with `1.0` meals (breakfast, lunch, dinner) to save input time.
3. **Increments**: Adjust entries using `+` or `-` buttons in increments of `0.5`. This accommodates custom student schedules (e.g., half-meals, guest entries).
4. **Guest Meals**: Log guests directly inside the member's row under `Guest Breakfast`, `Guest Lunch`, and `Guest Dinner`. Guest costs accumulate directly to the hosting member's balance.
5. **Locking Sheets**: Once a day concludes, the Manager can click **Lock Sheet** to freeze entries. This prevents tampering or retroactive changes.

---

## 5. Bazaar & Expenses Recording

Log shopping receipts under **Bazaar & Expenses**:

1. **Adding Categories**: Custom expense categories can be registered (e.g., "WiFi ISP", "Helper Salary").
2. **Logging Expenses**: Log purchases by inputting Category, Amount, Date, Filer description, and selecting the member who paid.
3. **Bazaar vs General Expenses**:
   - Expenses categorized as **Daily Bazaar** count towards the meal rate calculations.
   - Other expenses (rent, utilities) are shared bills.

---

## 6. Deposits Collection & Ledger

Record deposit cash flows under **Deposits**:

1. **Add Deposit**: When a member pays their monthly advance or utility share:
   - Go to **Deposits** tab.
   - Input the member, BDT amount, date, payment method (Cash, bKash, Nagad, etc.), and optional reference/trxID.
2. **Impact**: Deposits increase the member's personal credit balance.

---

## 7. Monthly closing & Calculations

At the end of each month, the Manager triggers the **Monthly Closing** under **Accounting**:

### A. Live Calculations (Projected)
Before closing, the dashboard shows real-time projections:
- $\text{Total Expenses} = \text{Sum of all Bazaar expenses inside the month}$
- $\text{Total Meals} = \text{Sum of all eaten meals (members + guests) inside the month}$
- $\text{Meal Rate} = \frac{\text{Total Expenses}}{\text{Total Meals}}$
- $\text{Member Balance} = (\text{Deposits Paid} + \text{Bazaar Paid}) - (\text{Meals Eaten} \times \text{Meal Rate})$

### B. Triggering Closing
1. Go to **Accounting**, select the month, and click **Close Month**.
2. **Lockout**: The system automatically toggles all daily meal sheets for that month to `closed` (locked).
3. **Static snapshot compile**: The system computes final rate and balances, and saves them to a static `dues` table. This acts as an immutable historical invoice.
4. **Download / Print**: Click **View Invoice** on any closed month to open a print-ready billing sheet for notice boards.

---

## 8. Notices, Complaints & Pantry Stock

1. **Notices**: Managers publish bulletins. Pinned notices glow and display as a banner on everyone's dashboard.
2. **Complaints**:
   - Members log issues.
   - Managers update status (Pending $\rightarrow$ In Progress $\rightarrow$ Resolved/Rejected) and write resolution notes.
3. **Pantry Stock**:
   - Register items (e.g., "Miniket Rice", "Soybean Oil").
   - Restock (`in`) records purchase quantities and unit prices.
   - Consume (`out`) subtracts ingredient weights.
   - **Limit Validation**: The system prevents logging consumption that exceeds available stock.
