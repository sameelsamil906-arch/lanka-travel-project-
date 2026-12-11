# LankaTravel – Sri Lankan Bus and Train Booking

LankaTravel is a PHP/MySQL transport booking app for bus and train schedules. It supports passenger accounts, route search, seat selection, immediate booking confirmation, QR tickets and role-based dashboards.

**Stack:** PHP 8+, MySQL/MariaDB, PDO, Bootstrap 5 and JavaScript.

## Requirements

- PHP 8.0+ (XAMPP recommended)
- MySQL 8.0+ or MariaDB 10.4+
- PHP extensions: `pdo_mysql`, `mbstring`, `json`, `openssl`
- Apache with `.htaccess` enabled
- Internet access for Bootstrap, Bootstrap Icons and QR-code assets

## XAMPP installation

1. Extract the `LankaTravel` folder into `C:\xampp\htdocs\LankaTravel`.
2. Start Apache and MySQL from XAMPP Control Panel.
3. Import `database/lankatravel_db.sql` in phpMyAdmin.
4. Copy `config/local.php.example` to `config/local.php`; adjust MySQL settings if needed.
5. Open `http://localhost/LankaTravel`.

Do not upload `config/local.php` to public source control. Change or remove demo accounts before deployment.

## Demo accounts

| Role | Email | Password |
|---|---|---|
| Super Admin | `admin@lankatravel.lk` | `Admin@12345` |
| Passenger | `passenger@example.com` | `Passenger@123` |
| Driver | `driver@example.com` | `Driver@123` |
| Vehicle Owner | `owner@example.com` | `Owner@123` |

## Application flows

### Passenger

- Register and log in with password hashing, CSRF protection and login-attempt lockout. Password fields include a show/hide control.
- Search bus and train schedules by route and date.
- Select seats and confirm directly. The signed-in passenger profile supplies the passenger name and phone; no extra prompt or payment step is shown.
- Bookings are confirmed immediately, seats are reserved, and a QR ticket is issued.
- Review bookings and print or save tickets from My Bookings.
- Edit the passenger profile or request a password reset code by email.

### Driver and vehicle owner

- Drivers can review assigned trips and start or finish a trip. Live GPS sharing and passenger tracking are disabled.
- Owners can submit buses/trains for approval, create bus/train routes and schedules, and review bookings.

### Super Admin

- Manage users, drivers, owners, companies, vehicles, routes, schedules, bookings, complaints and settings.
- Approve/reject vehicles, assign drivers and inspect system health.

## Booking behavior

Selecting seats and confirming creates a confirmed booking and ticket immediately; no payment is collected. Payment pages, payment APIs and GPS tracking files are not included. The supplied database schema and sample data contain only bus and train categories and have no payment, refund or GPS tables. For an existing database, back it up first; run `database/remove_legacy_features.sql` if the old payment/GPS schema is present, then run `database/remove_non_bus_train_categories.sql` to permanently remove unsupported categories and their associated data.

The ticket page shows a QR code containing a random ticket token. Use the browser's **Print → Save as PDF** to save a copy; a server-side PDF renderer is not bundled.

## Password reset email

The OTP flow uses PHP `mail()`. Configure SMTP/PHP mail on the local or hosted server. If mail is not configured, reset email will not be delivered; the application does not expose reset codes on screen.

## Testing

See [`TESTING.md`](TESTING.md) for the updated bus/train booking checklist.

## Before production launch

- Replace demo accounts and sample route/schedule data.
- Configure HTTPS, production database credentials, SMTP, backups, log rotation and monitoring.
- Verify official timetables, fares, route permissions, operator contracts and cancellation policies.
- Perform security, concurrency and real-device testing.

## XAMPP notes

- The local example configuration uses MySQL port 3307; set `DB_PORT` in `config/local.php` if your XAMPP installation uses another port.
- Search results come from database routes, schedules, vehicles and seats. Sample inventory is for local testing only.
