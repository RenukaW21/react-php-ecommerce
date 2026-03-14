-- ============================================================
--  SEED FILE: users
--  To INSERT  → Run this file as-is
--  To DISABLE → Comment out the INSERT block below
--  Safe to re-run (INSERT IGNORE skips duplicates).
-- ============================================================
USE `backend_db`;

-- ── Passwords below are bcrypt hashes of "Password@123" ─────
-- You can log in with any email below + password: Password@123

INSERT IGNORE INTO `users` (`name`, `email`, `password`, `phone`, `created_at`) VALUES
('Aarav Sharma',     'aarav@example.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543210', '2025-12-01 10:00:00'),
('Priya Verma',      'priya@example.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543211', '2025-12-05 11:30:00'),
('Rohan Mehta',      'rohan@example.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543212', '2025-12-10 09:15:00'),
('Sneha Kapoor',     'sneha@example.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543213', '2026-01-02 14:00:00'),
('Vikram Singh',     'vikram@example.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543214', '2026-01-15 08:45:00'),
('Ananya Iyer',      'ananya@example.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543215', '2026-02-01 16:20:00'),
('Karan Patel',      'karan@example.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543216', '2026-02-14 12:00:00'),
('Riya Joshi',       'riya@example.com',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543217', '2026-02-20 10:30:00'),
('Dev Malhotra',     'dev@example.com',     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543218', '2026-03-01 07:00:00'),
('Meera Nair',       'meera@example.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543219', '2026-03-10 18:00:00');

-- ── Admin / test account ─────────────────────────────────────
INSERT IGNORE INTO `users` (`name`, `email`, `password`, `phone`, `created_at`) VALUES
('Admin User', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9999999999', '2025-11-01 00:00:00');
