CREATE DATABASE IF NOT EXISTS cv_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cv_db;

-- 1. Genel Bilgiler Tablosu
CREATE TABLE general_info (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100),
    city VARCHAR(50),
    email VARCHAR(100),
    phone VARCHAR(20)
);

INSERT INTO general_info (full_name, city, email, phone) 
VALUES ('Aleyna Ada Aygün', 'İstanbul', 'aleyna@example.com', '0555 555 55 55');

-- 2. Eğitim Bilgileri Tablosu
CREATE TABLE education (
    id INT AUTO_INCREMENT PRIMARY KEY,
    institution VARCHAR(100),
    department VARCHAR(100),
    years VARCHAR(50)
);

INSERT INTO education (institution, department, years) 
VALUES ('İstanbul Teknik Üniversitesi', 'Siber Güvenlik Analitiği ve Operasyonları', '2025 - Devam Ediyor');

-- 3. İş/Deneyim Bilgileri Tablosu
CREATE TABLE jobs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company VARCHAR(100),
    title VARCHAR(100),
    years VARCHAR(50)
);

INSERT INTO jobs (company, title, years) 
VALUES ('ITU Information Security Club', 'Social Media Commission Head', '2025 - 2026'),
       ('CYBERCON 2026', 'Organizasyon Komitesi & Koordinatör', 'Oca 2026');

-- 4. Bilgisayar Bilgisi Tablosu
CREATE TABLE skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    skill_name VARCHAR(50)
);

INSERT INTO skills (skill_name) 
VALUES ('Nmap'), ('Metasploit'), ('Splunk / SIEM'), ('HTML, CSS, PHP, SQL');

-- 5. Hobiler Tablosu
CREATE TABLE hobbies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    hobby_name VARCHAR(100)
);

INSERT INTO hobbies (hobby_name) 
VALUES ('Fitness ve Ağırlık Antrenmanı'), ('Video Oyunları'), ('Köpek Eğitimi');

-- 6. Sertifikalar Tablosu
CREATE TABLE certificates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cert_name VARCHAR(100),
    year VARCHAR(10)
);

INSERT INTO certificates (cert_name, year) 
VALUES ('ITU Infosec Bootcamp', '2025'),
       ('Bugcrowd & HackerOne Security Researcher', '2026');