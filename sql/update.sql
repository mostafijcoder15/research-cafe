ALTER TABLE `student_proposals` ADD `proposal_quality` INT(11) NULL DEFAULT NULL COMMENT '0=\'accept, 1=in-review,2-pause,3=rejected,4=intarested' AFTER `proposal_id`, ADD `concept` TINYINT(4) NOT NULL DEFAULT '1' AFTER `proposal_quality`, ADD `proposal_status` INT(11) NULL DEFAULT NULL AFTER `concept`, ADD `accepted_date` DATE NULL DEFAULT NULL AFTER `proposal_status`, ADD `proposal_status_date` DATE NULL DEFAULT NULL AFTER `accepted_date`, ADD `feedback_msg` VARCHAR(255) NULL DEFAULT NULL AFTER `proposal_status_date`;


CREATE TABLE `refer_users` (
	`id` INT(11) NOT NULL AUTO_INCREMENT,
	`refer_by` INT(11) NULL DEFAULT NULL,
	`teacher_id` INT(11) NULL DEFAULT NULL,
	`name` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
	`email` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
	`signup` TINYINT(4) NULL DEFAULT '0',
	`created_at` TIMESTAMP NULL DEFAULT NULL,
	`updated_at` TIMESTAMP NULL DEFAULT NULL,
	PRIMARY KEY (`id`) USING BTREE
)
COLLATE='utf8mb4_general_ci'
ENGINE=InnoDB
;

CREATE TABLE `research_interests` (
	`id` INT(11) NOT NULL AUTO_INCREMENT,
	`teacher_id` INT(11) NULL DEFAULT NULL,
	`research` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
	PRIMARY KEY (`id`) USING BTREE
)
COLLATE='utf8mb4_general_ci'
ENGINE=InnoDB
;

CREATE TABLE `student_proposals` (
	`id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
	`student_id` INT(10) UNSIGNED NOT NULL,
	`student_apply_ref` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
	`teacher_id` INT(10) UNSIGNED NOT NULL,
	`proposal_id` INT(11) NULL DEFAULT NULL,
	`proposal_quality` INT(11) NULL DEFAULT NULL,
	`concept` TINYINT(4) NULL DEFAULT '1',
	`proposal_status` TINYINT(4) NULL DEFAULT NULL,
	`accepted_date` DATE NULL DEFAULT NULL,
	`proposal_status_date` DATE NULL DEFAULT NULL,
	`feedback_msg` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
	`start_year` INT(10) UNSIGNED NOT NULL,
	`start_month` INT(10) UNSIGNED NOT NULL,
	`created_by` INT(10) UNSIGNED NOT NULL,
	`created_at` TIMESTAMP NULL DEFAULT NULL,
	`updated_at` TIMESTAMP NULL DEFAULT NULL,
	PRIMARY KEY (`id`) USING BTREE
)
COLLATE='utf8mb4_general_ci'
ENGINE=InnoDB
;

CREATE TABLE `universities` (
	`id` INT(11) NOT NULL AUTO_INCREMENT,
	`country_id` INT(11) NOT NULL,
	`name` VARCHAR(255) NOT NULL COLLATE 'latin1_swedish_ci',
	`email` VARCHAR(255) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
	`web_address` VARCHAR(255) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
	`uni_type` VARCHAR(255) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
	`short_name` VARCHAR(255) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
	`status` INT(11) NOT NULL DEFAULT '0',
	`created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
	`updated_at` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
	PRIMARY KEY (`id`) USING BTREE
)
COLLATE='latin1_swedish_ci'
ENGINE=InnoDB
;

CREATE TABLE `market_countries` (
	`id` INT(11) NOT NULL AUTO_INCREMENT,
	`country_id` INT(11) NOT NULL,
	`company_id` INT(11) NULL DEFAULT NULL,
	`status` INT(11) NOT NULL DEFAULT '1',
	`status_by` INT(11) NULL DEFAULT NULL,
	`added_by` INT(11) NULL DEFAULT NULL,
	`created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
	`updated_at` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
	PRIMARY KEY (`id`) USING BTREE
)
COLLATE='latin1_swedish_ci'
ENGINE=InnoDB
;

CREATE TABLE `proposal` (
	`id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
	`student_id` INT(11) NOT NULL,
	`proposal_ref` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci',
	`title` VARCHAR(255) NOT NULL COLLATE 'utf8mb4_unicode_ci',
	`methology` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci',
	`department` INT(11) NULL DEFAULT NULL,
	`status` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci',
	`created_at` TIMESTAMP NULL DEFAULT NULL,
	`updated_at` TIMESTAMP NULL DEFAULT NULL,
	`document_file` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci',
	`file_type` VARCHAR(8) NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci',
	PRIMARY KEY (`id`) USING BTREE
)
COLLATE='utf8mb4_unicode_ci'
ENGINE=InnoDB
;

ALTER TABLE `users`
	Add COLUMN `wishlist_teacher_id` INT(11) NULL DEFAULT NULL AFTER `user_type`;

ALTER TABLE `users`
	CHANGE COLUMN `last_name` `last_name` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci' AFTER `first_name`;


ALTER TABLE `users`
	CHANGE COLUMN `password` `password` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci' AFTER `dob`;

ALTER TABLE `refer_users`
	ADD COLUMN `q_form_status` TINYINT(2) NULL DEFAULT '0' AFTER `email`;


ALTER TABLE `users`
	Add COLUMN `is_available` INT(11) NULL DEFAULT '0' AFTER `user_type`;

ALTER TABLE `users`
	ADD COLUMN `admin_invite_id` INT(11) NULL DEFAULT NULL AFTER `wishlist_teacher_id`;



ALTER TABLE `users`
	ADD COLUMN `registered_at` DATETIME NULL DEFAULT NULL AFTER `is_test_score`;


CREATE TABLE `requirements` (
	`id` INT(11) NOT NULL AUTO_INCREMENT,
	`std_proposal_id` INT(11) NULL DEFAULT NULL,
	`requirement_title` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
	`need_upload` TINYINT(4) NULL DEFAULT NULL,
	`created_by` INT(11) NULL DEFAULT NULL,
	`updated_by` INT(11) NULL DEFAULT NULL,
	`created_at` TIMESTAMP NULL DEFAULT NULL,
	`updated_at` TIMESTAMP NULL DEFAULT NULL,
	PRIMARY KEY (`id`) USING BTREE
)
COLLATE='utf8mb4_general_ci'
ENGINE=InnoDB
;

ALTER TABLE `users`
	ADD COLUMN `landing_register` TINYINT(4) NULL DEFAULT '0' AFTER `admin_invite_id`;

ALTER TABLE `users`
	ADD COLUMN `invitation_date` DATETIME NULL DEFAULT NULL AFTER `landing_register`,
	ADD COLUMN `registered_date` DATETIME NULL DEFAULT NULL AFTER `invitation_date`;


CREATE TABLE `publications` (
	`id` INT(11) NOT NULL AUTO_INCREMENT,
	`student_id` INT(11) NULL DEFAULT NULL,
	`publication` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
	`status` INT(10) NULL DEFAULT NULL,
	`created_at` TIMESTAMP NULL DEFAULT NULL,
	`updated_at` TIMESTAMP NULL DEFAULT NULL,
	PRIMARY KEY (`id`) USING BTREE
)
COLLATE='utf8mb4_general_ci'
ENGINE=InnoDB
;

ALTER TABLE `users`
	ADD COLUMN `is_attended_conference` INT(11) NULL DEFAULT NULL AFTER `admin_invite_id`;

ALTER TABLE `users`
	ADD COLUMN `is_publication` TINYINT(1) NULL DEFAULT NULL COMMENT '1=yes, 2=no' AFTER `is_test_score`;

ALTER TABLE `users`
	ADD COLUMN `is_education` TINYINT(1) NULL DEFAULT NULL COMMENT '1=yes, 2=no' AFTER `is_publication`;

ALTER TABLE `users`
	ADD COLUMN `freez_profile` TINYINT(4) NULL DEFAULT 0 AFTER `id`;

ALTER TABLE `users`
	CHANGE COLUMN `user_type` `user_type` TINYINT(4) NULL DEFAULT NULL COMMENT '1=student, 2=teacher' AFTER `save_as_complete`,
	CHANGE COLUMN `is_work_experience` `is_work_experience` TINYINT(4) NULL DEFAULT NULL COMMENT '1=yes, 2=no' AFTER `registered_date`,
	CHANGE COLUMN `is_test_score` `is_test_score` TINYINT(4) NULL DEFAULT NULL COMMENT '1=yes, 2=no' AFTER `is_work_experience`,
	CHANGE COLUMN `is_publication` `is_publication` TINYINT(4) NULL DEFAULT NULL COMMENT '1=yes, 2=no' AFTER `is_test_score`,
	CHANGE COLUMN `is_education` `is_education` TINYINT(4) NULL DEFAULT NULL COMMENT '1=yes, 2=no' AFTER `is_publication`,
	ADD COLUMN `sign_up` TINYINT(4) NULL DEFAULT '0' COMMENT '1=sign_up' AFTER `is_education`;

ALTER TABLE `users`
	ADD COLUMN `apply_status` TINYINT(4) NULL DEFAULT '0' COMMENT '1=active, 2=in-active, 3=suspend' AFTER `registered_date`;

ALTER TABLE `users`
	ADD COLUMN `register_type` TINYINT(4) NULL DEFAULT '0' COMMENT '1=invitation, 2=wishlist/landing, 3=q_form' AFTER `sign_up`;


ALTER TABLE `users`
	ADD COLUMN `university_id` INT(11) NULL DEFAULT NULL AFTER `university_name`;

ALTER TABLE `users`
	CHANGE COLUMN `department` `department` INT(11) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci' AFTER `university_id`;

ALTER TABLE `student_proposals`
	CHANGE COLUMN `start_year` `start_year` INT(10) UNSIGNED NULL DEFAULT NULL AFTER `proposal_id`,
	CHANGE COLUMN `start_month` `start_month` INT(10) UNSIGNED NULL DEFAULT NULL AFTER `start_year`,
	CHANGE COLUMN `created_by` `created_by` INT(10) UNSIGNED NULL DEFAULT NULL AFTER `start_month`


ALTER TABLE `student_proposals`
	ADD COLUMN `proposal_submit_status` TINYINT(4) NULL DEFAULT '0' AFTER `start_month`;

ALTER TABLE `student_proposals`
	ADD COLUMN `submitted_date` DATETIME NULL DEFAULT NULL AFTER `proposal_submit_status`;


ALTER TABLE `users`
	CHANGE COLUMN `register_type` `register_type` TINYINT(4) NULL DEFAULT '0' COMMENT '1=teacher_invitation, 2=teacher_wishlist/landing, 3=q-form,4=student_wishlist; 5= normal_register_student; 6= student_refer_friend' AFTER `sign_up`;

ALTER TABLE `users`
	CHANGE COLUMN `apply_status` `apply_status` TINYINT(4) NULL DEFAULT '0' COMMENT '1=approved, 2=declined, 3=suspend' AFTER `registered_date`;


ALTER TABLE `student_proposals`
	CHANGE COLUMN `concept` `concept` TINYINT(4) NULL DEFAULT '1' COMMENT '1=Good; 2=Averagre; 3=Poor' AFTER `proposal_quality`;
ALTER TABLE `student_proposals`
	CHANGE COLUMN `proposal_status` `proposal_status` TINYINT(4) NULL DEFAULT '1' COMMENT '1=New,2=Reviewing,3=Pause, 4=Hold, , 5=Interested ,6=Rejected' AFTER `concept`;

ALTER TABLE `student_proposals`
	ADD COLUMN `draft_status` TINYINT(4) NULL DEFAULT '0' COMMENT '1=drafy_q_from' AFTER `submitted_date`;

ALTER TABLE `users`
	ADD COLUMN `last_logged_timezone` VARCHAR(255) NULL DEFAULT NULL AFTER `register_type`;

ALTER TABLE `users`
	ADD COLUMN `last_logged_at` DATETIME NULL DEFAULT NULL AFTER `last_logged_timezone`;

ALTER TABLE `admins`
	ADD COLUMN `last_logged_at` DATETIME NULL DEFAULT NULL AFTER `last_logged_timezone`;

ALTER TABLE `users`
	CHANGE COLUMN `is_work_experience` `is_work_experience` TINYINT(4) NULL DEFAULT '0' COMMENT '1=yes, 2=no' AFTER `apply_status`,
	CHANGE COLUMN `is_test_score` `is_test_score` TINYINT(4) NULL DEFAULT '0' COMMENT '1=yes, 2=no' AFTER `is_work_experience`,
	CHANGE COLUMN `is_publication` `is_publication` TINYINT(4) NULL DEFAULT '0' COMMENT '1=yes, 2=no' AFTER `is_test_score`,
	CHANGE COLUMN `is_education` `is_education` TINYINT(4) NULL DEFAULT '0' COMMENT '1=yes, 2=no' AFTER `is_publication`;


ALTER TABLE `student_proposals`
	ADD COLUMN `preferred_start_date` DATE NULL DEFAULT NULL AFTER `proposal_id`;


ALTER TABLE `student_proposals`
	ADD COLUMN `feedback_reason` VARCHAR(255) NULL DEFAULT NULL AFTER `feedback_msg`;

CREATE TABLE `feedback_reasons` (
	`id` INT(11) NOT NULL AUTO_INCREMENT,
	`reasons` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
	`status` TINYINT(4) NULL DEFAULT '1',
	`created_at` TIMESTAMP NULL DEFAULT NULL,
	`updated_at` TIMESTAMP NULL DEFAULT NULL,
	PRIMARY KEY (`id`) USING BTREE
)
COLLATE='utf8mb4_general_ci'
ENGINE=InnoDB
;

------------06/06/2023--------------


ALTER TABLE `student_proposals`
	CHANGE COLUMN `proposal_status` `proposal_status` TINYINT(4) NULL DEFAULT '1' COMMENT '1=New,2=Reviewing,3=Pause, 4=Hold, , 5=Interested ,6=Rejected,7=Terminate' AFTER `concept`;


CREATE TABLE `notifications` (
	`id` CHAR(36) NOT NULL COLLATE 'utf8mb4_unicode_ci',
	`type` VARCHAR(191) NOT NULL COLLATE 'utf8mb4_unicode_ci',
	`notifiable_type` VARCHAR(191) NOT NULL COLLATE 'utf8mb4_unicode_ci',
	`notifiable_id` BIGINT(20) UNSIGNED NOT NULL,
	`data` TEXT NOT NULL COLLATE 'utf8mb4_unicode_ci',
	`read_at` TIMESTAMP NULL DEFAULT NULL,
	`counter` INT(11) NOT NULL DEFAULT '0',
	`created_at` TIMESTAMP NULL DEFAULT NULL,
	`updated_at` TIMESTAMP NULL DEFAULT NULL,
	PRIMARY KEY (`id`) USING BTREE,
	INDEX `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`, `notifiable_id`) USING BTREE
)
COLLATE='utf8mb4_unicode_ci'
ENGINE=InnoDB
;


-------08-07-2023-------------

CREATE TABLE `password_resets` (
	`email` VARCHAR(255) NOT NULL COLLATE 'utf8mb4_unicode_ci',
	`token` VARCHAR(255) NOT NULL COLLATE 'utf8mb4_unicode_ci',
	`created_at` TIMESTAMP NULL DEFAULT NULL
)
COLLATE='latin1_swedish_ci'
ENGINE=InnoDB
;


----------20-07-2023------------------
ALTER TABLE `refer_users`
	ADD COLUMN `invite_status` TINYINT(4) NULL DEFAULT '0' COMMENT '1=Approved/Draft Create' AFTER `type`;


--------------25-10-2023------------

ALTER TABLE `users`
	ADD COLUMN `suitable_package_status` TINYINT(4) NULL DEFAULT '0' COMMENT '0 =Free, 1=Pro, 2 =Premium' AFTER `status`,
	ADD COLUMN `suitable_package_date` DATETIME NULL DEFAULT NULL AFTER `suitable_package_status`;


CREATE TABLE `suitable_packages` (
	`id` INT(10) NOT NULL AUTO_INCREMENT,
	`student_id` INT(10) UNSIGNED NOT NULL,
	`transaction_id` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf32_general_ci',
	`package` ENUM('Basic','Pro','Premium') NOT NULL DEFAULT 'Basic' COLLATE 'utf32_general_ci',
	`amount` DOUBLE(8,2) NOT NULL DEFAULT '0',
	`created_at` TIMESTAMP NULL DEFAULT NULL,
	`updated_at` TIMESTAMP NULL DEFAULT NULL,
	PRIMARY KEY (`id`) USING BTREE
)
COLLATE='utf32_general_ci'
ENGINE=InnoDB
;

ALTER TABLE `requirements`
	ADD COLUMN `remarks` LONGTEXT NULL DEFAULT NULL AFTER `document_file`;


ALTER TABLE `requirements`
	ADD COLUMN `remarks_date` DATETIME NULL DEFAULT NULL AFTER `remarks`;

// New
ALTER TABLE `email_verification_otps`
	ADD COLUMN `user_type` VARCHAR(255) NULL DEFAULT NULL AFTER `user_id`;


ALTER TABLE `my_projects`
	ADD COLUMN `student_id` INT(10) UNSIGNED NULL DEFAULT NULL AFTER `teacher_id`;



// Event Start

CREATE TABLE `events` (
	`id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
	`create_type` ENUM('event','workshop','course') NULL DEFAULT 'event' COLLATE 'utf32_general_ci',
	`title` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf32_general_ci',
	`summary` TEXT(16383) NULL DEFAULT NULL COLLATE 'utf32_general_ci',
	`description` LONGTEXT NULL DEFAULT NULL COLLATE 'utf32_general_ci',
	`session_format` ENUM('online','in_person') NULL DEFAULT 'online' COLLATE 'utf32_general_ci',
	`venue_session_link` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf32_general_ci',
	`venue_address` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf32_general_ci',
	`venue_city` VARCHAR(100) NULL DEFAULT NULL COLLATE 'utf32_general_ci',
	`venue_post_code` VARCHAR(50) NULL DEFAULT NULL COLLATE 'utf32_general_ci',
	`venue_country` INT(10) NULL DEFAULT NULL,
	`start_date` DATE NULL DEFAULT NULL,
	`start_time` TIME NULL DEFAULT NULL,
	`end_date` DATE NULL DEFAULT NULL,
	`end_time` TIME NULL DEFAULT NULL,
	`registration_deadline` DATE NULL DEFAULT NULL,
	`registration_deadline_time` TIME NULL DEFAULT NULL,
	`level` ENUM('beginner','intermediate','advanced') NULL DEFAULT NULL COLLATE 'utf32_general_ci',
	`capacity` INT(10) NULL DEFAULT NULL,
	`max_reservation` INT(10) NULL DEFAULT NULL,
	`certificate_completion` TINYINT(1) NULL DEFAULT NULL,
	`certificate_participation` TINYINT(1) NULL DEFAULT NULL,
	`admission_type` ENUM('free','paid') NULL DEFAULT 'free' COLLATE 'utf32_general_ci',
	`admission_currency` VARCHAR(10) NULL DEFAULT NULL COLLATE 'utf32_general_ci',
	`admission_amount` DECIMAL(10,2) NULL DEFAULT NULL,
	`host_type` ENUM('member','company') NULL DEFAULT NULL COLLATE 'utf32_general_ci',
	`host_member_id` BIGINT(20) UNSIGNED NULL DEFAULT NULL,
	`host_company_id` BIGINT(20) UNSIGNED NULL DEFAULT NULL,
	`created_by` BIGINT(19) NULL DEFAULT NULL,
	`status` TINYINT(3) NULL DEFAULT '1',
	`featured_status` TINYINT(3) NULL DEFAULT NULL,
	`created_at` TIMESTAMP NULL DEFAULT NULL,
	`updated_at` TIMESTAMP NULL DEFAULT NULL,
	PRIMARY KEY (`id`) USING BTREE
)
COLLATE='utf32_general_ci'
ENGINE=InnoDB
;




CREATE TABLE `event_audiences` (
	`id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
	`event_id` BIGINT(20) UNSIGNED NULL DEFAULT NULL,
	`audience` INT(10) NULL DEFAULT NULL COLLATE 'utf32_general_ci',
	PRIMARY KEY (`id`) USING BTREE,
	INDEX `event_id` (`event_id`) USING BTREE,
	CONSTRAINT `event_audiences_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON UPDATE NO ACTION ON DELETE CASCADE
)
COLLATE='utf32_general_ci'
ENGINE=InnoDB
;

CREATE TABLE `event_audience_countries` (
	`id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
	`event_id` BIGINT(20) UNSIGNED NULL DEFAULT NULL,
	`country_id` INT(10) NULL DEFAULT NULL,
	PRIMARY KEY (`id`) USING BTREE,
	INDEX `event_id` (`event_id`) USING BTREE,
	CONSTRAINT `event_audience_countries_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON UPDATE NO ACTION ON DELETE CASCADE
)
COLLATE='utf32_general_ci'
ENGINE=InnoDB
;



CREATE TABLE `event_languages` (
	`id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
	`event_id` BIGINT(20) UNSIGNED NULL DEFAULT NULL,
	`language` VARCHAR(50) NULL DEFAULT NULL COLLATE 'utf32_general_ci',
	PRIMARY KEY (`id`) USING BTREE,
	INDEX `event_id` (`event_id`) USING BTREE,
	CONSTRAINT `event_languages_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON UPDATE NO ACTION ON DELETE CASCADE
)
COLLATE='utf32_general_ci'
ENGINE=InnoDB
;

CREATE TABLE `event_learnings` (
	`id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
	`event_id` BIGINT(20) UNSIGNED NULL DEFAULT NULL,
	`learning` TEXT(16383) NULL DEFAULT NULL COLLATE 'utf32_general_ci',
	`created_at` TIMESTAMP NULL DEFAULT NULL,
	`updated_at` TIMESTAMP NULL DEFAULT NULL,
	PRIMARY KEY (`id`) USING BTREE,
	INDEX `event_id` (`event_id`) USING BTREE,
	CONSTRAINT `event_learnings_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON UPDATE NO ACTION ON DELETE CASCADE
)
COLLATE='utf32_general_ci'
ENGINE=InnoDB
;

CREATE TABLE `event_requirements` (
	`id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
	`event_id` BIGINT(20) UNSIGNED NULL DEFAULT NULL,
	`requirement` TEXT(16383) NULL DEFAULT NULL COLLATE 'utf32_general_ci',
	`created_at` TIMESTAMP NULL DEFAULT NULL,
	`updated_at` TIMESTAMP NULL DEFAULT NULL,
	PRIMARY KEY (`id`) USING BTREE,
	INDEX `event_id` (`event_id`) USING BTREE,
	CONSTRAINT `event_requirements_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON UPDATE NO ACTION ON DELETE CASCADE
)
COLLATE='utf32_general_ci'
ENGINE=InnoDB
;

CREATE TABLE `event_sessions` (
	`id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
	`event_id` BIGINT(20) UNSIGNED NULL DEFAULT NULL,
	`session` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf32_general_ci',
	`session_time` TIME NULL DEFAULT NULL,
	`created_at` TIMESTAMP NULL DEFAULT NULL,
	`updated_at` TIMESTAMP NULL DEFAULT NULL,
	PRIMARY KEY (`id`) USING BTREE,
	INDEX `event_id` (`event_id`) USING BTREE,
	CONSTRAINT `event_sessions_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON UPDATE NO ACTION ON DELETE CASCADE
)
COLLATE='utf32_general_ci'
ENGINE=InnoDB
;

CREATE TABLE `event_skills` (
	`id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
	`event_id` BIGINT(20) UNSIGNED NULL DEFAULT NULL,
	`skill` VARCHAR(100) NULL DEFAULT NULL COLLATE 'utf32_general_ci',
	PRIMARY KEY (`id`) USING BTREE,
	INDEX `event_id` (`event_id`) USING BTREE,
	CONSTRAINT `event_skills_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON UPDATE NO ACTION ON DELETE CASCADE
)
COLLATE='utf32_general_ci'
ENGINE=InnoDB
;

CREATE TABLE `event_speakers` (
	`id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
	`event_id` BIGINT(20) UNSIGNED NULL DEFAULT NULL,
	`name` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf32_general_ci',
	`designation` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf32_general_ci',
	`university` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf32_general_ci',
	`country_id` INT(10) NULL DEFAULT NULL COLLATE 'utf32_general_ci',
	`created_at` TIMESTAMP NULL DEFAULT NULL,
	`updated_at` TIMESTAMP NULL DEFAULT NULL,
	PRIMARY KEY (`id`) USING BTREE,
	INDEX `event_id` (`event_id`) USING BTREE,
	CONSTRAINT `event_speakers_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON UPDATE NO ACTION ON DELETE CASCADE
)
COLLATE='utf32_general_ci'
ENGINE=InnoDB
;


ALTER TABLE `events`
	ADD COLUMN `host_member_id` BIGINT(20) UNSIGNED NULL DEFAULT NULL AFTER `host_type`,
	ADD COLUMN `host_company_id` BIGINT(20) UNSIGNED NULL DEFAULT NULL AFTER `host_member_id`,
	CHANGE COLUMN `created_by` `created_by` BIGINT(20) NULL DEFAULT NULL AFTER `host_company_id`;


CREATE TABLE event_memberships (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    event_id BIGINT UNSIGNED NOT NULL,
    member_id BIGINT UNSIGNED NOT NULL,
    created_by BIGINT UNSIGNED NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE `companies` (
	`id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
	`name` VARCHAR(255) NOT NULL COLLATE 'utf32_general_ci',
	`email` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf32_general_ci',
	`phone` VARCHAR(50) NULL DEFAULT NULL COLLATE 'utf32_general_ci',
	`website` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf32_general_ci',
	`address` TEXT(16383) NULL DEFAULT NULL COLLATE 'utf32_general_ci',
	`logo` INT(10) NULL DEFAULT NULL,
	`status` TINYINT(1) NOT NULL DEFAULT '1',
	`created_at` TIMESTAMP NULL DEFAULT NULL,
	`updated_at` TIMESTAMP NULL DEFAULT NULL,
	PRIMARY KEY (`id`) USING BTREE
)
COLLATE='utf32_general_ci'
ENGINE=InnoDB
;



CREATE TABLE host_managements (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,

    field_of_research VARCHAR(255) NOT NULL,
    about_yourself TEXT NOT NULL,

    like_to_host_workshop VARCHAR(255) NULL,
    like_to_host_course VARCHAR(255) NULL,

    terms_condition TINYINT(1) DEFAULT 1,

    host_submitted_at TIMESTAMP NULL,

    status TINYINT DEFAULT 0 COMMENT '0=Pending,1=Approved,2=Rejected',
    approved_by BIGINT UNSIGNED NULL,
    approved_at TIMESTAMP NULL,

    reject_reason TEXT NULL,

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

ALTER TABLE `research_cafes`
	DROP COLUMN `host_notes`,
	DROP COLUMN `field_of_research`,
	DROP COLUMN `academic_profile_linkedin`,
	DROP COLUMN `academic_profile_orcid`,
	DROP COLUMN `academic_profile_google_schlar`,
	DROP COLUMN `like_to_host_workshop`,
	DROP COLUMN `like_to_host_course`,
	DROP COLUMN `host_submitted_at`,
	DROP COLUMN `terms_condition`;


ALTER TABLE `host_managements`
	ADD COLUMN `host_notes` TEXT(16383) NULL DEFAULT NULL AFTER `about_yourself`;


CREATE TABLE `community_group_members` (
	`id` INT(10) NOT NULL AUTO_INCREMENT,
	`community_id` INT(10) NOT NULL,
	`member_id` INT(10) NOT NULL,
	`joined_at` DATETIME NULL DEFAULT NULL,
	`approved_at` DATETIME NULL DEFAULT NULL,
	`status` TINYINT(3) NOT NULL DEFAULT '0',
	PRIMARY KEY (`id`) USING BTREE
)
COLLATE='utf32_general_ci'
ENGINE=InnoDB
;

ALTER TABLE `events`
	ADD COLUMN `session_status` TINYINT(3) NULL DEFAULT '1' AFTER `host_status`; // 1 = Active; 2 = Completed; 3 = Cancelled


ALTER TABLE events
ADD COLUMN earnings_accepted TINYINT(1) NOT NULL DEFAULT 0
AFTER session_status;

ALTER TABLE `host_managements`
  ADD COLUMN `consultant_signature` VARCHAR(255) NULL AFTER `reject_reason`,
  ADD COLUMN `consultant_full_name` VARCHAR(255) NULL AFTER `consultant_signature`,
  ADD COLUMN `consultant_signature_date` DATE NULL AFTER `consultant_full_name`,
  ADD COLUMN `consultant_signed_at` TIMESTAMP NULL AFTER `consultant_signature_date`;

ALTER TABLE `host_managements`
  ADD COLUMN `university_profile_link` VARCHAR(255) NULL AFTER `academic_profile_linkedin`;

ALTER TABLE `communities`
  MODIFY COLUMN `city` VARCHAR(150) NULL;

CREATE TABLE IF NOT EXISTS `community_advisors` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `community_id` BIGINT UNSIGNED NOT NULL,
  `advisor_id` BIGINT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `community_advisors_community_id_advisor_id_unique` (`community_id`, `advisor_id`),
  KEY `community_advisors_advisor_id_index` (`advisor_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `research_cafes`
  ADD COLUMN `has_community_ambassador_advisor_access` TINYINT UNSIGNED NOT NULL DEFAULT 0
  COMMENT '1 = Yes community Ambassador/Advisor tools; 0 = No'
  AFTER `host_dashboard_access`;

ALTER TABLE `research_cafes`
  ADD COLUMN `has_community_secretary_access` TINYINT UNSIGNED NOT NULL DEFAULT 0
  COMMENT '1 = Yes community Secretary tools; 0 = No'
  AFTER `has_community_ambassador_advisor_access`;

CREATE TABLE IF NOT EXISTS `community_view_tracks` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `community_id` BIGINT UNSIGNED NOT NULL,
  `member_id` BIGINT UNSIGNED NOT NULL,
  `viewed_at` TIMESTAMP NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `community_view_tracks_community_id_member_id_index` (`community_id`, `member_id`),
  KEY `community_view_tracks_viewed_at_index` (`viewed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `campus_suggestions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `member_id` BIGINT UNSIGNED NOT NULL,
  `university_name` VARCHAR(255) NULL,
  `country_id` INT UNSIGNED NULL,
  `country_name` VARCHAR(150) NULL,
  `member_name` VARCHAR(255) NULL,
  `member_email` VARCHAR(255) NULL,
  `programmes` JSON NULL,
  `faculty_name` VARCHAR(255) NULL,
  `faculty_designation` VARCHAR(255) NULL,
  `faculty_email` VARCHAR(255) NULL,
  `interested_students` INT UNSIGNED NULL,
  `additional_notes` TEXT NULL,
  `status` TINYINT NOT NULL DEFAULT 0 COMMENT '0 = pending, 1 = approved, 2 = declined',
  `rejection_remarks` TEXT NULL,
  `reviewed_by` BIGINT UNSIGNED NULL,
  `reviewed_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `campus_suggestions_member_id_index` (`member_id`),
  KEY `campus_suggestions_status_index` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `campus_suggestions`
  ADD COLUMN `rejection_remarks` TEXT NULL AFTER `status`;

ALTER TABLE `research_cafes`
  ADD COLUMN `has_community_ambassador_access` TINYINT UNSIGNED NOT NULL DEFAULT 0
  COMMENT '1 = community Ambassador tools; 0 = No'
  AFTER `has_community_ambassador_advisor_access`,
  ADD COLUMN `has_community_advisor_access` TINYINT UNSIGNED NOT NULL DEFAULT 0
  COMMENT '1 = community Advisor tools; 0 = No'
  AFTER `has_community_ambassador_access`;

UPDATE `research_cafes`
SET `has_community_ambassador_access` = 1,
    `has_community_advisor_access` = 1
WHERE `has_community_ambassador_advisor_access` = 1;

ALTER TABLE `research_cafes`
  DROP COLUMN `has_community_ambassador_advisor_access`;


  CREATE TABLE `community_posts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `community_id` BIGINT UNSIGNED NOT NULL,
  `member_id` BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'feed author (research_cafes)',
  `created_by` BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'admin audit',
  `updated_by` BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'admin audit',
  `type` VARCHAR(20) NOT NULL DEFAULT 'post' COMMENT 'post | resource',
  `title` VARCHAR(255) NULL DEFAULT NULL,
  `body` LONGTEXT NULL DEFAULT NULL,
  `image` BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'media id (AWS)',
  `link_url` VARCHAR(500) NULL DEFAULT NULL,
  `link_title` VARCHAR(255) NULL DEFAULT NULL,
  `link_meta` VARCHAR(255) NULL DEFAULT NULL,
  `is_pinned` TINYINT(1) NOT NULL DEFAULT 0,
  `likes_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `comments_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `status` TINYINT NOT NULL DEFAULT 1 COMMENT '1 = active, 0 = hidden',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `community_posts_community_id_index` (`community_id`),
  KEY `community_posts_community_id_type_status_index` (`community_id`, `type`, `status`),
  KEY `community_posts_community_id_is_pinned_created_at_index` (`community_id`, `is_pinned`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `seat_reservation_memberships`
  ADD COLUMN `refund_reason` TEXT NULL AFTER `attendance_status`;

ALTER TABLE `community_group_members`
  ADD COLUMN `is_blocked` TINYINT UNSIGNED NOT NULL DEFAULT 0 AFTER `status`,
  ADD COLUMN `blocked_at` DATETIME NULL DEFAULT NULL AFTER `is_blocked`,
  ADD COLUMN `blocked_by` BIGINT UNSIGNED NULL DEFAULT NULL AFTER `blocked_at`;

CREATE TABLE IF NOT EXISTS `community_member_removal_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `community_id` BIGINT UNSIGNED NOT NULL,
  `member_id` BIGINT UNSIGNED NOT NULL,
  `removed_by` BIGINT UNSIGNED NOT NULL,
  `removed_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `community_member_removal_logs_community_id_index` (`community_id`),
  KEY `community_member_removal_logs_member_id_index` (`member_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


ALTER TABLE `seat_reservation_memberships`
  ADD COLUMN `refund_reason` TEXT NULL AFTER `attendance_status`;


  ALTER TABLE `events`
  ADD COLUMN `payout_invoice_status` VARCHAR(20) NOT NULL DEFAULT 'pending',
  ADD INDEX `events_payout_invoice_status_index` (`payout_invoice_status`);


-- ============================================================================
-- CAFÉ WALLET  (safe to re-run: every statement below is guarded)
-- ============================================================================

-- 1) Member access flag (MySQL has no ADD COLUMN IF NOT EXISTS, so check first)
SET @col_exists := (
  SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME   = 'research_cafes'
    AND COLUMN_NAME  = 'has_cafe_wallet_access'
);
SET @sql := IF(@col_exists = 0,
  'ALTER TABLE `research_cafes`
     ADD COLUMN `has_cafe_wallet_access` TINYINT UNSIGNED NOT NULL DEFAULT 0
     COMMENT ''1 = Yes Café Wallet access; 0 = No''
     AFTER `has_community_secretary_access`',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;


-- 2) Wallet master
CREATE TABLE IF NOT EXISTS `cafe_wallets` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `member_id` BIGINT UNSIGNED NOT NULL,
  `wallet_number` VARCHAR(32) NOT NULL,
  `status` VARCHAR(16) NOT NULL DEFAULT 'active',
  `currency` CHAR(3) NOT NULL DEFAULT 'GBP',
  `balance` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `held_balance` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `low_balance_threshold` DECIMAL(14,2) NULL,
  `transaction_limit` DECIMAL(14,2) NULL,
  `allow_card_topups` TINYINT(1) NOT NULL DEFAULT 1,
  `email_on_activation` TINYINT(1) NOT NULL DEFAULT 1,
  `activated_at` TIMESTAMP NULL DEFAULT NULL,
  `activated_by_admin_id` BIGINT UNSIGNED NULL,
  `status_changed_at` TIMESTAMP NULL DEFAULT NULL,
  `status_changed_by_admin_id` BIGINT UNSIGNED NULL,
  `status_reason` TEXT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,

  PRIMARY KEY (`id`),
  UNIQUE KEY `cafe_wallets_member_id_unique` (`member_id`),
  UNIQUE KEY `cafe_wallets_wallet_number_unique` (`wallet_number`),
  KEY `cafe_wallets_status_index` (`status`),
  KEY `cafe_wallets_activated_by_admin_id_index` (`activated_by_admin_id`),
  KEY `cafe_wallets_status_changed_by_admin_id_index` (`status_changed_by_admin_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- 3) Ledger
CREATE TABLE IF NOT EXISTS `cafe_wallet_transactions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `wallet_id` BIGINT UNSIGNED NOT NULL,
  `transaction_ref` VARCHAR(64) NOT NULL,
  `type` VARCHAR(32) NOT NULL,
  `status` VARCHAR(16) NOT NULL DEFAULT 'completed',
  `amount` DECIMAL(14,2) NOT NULL,
  `currency` CHAR(3) NOT NULL DEFAULT 'GBP',
  `balance_before` DECIMAL(14,2) NOT NULL,
  `balance_after` DECIMAL(14,2) NOT NULL,
  `held_balance_before` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `held_balance_after` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `description` VARCHAR(255) NOT NULL,
  `note` TEXT NULL,
  `source_type` VARCHAR(50) NULL,
  `source_id` BIGINT UNSIGNED NULL,
  `external_reference` VARCHAR(100) NULL,
  `related_transaction_id` BIGINT UNSIGNED NULL,
  `idempotency_key` VARCHAR(100) NULL,
  `admin_id` BIGINT UNSIGNED NULL,
  `metadata` JSON NULL,
  `processed_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,

  PRIMARY KEY (`id`),
  UNIQUE KEY `cafe_wallet_transactions_transaction_ref_unique` (`transaction_ref`),
  UNIQUE KEY `cafe_wallet_transactions_idempotency_key_unique` (`idempotency_key`),
  KEY `cafe_wallet_transactions_wallet_created_idx` (`wallet_id`, `created_at`),
  KEY `cafe_wallet_transactions_wallet_type_status_idx` (`wallet_id`, `type`, `status`),
  KEY `cafe_wallet_transactions_source_id_index` (`source_id`),
  KEY `cafe_wallet_transactions_external_reference_index` (`external_reference`),
  KEY `cafe_wallet_transactions_admin_id_index` (`admin_id`),

  CONSTRAINT `cafe_wallet_transactions_wallet_fk`
    FOREIGN KEY (`wallet_id`) REFERENCES `cafe_wallets` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `cafe_wallet_transactions_related_fk`
    FOREIGN KEY (`related_transaction_id`) REFERENCES `cafe_wallet_transactions` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- 4) Audit trail
CREATE TABLE IF NOT EXISTS `cafe_wallet_audit_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `wallet_id` BIGINT UNSIGNED NOT NULL,
  `admin_id` BIGINT UNSIGNED NULL,
  `action` VARCHAR(50) NOT NULL,
  `transaction_ref` VARCHAR(64) NULL,
  `old_values` JSON NULL,
  `new_values` JSON NULL,
  `note` TEXT NULL,
  `ip_address` VARCHAR(45) NULL,
  `user_agent` TEXT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,

  PRIMARY KEY (`id`),
  KEY `cafe_wallet_audit_logs_wallet_created_idx` (`wallet_id`, `created_at`),
  KEY `cafe_wallet_audit_logs_admin_id_index` (`admin_id`),
  KEY `cafe_wallet_audit_logs_action_index` (`action`),
  KEY `cafe_wallet_audit_logs_transaction_ref_index` (`transaction_ref`),

  CONSTRAINT `cafe_wallet_audit_logs_wallet_fk`
    FOREIGN KEY (`wallet_id`) REFERENCES `cafe_wallets` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- 5) Reference counter (one row per prefix per year: SYS-2026-001, PAY-2026-001, ...)
CREATE TABLE IF NOT EXISTS `cafe_wallet_reference_sequences` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `prefix` VARCHAR(8) NOT NULL,
  `year` SMALLINT UNSIGNED NOT NULL,
  `next_value` BIGINT UNSIGNED NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,

  PRIMARY KEY (`id`),
  UNIQUE KEY `cafe_wallet_ref_seq_prefix_year_unique` (`prefix`, `year`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



