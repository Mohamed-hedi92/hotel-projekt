<?php
declare(strict_types=1);

/*
    Database helpers
    ================

    Alle Abfragen laufen über Prepared Statements: SQL und Werte werden
    getrennt an die Datenbank geschickt. Eingaben können die Abfrage deshalb
    nicht verändern (Schutz vor SQL-Injection).

    Tabellen- und Spaltennamen kommen immer aus dem Code, nie aus Eingaben.

    db_select('SELECT * FROM users WHERE id > ?', [5])   Alle Zeilen
    db_first('SELECT * FROM users WHERE id = ?', [5])    Eine Zeile oder null
    db_insert('users', ['name' => 'Carla'])              Gibt die neue Id zurück
    db_update('users', 1, ['name' => 'Pete'])
    db_delete('users', 1)
    db_transaction(function () { ... })                  Alles oder nichts
*/

function db_connect(array $config) : PDO
{
    $dsn = sprintf(
        'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
        $config['host'],
        $config['port'],
        $config['database']
    );

    return new PDO($dsn, $config['username'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}

function db() : PDO
{
    return $GLOBALS['database'];
}

function db_query(string $sql, array $params = []) : PDOStatement
{
    $statement = db()->prepare($sql);
    $statement->execute($params);

    return $statement;
}

function db_select(string $sql, array $params = []) : array
{
    return db_query($sql, $params)->fetchAll();
}

function db_first(string $sql, array $params = []) : ?array
{
    return db_query($sql, $params)->fetch() ?: null;
}

function db_insert(string $table, array $data) : int
{
    $columns = '`' . implode('`, `', array_keys($data)) . '`';
    $placeholders = implode(', ', array_fill(0, count($data), '?'));

    db_query("INSERT INTO `$table` ($columns) VALUES ($placeholders)", array_values($data));

    return (int) db()->lastInsertId();
}

function db_update(string $table, int $id, array $data) : void
{
    $pairs = implode(', ', array_map(fn ($column) => "`$column` = ?", array_keys($data)));

    db_query("UPDATE `$table` SET $pairs WHERE `id` = ?", [...array_values($data), $id]);
}

function db_delete(string $table, int $id) : void
{
    db_query("DELETE FROM `$table` WHERE `id` = ?", [$id]);
}

function db_transaction(callable $callback) : mixed
{
    db()->beginTransaction();

    try {
        $result = $callback();
        db()->commit();

        return $result;
    } catch (Throwable $error) {
        db()->rollBack();
        throw $error;
    }
}
