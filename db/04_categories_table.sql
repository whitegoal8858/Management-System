-- Categories Table
-- Stores equipment categories by subject/discipline

USE lems_db;

CREATE TABLE IF NOT EXISTS categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL,
    parent_category_id INT NULL,
    subject_area ENUM('Chemistry', 'Physics', 'Biology', 'Computer Science', 'General') NOT NULL,
    description TEXT,
    icon_path VARCHAR(255),
    display_order INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_category_id) REFERENCES categories(category_id) ON DELETE SET NULL,
    INDEX idx_subject (subject_area),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default categories
INSERT INTO categories (category_name, subject_area, description, display_order) VALUES
-- Chemistry Equipment
('Beakers', 'Chemistry', 'Laboratory beakers of various sizes', 1),
('Burners', 'Chemistry', 'Bunsen burners and heating equipment', 2),
('Flasks', 'Chemistry', 'Conical flasks, round bottom flasks', 3),
('Test Tubes', 'Chemistry', 'Test tubes and holders', 4),
('Pipettes', 'Chemistry', 'Measuring and transfer pipettes', 5),
('Galvanometers', 'Chemistry', 'Electrochemical measurement devices', 6),

-- Physics Equipment
('Oscilloscopes', 'Physics', 'Electronic measurement instruments', 7),
('Multimeters', 'Physics', 'Digital and analog multimeters', 8),
('Spectrometers', 'Physics', 'Light spectrum analysis equipment', 9),
('Barometers', 'Physics', 'Pressure measurement devices', 10),
('Thermometers', 'Physics', 'Temperature measurement devices', 11),

-- Biology Equipment
('Microscopes', 'Biology', 'Optical and digital microscopes', 12),
('Centrifuges', 'Biology', 'Laboratory centrifuges', 13),
('Incubators', 'Biology', 'Biological incubation equipment', 14),
('Petri Dishes', 'Biology', 'Culture plates and dishes', 15),
('Dissection Kits', 'Biology', 'Anatomical dissection tools', 16),

-- Computer Science Equipment
('Desktop Computers', 'Computer Science', 'Desktop PC systems', 17),
('Laptops', 'Computer Science', 'Laptop computers', 18),
('Servers', 'Computer Science', 'Server hardware', 19),
('Networking Equipment', 'Computer Science', 'Routers, switches, cables', 20),
('Keyboards', 'Computer Science', 'Computer keyboards', 21),
('Mouse Devices', 'Computer Science', 'Computer mice and pointing devices', 22),
('Monitors', 'Computer Science', 'Display monitors', 23),
('Printers', 'Computer Science', 'Printing equipment', 24),

-- General Equipment
('Safety Equipment', 'General', 'Lab safety gear and equipment', 25),
('Storage Equipment', 'General', 'Cabinets and storage solutions', 26),
('Measuring Instruments', 'General', 'Various measuring devices', 27);
