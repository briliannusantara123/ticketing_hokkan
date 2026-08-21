-- Database Schema for IT Request Management System (TicketHokkan)
-- DBMS: MySQL / MariaDB

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `attachments`;
DROP TABLE IF EXISTS `request_results`;
DROP TABLE IF EXISTS `request_testing`;
DROP TABLE IF EXISTS `request_approvals`;
DROP TABLE IF EXISTS `requests`;
DROP TABLE IF EXISTS `activity_logs`;
DROP TABLE IF EXISTS `settings`;
DROP TABLE IF EXISTS `request_items`;
DROP TABLE IF EXISTS `request_types`;
DROP TABLE IF EXISTS `employees`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `vendors`;
DROP TABLE IF EXISTS `priorities`;
DROP TABLE IF EXISTS `statuses`;
DROP TABLE IF EXISTS `departments`;
DROP TABLE IF EXISTS `roles`;

SET FOREIGN_KEY_CHECKS = 1;

-- 1. Roles Table
CREATE TABLE `roles` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(50) NOT NULL UNIQUE,
  `description` VARCHAR(255) NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Departments Table
CREATE TABLE `departments` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `code` VARCHAR(20) NOT NULL UNIQUE,
  `name` VARCHAR(100) NOT NULL,
  `description` VARCHAR(255) NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Users Table
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `role_id` INT NOT NULL,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `full_name` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(30) NULL,
  `status` ENUM('active', 'inactive') DEFAULT 'active',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_users_roles` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Employees Table
CREATE TABLE `employees` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL UNIQUE,
  `department_id` INT NOT NULL,
  `nip` VARCHAR(30) NOT NULL UNIQUE,
  `position` VARCHAR(100) NOT NULL,
  `signature` MEDIUMTEXT NULL,
  `status` ENUM('active', 'inactive') DEFAULT 'active',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_employees_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_employees_departments` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Request Types Table
CREATE TABLE `request_types` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `code` VARCHAR(20) NOT NULL UNIQUE,
  `name` VARCHAR(100) NOT NULL,
  `description` TEXT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. Request Items Table
CREATE TABLE `request_items` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `request_type_id` INT NOT NULL,
  `item_code` VARCHAR(30) NOT NULL UNIQUE,
  `item_name` VARCHAR(100) NOT NULL,
  `description` TEXT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_items_request_types` FOREIGN KEY (`request_type_id`) REFERENCES `request_types` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 7. Priorities Table
CREATE TABLE `priorities` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(50) NOT NULL UNIQUE,
  `level` INT NOT NULL UNIQUE,
  `sla_hours` INT NOT NULL DEFAULT 24,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 8. Vendors Table
CREATE TABLE `vendors` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `company_name` VARCHAR(100) NOT NULL,
  `contact_person` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `address` TEXT NULL,
  `status` ENUM('active', 'inactive') DEFAULT 'active',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 9. Statuses Table
CREATE TABLE `statuses` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `code` VARCHAR(30) NOT NULL UNIQUE,
  `name` VARCHAR(50) NOT NULL,
  `badge_color` VARCHAR(20) DEFAULT 'secondary',
  `description` VARCHAR(255) NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 10. Requests Table
CREATE TABLE `requests` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `request_no` VARCHAR(30) NOT NULL UNIQUE,
  `register_no` VARCHAR(50) DEFAULT NULL,
  `requestor_id` INT NOT NULL,
  `department_id` INT NOT NULL,
  `request_type_id` INT NOT NULL,
  `priority_id` INT NOT NULL,
  `status_id` INT NOT NULL,
  `assigned_to` INT NULL,
  `vendor_id` INT NULL,
  `title` VARCHAR(200) NOT NULL,
  `description` TEXT NOT NULL,
  `pre_meeting` TEXT DEFAULT NULL,
  `required_date` DATE NULL,
  `total_cost` DECIMAL(15,2) DEFAULT 0.00,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_requests_requestor` FOREIGN KEY (`requestor_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_requests_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_requests_type` FOREIGN KEY (`request_type_id`) REFERENCES `request_types` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_requests_priority` FOREIGN KEY (`priority_id`) REFERENCES `priorities` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_requests_status` FOREIGN KEY (`status_id`) REFERENCES `statuses` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_requests_assigned_to` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_requests_vendor` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 11. Request Header Table
CREATE TABLE `request_header` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `register_no` VARCHAR(50) DEFAULT NULL,
  `requestor` VARCHAR(100) NOT NULL,
  `nik` VARCHAR(50) DEFAULT NULL,
  `request_date` DATE NOT NULL,
  `department` VARCHAR(100) DEFAULT NULL,
  `pre_meeting` TEXT DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 12. Request Approvals Table
CREATE TABLE `request_approvals` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `request_id` INT NOT NULL,
  `approver_id` INT NOT NULL,
  `role_level` VARCHAR(50) NOT NULL,
  `approval_status` ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
  `notes` TEXT NULL,
  `approved_at` DATETIME NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_approvals_request` FOREIGN KEY (`request_id`) REFERENCES `requests` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_approvals_approver` FOREIGN KEY (`approver_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 12. Request Testing Table
CREATE TABLE `request_testing` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `request_id` INT NOT NULL,
  `tester_id` INT NOT NULL,
  `test_date` DATETIME NULL,
  `test_status` ENUM('pending', 'passed', 'failed') DEFAULT 'pending',
  `test_notes` TEXT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_testing_request` FOREIGN KEY (`request_id`) REFERENCES `requests` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_testing_tester` FOREIGN KEY (`tester_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 13. Request Results Table
CREATE TABLE `request_results` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `request_id` INT NOT NULL,
  `worker_id` INT NOT NULL,
  `completion_date` DATETIME NULL,
  `work_summary` TEXT NOT NULL,
  `resolution_details` TEXT NULL,
  `vendor_notes` TEXT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_results_request` FOREIGN KEY (`request_id`) REFERENCES `requests` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_results_worker` FOREIGN KEY (`worker_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 14. Attachments Table
CREATE TABLE `attachments` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `request_id` INT NOT NULL,
  `uploaded_by` INT NOT NULL,
  `file_name` VARCHAR(255) NOT NULL,
  `file_path` VARCHAR(255) NOT NULL,
  `file_size` INT NOT NULL,
  `file_type` VARCHAR(50) NOT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_attachments_request` FOREIGN KEY (`request_id`) REFERENCES `requests` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_attachments_user` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 15. Activity Logs Table (Audit Trail)
CREATE TABLE `activity_logs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NULL,
  `action` VARCHAR(50) NOT NULL,
  `module` VARCHAR(50) NOT NULL,
  `description` TEXT NOT NULL,
  `ip_address` VARCHAR(45) NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_logs_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 16. Settings Table
CREATE TABLE `settings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `setting_key` VARCHAR(50) NOT NULL UNIQUE,
  `setting_value` TEXT NOT NULL,
  `description` VARCHAR(255) NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ========================================================
-- SEED DATA INSERTION
-- ========================================================

-- Roles
INSERT INTO `roles` (`id`, `name`, `description`) VALUES
(1, 'Admin IT', 'System Administrator with full access'),
(2, 'IT Staff', 'IT technical staff for handling tickets and work results'),
(3, 'Requestor', 'Regular employee filing IT requests'),
(4, 'Manager', 'Department Manager for first-level request approval'),
(5, 'Director', 'Executive Director for high priority / high budget approval'),
(6, 'Vendor', 'External service provider or contractor');

-- Departments
INSERT INTO `departments` (`id`, `code`, `name`, `description`) VALUES
(1, 'IT', 'Information Technology', 'IT & Digital Infrastructure Department'),
(2, 'HR', 'Human Resources', 'HR & People Operations'),
(3, 'FIN', 'Finance & Accounting', 'Finance, Budgeting & Payroll'),
(4, 'MKT', 'Marketing & Sales', 'Marketing, Branding & Customer Acquisition'),
(5, 'OPS', 'Operations & Logistics', 'Core Business Operations');

-- Priorities
INSERT INTO `priorities` (`id`, `name`, `level`, `sla_hours`) VALUES
(1, 'Low', 1, 72),
(2, 'Medium', 2, 48),
(3, 'High', 3, 24),
(4, 'Urgent', 4, 8);

-- Statuses
INSERT INTO `statuses` (`id`, `code`, `name`, `badge_color`, `description`) VALUES
(1, 'DRAFT', 'Draft', 'secondary', 'Request saved as draft'),
(2, 'PENDING_MGR', 'Pending Manager Approval', 'warning', 'Awaiting Department Manager approval'),
(3, 'PENDING_DIR', 'Pending Director Approval', 'info', 'Awaiting Executive Director approval'),
(4, 'APPROVED', 'Approved / Assigned', 'primary', 'Request approved and assigned to IT'),
(5, 'IN_PROGRESS', 'In Progress', 'indigo', 'Work in progress by IT Staff or Vendor'),
(6, 'TESTING', 'User Acceptance Testing', 'purple', 'System under testing by Requestor'),
(7, 'COMPLETED', 'Completed', 'success', 'Request resolved and closed successfully'),
(8, 'REJECTED', 'Rejected', 'danger', 'Request rejected by Manager/Director/IT');

-- Request Types
INSERT INTO `request_types` (`id`, `code`, `name`, `description`) VALUES
(1, 'HARDWARE', 'Hardware & Equipment', 'Laptop, PC, Monitor, Printer, Network Devices'),
(2, 'SOFTWARE', 'Software & Licenses', 'Operating System, Application installation, Software Licenses'),
(3, 'NETWORK', 'Network & Access', 'VPN, Wi-Fi, Email Account, Active Directory Access'),
(4, 'DEVELOPMENT', 'System Development', 'New Software Feature, Report Request, Bug Fix');

-- Request Items
INSERT INTO `request_items` (`id`, `request_type_id`, `item_code`, `item_name`, `description`) VALUES
(1, 1, 'HW-001', 'Laptop / PC Procurement', 'Request new laptop or desktop computer'),
(2, 1, 'HW-002', 'Monitor & Peripherals', 'Request extra screen, keyboard, mouse, or dock'),
(3, 2, 'SW-001', 'Office 365 License', 'Microsoft 365 Enterprise license'),
(4, 2, 'SW-002', 'ERP / Accounting Software Access', 'User account for ERP module'),
(5, 3, 'NW-001', 'New Email Account & Domain Access', 'Corporate email creation'),
(6, 3, 'NW-002', 'VPN Remote Access', 'Secure VPN access for remote work'),
(7, 4, 'DEV-001', 'Custom Report Generation', 'Request new SQL / Business Intelligence Report'),
(8, 4, 'DEV-002', 'System Feature Modification', 'Enhancement to existing internal software');

-- Vendors
INSERT INTO `vendors` (`id`, `company_name`, `contact_person`, `phone`, `email`, `address`, `status`) VALUES
(1, 'PT Mitra Teknologi Solusindo', 'Budi Santoso', '021-5551234', 'budi@mitratek.co.id', 'Jl. Sudirman No. 45, Jakarta Pusat', 'active'),
(2, 'PT Cloud Infra Utama', 'Siti Rahma', '021-7778899', 'siti@cloudinfra.id', 'Gedung Cyber 2 Lt. 8, Jakarta Selatan', 'active');

-- Users (Password default for all users is: admin123 -> $2y$12$3byNDuo9hlwRGYhuQl3Pi.15jCq.ax/kDYleiE4KdMcvXKsMIXV8S)
INSERT INTO `users` (`id`, `role_id`, `username`, `password`, `email`, `full_name`, `phone`, `status`) VALUES
(1, 1, 'admin', '$2y$12$3byNDuo9hlwRGYhuQl3Pi.15jCq.ax/kDYleiE4KdMcvXKsMIXV8S', 'admin@tickethokkan.com', 'System Admin IT', '081234567890', 'active'),
(2, 2, 'itstaff', '$2y$12$3byNDuo9hlwRGYhuQl3Pi.15jCq.ax/kDYleiE4KdMcvXKsMIXV8S', 'staff@tickethokkan.com', 'Rizky IT Support', '081234567891', 'active'),
(3, 3, 'requestor', '$2y$12$3byNDuo9hlwRGYhuQl3Pi.15jCq.ax/kDYleiE4KdMcvXKsMIXV8S', 'user@tickethokkan.com', 'Andi Requestor', '081234567892', 'active'),
(4, 4, 'manager', '$2y$12$3byNDuo9hlwRGYhuQl3Pi.15jCq.ax/kDYleiE4KdMcvXKsMIXV8S', 'manager@tickethokkan.com', 'Hendra Manager HR', '081234567893', 'active'),
(5, 5, 'director', '$2y$12$3byNDuo9hlwRGYhuQl3Pi.15jCq.ax/kDYleiE4KdMcvXKsMIXV8S', 'director@tickethokkan.com', 'DWI Director', '081234567894', 'active'),
(6, 6, 'vendor', '$2y$12$3byNDuo9hlwRGYhuQl3Pi.15jCq.ax/kDYleiE4KdMcvXKsMIXV8S', 'vendor@mitratek.co.id', 'Vendor MitraTek', '081234567895', 'active');

-- Employees
INSERT INTO `employees` (`id`, `user_id`, `department_id`, `nip`, `position`, `status`) VALUES
(1, 1, 1, 'EMP-IT-001', 'IT Lead Administrator', 'active'),
(2, 2, 1, 'EMP-IT-002', 'Senior IT Specialist', 'active'),
(3, 3, 2, 'EMP-HR-001', 'HR Officer', 'active'),
(4, 4, 2, 'EMP-HR-000', 'HR Department Manager', 'active'),
(5, 5, 5, 'EMP-DIR-001', 'Operations Director', 'active');

-- Settings
INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `description`) VALUES
(1, 'app_name', 'IT Request Management System', 'Application display name'),
(2, 'doc_prefix', 'IRF', 'Prefix for Document Request Numbering'),
(3, 'company_name', 'PT Ticket Hokkan Enterprise', 'Company Name'),
(4, 'director_approval_cost_threshold', '5000000', 'Requests with total cost > threshold require Director Approval');

-- Sample Initial Requests for Demonstration
INSERT INTO `requests` (`id`, `request_no`, `requestor_id`, `department_id`, `request_type_id`, `priority_id`, `status_id`, `assigned_to`, `vendor_id`, `title`, `description`, `required_date`, `total_cost`) VALUES
(1, 'IRF-202608-0001', 3, 2, 1, 3, 2, NULL, NULL, 'Pengadaan Laptop High Performance untuk Designer', 'Dibutuhkan laptop 16GB RAM + Core i7 untuk kebutuhan onboarding graphic designer baru HR.', '2026-08-15', 12500000.00),
(2, 'IRF-202608-0002', 3, 2, 3, 2, 4, 2, NULL, 'Akses VPN Remote Work', 'Permohonan akun VPN untuk staff HR yang bertugas WFH selama audit.', '2026-08-10', 0.00);

-- Sample Request Approval
INSERT INTO `request_approvals` (`id`, `request_id`, `approver_id`, `role_level`, `approval_status`, `notes`, `approved_at`) VALUES
(1, 2, 4, 'Manager', 'approved', 'Disetujui untuk mendukung operasional WFH HR.', '2026-08-06 10:00:00');

-- Sample Activity Log
INSERT INTO `activity_logs` (`user_id`, `action`, `module`, `description`, `ip_address`) VALUES
(1, 'SYSTEM_INIT', 'System', 'Database initial seed loaded successfully', '127.0.0.1');
