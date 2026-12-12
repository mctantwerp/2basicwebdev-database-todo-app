-- Importeer dit bestand in een lege database todo_app (TablePlus: File, Import, From SQL Dump).

DROP TABLE IF EXISTS todos;

CREATE TABLE todos (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    done TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO todos (title, done) VALUES
    ('Afwassen', 1),
    ('Gras afrijden', 0),
    ('PHP leren', 0),
    ('Tickets voor "De Nachtploeg"', 0),
    ('Fish & chips halen', 0),
    ('<b>Niet</b> vergeten: de eend', 0);
