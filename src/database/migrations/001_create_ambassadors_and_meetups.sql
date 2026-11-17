-- Core data model: ambassadors, meetups and the link between them.
-- Written to run unchanged on MySQL 8 and MariaDB 10.4+.

CREATE TABLE ambassadors (
    id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    slug         VARCHAR(80)  NOT NULL,
    name         VARCHAR(120) NOT NULL,
    linkedin_url VARCHAR(255) NULL,
    discipline   VARCHAR(120) NOT NULL,
    city         VARCHAR(80)  NOT NULL,
    created_at   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY ambassadors_slug_unique (slug),
    KEY ambassadors_city_index (city)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- starts_at and ends_at are local times in Europe/Amsterdam.
-- image is a file name inside public/assets/meetups, or NULL for a generated poster.
CREATE TABLE meetups (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    slug       VARCHAR(120) NOT NULL,
    title      VARCHAR(200) NOT NULL,
    location   VARCHAR(200) NOT NULL,
    city       VARCHAR(80)  NOT NULL,
    image      VARCHAR(255) NULL,
    luma_url   VARCHAR(255) NULL,
    starts_at  DATETIME     NOT NULL,
    ends_at    DATETIME     NULL,
    summary    TEXT         NOT NULL,
    created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY meetups_slug_unique (slug),
    KEY meetups_starts_at_index (starts_at),
    KEY meetups_city_index (city)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Which ambassadors were involved in which meetup. position orders them per meetup.
CREATE TABLE meetup_ambassador (
    meetup_id     INT UNSIGNED     NOT NULL,
    ambassador_id INT UNSIGNED     NOT NULL,
    position      TINYINT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (meetup_id, ambassador_id),
    KEY meetup_ambassador_ambassador_index (ambassador_id),
    CONSTRAINT meetup_ambassador_meetup_fk FOREIGN KEY (meetup_id) REFERENCES meetups (id) ON DELETE CASCADE,
    CONSTRAINT meetup_ambassador_ambassador_fk FOREIGN KEY (ambassador_id) REFERENCES ambassadors (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
