-- ============================================================
--  Database: task_management
--  Clean starter schema with no sample task/calendar data
-- ============================================================

CREATE DATABASE IF NOT EXISTS `task_management`
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;

USE `task_management`;

-- ------------------------------------------------------------
-- 1. users
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id`         INT          NOT NULL AUTO_INCREMENT,
  `username`   VARCHAR(50)  NOT NULL,
  `password`   VARCHAR(255) NOT NULL COMMENT 'Bcrypt hashed',
  `email`      VARCHAR(100) NOT NULL,
  `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_username` (`username`),
  UNIQUE KEY `uq_email`    (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Starter login account only. Add real users before production.
INSERT INTO `users` (`username`, `password`, `email`)
SELECT 'admin', '$2y$12$N6uscEgRVajBNVKjI0ZvFe9UB5vdJyjA4SHIMYqMy/ZqPrcYb96Qu', 'admin@example.com'
WHERE NOT EXISTS (SELECT 1 FROM `users` WHERE `username` = 'admin' OR `email` = 'admin@example.com');

-- ------------------------------------------------------------
-- 2. tasks
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tasks` (
  `id`          INT          NOT NULL AUTO_INCREMENT,
  `user_id`     INT          NOT NULL,
  `title`       VARCHAR(255) NOT NULL,
  `description` TEXT,
  `category`    VARCHAR(50),
  `due_date`    DATE,
  `due_time`    TIME,
  `status`      ENUM('Pending','In Progress','Completed','Overdue') NOT NULL DEFAULT 'Pending',
  `priority`    ENUM('Low','Medium','High')                         NOT NULL DEFAULT 'Medium',
  `archived`    TINYINT(1)   NOT NULL DEFAULT 0,
  `created_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `archived_at` TIMESTAMP    NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_tasks_user_archived` (`user_id`, `archived`),
  KEY `idx_tasks_due_date` (`due_date`),
  CONSTRAINT `fk_tasks_user`
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 3. task_history
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `task_history` (
  `id`          INT          NOT NULL AUTO_INCREMENT,
  `task_id`     INT          NOT NULL,
  `user_id`     INT          NOT NULL,
  `old_status`  ENUM('Pending','In Progress','Completed','Overdue') DEFAULT NULL COMMENT 'NULL on creation',
  `new_status`  ENUM('Pending','In Progress','Completed','Overdue') NOT NULL,
  `old_priority`ENUM('Low','Medium','High') DEFAULT NULL,
  `new_priority`ENUM('Low','Medium','High') NOT NULL,
  `changed_field` VARCHAR(50)  NOT NULL DEFAULT 'status' COMMENT 'e.g. status, priority, due_date',
  `note`        VARCHAR(500)  DEFAULT NULL COMMENT 'Optional change note',
  `changed_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_th_task`    (`task_id`),
  KEY `idx_th_user`    (`user_id`),
  KEY `idx_th_changed` (`changed_at`),
  CONSTRAINT `fk_th_task`
    FOREIGN KEY (`task_id`) REFERENCES `tasks`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_th_user`
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 4. calendar_events
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `calendar_events` (
  `id`          INT          NOT NULL AUTO_INCREMENT,
  `user_id`     INT          NOT NULL,
  `title`       VARCHAR(255) NOT NULL,
  `description` TEXT,
  `event_date`  DATE         NOT NULL,
  `event_time`  TIME,
  `created_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_calendar_user`
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 5. notifications
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `notifications` (
  `id`         INT       NOT NULL AUTO_INCREMENT,
  `user_id`    INT       NOT NULL,
  `message`    TEXT      NOT NULL,
  `is_read`    BOOLEAN   NOT NULL DEFAULT FALSE,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_notifications_user`
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 6. user_settings
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `user_settings` (
  `id`                    INT       NOT NULL AUTO_INCREMENT,
  `user_id`               INT       NOT NULL,
  `dark_mode`             BOOLEAN   NOT NULL DEFAULT FALSE,
  `notifications_enabled` BOOLEAN   NOT NULL DEFAULT TRUE,
  `created_at`            TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_user_settings` (`user_id`),
  CONSTRAINT `fk_settings_user`
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `user_settings` (`user_id`, `dark_mode`, `notifications_enabled`)
SELECT `id`, FALSE, TRUE FROM `users` WHERE `username` = 'admin'
ON DUPLICATE KEY UPDATE `user_id` = `user_id`;

-- ============================================================
--  End of schema
-- ============================================================
