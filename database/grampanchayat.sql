-- ग्रामपंचायत व्यवस्थापन प्रणाली - ठिकपुरली, राधानगरी
-- Grampachayat Management System - Thikpurli, Radhanagri
-- Database Schema

-- Create Database
CREATE DATABASE IF NOT EXISTS grampanchayat_thikpurli CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE grampanchayat_thikpurli;

-- Table 1: users - User Authentication
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(200) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    phone VARCHAR(15) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'citizen', 'officer') DEFAULT 'citizen',
    village_id VARCHAR(50),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table 2: citizens - Citizen Information
CREATE TABLE citizens (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    aadhar_number VARCHAR(12) UNIQUE,
    address TEXT,
    village_section VARCHAR(100),
    gender ENUM('male', 'female', 'other') NOT NULL,
    date_of_birth DATE,
    occupation VARCHAR(100),
    family_members INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table 3: complaints - Grievance Management
CREATE TABLE complaints (
    id INT PRIMARY KEY AUTO_INCREMENT,
    citizen_id INT,
    complaint_type VARCHAR(100) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    location VARCHAR(255),
    priority ENUM('high', 'medium', 'low') DEFAULT 'medium',
    status ENUM('pending', 'in_progress', 'resolved', 'rejected') DEFAULT 'pending',
    attachment VARCHAR(255),
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    resolved_at TIMESTAMP NULL,
    admin_remarks TEXT,
    FOREIGN KEY (citizen_id) REFERENCES citizens(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table 4: schemes - Government Schemes
CREATE TABLE schemes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    scheme_name_mr VARCHAR(255) NOT NULL,
    scheme_name_en VARCHAR(255) NOT NULL,
    description_mr TEXT,
    description_en TEXT,
    eligibility TEXT,
    benefits TEXT,
    documents_required TEXT,
    start_date DATE,
    end_date DATE,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table 5: scheme_applications - Scheme Applications
CREATE TABLE scheme_applications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    scheme_id INT,
    citizen_id INT,
    application_number VARCHAR(50) UNIQUE NOT NULL,
    application_status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    processed_at TIMESTAMP NULL,
    admin_remarks TEXT,
    documents TEXT,
    FOREIGN KEY (scheme_id) REFERENCES schemes(id) ON DELETE CASCADE,
    FOREIGN KEY (citizen_id) REFERENCES citizens(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table 6: notices - Announcements & Notices
CREATE TABLE notices (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title_mr VARCHAR(255) NOT NULL,
    title_en VARCHAR(255) NOT NULL,
    content_mr TEXT,
    content_en TEXT,
    notice_type ENUM('general', 'urgent', 'event', 'meeting') DEFAULT 'general',
    attachment VARCHAR(255),
    published_by INT,
    published_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT true,
    FOREIGN KEY (published_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table 7: events - Village Events
CREATE TABLE events (
    id INT PRIMARY KEY AUTO_INCREMENT,
    event_name_mr VARCHAR(255) NOT NULL,
    event_name_en VARCHAR(255) NOT NULL,
    description_mr TEXT,
    description_en TEXT,
    event_date DATE NOT NULL,
    event_time TIME,
    location VARCHAR(255),
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table 8: gallery - Photo Gallery
CREATE TABLE gallery (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title_mr VARCHAR(255),
    title_en VARCHAR(255),
    image_path VARCHAR(255) NOT NULL,
    category VARCHAR(100),
    uploaded_by INT,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table 9: village_info - Village Information
CREATE TABLE village_info (
    id INT PRIMARY KEY AUTO_INCREMENT,
    field_name VARCHAR(100) UNIQUE NOT NULL,
    field_value_mr TEXT,
    field_value_en TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert Default Admin User
INSERT INTO users (full_name, email, phone, password, role, status) VALUES
('Admin User', 'admin@thikpurli.gov.in', '9876543210', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active');
-- Default password: admin123 (hashed with bcrypt)

-- Insert Village Information
INSERT INTO village_info (field_name, field_value_mr, field_value_en) VALUES
('village_name', 'ठिकपुरली', 'Thikpurli'),
('taluka', 'राधानगरी', 'Radhanagri'),
('district', 'कोल्हापूर', 'Kolhapur'),
('state', 'महाराष्ट्र', 'Maharashtra'),
('pincode', '416213', '416213'),
('population', '२५००', '2500'),
('area', '५ चौ. किमी', '5 Sq. Km'),
('sarpanch_name', 'श्री. संजय पाटील', 'Shri. Sanjay Patil'),
('contact_phone', '०२३२-२३४५६७८', '0232-2345678'),
('contact_email', 'sarpanch@thikpurli.gov.in', 'sarpanch@thikpurli.gov.in');

-- Insert Sample Schemes
INSERT INTO schemes (scheme_name_mr, scheme_name_en, description_mr, description_en, eligibility, benefits, documents_required, start_date, status) VALUES
('प्रधानमंत्री आवास योजना', 'Pradhan Mantri Awas Yojana', 'गरीब कुटुंबांना घर बांधण्यासाठी आर्थिक मदत', 'Financial assistance for housing to poor families', 'BPL कार्ड धारक, वार्षिक उत्पन्न ३ लाखांपेक्षा कमी', 'Housing subsidy up to ₹1,20,000', 'आधार कार्ड, BPL कार्ड, उत्पन्नाचा दाखला, जमीन कागदपत्रे', '2024-01-01', 'active'),
('मुख्यमंत्री सौर कृषी पंप योजना', 'CM Solar Agriculture Pump Scheme', 'शेतकऱ्यांना सौर ऊर्जेवर चालणारे पंप', 'Solar powered pumps for farmers', 'शेतकरी वर्ग, शेती जमीन असणे आवश्यक', '90% subsidy on solar pump', 'आधार कार्ड, ७/१२ उतारा, शेती परवाना', '2024-02-01', 'active'),
('स्वच्छ भारत मिशन - शौचालय योजना', 'Swachh Bharat Mission - Toilet Scheme', 'प्रत्येक घरात शौचालय बांधण्यासाठी आर्थिक मदत', 'Financial aid for toilet construction', 'गावातील सर्व नागरिक', '₹12,000 for toilet construction', 'आधार कार्ड, घराचा पुरावा', '2024-01-15', 'active'),
('महात्मा ज्योतिबा फुले कर्ज माफी योजना', 'Mahatma Jyotiba Phule Loan Waiver', 'शेतकऱ्यांच्या कर्जात सूट', 'Farmer loan waiver scheme', 'लघु व सीमांत शेतकरी', 'Loan waiver up to ₹1,50,000', 'कर्ज कागदपत्रे, ७/१२, आधार', '2023-06-01', 'active'),
('लेक लाडकी योजना', 'Lek Ladki Yojana', 'मुलींच्या शिक्षणासाठी आर्थिक सहाय्य', 'Financial assistance for girl child education', 'मुलगी असलेले गरीब कुटुंब', '₹75,000 in installments till 18 years', 'जन्म दाखला, आधार, शालेय प्रमाणपत्र', '2024-04-01', 'active');

-- Insert Sample Notices
INSERT INTO notices (title_mr, title_en, content_mr, content_en, notice_type, published_by, is_active) VALUES
('ग्रामसभा बैठक', 'Gram Sabha Meeting', 'दिनांक १५ फेब्रुवारी २०२६ रोजी सकाळी ११ वाजता ग्रामपंचायत कार्यालयात ग्रामसभेची बैठक आयोजित करण्यात आली आहे. सर्व नागरिकांनी उपस्थित राहावे.', 'Gram Sabha meeting scheduled on 15th February 2026 at 11 AM at Grampanchayat office. All citizens are requested to attend.', 'meeting', 1, true),
('पाणी पुरवठा बंद', 'Water Supply Disruption', 'दिनांक १७ फेब्रुवारी २०२६ रोजी पाणी टाकीच्या दुरुस्तीसाठी सकाळी ८ ते दुपारी २ वाजता पाणी पुरवठा बंद राहील.', 'Water supply will be disrupted on 17th February 2026 from 8 AM to 2 PM for tank maintenance.', 'urgent', 1, true),
('स्वच्छता अभियान', 'Cleanliness Drive', 'रविवार दिनांक २० फेब्रुवारी रोजी गावात स्वच्छता अभियान राबविण्यात येणार आहे. सर्व नागरिकांनी सहभागी व्हावे.', 'Village cleanliness drive on Sunday, 20th February. All citizens requested to participate.', 'event', 1, true);

-- Insert Sample Events
INSERT INTO events (event_name_mr, event_name_en, description_mr, description_en, event_date, event_time, location, image) VALUES
('गणतंत्र दिन साजरा', 'Republic Day Celebration', 'गावात गणतंत्र दिनाचा सोहळा धजाआरोहण व सांस्कृतिक कार्यक्रमासह साजरा करण्यात येईल.', 'Republic Day celebration with flag hoisting and cultural programs.', '2026-01-26', '08:00:00', 'ग्रामपंचायत मैदान', 'https://images.unsplash.com/photo-1611329532992-4e54d7df5c3f?w=800&q=80'),
('शेतकरी मेळावा', 'Farmers Meet', 'शेतकऱ्यांसाठी नवीन शेती तंत्रज्ञान व योजनांबद्दल माहिती देणारा मेळावा.', 'Farmer meet for new agriculture technology and schemes information.', '2026-03-10', '10:00:00', 'ग्राम सभागृह', 'https://images.unsplash.com/photo-1625246333195-78d9c38ad449?w=800&q=80'),
('आरोग्य तपासणी शिबीर', 'Health Checkup Camp', 'गावकऱ्यांसाठी मोफत आरोग्य तपासणी शिबीर.', 'Free health checkup camp for villagers.', '2026-02-25', '09:00:00', 'प्राथमिक आरोग्य केंद्र', 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?w=800&q=80');

-- Insert Sample Gallery Images
INSERT INTO gallery (title_mr, title_en, image_path, category, uploaded_by) VALUES
('ग्रामपंचायत कार्यालय', 'Grampanchayat Office', 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=600&q=80', 'इमारत', 1),
('गावातील शेती', 'Village Agriculture', 'https://images.unsplash.com/photo-1625246333195-78d9c38ad449?w=600&q=80', 'शेती', 1),
('गणतंत्र दिन २०२६', 'Republic Day 2026', 'https://images.unsplash.com/photo-1611329532992-4e54d7df5c3f?w=600&q=80', 'कार्यक्रम', 1),
('गावातील मंदिर', 'Village Temple', 'https://images.unsplash.com/photo-1582632909666-e2c0f9a75269?w=600&q=80', 'धार्मिक स्थळे', 1),
('शाळा', 'School', 'https://images.unsplash.com/photo-1580582932707-520aed937b7b?w=600&q=80', 'शैक्षणिक', 1);
