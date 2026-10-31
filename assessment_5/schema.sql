CREATE TABLE `Partner_agencies` (
    `partner_agency_id` int(11) PRIMARY KEY NOT NULL AUTO_INCREMENT,
    `agency_name` varchar(128) NOT NULL,
    `business_address` varchar(256) NOT NULL,
    `primary_contact_name` varchar(128) NOT NULL,
    `phone_number` varchar(15) NOT NULL ,
    `status` ENUM('Active', 'Inactive') NOT NULL DEFAULT 'Active'
);
INSERT INTO `Partner_agencies`(`partner_agency_id`, `agency_name`, `business_address`, `primary_contact_name`, `phone_number`, `status`)
VALUES
    (1, 'Demo Community Support', '10 Example Street, Carlton VIC','Emma Lee', '0300000001', 'Active'),
    (2, 'Demo Family Services', '20 Example Road, Footscray VIC','Noah Wong', '0300000002', 'Inactive');

CREATE TABLE `Users` (
    `user_id` int(11) PRIMARY KEY NOT NULL AUTO_INCREMENT,
    `first_name` varchar(128) NOT NULL,
    `last_name` varchar(128) NOT NULL,
    `email` varchar(128) NOT NULL UNIQUE,
    `password` varchar(255) NOT NULL,
    `role` ENUM('Staff', 'Caseworker') NOT NULL,
    `account_status` ENUM('Active', 'Inactive') NOT NULL DEFAULT 'Active',
    `partner_agency_id` int(11) NULL,
    `phone_number` varchar(15) NULL,
    `staff_notes` TEXT NULL,

    CONSTRAINT `fk_partner_agency` FOREIGN KEY (`partner_agency_id`) REFERENCES `Partner_agencies`(`partner_agency_id`) ON DELETE RESTRICT,
    CONSTRAINT `chk_caseworker` CHECK (`role` != 'Caseworker' OR `partner_agency_id` IS NOT NULL AND phone_number IS NOT NULL AND TRIM(phone_number) != '')
);
INSERT INTO `Users`(`user_id`, `first_name`, `last_name`, `email`, `password`,`role`, `account_status`, `partner_agency_id`,`phone_number`, `staff_notes`)
VALUES
    (1, 'Emma', 'Wilson', 'emma.wilson@example.com', '$2y$10$dzXDB29oBV1CyeYwb.ILAuoRbKy/vI7A31GxP3sI59rgNOF9yVm0e', 'Staff', 'Active', NULL, NULL, NULL),
    (2, 'Darren', 'Thomson', 'darren.thomson@example.com', '$2y$10$DDaxQrw6IO3DNkHbDW8Tr.9ilNealIr7iO4mLDtDpX5IN5Z1HDf0S', 'Staff', 'Active', NULL, NULL, NULL),
    (3, 'Sarah', 'Jenkins', 'sarah.jenkins@example.com', '$2y$10$ag2KQz6FXiPSxyhanNZfROh1Zo4LoL6wlfrZqH06APfXp/VZw5X9e', 'Caseworker', 'Active', 1, '0400000003', 'Approved caseworker.'),
    (4, 'Mark', 'Wood', 'mark.wood@example.com', '$2y$10$5em1DChHw1wR9J78P.VYruuO6jt7gWLqCrLz3Lpzed1LawL8Lj1bC', 'Caseworker', 'Active', 1, '0400000004', 'Approved caseworker.'),
    (5, 'Chloe', 'Evans', 'chloe.evans@example.com', '$2y$10$X/BMFJC5pladIOuu.CP1I..P3Hgs.twzNyhOAMvB92UWt2fNEPOMm', 'Staff', 'Active', NULL, NULL, NULL),
    (6, 'Paul', 'Walker', 'paul.walker@example.com', '$2y$10$Tpu9luqqkhfg96hZedy9YOqd1/CGmiXiqiS3TGOJfv0CIq79zk5Ja', 'Caseworker', 'Inactive', 1, '0400000006', 'Account deactivated.');

CREATE TABLE `Donation_offers` (
    `donation_offer_id` int(11) PRIMARY KEY NOT NULL AUTO_INCREMENT,
    `donor_name` varchar(128) NOT NULL,
    `phone_number` varchar(15) NOT NULL,
    `pick_up_suburb` varchar(128) NOT NULL,
    `can_deliver` BOOLEAN NOT NULL DEFAULT FALSE,
    `availability` TEXT NOT NULL,
    `access_notes` TEXT NULL,
    `collection_arrangement_details` TEXT NULL,
    `submission_date` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO `Donation_offers`(`donation_offer_id`, `donor_name`, `phone_number`,`pick_up_suburb`, `can_deliver`, `availability`,`access_notes`, `collection_arrangement_details`, `submission_date`)
VALUES
    (1, 'Jamie Wilson', '0400000011', 'Carlton', 0,'Weekdays after 4 pm', 'Ground floor. Street parking.','Call before pickup.', '2026-10-18 10:00:00'),
    (2, 'Sam Patel', '0400000012', 'Brunswick', 1, 'Saturday morning', 'Items stored in garage.','Donor can deliver after staff approval.', '2026-10-19 11:00:00'),
    (3, 'Jordan Smith', '0400000013', 'Parkville', 0,'Tuesday or Thursday afternoon', 'Lift access available.','Two people needed for large items.', '2026-10-20 09:00:00');


CREATE TABLE `Items` (
    `item_id` int(11) PRIMARY KEY NOT NULL AUTO_INCREMENT,
    `donation_offer_id` int(11) NOT NULL,
    `category` ENUM('Furniture', 'Appliance') NOT NULL,
    `item_type` VARCHAR(128) NOT NULL,
    `description` TEXT NOT NULL,
    `image` VARCHAR(255) NOT NULL,
    `condition` ENUM('New', 'Good', 'Fair - minor wear', 'Poor') NOT NULL,
    `approximate_dimensions` VARCHAR(128) NOT NULL,
    `movement_information` TEXT NOT NULL,
    `concern_notes` TEXT NULL,
    `brand` VARCHAR(128) NULL,
    `model` VARCHAR(128) NULL,
    `working_condition` TEXT NULL,
    `electrical_safety_notes` TEXT NULL,
    `status` ENUM('Submitted','Under review','Accepted - awaiting arrival','Rejected','Available','Allocated','Collected','Unavailable') NOT NULL DEFAULT 'Submitted',
    `arrival_confirmed_at` DATETIME NULL,
    `arrival_confirmed_by` INT(11) NULL,
    `staff_review_notes` TEXT NULL,
    `rejection_reason` TEXT NULL,

    CONSTRAINT `fk_items_donation_offer` FOREIGN KEY (`donation_offer_id`) REFERENCES `Donation_offers` (`donation_offer_id`) ON DELETE RESTRICT,
    CONSTRAINT `fk_items_arrival_staff` FOREIGN KEY (`arrival_confirmed_by`) REFERENCES `Users` (`user_id`) ON DELETE RESTRICT
);
INSERT INTO `Items`(`item_id`, `donation_offer_id`, `category`, `item_type`,`description`, `image`, `condition`, `approximate_dimensions`,`movement_information`, `concern_notes`,`brand`, `model`, `working_condition`, `electrical_safety_notes`,`status`, `arrival_confirmed_at`, `arrival_confirmed_by`,`staff_review_notes`, `rejection_reason`)
VALUES
    (1, 1, 'Furniture', 'Couch',
     'Grey two-seat couch.', 'uploads/items/demo_couch.jpg',
     'Good', '160 x 85 x 80 cm',
     'Two people required.', 'Small mark on back.',
     NULL, NULL, NULL, NULL,
     'Available', '2026-10-20 10:00:00', 1,
     'Inspected on arrival.', NULL),

    (2, 1, 'Appliance', 'Refrigerator',
     'White refrigerator.', 'uploads/items/demo_fridge.jpg',
     'Poor', '60 x 65 x 170 cm',
     'Trolley and two people required.', 'Damaged power cable.',
     'DemoBrand', 'FR100', 'Donor reports intermittent cooling.',
     'Damaged cable reported. Do not connect to power.',
     'Rejected', NULL, NULL,
     'Rejected during review.', 'Electrical safety concerns.'),

    (3, 1, 'Furniture', 'Table',
     'Wooden dining table.', 'uploads/items/demo_table.jpg',
     'Good', '140 x 80 x 75 cm',
     'Two people required. Legs removable.', NULL,
     NULL, NULL, NULL, NULL,
     'Under review', NULL, NULL,
     'Checking storage space.', NULL),

    (4, 2, 'Appliance', 'Microwave',
     'Compact microwave.', 'uploads/items/demo_microwave.jpg',
     'Good', '45 x 35 x 26 cm',
     'One person can carry.', NULL,
     'DemoBrand', 'MW200', 'Donor reports fully working.',
     'Staff inspection required before availability.',
     'Accepted - awaiting arrival', NULL, NULL,
     'Accepted. Awaiting donor delivery.', NULL),

    (5, 2, 'Furniture', 'Desk',
     'Small study desk.', 'uploads/items/demo_desk.jpg',
     'Fair - minor wear', '100 x 55 x 75 cm',
     'Two people recommended.', 'Minor scratches.',
     NULL, NULL, NULL, NULL,
     'Allocated', '2026-10-21 10:00:00', 1,
     'Suitable for allocation.', NULL),

    (6, 3, 'Furniture', 'Chair',
     'Wooden dining chair.', 'uploads/items/demo_chair.jpg',
     'Good', '45 x 45 x 90 cm',
     'One person can carry.', NULL,
     NULL, NULL, NULL, NULL,
     'Collected', '2026-10-21 11:00:00', 1,
     'Inspected on arrival.', NULL),

    (7, 3, 'Furniture', 'Bed',
     'Single bed frame without mattress.', 'uploads/items/demo_bed.jpg',
     'Good', '195 x 95 x 90 cm',
     'Disassembled. Van required.', NULL,
     NULL, NULL, NULL, NULL,
     'Available', '2026-10-21 12:00:00', 1,
     'Previous allocation expired. Returned to availability.', NULL),

    (8, 3, 'Furniture', 'Table',
     'Small coffee table.', 'uploads/items/demo_coffee_table.jpg',
     'Good', '80 x 50 x 40 cm',
     'One person can carry.', NULL,
     NULL, NULL, NULL, NULL,
     'Submitted', NULL, NULL, NULL, NULL);



CREATE TABLE `Requests`(
    `request_id` INT(11) PRIMARY KEY NOT NULL AUTO_INCREMENT,
    `caseworker_id` INT(11) NOT NULL,
    `partner_agency_id` INT(11) NOT NULL,
    `client_household_suburb` VARCHAR(128) NOT NULL,
    `priority` ENUM('High', 'Urgent', 'Low', 'Normal') NOT NULL DEFAULT 'Normal',
    `status` ENUM('Draft','Submitted','Partially allocated','Ready for pickup','Fulfilled','Cancelled','Closed') NOT NULL DEFAULT 'Draft',
    `staff_decision_notes` TEXT NULL,
    `decline_or_closure_reason` TEXT NULL,
    `submitted_at` DATETIME NULL,
    `relevant_circumstances` TEXT NOT NULL,
    `transport_constraints` TEXT NULL,

    CONSTRAINT `fk_requests_caseworker` FOREIGN KEY (`caseworker_id`) REFERENCES `Users` (`user_id`) ON DELETE RESTRICT,
    CONSTRAINT `fk_requests_agency` FOREIGN KEY (`partner_agency_id`) REFERENCES `Partner_agencies` (`partner_agency_id`) ON DELETE RESTRICT
);
INSERT INTO `Requests`(`request_id`, `caseworker_id`, `partner_agency_id`,`client_household_suburb`, `priority`, `status`,`staff_decision_notes`, `decline_or_closure_reason`,`submitted_at`, `relevant_circumstances`, `transport_constraints`)
VALUES
    (1, 2, 1, 'Carlton', 'High', 'Submitted',
     NULL, NULL, '2026-10-22 09:00:00',
     'Household moving into unfurnished accommodation.',
     'Requires collection assistance.'),

    (2, 3, 1, 'Brunswick', 'Normal', 'Submitted',
     NULL, NULL, '2026-10-22 10:00:00',
     'Household needs seating.',
     'Caseworker can arrange a van.'),

    (3, 2, 1, 'Parkville', 'High', 'Ready for pickup',
     'Desk allocated. Collection arranged.', NULL, '2026-10-23 09:00:00',
     'Student household needs a study desk.',
     'Van available on collection day.'),

    (4, 3, 1, 'Footscray', 'Normal', 'Fulfilled',
     'Chair collected.', NULL, '2026-10-22 11:00:00',
     'Household needs a dining chair.',
     'Caseworker arranged transport.'),

    (5, 2, 1, 'North Melbourne', 'Normal', 'Closed',
     'Pickup deadline passed.', 'Allocation expired without collection.',
     '2026-10-21 13:00:00',
     'Household requested a bed frame.',
     'Van collection was required.');


CREATE TABLE `Request_items`(
    `request_item_id` INT(11) PRIMARY KEY NOT NULL AUTO_INCREMENT,
    `request_id` INT(11) NOT NULL,
    `item_id` INT(11) NOT NULL,
    `status` ENUM('Pending','Allocated','Cancelled - allocated elsewhere','Expired','Collected') NOT NULL DEFAULT 'Pending',

    CONSTRAINT `uq_request_item`UNIQUE (`request_id`, `item_id`),
    CONSTRAINT `fk_request_items_request` FOREIGN KEY (`request_id`) REFERENCES `Requests` (`request_id`) ON DELETE RESTRICT,
    CONSTRAINT `fk_request_items_item` FOREIGN KEY (`item_id`) REFERENCES `Items` (`item_id`) ON DELETE RESTRICT
);
INSERT INTO `Request_items`(`request_item_id`, `request_id`, `item_id`, `status`)
VALUES
    (1, 1, 1, 'Pending'),
    (2, 1, 7, 'Pending'),
    (3, 2, 1, 'Pending'),
    (4, 3, 5, 'Allocated'),
    (5, 4, 6, 'Collected'),
    (6, 5, 7, 'Expired');


CREATE TABLE `Allocations`(
    `allocation_id` INT(11) PRIMARY KEY NOT NULL AUTO_INCREMENT,
    `request_item_id` INT(11) NOT NULL,
    `allocated_by` INT(11) NOT NULL,
    `allocated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `pickup_deadline` DATETIME GENERATED ALWAYS AS (DATE_ADD(`allocated_at`, INTERVAL 72 HOUR)) STORED,
    `status` ENUM('Allocated','Collected','Expired','Cancelled') NOT NULL DEFAULT 'Allocated',
    `expired_at` DATETIME NULL,
    `collected_at` DATETIME NULL,
    `fulfilment_notes` TEXT NULL,

    CONSTRAINT `fk_allocations_request_item` FOREIGN KEY (`request_item_id`) REFERENCES `Request_items` (`request_item_id`) ON DELETE RESTRICT,
    CONSTRAINT `fk_allocations_staff` FOREIGN KEY (`allocated_by`) REFERENCES `Users` (`user_id`) ON DELETE RESTRICT
);
INSERT INTO `Allocations`(`allocation_id`, `request_item_id`, `allocated_by`,`allocated_at`, `status`, `expired_at`,`collected_at`, `fulfilment_notes`)
VALUES
    (1, 4, 1, '2026-10-25 10:00:00',
     'Allocated', NULL, NULL,
     'Awaiting collection. Pickup deadline is 28 October at 10 am.'),

    (2, 5, 1, '2026-10-22 12:00:00',
     'Collected', NULL, '2026-10-23 14:00:00',
     'Collected by the caseworker.'),

    (3, 6, 1, '2026-10-21 14:00:00',
     'Expired', '2026-10-24 14:00:00', NULL,
     'Not collected within 72 hours. Item returned to Available.');

CREATE TABLE `Cart_items`(
    `cart_item_id` INT(11) PRIMARY KEY NOT NULL AUTO_INCREMENT,
    `user_id` INT(11) NOT NULL,
    `item_id` INT(11) NOT NULL,
    UNIQUE KEY uq_user_item (user_id, item_id),
    CONSTRAINT fk_cart_user FOREIGN KEY (user_id) REFERENCES users (user_id) ON DELETE CASCADE,
    CONSTRAINT fk_cart_item FOREIGN KEY (item_id) REFERENCES items (item_id) ON DELETE CASCADE
);


