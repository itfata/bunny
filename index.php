<?php
session_start();
$period_cookie = 2592000;
$utmKeys = ['utm_source', 'utm_medium', 'utm_term', 'utm_content', 'utm_campaign'];

foreach ($utmKeys as $key) {
    if (isset($_GET[$key]) && $_GET[$key] !== '') {
        setcookie($key, $_GET[$key], time() + $period_cookie, '/');
    }
}

if (!isset($_SESSION['utms'])) {
    $_SESSION['utms'] = [
        'utm_source' => '',
        'utm_medium' => '',
        'utm_term' => '',
        'utm_content' => '',
        'utm_campaign' => '',
    ];
}

foreach ($utmKeys as $key) {
    $_SESSION['utms'][$key] = $_GET[$key] ?? $_COOKIE[$key] ?? '';
}
?><!DOCTYPE html>
<html lang="uk">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Подвійний вібратор | Знижка -53% + подарунок</title>
  <meta name="description" content="Подвійний вібратор з 30 режимами стимуляції, анонімною доставкою та акційною ціною тільки сьогодні.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="topbar">
    <div class="container topbar__inner">
      <span>Знижка -53% + Подарунок!</span>
      <span>Анонімна доставка по Україні</span>
      <span>Залишилось 6 шт по акційній ціні</span>
    </div>
  </div>

  <header class="hero">
    <div class="hero__glow hero__glow--one"></div>
    <div class="hero__glow hero__glow--two"></div>
    <div class="container hero__grid">
      <div class="hero__content">
        <h1>Подвійний вібратор</h1>
        <h2 class="hero__subtitle">30 режимів стимуляції клітора + точки G</h2>
        <p class="hero__microcopy">Це не просто вібратор... це зовсім інший рівень відчуттів.</p>

        <div class="hero__visual hero__visual--inline">
          <div class="hero-card hero-card--main">
            <img src="1.png" alt="Подвійний вібратор">
            <div class="hero-card__overlay">
              <div class="hero-card__sale">-53%<small>+ подарунок</small></div>
            </div>
          </div>
        </div>

        <div class="promo-banner">
          <div class="promo-banner__title">
            АКЦІЙНА ПРОПОЗИЦІЯ <span>-53%</span>
          </div>
          <div class="promo-banner__text">
            Залишилось <b>6</b> шт по <em>Акційній ціні</em>
          </div>
        </div>

        <div class="offer-card">
          <div>
            <div class="offer-card__label">Сьогоднішня пропозиція</div>
            <div class="offer-card__prices">
              <span class="price price--old">1700 грн</span>
              <span class="price price--new">799 грн</span>
            </div>
            <div class="offer-card__gift">Подарунок до замовлення включено</div>
          </div>
          <div class="offer-card__discount">-53%</div>
        </div>

        <div class="hero__actions">
          <a class="btn btn--primary" href="#order">ЗАМОВИТИ ПО АКЦІЇ</a>
        </div>

        <div class="anon-strip">ГАРАНТУЄМО АНОНІМНУ ДОСТАВКУ</div>

        <div class="gift-card">
          <div class="gift-card__media">
            <img
              src="https://i.postimg.cc/MKnJqPcp/24869590835071-86f25c7065.png"
              alt="Подарунок до замовлення">
          </div>
          <div class="gift-card__content">
            <div class="gift-card__title">+ ПОДАРУНОК</div>
            <div class="gift-card__desc">Універсальний лубрикант для сексу на водній основі</div>
            <div class="gift-card__prices">
              <span>300 грн</span>
              <strong>БЕЗКОШТОВНО</strong>
            </div>
          </div>
        </div>

        <div class="hero__badges">
          <div class="badge">30 режимів стимуляції</div>
          <div class="badge">Навіть тихий</div>
          <div class="badge">Ніжний матеріал</div>
          <div class="badge">Подвійна стимуляція</div>
        </div>

        <div class="countdown-card">
          <div>
            <div class="countdown-card__title">До кінця акції залишилось</div>
            <div class="countdown" aria-live="polite">
              <div class="countdown__item"><span data-countdown="hours">00</span><small>год</small></div>
              <div class="countdown__item"><span data-countdown="minutes">00</span><small>хв</small></div>
              <div class="countdown__item"><span data-countdown="seconds">00</span><small>сек</small></div>
            </div>
          </div>
          <div class="stock-pill">Залишилось 6 шт по Акції!</div>
        </div>

        <ul class="hero__trust">
          <li>100% анонімна доставка</li>
          <li>Оплата при отриманні</li>
          <li>Швидке підтвердження менеджером</li>
        </ul>
      </div>
    </div>
  </header>

  <main>
    <section class="section video-section">
      <div class="container">
        <div class="video-banner">ВІДЕО 18+ ЯК ПРАЦЮЄ</div>
        <div class="video-section__grid">
          <div>
            <p class="eyebrow">Відеоогляд</p>
            <h2>Подивіться ближче, як виглядає модель у використанні</h2>
          </div>
          <div class="video-frame">
            <video
              src="https://vz-83b01360-e0c.b-cdn.net/b8c6afaa-2ec7-4f31-b89a-4077e1956e7c/play_1080p.mp4"
              autoplay
              muted
              loop
              playsinline></video>
          </div>
        </div>
      </div>
    </section>

    <section class="section section--tight">
      <div class="container">
        <div class="section-heading">
          <p class="eyebrow">Переваги моделі</p>
          <h2>Все, що потрібно для комфорту, безпеки та сильних відчуттів</h2>
        </div>
        <div class="features">
          <article class="feature-card">
            <h3>2 незалежні мотори</h3>
            <p>Одночасна стимуляція точки G та клітора для більш яскравого результату.</p>
          </article>
          <article class="feature-card">
            <h3>30 різних режимів стимуляції</h3>
            <p>Легко обрати ритм під свій настрій завдяки зручному керуванню.</p>
          </article>
          <article class="feature-card">
            <h3>Медичний силікон</h3>
            <p>М'який, приємний на дотик та комфортний для регулярного використання.</p>
          </article>
          <article class="feature-card">
            <h3>Зручний формат</h3>
            <p>Підходить для домашнього використання та зручний для подорожей.</p>
          </article>
        </div>
      </div>
    </section>

    <section class="section gallery-section">
      <div class="container">
        <div class="gallery-grid">
          <div class="gallery-grid__text">
            <p class="eyebrow">Максимум відчуттів</p>
            <h2>Потужний, зручний і створений для яскравого задоволення</h2>
            <p>
              Два мотори, декілька режимів вібрації, м'який медичний силікон і продумана форма
              допомагають отримати більше насолоди, комфорту та впевненості в кожному використанні.
            </p>
          </div>
          <div class="gallery-grid__photos">
            <img src="2.png" alt="Характеристики товару">
            <img src="4.png" alt="Керування режимами">
            <div class="gallery-note">
              <h3>Цей ніжний Вибратор створений для тих, хто хоче більше, ніж просто вібрація.</h3>
              <p>Два незалежні мотори дозволяють одночасно стимулювати різні зони, відкриваючи новий рівень відчуттів — від ніжного розігріву до інтенсивного піку.</p>
              <ul>
                <li>Одночасна стимуляція клітора та точки G</li>
                <li>Глибокі, керовані вібрації для різних сценаріїв</li>
                <li>Повний контроль над відчуттями — під твій настрій</li>
                <li>Ідеальний баланс ніжності та інтенсивності</li>
              </ul>
              <p>Результат — швидше збудження, яскравіші відчуття та оргазм, який складно забути.</p>
              <p>Спробуй і зрозумієш, чому одного разу вже недостатньо.</p>
            </div>
            <img src="5.png" alt="Використання у душі">
            <img src="3.png" alt="Для пари">
          </div>
        </div>
      </div>
    </section>

    <section class="section story">
      <div class="container story__grid">
        <div class="story__media">
          <img src="6.png" alt="Переваги та користь">
        </div>
        <div class="story__content">
          <p class="eyebrow">Чому саме ця модель</p>
          <h2>Портативний формат, потужна стимуляція та максимум делікатності</h2>
          <p>
            Модель ідеально підходить для тих, хто хоче поєднати комфорт, ефективність та
            естетичний дизайн. Компактна форма, просте керування та приємне покриття
            роблять її вдалою покупкою як для себе, так і для пари.
          </p>
          <div class="story__checks">
            <div>Акуратний розмір 19 см</div>
            <div>Швидке перемикання режимів</div>
            <div>Анонімне пакування без назви бренду</div>
            <div>Подарунок до акційного замовлення</div>
          </div>
        </div>
      </div>
    </section>

    <section class="section delivery">
      <div class="container delivery__grid">
        <div class="delivery__content">
          <p class="eyebrow">Анонімна доставка</p>
          <h2>Жодних незручних моментів під час отримання</h2>
          <p>
            Посилка приходить у нейтральному пакуванні, без назви товару, бренду чи натяку
            на вміст. На етикетці лише артикул та штрихкод.
          </p>
          <div class="delivery__list">
            <div>Без назви товару на коробці</div>
            <div>Без логотипів та бренду</div>
            <div>Швидка відправка після підтвердження</div>
          </div>
        </div>
        <div class="delivery__media">
          <img src="7.png" alt="Анонімна доставка">
        </div>
      </div>
    </section>

    <section class="section reviews" id="reviews">
      <div class="container">
        <div class="section-heading section-heading--center">
          <p class="eyebrow">Соціальний доказ</p>
          <h2>Рейтинг та відгуки покупців про товар</h2>
        </div>

        <div class="rating-box">
          <div class="rating-box__score">
            <span class="stars">★★★★★</span>
            <strong>4.9 / 5</strong>
          </div>
          <p>На основі 134 відгуків</p>
          <div class="rating-bars">
            <div class="rating-row">
              <span>5 ★</span>
              <div class="rating-track"><b style="width:97%"></b></div>
              <small>132</small>
            </div>
            <div class="rating-row">
              <span>4 ★</span>
              <div class="rating-track"><b style="width:3%"></b></div>
              <small>2</small>
            </div>
            <div class="rating-row">
              <span>3 ★</span>
              <div class="rating-track"><b style="width:0%"></b></div>
              <small>0</small>
            </div>
            <div class="rating-row">
              <span>2 ★</span>
              <div class="rating-track"><b style="width:0%"></b></div>
              <small>0</small>
            </div>
            <div class="rating-row">
              <span>1 ★</span>
              <div class="rating-track"><b style="width:0%"></b></div>
              <small>0</small>
            </div>
          </div>
        </div>

        <div class="reviews-grid">
          <article class="review-card">
            <div class="review-card__top">
              <strong>Олена</strong>
              <span>менше хвилини тому</span>
            </div>
            <div class="stars">★★★★★</div>
            <p>Дуже задоволена покупкою. Все виглядає акуратно, приємне на дотик і справді зручне у використанні.</p>
          </article>
          <article class="review-card">
            <div class="review-card__top">
              <strong>Ірина</strong>
              <span>1 годину тому</span>
            </div>
            <div class="stars">★★★★★</div>
            <p>Сподобалося з першого використання. Матеріал м'який, режими відчутно відрізняються, усе продумано.</p>
          </article>
          <article class="review-card">
            <div class="review-card__top">
              <strong>Марія</strong>
              <span>2 години тому</span>
            </div>
            <div class="stars">★★★★★</div>
            <p>Замовляла вперше й трохи хвилювалася, але дарма. Посилка прийшла анонімно, сам товар дуже якісний.</p>
          </article>
          <article class="review-card">
            <div class="review-card__top">
              <strong>Юлія</strong>
              <span>3 години тому</span>
            </div>
            <div class="stars">★★★★★</div>
            <p>Зручний у руці, легко перемикати режими, а візуально виглядає дорожче за свою ціну.</p>
          </article>
          <article class="review-card">
            <div class="review-card__top">
              <strong>Вікторія</strong>
              <span>5 годин тому</span>
            </div>
            <div class="stars">★★★★★</div>
            <p>Дуже сподобалася делікатна форма й те, що все прийшло без зайвих позначок на упаковці.</p>
          </article>
          <article class="review-card">
            <div class="review-card__top">
              <strong>Світлана</strong>
              <span>1 день тому</span>
            </div>
            <div class="stars">★★★★★</div>
            <p>Оформлення, доставка і сам товар залишили приємне враження. Гарний варіант і для себе, і для пари.</p>
          </article>
        </div>

        <div class="review-form-card">
          <div>
            <h3>Залишити відгук</h3>
            <p>Поділіться враженням про товар. Ваш відгук з'явиться у стрічці після відправлення.</p>
          </div>
          <form id="review-form" class="review-form">
            <input type="text" name="name" placeholder="Ваше ім'я" aria-label="Ваше ім'я" required>
            <textarea name="message" rows="4" placeholder="Ваш відгук" aria-label="Ваш відгук" required></textarea>
            <button class="btn btn--primary" type="submit">Надіслати</button>
            <div class="review-form__notice" id="reviewNotice" hidden>
              Дякуємо! Ваш відгук успішно додано.
            </div>
          </form>
        </div>
      </div>
    </section>

    <section class="section order" id="order">
      <div class="container order__grid">
        <div class="order__content">
          <h2>Оформіть замовлення зараз, поки діє знижка -53% та доступний подарунок</h2>
          <p>
            Після заявки менеджер швидко зв'яжеться з вами, уточнить дані доставки та
            підтвердить наявність акційної пропозиції.
          </p>
          <div class="offer-card offer-card--order">
            <div>
              <div class="offer-card__label">Сьогоднішня пропозиція</div>
              <div class="offer-card__prices">
                <span class="price price--old">1700 грн</span>
                <span class="price price--new">799 грн</span>
              </div>
              <div class="offer-card__gift">Подарунок до замовлення включено</div>
            </div>
            <div class="offer-card__discount">-53%</div>
          </div>

          <div class="countdown-card">
            <div>
              <div class="countdown-card__title">До кінця акції залишилось</div>
              <div class="countdown" aria-live="polite">
                <div class="countdown__item"><span data-countdown="hours">00</span><small>год</small></div>
                <div class="countdown__item"><span data-countdown="minutes">00</span><small>хв</small></div>
                <div class="countdown__item"><span data-countdown="seconds">00</span><small>сек</small></div>
              </div>
            </div>
            <div class="stock-pill">Залишилось 6 шт по Акції!</div>
          </div>
        </div>

        <form class="order-form" action="zakaz.php" method="post">
          <input type="hidden" name="product_name" value="Подвійний вібратор">
          <input type="hidden" name="1" value="1">
          <label>
            <span>Ваше ім'я</span>
            <input type="text" name="name" placeholder="Введіть ім'я" required>
          </label>
          <label>
            <span>Телефон</span>
            <input type="tel" name="phone" placeholder="+380" required>
          </label>
          <button class="btn btn--primary btn--full" type="submit">ЗАМОВИТИ ПО АКЦІЇ</button>
        </form>
      </div>
    </section>
  </main>

  <div class="sticky-cta sticky-cta--hidden" id="stickyCta">
    <div>
      <strong>Акція до кінця дня</strong>
      <span>799 грн замість 1700 грн</span>
    </div>
    <a class="btn btn--primary" href="#order">Замовити</a>
  </div>

  <script src="script.js"></script>
</body>
</html>
