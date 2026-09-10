CREATE TABLE IF NOT EXISTS `about_us` (
    `id` TINYINT UNSIGNED NOT NULL DEFAULT 1,
    `school_name` VARCHAR(150) NOT NULL,
    `tagline_first` VARCHAR(50) NOT NULL,
    `tagline_second` VARCHAR(100) NOT NULL,
    `logo_image` VARCHAR(255) NOT NULL,
    `intro_paragraph_1` TEXT NOT NULL,
    `intro_paragraph_2` TEXT NOT NULL,
    `intro_paragraph_3` TEXT NOT NULL,
    `intro_paragraph_4` TEXT NOT NULL,
    `vision` TEXT NOT NULL,
    `mission` TEXT NOT NULL,
    `history_paragraph_1` TEXT NOT NULL,
    `history_paragraph_2` TEXT NOT NULL,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `about_principals` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `full_name` VARCHAR(150) NOT NULL,
    `service_period` VARCHAR(100) NOT NULL,
    `image_path` VARCHAR(255) NOT NULL,
    `display_order` INT UNSIGNED NOT NULL DEFAULT 0,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (`id`),
    KEY `about_principals_active_order` (`is_active`, `display_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `about_us` (`id`, `school_name`, `tagline_first`, `tagline_second`, `logo_image`, `intro_paragraph_1`, `intro_paragraph_2`, `intro_paragraph_3`, `intro_paragraph_4`, `vision`, `mission`, `history_paragraph_1`, `history_paragraph_2`)
SELECT 1, 'MLB GTMS', 'Learn', 'to Live', 'assets/img/logo.png',
    'MLB GTMS is dedicated to delivering quality education that promotes academic excellence, intellectual development, and strong moral values within a safe, disciplined, and supportive learning environment where every student is encouraged to reach their full potential.',
    'Through committed educators, innovative teaching practices, and a strong partnership with parents and the wider community, the school strives to nurture responsible, confident, and well-rounded individuals prepared to meet future challenges successfully.',
    'MLB GTMS places great emphasis on holistic education by balancing academic achievement with character building, leadership skills, and respect for cultural and social values that shape responsible individuals.',
    'The school provides a stimulating learning atmosphere supported by modern facilities, co-curricular activities, and continuous guidance that helps students discover their talents and develop creativity and critical thinking.',
    'We are committed to providing a balanced learning environment that focuses on academic achievement, character building and co-curricular development.',
    'We are committed to providing a balanced learning environment that focuses on academic achievement, character building and co-curricular development.',
    'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur luctus, nunc id viverra luctus, neque lorem maximus tortor, sed porttitor nisi lorem vitae augue. Integer interdum justo ut sem placerat, eget elementum tortor pulvinar.',
    'Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium. Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit.'
WHERE NOT EXISTS (SELECT 1 FROM `about_us` WHERE `id` = 1);

INSERT INTO `about_principals` (`full_name`, `service_period`, `image_path`, `display_order`, `is_active`)
SELECT 'Mr R Baskaran', '1998 – 2005', 'assets/img/principal.jpg', 1, 1
WHERE NOT EXISTS (SELECT 1 FROM `about_principals`);
