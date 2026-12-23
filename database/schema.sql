-- Datenbank für das Royal Hotel (MariaDB / MySQL)
-- Alle Daten sind erfunden. Der Admin wird mit bin/create-admin.php angelegt.

SET NAMES utf8mb4;

CREATE TABLE users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  erstellt_am DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE zimmerkategorien (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE,
  beschreibung VARCHAR(255) NOT NULL,
  bild VARCHAR(100) NOT NULL,
  preis_cent INT UNSIGNED NOT NULL,
  max_personen TINYINT UNSIGNED NOT NULL,
  anzahl_zimmer SMALLINT UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE buchungen (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  kategorie_id INT UNSIGNED NOT NULL,
  email VARCHAR(255) NOT NULL,
  anreise DATE NOT NULL,
  abreise DATE NOT NULL,
  zimmer TINYINT UNSIGNED NOT NULL,
  erwachsene TINYINT UNSIGNED NOT NULL,
  kinder TINYINT UNSIGNED NOT NULL,
  gesamtpreis_cent INT UNSIGNED NOT NULL,
  erstellt_am DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT buchung_kategorie FOREIGN KEY (kategorie_id) REFERENCES zimmerkategorien (id),
  CONSTRAINT abreise_nach_anreise CHECK (abreise > anreise),
  INDEX zeitraum (kategorie_id, anreise, abreise)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE nachrichten (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  vorname VARCHAR(100) NOT NULL,
  nachname VARCHAR(100) NOT NULL,
  email VARCHAR(255) NOT NULL,
  anliegen VARCHAR(50) NOT NULL,
  nachricht TEXT NOT NULL,
  erstellt_am DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO zimmerkategorien (name, beschreibung, bild, preis_cent, max_personen, anzahl_zimmer) VALUES
('Einzelzimmer', 'Ruhiges Zimmer mit Schreibtisch für Alleinreisende.', 'zimmer-einzel.jpg', 6900, 1, 8),
('Doppelzimmer', 'Zwei bequeme Betten und Platz zum Ankommen.', 'zimmer-doppel.jpg', 9900, 2, 12),
('Superior Meerblick', 'Mehr Raum, eigener Balkon und Blick auf das Meer.', 'zimmer-superior.jpg', 13900, 3, 6),
('Luxus Zimmer', 'Unser größtes Zimmer mit Sitzbereich und Terrasse.', 'zimmer-luxus.jpg', 18900, 4, 3);
