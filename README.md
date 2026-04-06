# Лабораторная работа №2 по Backend

Готовый проект для лабораторной работы №2: PHP, Docker, Docker Compose, phpMyAdmin и MySQL.

## Что реализовано

- `task1.php` - перевод рублей в доллары и евро через `$_GET`, плюс таблица умножения;
- `task2.php` - вывод изображений из массива ссылок через `foreach`;
- `task3.php` - обработка строки с `trim()`, `strlen()`, `mb_strlen()`, `mb_strtolower()`, `mb_strtoupper()`, `str_replace()`;
- `feedback.php` - форма обратной связи с методом `POST`, сохранением в БД MySQL и выводом всех комментариев через цикл `while`;
- `header.php` и `footer.php` - шаблонизация сайта;
- исправлены короткие PHP-теги `<? ... ?>` на совместимые `<?php ... ?>`.

## Структура

- `www/` - все PHP-файлы сайта;
- `sql/init.sql` - создание таблицы `comments`;
- `Dockerfile` - образ PHP 8.2 + Apache + mysqli + mbstring;
- `docker-compose.yml` - запуск сайта, MySQL и phpMyAdmin.

## Как запустить локально

1. Откройте папку проекта в терминале.
2. Выполните:

```bash
docker compose up --build
```

3. Откройте в браузере:
   - сайт: `http://localhost:8080`
   - phpMyAdmin: `http://localhost:8081`

## Данные для БД

- сервер: `db`
- пользователь: `root`
- пароль: `example`
- база: `counter_db`

## Что делать в GitHub

1. Создайте новый пустой репозиторий, например `backend-lab2`.
2. В терминале внутри папки проекта выполните:

```bash
git init
git add .
git commit -m "Готовая лабораторная работа №2 по Backend"
git branch -M main
git remote add origin https://github.com/ВАШ_ЛОГИН/backend-lab2.git
git push -u origin main
```

3. После загрузки проверьте, что в репозитории есть файлы `Dockerfile`, `docker-compose.yml`, папки `www` и `sql`.

## Важно

Для функций `mb_strlen`, `mb_strtolower`, `mb_strtoupper` в Dockerfile добавлено расширение `mbstring`, иначе задание 3 работать не будет.
