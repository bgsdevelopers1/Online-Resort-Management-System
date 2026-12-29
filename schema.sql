-- Online Resort Management System (ORMS)
-- Cloudflare D1 (SQLite) Schema & Seed Data
-- Note: Do NOT wrap in BEGIN TRANSACTION / COMMIT; Cloudflare D1 manages transactions automatically.

CREATE TABLE IF NOT EXISTS room_list (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    type TEXT NOT NULL CHECK (type IN ('Single', 'Double', 'Family', 'Suite', 'Deluxe')),
    description TEXT NOT NULL DEFAULT '',
    price REAL NOT NULL DEFAULT 0 CHECK (price >= 0),
    image_path TEXT NOT NULL DEFAULT '',
    status INTEGER NOT NULL DEFAULT 1 CHECK (status IN (0, 1)),
    delete_flag INTEGER NOT NULL DEFAULT 0 CHECK (delete_flag IN (0, 1)),
    date_created TEXT NOT NULL DEFAULT (datetime('now')),
    date_updated TEXT DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS activity_list (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    description TEXT NOT NULL DEFAULT '',
    status INTEGER NOT NULL DEFAULT 1 CHECK (status IN (0, 1)),
    image_path TEXT NOT NULL DEFAULT '',
    delete_flag INTEGER NOT NULL DEFAULT 0 CHECK (delete_flag IN (0, 1)),
    date_created TEXT NOT NULL DEFAULT (datetime('now')),
    date_updated TEXT DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS reservation_list (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    code TEXT NOT NULL UNIQUE,
    room_id INTEGER NOT NULL,
    check_in TEXT NOT NULL,
    check_out TEXT NOT NULL CHECK (check_out > check_in),
    fullname TEXT NOT NULL,
    contact TEXT NOT NULL,
    email TEXT NOT NULL,
    address TEXT NOT NULL,
    status INTEGER NOT NULL DEFAULT 0 CHECK (status IN (0, 1, 2)),
    date_created TEXT NOT NULL DEFAULT (datetime('now')),
    date_updated TEXT DEFAULT NULL,
    FOREIGN KEY (room_id) REFERENCES room_list(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS message_list (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    fullname TEXT NOT NULL,
    contact TEXT NOT NULL,
    email TEXT NOT NULL,
    message TEXT NOT NULL,
    status INTEGER NOT NULL DEFAULT 0 CHECK (status IN (0, 1)),
    date_created TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS system_info (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    meta_field TEXT NOT NULL UNIQUE,
    meta_value TEXT NOT NULL DEFAULT ''
);

CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    firstname TEXT NOT NULL,
    middlename TEXT DEFAULT NULL,
    lastname TEXT NOT NULL,
    username TEXT NOT NULL UNIQUE,
    password TEXT NOT NULL,
    avatar TEXT DEFAULT NULL,
    last_login TEXT DEFAULT NULL,
    type INTEGER NOT NULL DEFAULT 2 CHECK (type IN (1, 2)),
    status INTEGER NOT NULL DEFAULT 1 CHECK (status IN (0, 1)),
    date_added TEXT NOT NULL DEFAULT (datetime('now')),
    date_updated TEXT DEFAULT NULL
);

-- Indexes for common filters & lookups
CREATE INDEX IF NOT EXISTS idx_room_active ON room_list (delete_flag, status, name);
CREATE INDEX IF NOT EXISTS idx_activity_active ON activity_list (delete_flag, status, name);
CREATE INDEX IF NOT EXISTS idx_reservation_room_dates ON reservation_list (room_id, status, check_in, check_out);
CREATE INDEX IF NOT EXISTS idx_reservation_status_created ON reservation_list (status, date_created);
CREATE INDEX IF NOT EXISTS idx_message_status_created ON message_list (status, date_created);

-- Seed system configuration
INSERT OR IGNORE INTO system_info (meta_field, meta_value) VALUES
('name', 'Online Resort Management System'),
('short_name', 'ORMS'),
('logo', 'uploads/logo-1641604371.png'),
('user_avatar', 'dist/img/no-image-available.png'),
('cover', 'uploads/cover-1641604371.png'),
('email', 'reservations@azurecoveresort.com'),
('contact', '+91 98765 43210 / +91 80 4123 4567'),
('from_time', '09:00'),
('to_time', '21:30'),
('address', '14 Coastal Palm Boulevard, North Beach Road, Goa 403516');

-- Seed users (bcrypt hashes generated via PHP password_hash PASSWORD_BCRYPT)
-- Admin: admin / Admin@12345
-- Staff: cblake / Staff@12345
INSERT OR IGNORE INTO users (id, firstname, middlename, lastname, username, password, avatar, last_login, type, status, date_added, date_updated) VALUES
(1, 'Administrator', NULL, 'Admin', 'admin', '$2y$10$g8FfYUxT.ZWOvdIEr3Qqd.rzv7TVKCsrXa/rziUJYSsTA8fxOHCva', 'uploads/avatar-1.png', NULL, 1, 1, '2026-12-01 09:00:00', NULL),
(2, 'Claire', NULL, 'Blake', 'cblake', '$2y$10$aJ3H5D8wCc7IJTpmanx0k.li4WaAlirBGFVRntuhDcpLQwpp3S6ry', 'uploads/avatar-5.png', NULL, 2, 1, '2026-12-05 10:30:00', NULL);

-- Seed rooms
INSERT OR IGNORE INTO room_list (id, name, type, description, price, image_path, status, delete_flag, date_created, date_updated) VALUES
(1, 'Room 101', 'Single', '&lt;p&gt;A serene garden-view single room designed for solo travelers seeking coastal comfort. Includes a plush queen bed, air conditioning, high-speed Wi-Fi, rain shower, minibar, and private balcony overlooking the tropical courtyard.&lt;/p&gt;', 1800.00, 'uploads/rooms/1.png', 1, 0, '2026-12-01 10:00:00', NULL),
(2, 'Room 102', 'Double', '&lt;p&gt;Spacious ocean-breeze double room ideal for couples. Features two twin beds or a king bed setup, private sea-facing veranda, smart TV, complimentary breakfast, and direct walkway access to the main infinity pool.&lt;/p&gt;', 3200.00, 'uploads/rooms/2.png', 1, 0, '2026-12-01 10:05:00', NULL),
(3, 'Room 103', 'Family', '&lt;p&gt;Our signature family suite comfortably accommodates up to five guests with interconnecting sleeping areas, lounge seating, kitchenette nook, two modern bathrooms, and panoramic palm-grove views.&lt;/p&gt;', 4800.00, 'uploads/rooms/3.png', 1, 0, '2026-12-01 10:10:00', NULL),
(4, 'Room 104', 'Double', '&lt;p&gt;Poolside double retreat with minimalist coastal interiors, blackout curtains, ergonomic work desk, espresso maker, and evening turndown service. Perfect for leisure getaways and relaxed workcations.&lt;/p&gt;', 2900.00, 'uploads/rooms/4.png', 1, 0, '2026-12-01 10:15:00', NULL),
(5, 'Room 105', 'Suite', '&lt;p&gt;Luxury beachfront suite featuring floor-to-ceiling glass doors, private plunge deck, soaking tub, priority activity bookings, and complimentary sunset refreshments delivered right to your terrace.&lt;/p&gt;', 6200.00, 'uploads/rooms/5.png', 1, 0, '2026-12-01 10:20:00', NULL);

-- Seed activities
INSERT OR IGNORE INTO activity_list (id, name, description, status, image_path, delete_flag, date_created, date_updated) VALUES
(1, 'Jet Skiing', '&lt;p&gt;Feel the rush across turquoise waters on our guided jet-ski sessions. Certified instructors provide full safety gear and a brief orientation before you glide along the scenic resort bay.&lt;/p&gt;', 1, 'uploads/activitys/1.png', 0, '2026-12-01 11:00:00', NULL),
(2, 'Snorkeling', '&lt;p&gt;Explore vibrant coral gardens and schools of tropical fish just minutes from the shoreline. All snorkeling masks, fins, life vests, and underwater photo tips are included in every tour.&lt;/p&gt;', 1, 'uploads/activitys/2.png', 0, '2026-12-01 11:05:00', NULL),
(3, 'Scuba Diving', '&lt;p&gt;Discover deeper reef walls with our PADI-certified dive masters. Suitable for both first-time discover dives and licensed divers seeking guided morning boat excursions.&lt;/p&gt;', 1, 'uploads/activitys/3.png', 0, '2026-12-01 11:10:00', NULL),
(4, 'Island Hopping', '&lt;p&gt;Spend a full sunny afternoon cruising between secluded coves and white-sand islets. Includes chilled drinks, coastal barbecue lunch, swimming stops, and golden-hour return sail.&lt;/p&gt;', 1, 'uploads/activitys/4.png', 0, '2026-12-01 11:15:00', NULL);

-- Seed reservations (current/future dates)
INSERT OR IGNORE INTO reservation_list (id, code, room_id, check_in, check_out, fullname, contact, email, address, status, date_created, date_updated) VALUES
(1, '202612-0001', 2, '2027-01-05', '2027-01-08', 'John D Smith', '+91 98201 11223', 'jsmith@sample.com', '42 Marine Drive, Mumbai, Maharashtra', 1, '2026-12-26 10:15:00', '2026-12-27 12:00:00'),
(2, '202612-0002', 3, '2027-01-12', '2027-01-15', 'Mark Cooper', '+91 98450 66778', 'mcooper@sample.com', '18 Indiranagar 100ft Rd, Bengaluru, Karnataka', 1, '2026-12-27 14:20:00', '2026-12-28 09:45:00'),
(3, '202612-0003', 5, '2027-01-20', '2027-01-22', 'Ananya Sharma', '+91 98111 33445', 'ananya.sharma@sample.com', '7 Vasant Vihar, New Delhi', 0, '2026-12-29 08:30:00', NULL);

-- Seed inquiries
INSERT OR IGNORE INTO message_list (id, fullname, contact, email, message, status, date_created) VALUES
(1, 'Rohan Mehta', '+91 97654 22110', 'rohan.mehta@sample.com', 'Hello, do you offer airport pickup transfers from North Goa airport for family suite bookings?', 0, '2026-12-28 16:40:00'),
(2, 'Priya Nair', '+91 94471 88990', 'priya.nair@sample.com', 'Can we schedule a private sunset Island Hopping trip for a group of 6 guests in mid-January?', 1, '2026-12-27 11:10:00');
