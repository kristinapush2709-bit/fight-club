<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Главная';
$programs = db()->query("SELECT * FROM programs ORDER BY id LIMIT 4")->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <img class="hero-bg"
       src="<?= BASE_URL ?>/assets/img/hero-boxing-800.webp"
       srcset="<?= BASE_URL ?>/assets/img/hero-boxing-480.webp 480w,
               <?= BASE_URL ?>/assets/img/hero-boxing-800.webp 800w,
               <?= BASE_URL ?>/assets/img/hero-boxing-1200.webp 1200w,
               <?= BASE_URL ?>/assets/img/hero-boxing-1800.webp 1800w"
       sizes="100vw"
       width="1800" height="1000"
       alt="Тренировка по боксу в клубе FIGHT CLUB"
       fetchpriority="high">
  <div class="container"><div class="hero-content">
    <div class="eyebrow">Твоя сила начинается здесь</div>
    <h1>Стань сильнее.<br><span>Стань бойцом.</span></h1>
    <p>FIGHT CLUB — пространство дисциплины, силы и развития. Тренируйся с опытными наставниками, ставь цели и достигай большего на каждом занятии.</p>
    <a class="btn" href="<?= BASE_URL ?>/schedule.php">Выбрать тренировку</a>
    <a class="btn btn-outline" href="<?= BASE_URL ?>/programs.php">Наши направления</a>
  </div></div>
</section>

<section class="section"><div class="container">
  <div class="section-head"><div><div class="eyebrow">Тренируйся по-своему</div><h2>Направления клуба</h2></div><a class="text-link" href="<?= BASE_URL ?>/programs.php">Все направления →</a></div>
  <div class="grid">
  <?php foreach ($programs as $p): ?><article class="card"><div class="card-body"><span class="tag">FIGHT CLUB</span><h3><?= e($p['name']) ?></h3><p><?= e($p['description']) ?></p></div></article><?php endforeach; ?>
  </div>
</div></section>

<section class="section" style="padding-top:0"><div class="container"><div class="stats">
  <div class="stat"><strong>4</strong><span>Направления</span></div><div class="stat"><strong>100%</strong><span>Работа над собой</span></div><div class="stat"><strong>1</strong><span>Команда</span></div>
</div></div></section>

<section class="section"><div class="container grid two"><div><div class="eyebrow">Начни сегодня</div><h2>Первый шаг к новой версии себя</h2><p class="muted">Выбери подходящее направление, посмотри расписание и запишись на тренировку через личный кабинет. Мы поможем начать независимо от уровня подготовки.</p><a class="btn" href="<?= BASE_URL ?>/register.php">Создать аккаунт</a></div><div class="card"><div class="card-body"><h3>Как записаться?</h3><p>01. Зарегистрируйся на сайте.</p><p>02. Выбери удобную тренировку в расписании.</p><p>03. Нажми «Записаться» и отслеживай заявку в личном кабинете.</p></div></div></div></section>

<!-- Блок: ссылка на статью -->
<section class="section" style="padding-top:0">
  <div class="container">
    <div class="section-head">
      <div>
        <div class="eyebrow">Полезное</div>
        <h2>Как выбрать направление?</h2>
      </div>
      <a class="text-link" href="<?= BASE_URL ?>/kak-vybrat-edinoborstva.php">Читать статью →</a>
    </div>
    <article class="card">
      <div class="card-body">
        <span class="tag">Статья</span>
        <h3>Как выбрать направление единоборств новичку</h3>
        <p>Пошаговая инструкция: сравнение бокса, ММА, кикбоксинга и муай-тай, советы по экипировке и первому занятию.</p>
        <a class="text-link" href="<?= BASE_URL ?>/kak-vybrat-edinoborstva.php">Читать полностью →</a>
      </div>
    </article>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>