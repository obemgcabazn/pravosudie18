<?php
/**
 * Главная страница (по макету docs/Титульная страница.docx)
 */
defined( 'ABSPATH' ) || exit;

$c = kanon_contacts();

get_header(); ?>

<main id="content" role="main">

  <section class="quote">
    <div class="container">
      <img class="quote__logo" src="<?= kanon_img( 'femida.webp' ) ?>" alt="КАНОН - юридическая компания" width="350" height="350">
      <blockquote>
        <p>Верю я, что сегодняшний день в летописях русского правосудия не будет днем, за который покраснеет общество, разбитое в своей надежде на господство правды в русском суде. Верю я, они уйдут отсюда с приобретенным убеждением, что правда есть и действует!</p>
        <cite>Ф.Н.&nbsp;Плевако</cite>
      </blockquote>
    </div>
  </section>

  <section class="hero">
    <div class="container">
      <div class="hero__text">
        <h1>Юридические услуги в Санкт-Петербурге</h1>
        <p class="hero__lead">Наша компания предоставляет юридическую помощь на территории Санкт-Петербурга и Ленинградской области. Вы можете обратиться к нам при возникновении правовых вопросов любой сложности. Мы находимся на ул. Восстания, в 5 минутах от станции метро Площадь Восстания.</p>
        <p class="hero__list-title">Специализируемся на следующих делах:</p>
        <ul class="hero__list list-diamond">
          <li>Взыскание долгов</li>
          <li>Банкротство юридических и физических лиц</li>
          <li>Оформление исковых требований</li>
          <li>Составление договоров</li>
          <li>Оспаривание сделок</li>
          <li>Привлечение к субсидиарной ответственности</li>
            <li>Защита от субсидиарной ответственности</li>
          <li>Наследственные и семейные споры</li>
        </ul>
        <p>Мы реально оцениваем перспективы по делу, осуществляем защиту на всех стадиях судебных разбирательств и досудебного производства.</p>
      </div>
    </div>
  </section>

  <section class="advantages">
    <div class="container">
      <h2 class="section-title">Наши преимущества</h2>
      <div class="cards">
        <article class="card">
          <span class="card__num">01</span>
          <h3>Поэтапная оплата</h3>
          <p>Вы можете оплачивать услуги юриста поэтапно или в рассрочку.</p>
        </article>
        <article class="card">
          <span class="card__num">02</span>
          <h3>Оплата за результат</h3>
          <p>Цена услуг может быть выражена в виде оплаты за результат - вы платите только после победы в судебном процессе. Размер оплаты в таком случае определяется процентом от суммы выигранного дела.</p>
        </article>
        <article class="card">
          <span class="card__num">03</span>
          <h3>Издержки на проигравшей стороне</h3>
          <p>В силу закона процессуальные расходы возлагаются на проигравшую спор сторону. И хотя суды часто занижают эту сумму, наши юристы знают как доказать, что заявленная сумма судебных издержек должна быть взыскана в полном объеме.</p>
        </article>
      </div>
    </div>
  </section>

  <section class="services">
    <div class="container">
      <div class="services__grid">
        <div class="services__text">
          <h2 class="section-title">Какие юридические услуги вы можете получить?</h2>
          <p>Мы предоставляем все виды юридических услуг, начиная с первоначальной юридической консультации, ознакомления с материалами дела и заканчивая полным юридическим сопровождением вашего вопроса.</p>
          <p>О нашем профессионализме говорят результаты работы и открытость перед доверителем.</p>
        </div>

        <div class="consult">
          <h3>Бесплатная онлайн консультация</h3>
          <p>Вы можете получить онлайн консультацию бесплатно. Задайте юристу вопросы, которые вас интересуют в Max или Telegram.</p>
          <div class="consult__actions">
            <a class="button button--gold" href="<?= esc_url( $c['max'] ) ?>" target="_blank" rel="nofollow noopener">Написать в Max</a>
            <a class="button button--outline" href="<?= esc_url( $c['telegram'] ) ?>" target="_blank" rel="nofollow noopener">Написать в Telegram</a>
          </div>
          <p>Своевременное привлечение к делу компетентного юриста поможет вам избежать негативных последствий длительного бездействия.</p>
        </div>
      </div>
    </div>
  </section>

  <nav class="practice" aria-label="Направления">
    <div class="container">
      <ul class="practice__list">
        <li><a href="/urist/arbitrazhnoe_pravo"><img src="<?= kanon_img( 'icon-scales-of-justice.jpg' ) ?>" alt="" width="128" height="128"><span>Арбитражные дела</span></a></li>
        <li><a href="/advokat/grazhdanskoe_pravo"><img src="<?= kanon_img( 'icon-building.jpg' ) ?>" alt="" width="128" height="128"><span>Гражданские дела</span></a></li>
        <li><a href="/advokat/ugolovnoe_pravo"><img src="<?= kanon_img( 'icon-handcuffs.jpg' ) ?>" alt="" width="128" height="128"><span>Уголовные дела</span></a></li>
      </ul>
    </div>
  </nav>

  <section class="values">
    <div class="container">
      <h2 class="section-title values__title">Ценности нашей компании</h2>
      <div class="values__grid">
        <div class="value">
          <img src="<?= kanon_img( 'privacy.png' ) ?>" alt="" width="120" height="120" loading="lazy">
          <h3>Конфиденциальность</h3>
          <p>Мы безоговорочно следуем правилам адвокатской этики и гарантируем полную конфиденциальность полученных от клиентов данных.</p>
        </div>
        <div class="value">
          <img src="<?= kanon_img( 'reliability.png' ) ?>" alt="" width="120" height="120" loading="lazy">
          <h3>Надежность</h3>
          <p>Наша команда – профессионалы своего дела с многолетней успешной практикой. Мы можем помочь с решением даже самых сложных юридических вопросов.</p>
        </div>
        <div class="value">
          <img src="<?= kanon_img( 'productivity.png' ) ?>" alt="" width="120" height="120" loading="lazy">
          <h3>Продуктивность</h3>
          <p>Наши юристы работают эффективно и оперативно, экономя ваши время, силы и средства.</p>
        </div>
      </div>
    </div>
  </section>

</main>

<?php get_footer(); ?>
