# Directory
More specifically an LDAP directory, however the system is protocol-agnostic. The directory is used for the 'active member administration' that is built on top of the Congressus administration. Note: this domain has a dependency on Congressus Webhooks.

Method | URI
-|-
`GET` | /directory/event-queue
`POST` | /directory/event-queue/pop
`PUT` | /directory/event-queue/{id}/mark

## Database migrations
```sql
CREATE TABLE `directory_event_queue` (
	`id` INT(11) NOT NULL AUTO_INCREMENT,
	`event_status` ENUM('pending','processing','processed','failed') NOT NULL DEFAULT 'pending' COLLATE 'utf8mb4_unicode_ci',
	`event_trigger` ENUM('group_added','group_updated','group_deleted','group_membership_added','group_membership_updated','group_membership_deleted') NOT NULL COLLATE 'utf8mb4_unicode_ci',
	`group_id` INT(11) NOT NULL,
	`group_name` VARCHAR(255) NOT NULL COLLATE 'utf8mb4_unicode_ci',
	`group_breadcrumbs` VARCHAR(255) NOT NULL COLLATE 'utf8mb4_unicode_ci',
	`member_id` INT(11) NULL DEFAULT NULL,
	`created_at` DATETIME NOT NULL DEFAULT current_timestamp(),
	PRIMARY KEY (`id`) USING BTREE
)
COLLATE='utf8mb4_unicode_ci'
ENGINE=InnoDB
;
```
