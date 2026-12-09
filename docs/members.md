# Members
Returns member IDs. Clients should retrieve the full entity externally (e.g. at Congressus).

Method | URI
-|-
`GET` | /members/todays-birthdays
`GET` | /members/rfid/{rfid}
`DELETE` | /members/rfid/{rfid}
`PUT` | /members/{id}/rfid/{rfid}
`POST` | /members/rfid/activate/{token}

#### Database migrations
```sql
CREATE TABLE `birthdays` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `member_id` int(11) NOT NULL,
  `date_of_birth` date NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `member_id` (`member_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

```sql
CREATE TABLE `rfid` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `rfid` varchar(255) NOT NULL,
  `member_id` int(11) NOT NULL,
  `is_activated` tinyint(1) NOT NULL DEFAULT 0,
  `activation_token_hash` varchar(255) DEFAULT NULL,
  `activation_token_valid_until` datetime DEFAULT NULL,
  `registered_at` datetime NOT NULL,
  `last_used_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `rfid` (`rfid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```
