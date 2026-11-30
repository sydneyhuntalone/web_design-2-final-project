CREATE DATABASE IF NOT EXISTS django_girls;
USE django_girls;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('member', 'admin') NOT NULL DEFAULT 'member',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE users ADD COLUMN IF NOT EXISTS role ENUM('member', 'admin') NOT NULL DEFAULT 'member';
-- Bootstrap the first trusted administrator after creating their account:
-- UPDATE users SET role = 'admin' WHERE email = 'verified-admin@example.com';

CREATE TABLE IF NOT EXISTS portal_events (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    event_key VARCHAR(90) NOT NULL UNIQUE,
    title VARCHAR(180) NOT NULL,
    event_date DATE NOT NULL,
    event_time TIME NOT NULL,
    location VARCHAR(255) NOT NULL,
    category VARCHAR(60) NOT NULL,
    description TEXT NOT NULL,
    image_path VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE portal_events ADD COLUMN IF NOT EXISTS image_path VARCHAR(255) NULL;

CREATE TABLE IF NOT EXISTS portal_event_registrations (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    event_id INT UNSIGNED NOT NULL,
    user_id INT NOT NULL,
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_portal_event_registration (event_id, user_id),
    INDEX idx_portal_event_registration_user (user_id, registered_at),
    CONSTRAINT fk_portal_event_registration_event
        FOREIGN KEY (event_id) REFERENCES portal_events(id) ON DELETE CASCADE,
    CONSTRAINT fk_portal_event_registration_user
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS portal_announcements (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) NOT NULL,
    body TEXT NOT NULL,
    created_by INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_portal_announcements_created (created_at),
    CONSTRAINT fk_portal_announcement_author
        FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO portal_events
    (event_key, title, event_date, event_time, location, category, description)
VALUES
    ('16-days-activism', '16 Days of Activism', '2026-12-10', '12:00:00',
     'Plan International, 6 Cantonment Road, Off Kingharman Road, Brookfields, Freetown',
     'Campaign', 'Join the 16 Days of Activism programme.'),
    ('west-africa-summit', 'West Africa Integration & Investment Summit 2026', '2026-11-17', '15:00:00',
     'Julius Maada Bio International Conference Hall, Lungai', 'Summit',
     'West Africa Integration and Investment Summit.'),
    ('lcoy-exhibitors', 'L.C.O.Y Call For Exhibitors', '2026-10-07', '14:00:00',
     'Freetown City Hall', 'Exhibitors', 'Call for exhibitors at L.C.O.Y.');

CREATE TABLE IF NOT EXISTS community_gallery_likes (
    image_key VARCHAR(190) NOT NULL,
    user_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (image_key, user_id),
    CONSTRAINT fk_community_gallery_likes_user
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS community_gallery_comments (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    image_key VARCHAR(190) NOT NULL,
    user_id INT NOT NULL,
    comment_text VARCHAR(1000) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_community_gallery_comments_image (image_key, created_at),
    CONSTRAINT fk_community_gallery_comments_user
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS community_discussions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(160) NOT NULL,
    category VARCHAR(50) NOT NULL,
    body TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_community_discussions_created (created_at),
    CONSTRAINT fk_community_discussions_user
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS community_discussion_replies (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    discussion_id BIGINT UNSIGNED NOT NULL,
    user_id INT NOT NULL,
    body VARCHAR(1500) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_community_replies_discussion (discussion_id, created_at),
    CONSTRAINT fk_community_replies_discussion
        FOREIGN KEY (discussion_id) REFERENCES community_discussions(id) ON DELETE CASCADE,
    CONSTRAINT fk_community_replies_user
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS community_mentors (
    user_id INT PRIMARY KEY,
    expertise VARCHAR(160) NOT NULL,
    bio VARCHAR(700) NOT NULL,
    availability VARCHAR(160) NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_community_mentors_user
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS community_mentorship_requests (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    mentor_id INT NOT NULL,
    requester_id INT NOT NULL,
    message VARCHAR(1000) NOT NULL,
    status ENUM('pending', 'accepted', 'declined') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_community_mentorship_pair (mentor_id, requester_id),
    INDEX idx_community_mentorship_inbox (mentor_id, status),
    CONSTRAINT fk_community_mentorship_mentor
        FOREIGN KEY (mentor_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_community_mentorship_requester
        FOREIGN KEY (requester_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
