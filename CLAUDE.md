# PHP-магазин «Зерно & Лист» — тестове завдання

Тестове завдання на вакансію: простий інтернет-магазин кави й чаю на PHP 8 без БД, з деплоєм на
безкоштовний PHP-хостинг. Виконується **з AI**, і це вимога ТЗ, тому код тут пише Claude, а не
користувач. Правила ментора з `../CLAUDE.md` («код пише користувач») тут **не діють**.
Але кожне помітне рішення коротко пояснюй: користувач має захистити його на співбесіді.

## Перед будь-якою зміною

1. `python3 ~/.claude/skills/session-context/scripts/ctx.py status` → прочитай
   `.claude/context/STATE.md` і файл своєї ролі в `.claude/context/roles/`.
   Ролі: `orchestrator`, `frontend`, `backend`. Не знаєш своєї — спитай користувача.
2. Прочитай [BRIEF.md](BRIEF.md) (вимоги ТЗ) і [docs/CONTRACT.md](docs/CONTRACT.md)
   (файли, функції, API, валідація).
3. Задачі ролі: [docs/TASKS-FRONTEND.md](docs/TASKS-FRONTEND.md) або
   [docs/TASKS-BACKEND.md](docs/TASKS-BACKEND.md).

## Правила

- **ТЗ — першим.** Покращення лише такі, що не ламають жодної вимоги й критерію з BRIEF.
- **Межі ролі.** Не редагуй файли чужої ролі, навіть якщо фікс на один рядок, — пиши `handoff`.
  Контракт змінює лише оркестратор.
- **Процес** — скіл `explore-plan-code-commit`: план фази → явне «так» користувача → код → перевірка.
- **Перевірка — запуском, а не на око:** `php -l`, `curl`, preview на 390/768/1440.
- **Коміти** — лише за явним проханням; без `Co-Authored-By` і згадок Claude (це портфоліо).
- Наприкінці кожної фази: рядок у [docs/AI-LOG.md](docs/AI-LOG.md) + `ctx.py log`.

## Команди

```bash
./serve.sh                                   # dev-сервер http://localhost:8040, docroot public/
find public -name '*.php' -exec php -l {} \; # синтаксис усіх PHP-файлів
tests/smoke.sh http://localhost:8040         # smoke-тести (зʼявляться в B4)
cd frontend && npm run build                 # збірка React-острівців у public/assets/js (після F3)
```

Preview-конфіг: `php-store` у `.claude/launch.json`.

## Пастки середовища

- PHP — бінарник від видаленого Laravel Herd. `serve.sh` запускає його з `-n` (без глобального ini).
- Вбудований сервер PHP віддає `index.php` з кодом 200 на неіснуючий шлях; Apache на хостингу — 404.
- На InfinityFree стоїть anti-bot `aes.js`: `curl` до сайту не проходить, а `fetch` може отримати
  HTML замість JSON. Тому кошик працює і без JS (звичайні форми), а React лише покращує.
- Фото зі Stitch не завантажуються (потрібен вхід у Google) — використовуємо власні.
