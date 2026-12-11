# LankaTravel – verification and operating guide

## Latest verification

**Run date:** 2026-12-09  
**Environment:** Windows XAMPP, PHP 8.2.12, MariaDB 10.4.32, Apache on localhost, Node.js 24.19.0  
**Target:** `http://localhost/LankaTravel`  
**Database isolation:** Write tests ran only against the disposable clone `lankatravel_validation_20261209_2015`; the original `lankatravel_db` was not used for test bookings.

| Check | Result | Evidence |
|---|---|---|
| Startup | PASS | Local application became ready and served the homepage over HTTP |
| PHP syntax | PASS | `php -l` passed on all 45 PHP files |
| JavaScript syntax | PASS | `node --check assets/js/app.js` |
| CLI application/schema check | PASS | `php test.php`; 82 checks passed, 0 failed, against the disposable database |
| Node integration suite | PASS | Exit code 0; 8 tests total, 7 passed, 0 failed, 1 intentional safety-guard skip |
| Booking and ticket flow | PASS | Disposable-database registration, invalid/valid login, seat booking, ticket persistence and public ticket verification |
| Page and endpoint checks | PASS | 15 public page/search probes returned HTTP 200; all 45 PHP endpoints returned without 5xx or PHP error output |
| Local photo delivery | PASS | All 32 local JPG files returned HTTP 200 with `image/jpeg` content type |
| Browser checks | PASS | Integrated browser rendered Home, Bus, Train and Destinations; destination page displayed all 25 district entries. Previous browser inspection loaded all destination and transport card images and checked photo credits. |
| 100-user read-only load | PASS, capacity warning | 100 virtual users for 15 seconds: 3,885 requests, all HTTP 200, 0 failures; 222.08 requests/second; p50 261 ms, p95 538 ms, max 9,340 ms. Apache logged `AH00326: Server ran out of threads to serve requests` during the run; investigate capacity before production use. |
| Removed features/schema | PASS | Bus/Train only; removed payment, passenger tracking, GPS and Van/Car endpoints/tables confirmed absent |
| District guide | PASS | 25 districts across all 9 provinces, with one local image per district |
| Empty files | PASS | No zero-byte project files found |
| Browser/infra tooling | PARTIAL | Node.js is available. `docker info` reports the Docker daemon unavailable. Standalone Playwright browser download previously failed with `ECONNRESET` and `ENOTFOUND cdn.playwright.dev`; integrated browser smoke checks were used. |
| Test cleanup | PASS | Disposable validation database dropped after testing; original `lankatravel_db` retained with 5 users, 0 trips and 0 bookings. Session-started Apache and MariaDB processes stopped. |

The earlier cleanup removed 8 unsupported vehicles, 2 routes, 10 schedules and 54 seats; no user or booking records were deleted. A pre-cleanup SQL backup is saved at `C:\Users\Sameel\.copilot\session-state\e9a5a7df-7760-49be-8242-4694cade76a3\files\lankatravel_db_pre_vehicle_cleanup_20261209_175808.sql`. The HTTP checks also confirmed removed legacy URLs return 404, `test.php` is CLI-only, and direct access to shared `includes/` files is denied.

During repeatability checks, the booking test initially reused a phone number and chose a seat without checking whether it was disabled. The test fixture now generates a unique phone number, handles both existing-trip and schedule search results, and selects only an available seat; the complete suite then passed. No production source changes were needed for this test issue.

## Run locally

1. Install XAMPP with PHP 8+, MariaDB/MySQL, Apache, and PHP extensions `pdo_mysql`, `mbstring`, `json`, and `openssl`.
2. Put the `LankaTravel` folder under `C:\xampp\htdocs\LankaTravel`.
3. Start Apache and MySQL in the XAMPP Control Panel.
4. For a new database, import `database/lankatravel_db.sql` through phpMyAdmin.
5. For an existing database, **back it up first**. If it still has payment/GPS schema, run `database/remove_legacy_features.sql` once, then run `database/remove_non_bus_train_categories.sql` in phpMyAdmin. The second migration permanently removes unsupported-category routes, vehicles, schedules, trips, seats and linked booking records. Finally, run `database/add_sri_lanka_destinations.sql` to add or refresh the landmark guide for all 25 districts.
6. Copy `config/local.php.example` to `config/local.php` and set DB host, port, database name, user and password for the local installation.
7. Open `http://localhost/LankaTravel/`.
8. Run the CLI health/schema checks from the project folder:

   ```powershell
   C:\xampp\php\php.exe .\test.php
   ```

   The command exits `0` only when PHP requirements, required/removed feature files, database tables, the supported transport categories/types and removed payment/GPS schema match the current project. It is CLI-only and intentionally returns 404 in a browser.

## Main website flows

### Passenger

1. Register an account or sign in.
2. Search for a Bus or Train by origin, destination, date and passenger count.
3. Choose an available service and select the required seats.
4. Confirm the booking. The signed-in passenger profile supplies the name and phone; no separate passenger prompt or payment step appears.
5. Open **My Bookings** and view the QR ticket.
6. Edit account details in **My Profile**. Login, registration and password reset forms have password show/hide controls.

### Owner

1. Sign in with an owner account.
2. Submit a Bus or Train vehicle for approval.
3. Create a route of the matching category.
4. After approval, create a schedule with time, fare and operating days.
5. Check published services and bookings in the owner dashboard.

### Driver and administrator

- Drivers use **Assigned Trips** and **Trip Controls** to start or finish assigned trips. No location permission or GPS tracking is used.
- Super Admin can manage users, companies, vehicles, routes, schedules, bookings, complaints and settings, approve vehicles, assign drivers, and view system health.

## Manual browser checklist

- [ ] Login with a valid passenger account; confirm the passenger dashboard opens.
- [ ] Toggle password visibility on login, registration and reset forms.
- [ ] Search an active Bus schedule and an active Train schedule; verify route, date and seat availability.
- [ ] Submit a booking only against a disposable test trip/account. Confirm profile details, booking status and ticket/QR, then verify the seat is no longer available.
- [ ] Try an unsupported transport type; the search must reject it and retain only Bus/Train results.
- [ ] As an owner, verify a vehicle and route of mismatched categories cannot be scheduled together.
- [ ] As a driver, start and finish a test trip; verify state changes without GPS prompts.
- [ ] Confirm unsupported transport, payment, passenger tracking and GPS URLs are absent.
- [ ] Open the destination guide and photo credits; verify all 25 district photos and their credits display.
- [ ] Confirm unauthenticated users cannot access passenger, owner, driver or admin protected features.

## Known limits / not production-certified

- The complete booking and ticket flow was executed only on the disposable database clone. Concurrent seat-contention behavior was not stress-tested.
- The 100-user run covered read-only page and search requests for 15 seconds on local XAMPP. All requests succeeded, but Apache logged a worker-thread capacity warning; this is not a production-capacity certification.
- Standalone Playwright browser installation failed because the browser-download connection reset and then DNS resolution failed. Integrated browser checks covered the main public pages, but not every browser interaction.
- The HTTP sweep requests protected role pages without role-specific browser sessions; owner/driver/admin CRUD actions were not submitted during this run.
- Password reset email delivery depends on local SMTP/PHP mail configuration.
- Verify operator authorization, actual schedules/fares, cancellation rules, HTTPS, production secrets and backup/restore before deployment.
- Ticket printing uses the browser's **Print / Save as PDF**; the app does not generate server-side PDFs.
