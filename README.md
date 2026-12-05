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

These are deliberate. They are the exercises below.

## Your turn: make it yours

Read every file before you touch anything. The PHP and JavaScript come to under 400 lines. If you can't explain a line, look it up until you can. Then add these yourself, in this order. Each one is a real feature a client will ask for and a story you can tell in an interview.

1. Multiple staff. Add a `staff` table, let the customer pick a barber, and change the unique key. Then run the race test again to prove it still holds.
2. Cancel without losing history. Keep cancelled rows but let the slot be booked again. Hint: MySQL treats NULLs as different values inside a unique key.
3. Login lockout. Lock the admin page for 15 minutes after 5 wrong passwords. Decide where to store the count and why a session alone won't work.
4. Notifications. Email the owner on each new booking (PHPMailer with Gmail SMTP) without making the customer wait if the email fails.
5. Customer self-cancel. Send the customer a link with a random token that cancels only their booking.
6. Blocked dates. Let the owner close a holiday from `/admin/`.

## What to say in an interview

"Two customers can try to book the same 10 AM slot at the same moment. Checking in PHP first and then inserting has a race window, so I let the database enforce it with a unique key and catch the duplicate-key error as a 409. I wrote a script that fires 20 parallel requests to prove only one wins."

Only say this after you have run the test yourself and can explain why the PHP check alone fails.

## Two more projects to build yourself (same stack, same idea)

- Order-ahead menu for carinderias, milk tea shops and bakeries: menu from config, cart in the browser, order saved to MySQL, owner screen showing new orders, GCash reference number field. Hard part to explain: the price comes from the server, never from the browser's cart.
- Water refilling station delivery orders: customers order gallons for delivery, the owner sees a route list for the day by barangay. You already know this business from the BePure POS work. Hard part: preventing the same order from being submitted twice (idempotency key).

## Selling it

Lucena has plenty of shops that take bookings through Messenger by hand. Show the owner a live demo with their name and prices already in `config.php`; that takes you five minutes and closes more than a pitch. Charge a setup fee plus a yearly fee that covers hosting, domain, SSL renewal and small changes. Put what is included in writing (number of changes, response time) so "small changes" doesn't turn into free work.
