# Startet MariaDB im Hintergrund und wartet, bis sie antwortet.
start_mariadb() {
    install -d -o mysql -g mysql /run/mysqld
    mariadbd --user=mysql &

    for _ in {1..240}; do
        mariadb-admin ping --silent 2> /dev/null && return
        sleep 0.5
    done

    echo 'MariaDB ist nicht gestartet.' >&2
    return 1
}
