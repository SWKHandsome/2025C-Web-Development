-- Run this script inside MySQL (e.g. via XAMPP's phpMyAdmin) to set up the campus inventory database.
DROP DATABASE IF EXISTS campus_inventory;
CREATE DATABASE campus_inventory CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE campus_inventory;

CREATE TABLE students (
    student_id        VARCHAR(20)  PRIMARY KEY,
    name              VARCHAR(120) NOT NULL,
    program           VARCHAR(160) NOT NULL,
    year_label        VARCHAR(20)  NOT NULL,
    email             VARCHAR(160) NOT NULL UNIQUE,
    phone             VARCHAR(40)  NOT NULL,
    address           VARCHAR(255) NOT NULL,
    locker            VARCHAR(40)  NOT NULL,
    preferred_carrier VARCHAR(40)  DEFAULT NULL,
    emergency_contact VARCHAR(160) DEFAULT NULL,
    id_valid_till     DATE         DEFAULT NULL,
    password_hash     VARCHAR(255) NOT NULL
);

CREATE TABLE admins (
    admin_id      VARCHAR(20)  PRIMARY KEY,
    name          VARCHAR(120) NOT NULL,
    role          VARCHAR(160) NOT NULL,
    email         VARCHAR(160) NOT NULL UNIQUE,
    phone         VARCHAR(40)  NOT NULL,
    extension     VARCHAR(20)  DEFAULT NULL,
    office        VARCHAR(120) NOT NULL,
    shift         VARCHAR(80)  NOT NULL,
    password_hash VARCHAR(255) NOT NULL
);

CREATE TABLE packages (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    tracking_number VARCHAR(40)  NOT NULL UNIQUE,
    carrier         VARCHAR(60)  NOT NULL,
    logo_url        VARCHAR(255) NOT NULL,
    arrived_at      DATETIME     NOT NULL,
    status          VARCHAR(40)  NOT NULL,
    status_note     VARCHAR(255) NOT NULL,
    recipient_id    VARCHAR(20)  NOT NULL,
    storage_area    VARCHAR(80)  NOT NULL,
    pickup_time     DATETIME     DEFAULT NULL,
    expires_at      DATE         NOT NULL,
    received_by     VARCHAR(120) DEFAULT NULL,
    shelf_life_days INT          NOT NULL DEFAULT 180,
    documents_json  TEXT,
    CONSTRAINT fk_packages_student FOREIGN KEY (recipient_id) REFERENCES students(student_id)
        ON DELETE CASCADE
);

CREATE TABLE lost_items (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    code           VARCHAR(20)  NOT NULL UNIQUE,
    name           VARCHAR(160) NOT NULL,
    photo_url      VARCHAR(255) NOT NULL,
    found_location VARCHAR(160) NOT NULL,
    found_at       DATETIME     NOT NULL,
    status         VARCHAR(40)  NOT NULL,
    expires_at     DATE         NOT NULL,
    note           VARCHAR(255) NOT NULL
);

INSERT INTO students (student_id, name, program, year_label, email, phone, address, locker, preferred_carrier, emergency_contact, id_valid_till, password_hash)
VALUES
('STU-2025-105', 'Ng Kee Xin', 'Bachelor of Information Systems', 'Year 2', 'nkx105@campus.edu.my', '+60 12-456 7789', 'Kolej Mawar, Block C, Room 321', 'Locker 18B', 'Shopee', 'Tan Hui Ning (+60 12-998 2211)', '2028-12-31', '$2y$12$pmwXft9VEK/TZx8TSRqnWuwHgvvPCPe.8KOyWlyIk.pCRWFxg.coG');

INSERT INTO admins (admin_id, name, role, email, phone, extension, office, shift, password_hash)
VALUES
('ADM-0088', 'Puan Siti Aisyah', 'Campus Logistics Lead', 'siti.aisyah@campus.edu.my', '+60 17-333 9090', '6102', 'Student Centre, Room 4A', '08:00 AM - 05:00 PM', '$2y$12$4JASrl01SKn6Eq1Ve4R3yO5R8yTgbbQF3DVtG5dqUrqX6Loi12pAC');

INSERT INTO packages (tracking_number, carrier, logo_url, arrived_at, status, status_note, recipient_id, storage_area, pickup_time, expires_at, received_by, shelf_life_days, documents_json)
VALUES
('LMY105873452MY', 'Lalamove', 'https://logo.clearbit.com/lalamove.com', '2025-12-20 09:45:00', 'Awaiting Pickup', 'Ready at Parcel Hub counter', 'STU-2025-105', 'Rack B3', NULL, '2026-06-20', NULL, 180, '["Delivery Slip"]'),
('SPD998712456MY', 'Shopee', 'https://logo.clearbit.com/shopee.com', '2025-12-10 16:20:00', 'Collected', 'Verified with student ID', 'STU-2025-105', 'Locker C1', '2025-12-12 12:05:00', '2026-06-10', 'Staff 021', 180, '["Delivery Slip","Student Card"]'),
('PXL56332890MY', 'Pos Laju', 'https://logo.clearbit.com/pos.com.my', '2025-11-02 08:55:00', 'Overdue', 'Reach out to student before disposal', 'STU-2025-105', 'Cold Room', NULL, '2026-05-02', NULL, 180, '["Delivery Slip"]'),
('LZD77456123MY', 'Lazada', 'https://logo.clearbit.com/lazada.com', '2025-12-21 15:10:00', 'In Transit to Campus', 'Dispatcher arriving before 5 PM', 'STU-2025-105', 'Incoming Zone', NULL, '2026-06-21', NULL, 180, '["Digital Proof"]'),
('SPD11223344MY', 'Shopee', 'https://logo.clearbit.com/shopee.com', '2025-12-01 13:30:00', 'Awaiting Pickup', 'Temperature sensitive item', 'STU-2025-105', 'Chiller A2', NULL, '2026-05-30', NULL, 150, '["Delivery Slip","Student Card"]');

INSERT INTO lost_items (code, name, photo_url, found_location, found_at, status, expires_at, note)
VALUES
('LF-2031', 'MacBook Air (Silver)', 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=600&q=80', 'Library Quiet Zone, Level 3', '2025-12-19 14:10:00', 'Awaiting Claim', '2026-03-19', 'Case has astronomy stickers'),
('LF-1988', 'Black Wallet', 'https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=600&q=80', 'Cafeteria Counter', '2025-12-05 18:33:00', 'Claimed', '2026-03-05', 'Returned with signature log'),
('LF-2050', 'Sports Bottle', 'https://images.unsplash.com/photo-1514996937319-344454492b37?auto=format&fit=crop&w=600&q=80', 'Gym Hall B', '2025-12-21 07:20:00', 'Awaiting Claim', '2026-03-21', 'Blue bottle with name "Daniel"'),
('LF-1920', 'Earbuds (White)', 'https://images.unsplash.com/photo-1517511620798-cec17d428bc0?auto=format&fit=crop&w=600&q=80', 'Lecture Hall 2', '2025-11-28 09:00:00', 'Overdue', '2026-02-28', 'Will be donated if unclaimed');
