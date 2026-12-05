CREATE TABLE IF NOT EXISTS bookings (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(80) NOT NULL,
    phone      VARCHAR(20) NOT NULL,
    service    VARCHAR(40) NOT NULL,
    appt_date  DATE        NOT NULL,
    appt_time  TIME        NOT NULL,
    created_at TIMESTAMP   NOT NULL DEFAULT CURRENT_TIMESTAMP,
    -- The database, not PHP, guarantees no double booking, even when two
    -- customers press "Book" at the same moment.
    UNIQUE KEY one_booking_per_slot (appt_date, appt_time)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
