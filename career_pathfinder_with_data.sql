-- Career Pathfinder Database with Mock Data
-- Career Pathfinder database schema (complete, up to date)
-- Import this directly in phpMyAdmin: create an empty database called
-- career_pathfinder, open it, go to Import, choose this file, click Go.

CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(100) NULL,
    role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE profiles (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL UNIQUE,
    career_goal VARCHAR(255),
    language_proficiency VARCHAR(255),
    completion_percent INT DEFAULT 0,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE educations (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    profile_id BIGINT UNSIGNED NOT NULL,
    institution VARCHAR(255) NOT NULL,
    degree VARCHAR(255),
    gpa DECIMAL(3,2) NULL,
    start_date DATE,
    end_date DATE,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (profile_id) REFERENCES profiles(id) ON DELETE CASCADE
);

CREATE TABLE skills (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    profile_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(255) NOT NULL,
    level VARCHAR(50),
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (profile_id) REFERENCES profiles(id) ON DELETE CASCADE
);

CREATE TABLE work_experiences (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    profile_id BIGINT UNSIGNED NOT NULL,
    company VARCHAR(255) NOT NULL,
    role VARCHAR(255),
    start_date DATE,
    end_date DATE,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (profile_id) REFERENCES profiles(id) ON DELETE CASCADE
);

CREATE TABLE roadmap_steps (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    profile_id BIGINT UNSIGNED NOT NULL,
    step_order INT NOT NULL,
    type VARCHAR(100),
    title VARCHAR(255) NOT NULL,
    status VARCHAR(50) DEFAULT 'pending',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (profile_id) REFERENCES profiles(id) ON DELETE CASCADE
);

CREATE TABLE cvs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL UNIQUE,
    file_url VARCHAR(255) NOT NULL,
    raw_text TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE geo_regions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE opportunities (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    geo_region_id BIGINT UNSIGNED,
    title VARCHAR(255) NOT NULL,
    type VARCHAR(100) NOT NULL,
    country VARCHAR(100),
    funding_amount DECIMAL(10,2),
    deadline DATE,
    min_gpa DECIMAL(3,2),
    required_field VARCHAR(255),
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (geo_region_id) REFERENCES geo_regions(id) ON DELETE SET NULL
);

CREATE TABLE applications (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    opportunity_id BIGINT UNSIGNED NOT NULL,
    status VARCHAR(50) DEFAULT 'Interested',
    submitted_date DATE NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (opportunity_id) REFERENCES opportunities(id) ON DELETE CASCADE
);

CREATE TABLE documents (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    application_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(255) NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    version_number INT DEFAULT 1,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (application_id) REFERENCES applications(id) ON DELETE CASCADE
);

CREATE TABLE tasks (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    application_id BIGINT UNSIGNED NOT NULL,
    description VARCHAR(255) NOT NULL,
    due_date DATE,
    buffer_days INT DEFAULT 0,
    completed BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (application_id) REFERENCES applications(id) ON DELETE CASCADE
);

CREATE TABLE collections (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE collection_opportunity (
    collection_id BIGINT UNSIGNED NOT NULL,
    opportunity_id BIGINT UNSIGNED NOT NULL,
    PRIMARY KEY (collection_id, opportunity_id),
    FOREIGN KEY (collection_id) REFERENCES collections(id) ON DELETE CASCADE,
    FOREIGN KEY (opportunity_id) REFERENCES opportunities(id) ON DELETE CASCADE
);

CREATE TABLE notifications (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    message VARCHAR(255) NOT NULL,
    channel VARCHAR(50) DEFAULT 'in-app',
    sent_at TIMESTAMP NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE reports (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    opportunity_id BIGINT UNSIGNED NOT NULL,
    acceptance_rate DECIMAL(5,2),
    avg_gpa DECIMAL(3,2),
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (opportunity_id) REFERENCES opportunities(id) ON DELETE CASCADE
);

CREATE TABLE success_stories (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    opportunity_id BIGINT UNSIGNED NOT NULL,
    user_id BIGINT UNSIGNED NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (opportunity_id) REFERENCES opportunities(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE analytics_reports (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    admin_id BIGINT UNSIGNED NOT NULL,
    metric_name VARCHAR(255) NOT NULL,
    value DECIMAL(12,2),
    period_start DATE,
    period_end DATE,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE CASCADE
);


-- ==================== DATA INSERTIONS ====================

SET FOREIGN_KEY_CHECKS = 0;

-- Data for table `users` --
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES (1, 'John Seeker', 'user@example.com', NULL, '$2y$12$TX9sbGLopoMiuDpRrqLsJ..nLVbuujAMTGjql3KEKhiyWpXdHATpi', 'user', NULL, '2026-08-07 18:38:34', '2026-08-07 18:38:34');
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES (2, 'Sarah Admin', 'admin@example.com', NULL, '$2y$12$XzlryFtls8ZhC1gHEcfhZuK4Xs6F45Y6spAFxZIB5GNIH.B1xVsHa', 'admin', NULL, '2026-08-07 18:38:35', '2026-08-07 18:38:35');

-- Data for table `profiles` --
INSERT INTO `profiles` (`id`, `user_id`, `career_goal`, `language_proficiency`, `completion_percent`, `created_at`, `updated_at`) VALUES (1, 1, NULL, NULL, 0, '2026-08-07 18:43:13', '2026-08-07 18:43:13');
INSERT INTO `profiles` (`id`, `user_id`, `career_goal`, `language_proficiency`, `completion_percent`, `created_at`, `updated_at`) VALUES (2, 2, NULL, NULL, 0, '2026-08-07 18:45:12', '2026-08-07 18:45:12');

-- Data for table `educations` --
-- No data in sqlite table `educations` --

-- Data for table `skills` --
-- No data in sqlite table `skills` --

-- Data for table `work_experiences` --
-- No data in sqlite table `work_experiences` --

-- Data for table `geo_regions` --
INSERT INTO `geo_regions` (`id`, `name`, `created_at`, `updated_at`) VALUES (1, 'Europe', '2026-08-07 18:38:35', '2026-08-07 18:38:35');
INSERT INTO `geo_regions` (`id`, `name`, `created_at`, `updated_at`) VALUES (2, 'North America', '2026-08-07 18:38:35', '2026-08-07 18:38:35');
INSERT INTO `geo_regions` (`id`, `name`, `created_at`, `updated_at`) VALUES (3, 'Asia', '2026-08-07 18:38:35', '2026-08-07 18:38:35');
INSERT INTO `geo_regions` (`id`, `name`, `created_at`, `updated_at`) VALUES (4, 'Global', '2026-08-07 18:38:35', '2026-08-07 18:38:35');

-- Data for table `opportunities` --
INSERT INTO `opportunities` (`id`, `geo_region_id`, `title`, `type`, `country`, `funding_amount`, `deadline`, `min_gpa`, `required_field`, `created_at`, `updated_at`) VALUES (1, 1, 'Erasmus Mundus Joint Masters', 'Scholarship', 'Germany/France', 24000, '2027-02-07 00:00:00', 3.5, 'Computer Science, Engineering', '2026-08-07 18:38:35', '2026-08-07 18:38:35');
INSERT INTO `opportunities` (`id`, `geo_region_id`, `title`, `type`, `country`, `funding_amount`, `deadline`, `min_gpa`, `required_field`, `created_at`, `updated_at`) VALUES (2, 2, 'Fulbright Foreign Student Program', 'Scholarship', 'United States', 50000, '2026-11-07 00:00:00', 3.7, 'Any Field', '2026-08-07 18:38:35', '2026-08-07 18:38:35');
INSERT INTO `opportunities` (`id`, `geo_region_id`, `title`, `type`, `country`, `funding_amount`, `deadline`, `min_gpa`, `required_field`, `created_at`, `updated_at`) VALUES (3, 4, 'Google Summer of Code', 'Internship', 'Remote', 3000, '2026-10-07 00:00:00', 2, 'Software Engineering', '2026-08-07 18:38:35', '2026-08-07 18:38:35');

-- Data for table `applications` --
INSERT INTO `applications` (`id`, `user_id`, `opportunity_id`, `status`, `submitted_date`, `created_at`, `updated_at`) VALUES (1, 1, 3, 'Awarded', '2026-07-07 00:00:00', '2026-08-07 18:38:35', '2026-08-07 18:38:35');
INSERT INTO `applications` (`id`, `user_id`, `opportunity_id`, `status`, `submitted_date`, `created_at`, `updated_at`) VALUES (2, 1, 1, 'Interested', NULL, '2026-08-07 18:38:35', '2026-08-07 18:38:35');
INSERT INTO `applications` (`id`, `user_id`, `opportunity_id`, `status`, `submitted_date`, `created_at`, `updated_at`) VALUES (3, 2, 1, 'Awarded', '2026-08-29 00:00:00', '2026-08-07 18:48:52', '2026-08-29 14:30:36');
INSERT INTO `applications` (`id`, `user_id`, `opportunity_id`, `status`, `submitted_date`, `created_at`, `updated_at`) VALUES (4, 2, 2, 'Applied', '2026-08-29 00:00:00', '2026-08-29 14:37:02', '2026-08-29 14:37:02');

-- Data for table `documents` --
-- No data in sqlite table `documents` --

-- Data for table `tasks` --
-- No data in sqlite table `tasks` --

-- Data for table `collections` --
-- No data in sqlite table `collections` --

-- Data for table `collection_opportunity` --
-- No data in sqlite table `collection_opportunity` --

-- Data for table `notifications` --
INSERT INTO `notifications` (`id`, `user_id`, `message`, `channel`, `sent_at`, `is_read`, `created_at`, `updated_at`) VALUES (1, 1, 'New opportunity matching your profile: Erasmus Mundus Joint Masters has been updated!', 'in-app', '2026-08-07 16:38:35', 0, '2026-08-07 18:38:35', '2026-08-07 18:38:35');
INSERT INTO `notifications` (`id`, `user_id`, `message`, `channel`, `sent_at`, `is_read`, `created_at`, `updated_at`) VALUES (2, 1, 'Deadline reminder: Google Summer of Code application is due in 2 weeks.', 'in-app', '2026-08-06 18:38:35', 0, '2026-08-07 18:38:35', '2026-08-07 18:38:35');
INSERT INTO `notifications` (`id`, `user_id`, `message`, `channel`, `sent_at`, `is_read`, `created_at`, `updated_at`) VALUES (3, 1, 'Your success story for Fulbright has been published.', 'in-app', '2026-08-04 18:38:35', 1, '2026-08-07 18:38:35', '2026-08-07 18:38:35');
INSERT INTO `notifications` (`id`, `user_id`, `message`, `channel`, `sent_at`, `is_read`, `created_at`, `updated_at`) VALUES (4, 2, 'You updated your application status for ''Erasmus Mundus Joint Masters'' to ''Rejected''.', 'in-app', '2026-08-07 18:48:52', 1, '2026-08-07 18:48:52', '2026-08-07 18:49:11');
INSERT INTO `notifications` (`id`, `user_id`, `message`, `channel`, `sent_at`, `is_read`, `created_at`, `updated_at`) VALUES (5, 2, 'You updated your application status for ''Erasmus Mundus Joint Masters'' to ''Awarded''.', 'in-app', '2026-08-29 14:30:36', 0, '2026-08-29 14:30:36', '2026-08-29 14:30:36');
INSERT INTO `notifications` (`id`, `user_id`, `message`, `channel`, `sent_at`, `is_read`, `created_at`, `updated_at`) VALUES (6, 2, 'You updated your application status for ''Fulbright Foreign Student Program'' to ''Applied''.', 'in-app', '2026-08-29 14:37:02', 0, '2026-08-29 14:37:02', '2026-08-29 14:37:02');

-- Data for table `reports` --
INSERT INTO `reports` (`id`, `opportunity_id`, `acceptance_rate`, `avg_gpa`, `common_essay_prompts`, `interview_experiences`, `created_at`, `updated_at`) VALUES (1, 1, 3.5, 3.85, '1. Describe your academic interests and why this programme fits your career goals.
2. Discuss a challenging technical problem you solved.', 'Technical panel interview focused on data structures and research interests. Language assessment was relaxed but thorough.', '2026-08-07 18:38:35', '2026-08-07 18:38:35');
INSERT INTO `reports` (`id`, `opportunity_id`, `acceptance_rate`, `avg_gpa`, `common_essay_prompts`, `interview_experiences`, `created_at`, `updated_at`) VALUES (2, 2, 1.8, 3.92, '1. Personal Statement: narrative of career, research and academic achievements.
2. Study/Research Objectives: details of program choice and project.', 'Bi-national committee interview covering impact of your study on your home country, cultural leadership, and academic preparedness.', '2026-08-07 18:38:35', '2026-08-07 18:38:35');
INSERT INTO `reports` (`id`, `opportunity_id`, `acceptance_rate`, `avg_gpa`, `common_essay_prompts`, `interview_experiences`, `created_at`, `updated_at`) VALUES (3, 3, 12, 3.4, 'Project proposal including implementation schedule, milestone tracking, and experience with technologies.', 'No official interview. Selected directly based on project proposal quality, git contributions, and communication with mentors.', '2026-08-07 18:38:35', '2026-08-07 18:38:35');

-- Data for table `success_stories` --
INSERT INTO `success_stories` (`id`, `opportunity_id`, `user_id`, `content`, `created_at`, `updated_at`) VALUES (1, 1, 1, 'I was accepted in 2025! Focus heavily on your statement of purpose and make sure to align your background directly with the university tracks. Keep GPAs high and get recommendations early.', '2026-08-07 18:38:35', '2026-08-07 18:38:35');
INSERT INTO `success_stories` (`id`, `opportunity_id`, `user_id`, `content`, `created_at`, `updated_at`) VALUES (2, 2, 1, 'Be authentic in your personal statement. The committee values community leadership just as much as academic excellence. Be clear about what you will bring back to your home country.', '2026-08-07 18:38:35', '2026-08-07 18:38:35');

-- Data for table `analytics_reports` --
INSERT INTO `analytics_reports` (`id`, `admin_id`, `metric_name`, `value`, `period_start`, `period_end`, `created_at`, `updated_at`) VALUES (1, 2, 'total_users', 142, '2026-07-07 00:00:00', '2026-08-07 00:00:00', '2026-08-07 18:38:35', '2026-08-07 18:38:35');
INSERT INTO `analytics_reports` (`id`, `admin_id`, `metric_name`, `value`, `period_start`, `period_end`, `created_at`, `updated_at`) VALUES (2, 2, 'total_applications', 389, '2026-07-07 00:00:00', '2026-08-07 00:00:00', '2026-08-07 18:38:35', '2026-08-07 18:38:35');
INSERT INTO `analytics_reports` (`id`, `admin_id`, `metric_name`, `value`, `period_start`, `period_end`, `created_at`, `updated_at`) VALUES (3, 2, 'application_success_rate', 18.5, '2026-07-07 00:00:00', '2026-08-07 00:00:00', '2026-08-07 18:38:35', '2026-08-07 18:38:35');
INSERT INTO `analytics_reports` (`id`, `admin_id`, `metric_name`, `value`, `period_start`, `period_end`, `created_at`, `updated_at`) VALUES (4, 2, 'total_users_live', 1, '2026-08-01 00:00:00', '2026-08-29 15:05:22', '2026-08-07 18:47:48', '2026-08-29 15:05:22');
INSERT INTO `analytics_reports` (`id`, `admin_id`, `metric_name`, `value`, `period_start`, `period_end`, `created_at`, `updated_at`) VALUES (5, 2, 'total_applications_live', 4, '2026-08-01 00:00:00', '2026-08-29 15:05:22', '2026-08-07 18:47:49', '2026-08-29 15:05:22');

SET FOREIGN_KEY_CHECKS = 1;
