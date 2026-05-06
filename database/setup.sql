-- Zambezi Diamond Group Portal Database Setup
CREATE DATABASE IF NOT EXISTS readiams_portal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE readiams_portal;

-- Companies table
CREATE TABLE IF NOT EXISTS companies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    tagline VARCHAR(255) DEFAULT NULL,
    description TEXT DEFAULT NULL,
    logo VARCHAR(255) DEFAULT NULL,
    website VARCHAR(255) DEFAULT NULL,
    email VARCHAR(150) DEFAULT NULL,
    phone VARCHAR(50) DEFAULT NULL,
    address TEXT DEFAULT NULL,
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Portal links table (landing page cards — managed via admin panel)
CREATE TABLE IF NOT EXISTS portal_links (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    icon       VARCHAR(20)  NOT NULL DEFAULT '🔗',
    name       VARCHAR(100) NOT NULL,
    url        VARCHAR(500) NOT NULL,
    sort_order INT          DEFAULT 0,
    is_active  TINYINT(1)   DEFAULT 1,
    created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Seed a few starter links
INSERT INTO portal_links (icon, name, url, sort_order) VALUES
('📅', 'Leave Management',  '/leave/',         1),
('👥', 'Staff Directory',   '/directory/',     2),
('📄', 'Documents',         '/documents/',     3),
('📊', 'Reports',           '/reports/',       4),
('📢', 'Announcements',     '/announcements/', 5),
('🏷️', 'Asset Register',    '/asset-register/', 6);

-- Companies seed data
INSERT INTO companies (name, slug, tagline, description, website, email, sort_order) VALUES
('Zambezi Diamond Group', 'zambezi-diamond-group', 'Leading Zambia Forward', 'Zambezi Diamond Group (ZDG) is the parent conglomerate uniting a portfolio of dynamic companies across construction, technology, sustainable investment, and business services — driving Zambia''s growth.', '#', 'info@zambezidiamond.co.zm', 1),
('ZD Limited', 'zd-limited', 'Excellence in Every Venture', 'ZD Limited is a flagship company under the Zambezi Diamond Group, delivering quality services and innovative solutions across multiple sectors.', '#', 'info@zdlimited.co.zm', 2),
('ZDC Limited', 'zdc-limited', 'Building Tomorrow Today', 'ZDC Limited specialises in construction, infrastructure development, and engineering solutions that drive Zambia''s growth and modernisation.', '#', 'info@zdclimited.co.zm', 3),
('IBS Limited', 'ibs-limited', 'Intelligent Business Solutions', 'IBS Limited provides cutting-edge technology, consulting, and business process solutions to enterprises seeking digital transformation.', '#', 'info@ibslimited.co.zm', 4),
('Blu Reef Limited', 'blu-reef-limited', 'Sustainable Futures', 'Blu Reef Limited focuses on sustainable investments, environmental services, and resource management for a greener Zambia.', '#', 'info@blureef.co.zm', 5);
