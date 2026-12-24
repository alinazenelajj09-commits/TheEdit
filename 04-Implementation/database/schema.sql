-- THE EDIT – relational schema (MySQL 8 / MariaDB 10.4+)
-- The script never drops anything. Select the target database first
-- (phpMyAdmin: click the database "the_edit"; CLI: mysql the_edit < schema.sql).

SET NAMES utf8mb4;

-- ---------------------------------------------------------------- shared
CREATE TABLE IF NOT EXISTS users (
    user_id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    first_name        VARCHAR(60)  NOT NULL,
    last_name         VARCHAR(60)  NOT NULL,
    email             VARCHAR(190) NOT NULL,
    password_hash     VARCHAR(255) NOT NULL,
    role              VARCHAR(10)  NOT NULL,
    registration_date DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id),
    UNIQUE KEY uq_users_email (email),
    UNIQUE KEY uq_users_id_role (user_id, role),
    CONSTRAINT ck_users_role CHECK (role IN ('reader', 'editor'))
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Editor and Reader extend User (one table per class). The fixed role column
-- plus the composite foreign key guarantee that a reader row can only belong
-- to a user whose role is 'reader', and an editor row to an 'editor'.
CREATE TABLE IF NOT EXISTS editors (
    user_id        INT UNSIGNED NOT NULL,
    role           VARCHAR(10)  NOT NULL DEFAULT 'editor',
    editor_name    VARCHAR(120) NOT NULL,
    specialization VARCHAR(120) NOT NULL DEFAULT '',
    biography      TEXT NULL,
    PRIMARY KEY (user_id),
    KEY ix_editors_user_role (user_id, role),
    CONSTRAINT fk_editors_user FOREIGN KEY (user_id, role) REFERENCES users (user_id, role) ON DELETE CASCADE,
    CONSTRAINT ck_editors_role CHECK (role = 'editor')
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS readers (
    user_id      INT UNSIGNED NOT NULL,
    role         VARCHAR(10)  NOT NULL DEFAULT 'reader',
    display_name VARCHAR(60) NOT NULL,
    bio          VARCHAR(400) NOT NULL DEFAULT '',
    PRIMARY KEY (user_id),
    KEY ix_readers_user_role (user_id, role),
    CONSTRAINT fk_readers_user FOREIGN KEY (user_id, role) REFERENCES users (user_id, role) ON DELETE CASCADE,
    CONSTRAINT ck_readers_role CHECK (role = 'reader')
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- ---------------------------------------- content management & discovery
CREATE TABLE IF NOT EXISTS categories (
    category_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name        VARCHAR(60)  NOT NULL,
    slug        VARCHAR(60)  NOT NULL,
    description VARCHAR(300) NOT NULL DEFAULT '',
    cover_image VARCHAR(120) NULL,
    PRIMARY KEY (category_id),
    UNIQUE KEY uq_categories_name (name),
    UNIQUE KEY uq_categories_slug (slug)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS articles (
    article_id       INT UNSIGNED NOT NULL AUTO_INCREMENT,
    editor_id        INT UNSIGNED NOT NULL,
    category_id      INT UNSIGNED NOT NULL,
    title            VARCHAR(160) NOT NULL,
    slug             VARCHAR(190) NOT NULL,
    excerpt          VARCHAR(320) NOT NULL,
    content          MEDIUMTEXT   NOT NULL,
    status           ENUM('draft', 'under_validation', 'validated', 'published', 'unpublished', 'deleted')
                     NOT NULL DEFAULT 'draft',
    source           VARCHAR(200) NOT NULL,
    target_skin_type ENUM('all', 'normal', 'dry', 'oily', 'combination', 'sensitive') NULL,
    budget_range     ENUM('budget', 'mid', 'premium', 'luxury') NULL,
    cover_image      VARCHAR(120) NULL,
    image_alt        VARCHAR(200) NOT NULL DEFAULT '',
    is_featured      TINYINT(1)   NOT NULL DEFAULT 0,
    publication_date DATETIME     NULL,
    created_at       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (article_id),
    UNIQUE KEY uq_articles_slug (slug),
    KEY ix_articles_status_date (status, publication_date),
    KEY ix_articles_status_category_date (status, category_id, publication_date),
    KEY ix_articles_editor (editor_id, updated_at),
    KEY ix_articles_title (title),
    CONSTRAINT fk_articles_editor FOREIGN KEY (editor_id) REFERENCES editors (user_id),
    CONSTRAINT fk_articles_category FOREIGN KEY (category_id) REFERENCES categories (category_id)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- ----------------------------------------- personalization & recommendations
-- One row per interest, so a reader can follow several categories.
-- NULL in any criterion means "not specified" and is left out of the score.
CREATE TABLE IF NOT EXISTS preferences (
    preference_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    reader_id     INT UNSIGNED NOT NULL,
    category_id   INT UNSIGNED NULL,
    skin_type     ENUM('normal', 'dry', 'oily', 'combination', 'sensitive') NULL,
    budget_range  ENUM('budget', 'mid', 'premium', 'luxury') NULL,
    updated_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (preference_id),
    UNIQUE KEY uq_preferences_reader_category (reader_id, category_id),
    CONSTRAINT fk_preferences_reader FOREIGN KEY (reader_id) REFERENCES readers (user_id) ON DELETE CASCADE,
    CONSTRAINT fk_preferences_category FOREIGN KEY (category_id) REFERENCES categories (category_id)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS recommendations (
    recommendation_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    reader_id         INT UNSIGNED NOT NULL,
    article_id        INT UNSIGNED NOT NULL,
    relevance_score   DECIMAL(5, 2) NOT NULL,
    generated_date    DATETIME NOT NULL,
    PRIMARY KEY (recommendation_id),
    UNIQUE KEY uq_recommendations_reader_article (reader_id, article_id),
    KEY ix_recommendations_reader_score (reader_id, relevance_score),
    CONSTRAINT fk_recommendations_reader FOREIGN KEY (reader_id) REFERENCES readers (user_id) ON DELETE CASCADE,
    CONSTRAINT fk_recommendations_article FOREIGN KEY (article_id) REFERENCES articles (article_id) ON DELETE CASCADE,
    CONSTRAINT ck_recommendations_score CHECK (relevance_score BETWEEN 0 AND 100)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS collections (
    collection_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    reader_id     INT UNSIGNED NOT NULL,
    name          VARCHAR(80)  NOT NULL,
    description   VARCHAR(300) NOT NULL DEFAULT '',
    created_date  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (collection_id),
    UNIQUE KEY uq_collections_reader_name (reader_id, name),
    CONSTRAINT fk_collections_reader FOREIGN KEY (reader_id) REFERENCES readers (user_id) ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS saved_articles (
    saved_article_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    collection_id    INT UNSIGNED NOT NULL,
    article_id       INT UNSIGNED NOT NULL,
    saved_date       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (saved_article_id),
    UNIQUE KEY uq_saved_collection_article (collection_id, article_id),
    KEY ix_saved_article (article_id),
    CONSTRAINT fk_saved_collection FOREIGN KEY (collection_id) REFERENCES collections (collection_id) ON DELETE CASCADE,
    CONSTRAINT fk_saved_article FOREIGN KEY (article_id) REFERENCES articles (article_id) ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
