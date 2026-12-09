# W.S.G. Isaac Newton - HTTP REST API
This system has 2 goals:
- Provide a internal use, single access point for data that is shared between different, independent apps.
- Expose endpoints that can be used for integration with 3rd party apps, notably webhooks.

## Architecture

### Database
The software requires a MySQL/MariaDB database with an InnoDB engine. You can find the SQL queries to create the tables per domain in the documentation. The software is tested with MariaDB 10.

### Access control
The system requires clients to authenticate themselves. This is currently always done with HTTP Basic Authentication.

#### Database migrations
```sql
CREATE TABLE `basic_auth` (
	`scope` VARCHAR(255) NOT NULL DEFAULT '' COLLATE 'utf8mb4_unicode_ci',
	`password_hash` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci',
	`active` BIT(1) NOT NULL DEFAULT b'0',
	PRIMARY KEY (`scope`) USING BTREE
)
COLLATE='utf8mb4_unicode_ci'
ENGINE=InnoDB
;
```

### Webhooks
Congressus provides webhook integration such that they will make a webhook call to your registered endpoint, whenever certain changes happen in the administration. This is used to push information relating to the Directory and Member domains. More integration can easily be added in the future.

## Domains
- [Webhooks/Conressus](docs/webhooks/congressus.md)
- [Members](docs/members.md)
- [Directory](docs/directory.md)
- [Puzzles](docs/puzzles.md)
- [Polls](docs/polls.md)
