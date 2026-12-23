# Booking Site — online booking for small shops

A one-page website with online booking for barbershops, salons, spas, dental and derma clinics, tutors, car washes, or any business that sells time slots. Built with plain PHP, MySQL and vanilla JavaScript, so it runs on any cheap shared hosting (Hostinger, Hostgator and similar) with no build step.

One codebase serves every client: you copy the folder and edit `config.php` (name, services, prices, hours, brand color, password).

## What it does

- Public page: business info, services and prices, opening hours, Messenger and Google Maps links.
- Booking form: customers pick a service, date and time; only free slots are offered.
- No double booking: a unique key on `(appt_date, appt_time)` makes MySQL reject the second booking, even if two people press "Book" at the same instant. `tests/race-test.sh` proves it (20 parallel requests, exactly 1 succeeds).
- Owner page at `/admin/`: password login, bookings by date, tap-to-call, cancel.
- Basic protection: server-side validation, prepared statements, escaped output, CSRF token on cancel, honeypot field against spam bots, session cookie set to HttpOnly.

## Files

| File | Job |
|---|---|
| `config.php` | Everything per client |
| `lib.php` | DB connection, escaping helper, slot calculation |
| `api.php` | `GET ?date=` lists free slots, `POST` books |
| `index.php`, `app.js`, `style.css` | Public page |
| `admin/index.php` | Owner page |
| `schema.sql` | The one table |
| `tests/race-test.sh` | Double-booking proof |

## Run it locally (XAMPP or Laragon)

1. Put the folder in `htdocs` (XAMPP) or `www` (Laragon).
2. In phpMyAdmin, create a database `booking` and import `schema.sql`.
3. Set the DB user and password in `config.php`.
4. Open `http://localhost/booking-site/`. Owner page: `/admin/` (password `changeme`).

Or without XAMPP: `php -S localhost:8000` inside the folder.

## Deploy for a client

1. Create the database and user in the hosting panel, import `schema.sql`.
2. Edit `config.php`: business details, services, hours, DB login, and a new admin password hash:
   `php -r "echo password_hash('their-password', PASSWORD_DEFAULT);"`
3. Upload the folder, turn on the free SSL certificate, point their domain at it.
4. Book a test slot, cancel it from `/admin/`, hand over the password.

Never leave the default `changeme` password on a live site.

## Known limits

- One booking per slot. A shop with 3 barbers needs a `staff` column added to the table and to the unique key.
- Cancel deletes the row, so there is no history of cancelled bookings.
- No email or SMS confirmation; the owner checks `/admin/`.
- No lockout after repeated wrong passwords.
