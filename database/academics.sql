CREATE TABLE IF NOT EXISTS `academic_statistics` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `metric_key` VARCHAR(50) NOT NULL,
    `metric_label` VARCHAR(80) NOT NULL,
    `metric_value` INT UNSIGNED NOT NULL,
    `display_order` TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_academic_statistics_metric_key` (`metric_key`),
    KEY `idx_academic_statistics_display_order` (`display_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `academic_student_grade_counts` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `grade_label` VARCHAR(20) NOT NULL,
    `boys` INT UNSIGNED NOT NULL DEFAULT 0,
    `girls` INT UNSIGNED NOT NULL DEFAULT 0,
    `total` INT UNSIGNED NOT NULL DEFAULT 0,
    `group_name` VARCHAR(30) NOT NULL DEFAULT 'general',
    `display_order` TINYINT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_academic_grade_group` (`grade_label`, `group_name`),
    KEY `idx_academic_student_grade_counts_order` (`display_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `academic_term_exam_results` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `year` YEAR NOT NULL,
    `term` VARCHAR(20) NOT NULL,
    `grade` VARCHAR(20) NOT NULL,
    `student_count` INT UNSIGNED NOT NULL DEFAULT 0,
    `subject_name` VARCHAR(50) NOT NULL,
    `subject_score` TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `display_order` TINYINT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_academic_term_exam` (`year`, `term`, `grade`, `subject_name`),
    KEY `idx_academic_term_exam_filters` (`year`, `term`, `grade`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `grades` (
    `id` TINYINT UNSIGNED NOT NULL,
    `grade_label` VARCHAR(20) NOT NULL,
    `display_order` TINYINT UNSIGNED NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_grades_grade_label` (`grade_label`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `grades` (`id`, `grade_label`, `display_order`)
VALUES
    (1, 'Grade 1', 1),
    (2, 'Grade 2', 2),
    (3, 'Grade 3', 3),
    (4, 'Grade 4', 4),
    (5, 'Grade 5', 5),
    (6, 'Grade 6', 6),
    (7, 'Grade 7', 7),
    (8, 'Grade 8', 8),
    (9, 'Grade 9', 9),
    (10, 'Grade 10', 10),
    (11, 'Grade 11', 11)
ON DUPLICATE KEY UPDATE
    `grade_label` = VALUES(`grade_label`),
    `display_order` = VALUES(`display_order`);

CREATE TABLE IF NOT EXISTS `academic_ol_achievement_results` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `year` YEAR NOT NULL,
    `student_count` INT UNSIGNED NOT NULL DEFAULT 0,
    `subject_name` VARCHAR(50) NOT NULL,
    `subject_score` TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `display_order` TINYINT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_academic_ol_result` (`year`, `subject_name`),
    KEY `idx_academic_ol_achievement_year` (`year`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `academic_best_performers` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `year` YEAR NOT NULL,
    `student_name` VARCHAR(100) NOT NULL,
    `result` VARCHAR(30) NOT NULL,
    `image_path` VARCHAR(255) NOT NULL,
    `display_order` TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (`id`),
    KEY `idx_academic_best_performers_order` (`display_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `academic_scholarship_achievements` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `year` YEAR NOT NULL,
    `passed_percentage` TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `display_order` TINYINT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_academic_scholarship_year` (`year`),
    KEY `idx_academic_scholarship_order` (`display_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `scholarship_best_perform` (
    `year` YEAR NOT NULL,
    `name` VARCHAR(100) NOT NULL,
    `marks` DECIMAL(5,2) UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (`year`, `name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `scholarship_best_perform` (`year`, `name`, `marks`)
VALUES
    (2025, 'Aninila', 189.50),
    (2025, 'Kavindi', 184.00),
    (2026, 'Nethmi', 192.00),
    (2026, 'Sathsarani', 188.50),
    (2026, 'Dinuli', 185.00)
ON DUPLICATE KEY UPDATE
    `marks` = VALUES(`marks`);

INSERT INTO `academic_statistics` (`metric_key`, `metric_label`, `metric_value`, `display_order`, `is_active`)
VALUES
    ('students', 'Students', 294, 1, 1),
    ('teachers', 'Teachers', 35, 2, 1),
    ('programs', 'Programs', 12, 3, 1),
    ('activities', 'Activities', 12, 4, 1)
ON DUPLICATE KEY UPDATE
    `metric_label` = VALUES(`metric_label`),
    `metric_value` = VALUES(`metric_value`),
    `display_order` = VALUES(`display_order`),
    `is_active` = VALUES(`is_active`);

INSERT INTO `academic_student_grade_counts` (`grade_label`, `boys`, `girls`, `total`, `group_name`, `display_order`)
VALUES
    ('Grade 1', 20, 22, 42, 'primary', 1),
    ('Grade 2', 18, 20, 38, 'primary', 2),
    ('Grade 3', 25, 25, 50, 'primary', 3),
    ('Grade 4', 22, 23, 45, 'primary', 4),
    ('Grade 5', 24, 24, 48, 'primary', 5),
    ('Total', 109, 114, 223, 'primary', 6),
    ('Grade 6', 20, 20, 40, 'secondary', 7),
    ('Grade 7', 26, 26, 52, 'secondary', 8),
    ('Grade 8', 23, 23, 46, 'secondary', 9),
    ('Grade 9', 22, 22, 44, 'secondary', 10),
    ('Grade 10', 24, 25, 49, 'secondary', 11),
    ('Grade 11', 23, 24, 47, 'secondary', 12),
    ('Total', 138, 140, 278, 'secondary', 13)
ON DUPLICATE KEY UPDATE
    `boys` = VALUES(`boys`),
    `girls` = VALUES(`girls`),
    `total` = VALUES(`total`),
    `group_name` = VALUES(`group_name`),
    `display_order` = VALUES(`display_order`);

INSERT INTO `academic_term_exam_results` (`year`, `term`, `grade`, `student_count`, `subject_name`, `subject_score`, `display_order`)
VALUES
    (2025, 'Term 1', 'Grade 5', 35, 'Maths', 75, 1),
    (2025, 'Term 1', 'Grade 5', 35, 'Science', 68, 2),
    (2025, 'Term 1', 'Grade 5', 35, 'English', 82, 3),
    (2025, 'Term 1', 'Grade 5', 35, 'Tamil', 70, 4),
    (2025, 'Term 1', 'Grade 5', 35, 'History', 65, 5),
    (2025, 'Term 1', 'Grade 5', 35, 'Religion', 75, 6)
ON DUPLICATE KEY UPDATE
    `student_count` = VALUES(`student_count`),
    `subject_score` = VALUES(`subject_score`),
    `display_order` = VALUES(`display_order`);

INSERT INTO `academic_ol_achievement_results` (`year`, `student_count`, `subject_name`, `subject_score`, `display_order`)
VALUES
    (2025, 35, 'Maths', 75, 1),
    (2025, 35, 'Science', 68, 2),
    (2025, 35, 'English', 82, 3),
    (2025, 35, 'Tamil', 70, 4),
    (2025, 35, 'History', 65, 5),
    (2025, 35, 'Religion', 75, 6)
ON DUPLICATE KEY UPDATE
    `student_count` = VALUES(`student_count`),
    `subject_score` = VALUES(`subject_score`),
    `display_order` = VALUES(`display_order`);

INSERT INTO `academic_best_performers` (`year`, `student_name`, `result`, `image_path`, `display_order`, `is_active`)
VALUES
    (2024, 'Aninila', '8A B', 'assets/img/ol.jpg', 1, 1),
    (2024, 'Kavindi', '9A C', 'assets/img/ol.jpg', 2, 1),
    (2025, 'Aninila', '8A B', 'assets/img/ol.jpg', 1, 1),
    (2025, 'Kavindi', '9A C', 'assets/img/ol.jpg', 2, 1)
ON DUPLICATE KEY UPDATE
    `year` = VALUES(`year`),
    `result` = VALUES(`result`),
    `image_path` = VALUES(`image_path`),
    `display_order` = VALUES(`display_order`),
    `is_active` = VALUES(`is_active`);

INSERT INTO `academic_scholarship_achievements` (`year`, `passed_percentage`, `display_order`)
VALUES
    (2025, 85, 1)
ON DUPLICATE KEY UPDATE
    `passed_percentage` = VALUES(`passed_percentage`),
    `display_order` = VALUES(`display_order`);
