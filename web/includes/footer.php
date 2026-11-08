    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h4 class="footer-title">ГдеОстаться.ру</h4>
                    <p class="footer-text">Отели, квартиры и загородные дома для поездок по России</p>
                    <div class="footer-social"><a href="/catalog" class="social-link"><span class="social-icon" aria-hidden="true">⌕</span><span>Выбрать жильё</span></a><a href="/login.php" class="social-link"><span class="social-icon" aria-hidden="true">◉</span><span>Личный кабинет</span></a></div>
                </div>
                <div class="footer-section">
                    <h4 class="footer-title">Для гостей</h4>
                    <a href="<?php echo BASE_URL; ?>/catalog" class="footer-link">Поиск жилья</a>
                    <a href="<?php echo BASE_URL; ?>/clients" class="footer-link">Помощь</a>
                    <a href="<?php echo BASE_URL; ?>/guests#reviews" class="footer-link">Отзывы</a>
                </div>
                <div class="footer-section">
                    <h4 class="footer-title">Для владельцев</h4>
                    <a href="<?php echo BASE_URL; ?>/owners.php" class="footer-link">Разместить объект</a>
                    <a href="<?php echo BASE_URL; ?>/agents" class="footer-link">Для партнёров</a>
                    <a href="<?php echo BASE_URL; ?>/clients#help" class="footer-link">Поддержка</a>
                </div>
                <div class="footer-section">
                    <h4 class="footer-title">Контакты</h4>
                    <div class="contact-item"><span class="contact-icon" aria-hidden="true">✉</span><a href="/clients#help">Помощь с поездкой</a></div>
                    <div class="contact-item"><span class="contact-icon" aria-hidden="true">⚙</span><a href="/owners">Кабинет владельца</a></div>
                    <div class="contact-item"><span class="contact-icon" aria-hidden="true">⌖</span><span>Жильё в городах России</span></div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?=date('Y')?> ГдеОстаться.ру. Все права защищены.</p>
            </div>
        </div>
    </footer>
<?php require_once __DIR__.'/wdsr-attribution.php'; echo wdsr_attribution_html(); ?>
</body>
</html>