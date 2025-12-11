-- Hospital Management System Database Schema

-- Users table for authentication
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    role ENUM('admin', 'doctor', 'nurse', 'patient') NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Patients table
CREATE TABLE IF NOT EXISTS patients (
    id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100),
    date_of_birth DATE NOT NULL,
    gender ENUM('male', 'female', 'other') NOT NULL,
    address TEXT NOT NULL,
    emergency_contact VARCHAR(100),
    medical_history TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Doctors table
CREATE TABLE IF NOT EXISTS doctors (
    id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    specialization VARCHAR(100) NOT NULL,
    license_number VARCHAR(50) NOT NULL,
    department VARCHAR(100) NOT NULL,
    experience_years INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Appointments table
CREATE TABLE IF NOT EXISTS appointments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    reason TEXT,
    status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE
);

-- Medical Records table
CREATE TABLE IF NOT EXISTS medical_records (
    id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    appointment_id INT,
    diagnosis TEXT,
    treatment TEXT,
    prescription TEXT,
    notes TEXT,
    record_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE SET NULL
);

-- Billing table
CREATE TABLE IF NOT EXISTS billing (
    id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT NOT NULL,
    appointment_id INT,
    description TEXT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    status ENUM('paid', 'unpaid', 'overdue') DEFAULT 'unpaid',
    due_date DATE,
    payment_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE SET NULL
);

-- Insert default admin user
INSERT INTO users (username, password, email, role, full_name) VALUES
('admin', '$2y$10$j/5zywPofuEhZUi7vQmFKe9/bVR3JWabBUI.CuaUR0WIGW9EebiYu', 'admin@hospital.com', 'admin', 'System Administrator')
ON DUPLICATE KEY UPDATE password = VALUES(password), email = VALUES(email), role = VALUES(role), full_name = VALUES(full_name);

-- Insert sample doctors
INSERT IGNORE INTO doctors (full_name, phone, email, specialization, license_number, department, experience_years) VALUES
('Dr. Ahmad Rahman', '+62-812-3456-7890', 'ahmad.rahman@hospital.com', 'Cardiology', 'DOC-001', 'Cardiology', 15),
('Dr. Siti Nurhaliza', '+62-811-2345-6789', 'siti.nurhaliza@hospital.com', 'Pediatrics', 'DOC-002', 'Pediatrics', 12),
('Dr. Budi Santoso', '+62-813-4567-8901', 'budi.santoso@hospital.com', 'Orthopedics', 'DOC-003', 'Orthopedics', 20);

-- Insert sample patients
INSERT IGNORE INTO patients (full_name, phone, email, date_of_birth, gender, address, emergency_contact, medical_history) VALUES
('John Doe', '+62-821-1234-5678', 'john.doe@email.com', '1985-05-15', 'male', 'Jl. Sudirman No. 123, Jakarta', 'Jane Doe (+62-821-8765-4321)', 'Hypertension, Diabetes'),
('Sarah Wilson', '+62-822-2345-6789', 'sarah.wilson@email.com', '1990-08-22', 'female', 'Jl. Thamrin No. 456, Jakarta', 'Mike Wilson (+62-822-9876-5432)', 'Asthma'),
('Ahmad Abdullah', '+62-823-3456-7890', 'ahmad.abdullah@email.com', '1978-12-10', 'male', 'Jl. Gatot Subroto No. 789, Jakarta', 'Fatimah Abdullah (+62-823-6543-2109)', 'None');
