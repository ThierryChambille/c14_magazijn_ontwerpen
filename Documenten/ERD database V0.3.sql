CREATE TABLE `Item_id`(
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `item_name` VARCHAR(255) NOT NULL,
    `item_group` VARCHAR(255) NULL,
    `Item_status` BIGINT NOT NULL,
    `location` BIGINT NOT NULL,
    `description` VARCHAR(255) NOT NULL,
    `original_condition` VARCHAR(255) NOT NULL,
    `condition_1` VARCHAR(255) NOT NULL,
    `condition_2` VARCHAR(255) NOT NULL,
    `condition_3` VARCHAR(255) NOT NULL,
    `original_condition_photo` VARCHAR(255) NOT NULL,
    `condition_1_photo` VARCHAR(255) NOT NULL,
    `condition_2_photo` VARCHAR(255) NOT NULL,
    `condition_3_photo` VARCHAR(255) NOT NULL
);
CREATE TABLE `History`(
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `student_id` INT NOT NULL,
    `item_id` BIGINT NOT NULL,
    `datetime_loan` DATETIME NOT NULL,
    `datetime_return` DATETIME NOT NULL,
    `datetime_returnby` DATETIME NOT NULL,
    `return_condition` TEXT NOT NULL
);
CREATE TABLE `Student info`(
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `student_id` INT NOT NULL
);
CREATE TABLE `Groups`(
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `group` VARCHAR(255) NOT NULL,
    `special_notes` TEXT NULL
);
CREATE TABLE `Bundle_info`(
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `bundle_name` VARCHAR(255) NOT NULL,
    `group_id` BIGINT NOT NULL
);
ALTER TABLE
    `History` ADD CONSTRAINT `history_item_id_foreign` FOREIGN KEY(`item_id`) REFERENCES `Item_id`(`id`);
ALTER TABLE
    `Groups` ADD CONSTRAINT `groups_id_foreign` FOREIGN KEY(`id`) REFERENCES `Bundle_info`(`group_id`);
ALTER TABLE
    `Item_id` ADD CONSTRAINT `item_id_item_group_foreign` FOREIGN KEY(`item_group`) REFERENCES `Groups`(`group`);
ALTER TABLE
    `History` ADD CONSTRAINT `history_student_id_foreign` FOREIGN KEY(`student_id`) REFERENCES `Student info`(`student_id`);