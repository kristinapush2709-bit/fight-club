</main>
<footer class="footer">
  <div class="container">
    <div class="footer-inner">
      <div>
        <div class="brand"><span>FIGHT</span> CLUB<span class="brand-dot">.</span></div>
        <p>Клуб единоборств: бокс, ММА, кикбоксинг, муай-тай.</p>
        <p>Адрес: [ваш адрес], Москва</p>
        <p>Телефон: <a class="phone-link" href="tel:+74951234567" aria-label="Позвонить в клуб">+7 (495) 123-45-67</a></p>
        <p>Сайт: <a class="text-link" href="https://fight-club.ru">fight-club.ru</a></p>
      </div>

      <div class="subscribe-box" id="subscribe">
        <h3>Подписка на рассылку</h3>
        <p class="small">Получайте анонсы тренировок, полезные статьи и приглашения на пробное занятие раз в неделю. Никакого спама — только по делу.</p>

        <?php if (!empty($_SESSION['flash']) && $_SESSION['flash']['type'] === 'success'): ?>
          <?php /* flash выводится в header.php, здесь не дублируем */ ?>
        <?php endif; ?>

        <form method="post" action="<?= BASE_URL ?>/subscribe.php" class="subscribe-form" id="subscribe-form">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

          <div class="form-group">
            <label for="sub-name">Имя</label>
            <input id="sub-name" class="form-control" type="text" name="name" autocomplete="name" required maxlength="120" placeholder="Ваше имя">
          </div>

          <div class="form-group">
            <label for="sub-email">E-mail</label>
            <input id="sub-email" class="form-control" type="email" name="email" autocomplete="email" inputmode="email" required placeholder="name@example.com">
          </div>

          <div class="form-group consent-group">
            <label class="consent-label">
              <input type="checkbox" name="consent" value="1" id="sub-consent" required>
              <span>Я согласен на обработку персональных данных и получение писем от FIGHT CLUB</span>
            </label>
            <p class="small">Подробнее — <a class="text-link" href="<?= BASE_URL ?>/privacy.php">политика обработки персональных данных</a>.</p>
          </div>

          <button class="btn" type="submit" id="sub-btn" disabled>Подписаться</button>
        </form>
      </div>
    </div>

    <div class="footer-meta">
      <span>© <?= date('Y') ?> FIGHT CLUB</span>
      <a href="<?= BASE_URL ?>/privacy.php">Политика обработки ПДн</a>
    </div>
  </div>
</footer>

<script>
(function () {
  var consent = document.getElementById('sub-consent');
  var btn = document.getElementById('sub-btn');
  if (consent && btn) {
    consent.addEventListener('change', function () {
      btn.disabled = !consent.checked;
    });
  }
})();
</script>
</body>
</html>