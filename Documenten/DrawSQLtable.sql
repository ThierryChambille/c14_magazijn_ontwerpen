CREATE TABLE `Item_id`(
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `item_name` BIGINT NOT NULL,
    `item_group` VARCHAR(255) NULL,
    `Item_status` BIGINT NOT NULL,
    `condition` BIGINT NOT NULL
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
CREATE TABLE `Storage`(
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `location` TEXT NOT NULL
);
CREATE TABLE `Item_storage`(
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `item_id` BIGINT NOT NULL,
    `storage_id` BIGINT NOT NULL
);
CREATE TABLE `Groups`(
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `groupva` VARCHAR(255) NOT NULL,
    `special_notes` TEXT NULL
);
ALTER TABLE
    `History` ADD CONSTRAINT `history_item_id_foreign` FOREIGN KEY(`item_id`) REFERENCES `Item_id`(`id`);
ALTER TABLE
    `Item_storage` ADD CONSTRAINT `item_storage_item_id_foreign` FOREIGN KEY(`item_id`) REFERENCES `Item_id`(`id`);
ALTER TABLE
    `Item_id` ADD CONSTRAINT `item_id_item_group_foreign` FOREIGN KEY(`item_group`) REFERENCES `Groups`(`groupva`);
ALTER TABLE
    `History` ADD CONSTRAINT `history_student_id_foreign` FOREIGN KEY(`student_id`) REFERENCES `Student info`(`student_id`);
ALTER TABLE
    `Item_storage` ADD CONSTRAINT `item_storage_storage_id_foreign` FOREIGN KEY(`storage_id`) REFERENCES `Storage`(`location`);