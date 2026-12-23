#!/bin/bash
set -euo pipefail

source demo/mariadb.sh

rm -rf /var/lib/mysql/*
mariadb-install-db --user=mysql --skip-test-db > /dev/null
start_mariadb

# unix_socket: Nur der Apache-Benutzer www-data darf sich anmelden, ganz ohne Passwort.
mariadb <<'SQL'
CREATE DATABASE royal_hotel;
CREATE USER 'www-data'@'localhost' IDENTIFIED VIA unix_socket;
GRANT SELECT, INSERT, UPDATE, DELETE ON royal_hotel.* TO 'www-data'@'localhost';
SQL
mariadb royal_hotel < database/schema.sql

mariadb-admin shutdown
wait
