-- Gigora | IMS566 Group Assignment
-- Fresh installation for MySQL/MariaDB in XAMPP
-- Safe to import into a new, empty database. Does not delete existing data.

CREATE DATABASE IF NOT EXISTS gigora
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gigora;

-- 1. Applicant and employer accounts
CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(191) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('applicant', 'employer') NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Job listings created by employers
CREATE TABLE IF NOT EXISTS jobs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    employer_id INT UNSIGNED NOT NULL,
    title VARCHAR(150) NOT NULL,
    company VARCHAR(120) NOT NULL,
    job_type ENUM('Gig', 'Part-time') NOT NULL,
    location VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    pay_amount DECIMAL(10,2) NOT NULL,
    pay_basis ENUM('hour', 'day', 'job') NOT NULL,
    work_date DATE NOT NULL,
    application_deadline DATE NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_jobs_employer FOREIGN KEY (employer_id)
        REFERENCES users(id) ON DELETE RESTRICT ON UPDATE RESTRICT,
    INDEX idx_jobs_type_deadline (job_type, application_deadline)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Direct job applications; status is independent of work completion.
-- completed_at remains NULL until the employer confirms the accepted job is finished.
CREATE TABLE IF NOT EXISTS applications (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    job_id INT UNSIGNED NOT NULL,
    applicant_id INT UNSIGNED NOT NULL,
    status ENUM('Pending', 'Accepted', 'Rejected', 'On Hold') NOT NULL DEFAULT 'Pending',
    completed_at DATETIME DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT uq_application UNIQUE (job_id, applicant_id),
    CONSTRAINT fk_applications_job FOREIGN KEY (job_id)
        REFERENCES jobs(id) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT fk_applications_applicant FOREIGN KEY (applicant_id)
        REFERENCES users(id) ON DELETE RESTRICT ON UPDATE RESTRICT,
    INDEX idx_applications_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Payment details: one record per successfully completed application.
-- The application will check completion and encrypt the account number before saving.
CREATE TABLE IF NOT EXISTS payment_details (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    application_id INT UNSIGNED NOT NULL UNIQUE,
    bank_name VARCHAR(100) NOT NULL,
    account_holder VARCHAR(120) NOT NULL,
    account_number_encrypted TEXT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_payment_application FOREIGN KEY (application_id)
        REFERENCES applications(id) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Register demo accounts and create jobs through the application.
-- Use fictional bank details only for the academic demonstration.
