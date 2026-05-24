-- ═════════════════════════════════════════════════════════════════════
-- EVENT REGISTRATION SYSTEM DATABASE
-- FINAL FIXED VERSION
-- ═════════════════════════════════════════════════════════════════════

SET FOREIGN_KEY_CHECKS = 0;

DROP DATABASE IF EXISTS event_registration_db;

SET FOREIGN_KEY_CHECKS = 1;

CREATE DATABASE event_registration_db;
USE event_registration_db;

-- ═════════════════════════════════════════════════════════════════════
-- USERS TABLE
-- ═════════════════════════════════════════════════════════════════════
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,

    username VARCHAR(50) NOT NULL UNIQUE,

    email VARCHAR(100) NOT NULL UNIQUE,

    password VARCHAR(255) NOT NULL,

    full_name VARCHAR(100) NOT NULL,

    phone VARCHAR(20) DEFAULT NULL,

    role ENUM(
        'admin',
        'user'
    ) DEFAULT 'user',

    status ENUM(
        'active',
        'inactive',
        'suspended'
    ) DEFAULT 'active',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
);

-- ═════════════════════════════════════════════════════════════════════
-- CATEGORIES TABLE
-- FIXED: use "name" instead of category_name
-- ═════════════════════════════════════════════════════════════════════
CREATE TABLE categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(100) NOT NULL,

    description TEXT DEFAULT NULL,

    color VARCHAR(20) DEFAULT '#1A6E6E',

    icon VARCHAR(50) DEFAULT 'calendar',

    status ENUM(
        'active',
        'inactive'
    ) DEFAULT 'active',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
);

-- ═════════════════════════════════════════════════════════════════════
-- EVENTS TABLE
-- ═════════════════════════════════════════════════════════════════════
CREATE TABLE events (
    event_id INT AUTO_INCREMENT PRIMARY KEY,

    category_id INT DEFAULT NULL,

    title VARCHAR(200) NOT NULL,

    description TEXT DEFAULT NULL,

    event_date DATE NOT NULL,

    start_time TIME DEFAULT NULL,

    end_time TIME DEFAULT NULL,

    location VARCHAR(255) NOT NULL,

    capacity INT DEFAULT 0,

    status ENUM(
        'scheduled',
        'ongoing',
        'completed',
        'cancelled'
    ) DEFAULT 'scheduled',

    registration_deadline DATE DEFAULT NULL,

    image_url VARCHAR(255) DEFAULT NULL,

    contact_person VARCHAR(100) DEFAULT NULL,

    contact_email VARCHAR(100) DEFAULT NULL,

    contact_phone VARCHAR(20) DEFAULT NULL,

    created_by INT DEFAULT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_event_category
        FOREIGN KEY (category_id)
        REFERENCES categories(category_id)
        ON DELETE SET NULL,

    CONSTRAINT fk_event_creator
        FOREIGN KEY (created_by)
        REFERENCES users(user_id)
        ON DELETE SET NULL
);

-- ═════════════════════════════════════════════════════════════════════
-- REGISTRATIONS TABLE
-- FIXED: uses registered_at
-- ═════════════════════════════════════════════════════════════════════
CREATE TABLE registrations (
    registration_id INT AUTO_INCREMENT PRIMARY KEY,

    user_id INT NOT NULL,

    event_id INT NOT NULL,

    status ENUM(
        'pending',
        'confirmed',
        'cancelled',
        'waitlist'
    ) DEFAULT 'confirmed',

    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    cancelled_at TIMESTAMP NULL DEFAULT NULL,

    cancellation_reason TEXT DEFAULT NULL,

    payment_status ENUM(
        'unpaid',
        'paid',
        'refunded',
        'not_required'
    ) DEFAULT 'not_required',

    payment_amount DECIMAL(10,2) DEFAULT 0.00,

    notes TEXT DEFAULT NULL,

    qr_code VARCHAR(255) DEFAULT NULL,

    confirmation_code VARCHAR(100) DEFAULT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_registration_user
        FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE CASCADE,

    CONSTRAINT fk_registration_event
        FOREIGN KEY (event_id)
        REFERENCES events(event_id)
        ON DELETE CASCADE
);

-- ═════════════════════════════════════════════════════════════════════
-- ATTENDANCE TABLE
-- ═════════════════════════════════════════════════════════════════════
CREATE TABLE attendance (
    attendance_id INT AUTO_INCREMENT PRIMARY KEY,

    registration_id INT NOT NULL,

    event_id INT NOT NULL,

    user_id INT NOT NULL,

    check_in TIMESTAMP NULL DEFAULT NULL,

    check_out TIMESTAMP NULL DEFAULT NULL,

    status ENUM(
        'present',
        'absent',
        'late',
        'excused'
    ) DEFAULT 'absent',

    checked_in_by INT DEFAULT NULL,

    notes TEXT DEFAULT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_attendance_registration
        FOREIGN KEY (registration_id)
        REFERENCES registrations(registration_id)
        ON DELETE CASCADE,

    CONSTRAINT fk_attendance_event
        FOREIGN KEY (event_id)
        REFERENCES events(event_id)
        ON DELETE CASCADE,

    CONSTRAINT fk_attendance_user
        FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE CASCADE
);

-- ═════════════════════════════════════════════════════════════════════
-- SYSTEM LOGS TABLE
-- ═════════════════════════════════════════════════════════════════════
CREATE TABLE system_logs (
    log_id INT AUTO_INCREMENT PRIMARY KEY,

    user_id INT DEFAULT NULL,

    action VARCHAR(255) NOT NULL,

    entity_type VARCHAR(50) DEFAULT NULL,

    entity_id INT DEFAULT NULL,

    details TEXT DEFAULT NULL,

    ip_address VARCHAR(45) DEFAULT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_logs_user
        FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE SET NULL
);

-- ═════════════════════════════════════════════════════════════════════
-- NOTIFICATIONS TABLE
-- ═════════════════════════════════════════════════════════════════════
CREATE TABLE notifications (
    notification_id INT AUTO_INCREMENT PRIMARY KEY,

    user_id INT NOT NULL,

    event_id INT DEFAULT NULL,

    type ENUM(
        'registration',
        'reminder',
        'cancellation',
        'update',
        'announcement'
    ) DEFAULT 'announcement',

    title VARCHAR(200) NOT NULL,

    message TEXT NOT NULL,

    is_read BOOLEAN DEFAULT FALSE,

    read_at TIMESTAMP NULL DEFAULT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_notification_user
        FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE CASCADE,

    CONSTRAINT fk_notification_event
        FOREIGN KEY (event_id)
        REFERENCES events(event_id)
        ON DELETE SET NULL
);

-- ═════════════════════════════════════════════════════════════════════
-- SAMPLE USERS
-- PASSWORD = password123
-- ═════════════════════════════════════════════════════════════════════
INSERT INTO users (
    username,
    email,
    password,
    full_name,
    phone,
    role
)
VALUES
(
    'admin',
    'admin@system.com',
    '$2y$10$rTtbppDApK.c28cdigBgoe0Q1ZWVOyKEVkwnO5lYAkX6mBe4dKrUy',
    'System Administrator',
    '09171234567',
    'admin'
),  
(
    'student1',
    'student@test.com',
    '$2y$10$UmlN37jyEBY//z/rlUwkgugHH4nebikpquqC2wVYDv03Wjl5nGzyK',
    'John Doe',
    '09172345678',
    'user'
);

-- ═════════════════════════════════════════════════════════════════════
-- SAMPLE CATEGORIES
-- ═════════════════════════════════════════════════════════════════════
INSERT INTO categories (
    name,
    description,
    color,
    icon
)
VALUES
(
    'Workshop',
    'Technical workshops',
    '#1A6E6E',
    'school'
),
(
    'Seminar',
    'Educational seminars',
    '#B08D3A',
    'presentation'
),
(
    'Competition',
    'Coding competitions',
    '#E24B4A',
    'trophy'
);

-- ═════════════════════════════════════════════════════════════════════
-- SAMPLE EVENTS
-- ═════════════════════════════════════════════════════════════════════
INSERT INTO events (
    category_id,
    title,
    description,
    event_date,
    start_time,
    end_time,
    location,
    capacity,
    status,
    registration_deadline,
    contact_person,
    contact_email,
    created_by
)
VALUES
(
    1,
    'CodeIgniter 4 Workshop',
    'Learn CodeIgniter 4 basics',
    '2026-06-15',
    '09:00:00',
    '17:00:00',
    'Main Auditorium',
    50,
    'scheduled',
    '2026-06-10',
    'Admin',
    'admin@system.com',
    1
);

-- ═════════════════════════════════════════════════════════════════════
-- SAMPLE REGISTRATIONS
-- ═════════════════════════════════════════════════════════════════════
INSERT INTO registrations (
    user_id,
    event_id,
    status,
    registered_at,
    confirmation_code
)
VALUES
(
    2,
    1,
    'confirmed',
    NOW(),
    'CONF-001'
);

-- ═════════════════════════════════════════════════════════════════════
-- SAMPLE ATTENDANCE
-- ═════════════════════════════════════════════════════════════════════
INSERT INTO attendance (
    registration_id,
    event_id,
    user_id,
    check_in,
    status
)
VALUES
(
    1,
    1,
    2,
    NOW(),
    'present'
);

-- ═════════════════════════════════════════════════════════════════════
-- DONE
-- ═════════════════════════════════════════════════════════════════════
SELECT 'DATABASE IMPORT SUCCESSFUL' AS status;

UPDATE users 
SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'
WHERE email = 'student@test.com';