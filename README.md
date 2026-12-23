# Royal Hotel Hammamet

Website für ein erfundenes Hotel in Tunesien, mit Zimmerbuchung und Admin-Bereich. Geschrieben in PHP 8 ohne Framework, mit MariaDB.

![Startseite mit Pool und Navigation](docs/startseite.jpg)

## Funktionen

- **Buchung:** prüft, ob im gewählten Zeitraum noch Zimmer frei sind, und berechnet den Gesamtpreis
- **Admin-Bereich:** Buchungen ansehen, ändern und löschen, Nachrichten lesen
- **Kontaktformular** und Fotogalerie
- Passt sich an Handy, Tablet und Desktop an

![Buchungsformular mit Preisvorschau](docs/buchung.jpg)

## Starten mit Docker

```bash
cp .env.example .env        # Passwörter in der .env anpassen
docker compose up -d --build
docker compose exec web php bin/create-admin.php admin@example.com
```

Die Seite läuft dann auf <http://localhost:8080>. Der letzte Befehl legt den Admin an und zeigt sein zufälliges Passwort einmal an.

<details>
<summary>Starten ohne Docker (z.B. XAMPP)</summary>

Benötigt werden PHP ab 8.2 und MariaDB.

```bash
mysql -u root -e "CREATE DATABASE royal_hotel"
mysql -u root royal_hotel < database/schema.sql
php bin/create-admin.php admin@example.com
php -S localhost:8080 -t public
```

Andere Zugangsdaten lassen sich über `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER` und `DB_PASSWORD` setzen.
</details>

## Aufbau

| Ordner | Inhalt |
| --- | --- |
| `public/` | Seiten, CSS, JavaScript und Bilder. Nur dieser Ordner ist im Browser erreichbar. |
| `lib/` | Hilfsfunktionen: Datenbank, Login, Validierung, Buchungslogik |
| `views/` | Kopf, Fuß und gemeinsame Formularfelder |
| `database/` | Tabellen und Zimmerkategorien |
| `tests/` | PHPUnit-Tests |

## Wie es funktioniert

- **Verfügbarkeit:** Für jede Nacht wird gezählt, wie viele Zimmer belegt sind. Es zählt die vollste Nacht. Am Abreisetag ist das Zimmer wieder frei.
- **Gleichzeitige Buchungen:** Prüfen und Speichern laufen in einer Transaktion mit `SELECT ... FOR UPDATE`. So kann das letzte Zimmer nicht doppelt vergeben werden.
- **Preise** werden in ganzen Cent gerechnet und gespeichert.
- **Sicherheit:** Prepared Statements gegen SQL-Injection, bereinigte Ausgaben gegen XSS, CSRF-Token in jedem Formular, Passwörter nur als Hash.

## Tests

```bash
composer install
mysql -u root -e "CREATE DATABASE royal_hotel_test"
mysql -u root royal_hotel_test < database/schema.sql
DB_NAME=royal_hotel_test composer test
```

GitHub Actions führt die Tests bei jedem Pull Request aus und startet dabei auch die Docker-Umgebung.

## Hintergrund

Das Projekt ist 2021 als Lernprojekt entstanden und wurde 2026 mit Unterstützung von Claude Code modernisiert. Das Hotel ist erfunden, Buchungen sind nicht echt. Ein Teil der Fotos stammt von [Le Royal Hammamet](https://www.leroyal.com/en/AFRICA/hammamet-tunisia); die Rechte liegen dort. Es besteht keine Verbindung zu diesem Hotel.
