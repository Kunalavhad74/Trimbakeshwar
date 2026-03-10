<?php
require 'config.php';
if (file_exists(DB_FILE)) {
    echo "Database already exists.\n";
    exit;
}
$db = new PDO('sqlite:' . DB_FILE);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// users table (for future)
$db->exec("CREATE TABLE users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT,
    phone TEXT,
    role TEXT DEFAULT 'user',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);");

// darshan slots and tokens
$db->exec("CREATE TABLE darshan_slots (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT,
    start_time TEXT,
    end_time TEXT,
    capacity INTEGER,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);");

$db->exec("CREATE TABLE darshan_tokens (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    slot_id INTEGER,
    name TEXT,
    phone TEXT,
    token_no INTEGER,
    status TEXT DEFAULT 'waiting',
    issued_at DATETIME DEFAULT CURRENT_TIMESTAMP
);");

// pooja bookings
$db->exec("CREATE TABLE poojas (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT,
    description TEXT,
    price REAL DEFAULT 0
);");

$db->exec("CREATE TABLE pooja_bookings (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    pooja_id INTEGER,
    name TEXT,
    phone TEXT,
    slot_time TEXT,
    amount REAL,
    status TEXT DEFAULT 'booked',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);");

// rooms
$db->exec("CREATE TABLE rooms (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT,
    total INTEGER,
    price REAL
);");

$db->exec("CREATE TABLE room_bookings (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    room_id INTEGER,
    name TEXT,
    phone TEXT,
    checkin TEXT,
    checkout TEXT,
    amount REAL,
    status TEXT DEFAULT 'booked',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);");

// transport
$db->exec("CREATE TABLE vehicles (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    type TEXT,
    name TEXT,
    capacity INTEGER,
    price REAL
);");

$db->exec("CREATE TABLE transport_bookings (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vehicle_id INTEGER,
    name TEXT,
    phone TEXT,
    from_loc TEXT,
    to_loc TEXT,
    amount REAL,
    status TEXT DEFAULT 'booked',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);");

// seed some data
$db->exec("INSERT INTO darshan_slots (name, start_time, end_time, capacity) VALUES
    ('Morning Slot', '06:00', '09:00', 500),
    ('Afternoon Slot', '12:00', '15:00', 500),
    ('Evening Slot', '17:00', '20:00', 500);");
$db->exec("INSERT INTO poojas (name, description, price) VALUES
    ('Narayan Nagbali', 'Special ancestral rites', 2000),
    ('Kaal Sarp Pooja', 'Astrology-related ritual', 1500),
    ('Rudra Abhishek', 'Shiva Abhishek', 1000);");
$db->exec("INSERT INTO rooms (name, total, price) VALUES
    ('Dharmshala A', 20, 300),
    ('Guest House B', 10, 800);");
$db->exec("INSERT INTO vehicles (type, name, capacity, price) VALUES
    ('Jeep', 'Shared Jeep', 6, 200),
    ('Taxi', 'AC Taxi', 4, 800);");
echo "Database created and seeded.\n";
?>