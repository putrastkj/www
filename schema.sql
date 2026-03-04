-- HafalanKu Database Schema

CREATE DATABASE IF NOT EXISTS hafalanku CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hafalanku;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    role ENUM('santri', 'guru', 'admin') NOT NULL,
    is_active BOOLEAN DEFAULT FALSE,
    approved_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE halaqah (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    guru_id INT,
    FOREIGN KEY (guru_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE halaqah_members (
    halaqah_id INT,
    santri_id INT,
    PRIMARY KEY (halaqah_id, santri_id),
    FOREIGN KEY (halaqah_id) REFERENCES halaqah(id) ON DELETE CASCADE,
    FOREIGN KEY (santri_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE setoran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    santri_id INT,
    guru_id INT,
    surah_number INT,
    ayat_from INT,
    ayat_to INT,
    audio_path VARCHAR(255),
    mode ENUM('online_audio', 'offline_tatapmuka') NOT NULL,
    status ENUM('pending', 'reviewed_lulus', 'reviewed_ulang') DEFAULT 'pending',
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    offline_at TIMESTAMP NULL,
    offline_session_id INT NULL,
    created_by_guru_id INT NULL,
    FOREIGN KEY (santri_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (guru_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE setoran_feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setoran_id INT,
    guru_id INT,
    summary_text TEXT,
    decision ENUM('reviewed_lulus', 'reviewed_ulang'),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (setoran_id) REFERENCES setoran(id) ON DELETE CASCADE,
    FOREIGN KEY (guru_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE setoran_marks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setoran_id INT,
    second_mark INT, -- second offset in audio
    note_text VARCHAR(255),
    FOREIGN KEY (setoran_id) REFERENCES setoran(id) ON DELETE CASCADE
);

CREATE TABLE quran_surahs (
    id INT PRIMARY KEY,
    name_ar VARCHAR(100),
    name_id VARCHAR(100),
    total_ayah INT
);

CREATE TABLE quran_ayahs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    surah_id INT,
    ayah_number INT,
    text_ar TEXT,
    text_id TEXT,
    FOREIGN KEY (surah_id) REFERENCES quran_surahs(id) ON DELETE CASCADE
);

-- CMS Tables
CREATE TABLE settings (
    `key` VARCHAR(50) PRIMARY KEY,
    `value` TEXT
);

CREATE TABLE testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    role VARCHAR(100),
    content TEXT,
    is_active BOOLEAN DEFAULT TRUE,
    sort_order INT DEFAULT 0
);

CREATE TABLE faqs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question TEXT,
    answer TEXT,
    is_active BOOLEAN DEFAULT TRUE,
    sort_order INT DEFAULT 0
);

CREATE TABLE sliders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    image_path VARCHAR(255),
    link_url VARCHAR(255),
    start_at TIMESTAMP NULL,
    end_at TIMESTAMP NULL,
    is_active BOOLEAN DEFAULT TRUE
);
