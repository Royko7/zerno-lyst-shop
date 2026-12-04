<?php
/** Кінець кожної сторінки: закриття <main>, футер, скрипти. */
declare(strict_types=1);
defined('APP_BOOT') || exit;
?>
  </main>

  <footer class="site-footer">
    <div class="container">
      <div class="site-footer__grid">
        <div class="site-footer__brand">
          <a class="logo logo--inverse" href="index.php">
            <svg class="logo__mark" width="28" height="28" viewBox="0 0 28 28" fill="none" aria-hidden="true">
              <ellipse cx="11" cy="15" rx="6" ry="9" transform="rotate(-22 11 15)" stroke="#B8692E" stroke-width="1.8"/>
              <path d="M9 8.5C11.5 12 10.5 17 13 21.5" stroke="#B8692E" stroke-width="1.6" stroke-linecap="round"/>
              <path d="M16 14C16 9.5 19.5 6 24 6C24 10.5 20.5 14 16 14Z" stroke="#8FAE7B" stroke-width="1.8" stroke-linejoin="round"/>
              <path d="M16 14L20.5 9.5" stroke="#8FAE7B" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
            <span class="logo__text">Зерно &amp; Лист</span>
          </a>
          <p class="site-footer__text">Свіжообсмажена спешелті кава та відбірний чай у Києві.</p>
        </div>

        <nav class="site-footer__col" aria-labelledby="footer-nav">
          <h2 class="site-footer__title" id="footer-nav">Навігація</h2>
          <ul class="site-footer__list" role="list">
            <li><a href="index.php">Головна</a></li>
            <li><a href="catalog.php">Каталог</a></li>
            <li><a href="cart.php">Кошик</a></li>
            <li><a href="contacts.php">Контакти</a></li>
          </ul>
        </nav>

        <div class="site-footer__col">
          <h2 class="site-footer__title">Контакти</h2>
          <address class="site-footer__list">
            <span>вул. Хрещатик, 1, Київ</span>
            <a href="tel:+380671234567">+380 67 123 45 67</a>
            <a href="mailto:hello@zerno-lyst.ua">hello@zerno-lyst.ua</a>
          </address>
        </div>

        <div class="site-footer__col">
          <h2 class="site-footer__title">Графік</h2>
          <ul class="site-footer__list" role="list">
            <li>Пн–Пт 9:00–20:00</li>
            <li>Сб–Нд 10:00–18:00</li>
          </ul>
        </div>
      </div>

      <p class="site-footer__copy">© <?= date('Y') ?> Зерно &amp; Лист</p>
    </div>
  </footer>

  <script>
    // Мобільне меню і степпер кількості. Без JS сайт працює (меню — рядком,
    // кількість — полем вводу); цей код лише зручність. У F3 переїде в бандл Vite.
    (() => {
      const toggle = document.querySelector('.nav-toggle');
      const header = document.querySelector('.site-header');

      const setMenu = (open) => {
        header.classList.toggle('site-header--menu-open', open);
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? 'Закрити меню' : 'Відкрити меню');
      };

      toggle?.addEventListener('click', () => setMenu(toggle.getAttribute('aria-expanded') !== 'true'));

      document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && toggle?.getAttribute('aria-expanded') === 'true') {
          setMenu(false);
          toggle.focus();
        }
      });

      // Степпер на сторінці товару: ± змінюють число в полі, межі беруться з min/max
      document.querySelectorAll('[data-stepper]').forEach((stepper) => {
        const input = stepper.querySelector('input');
        stepper.addEventListener('click', (event) => {
          const button = event.target.closest('[data-step]');
          if (!button) return;
          const next = Number(input.value || 1) + Number(button.dataset.step);
          input.value = Math.min(Number(input.max), Math.max(Number(input.min), next));
        });
      });
    })();
  </script>
</body>
</html>
