</main>

<footer class="site-footer">
    <p>&copy; <?php echo date('Y'); ?> - Projet Développement Web L2 Informatique</p>
    <p class="footer-authors">👨‍💻 Réalisé par Amadou Bawol & Ilyes Harnoufi</p>

    <nav class="footer-nav">
        <a href="sitemap.php">🗺️ Plan du site</a> |
        <a href="tech.php">⚙️ Page Tech</a>
    </nav>

    <?php
        $totalHits = incrementerCompteur();
    ?>
    <div class="visitor-counter">
        👁️ Visites sur le site : <strong><?php echo $totalHits; ?></strong>
    </div>
</footer>

</body>
</html>