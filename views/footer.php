</main>
<footer class="site-footer">
    <div class="wrap">
        <p>Übungsprojekt, kein echtes Hotel. Buchungen sind nicht verbindlich.</p>
        <nav aria-label="Rechtliches">
            <a href="impressum.php">Impressum</a>
            <a href="datenschutz.php">Datenschutz</a>
            <?php if (auth_id() === null) : ?>
                <a href="login.php">Admin-Login</a>
            <?php endif; ?>
        </nav>
    </div>
</footer>
</body>
</html>
