# СНАМи на домашнем сервере

Выполняйте команды из корня проекта с Docker Compose v2. Для создания секретов на новой установке нужен OpenSSL.

## Настройка

Если файла `.env` ещё нет, скопируйте шаблон. Не перезаписывайте существующий файл.

```bash
cp -n .env.example .env
chmod 600 .env
```

В `.env` задайте `APP_URL` с адресом сервера, например `http://192.168.1.50:8080`. Порт Nginx задаёт `APP_PORT`. Значение `8080` открывает порт на всех интерфейсах. Для доступа только с этого компьютера можно указать `127.0.0.1:8080`. Внутри Docker оставьте `DB_HOST=db`, `DB_PORT=3306` и `DB_CONNECTION=mysql`.

### Новая установка

Выполните две команды. Запишите первый результат в `APP_KEY` с префиксом `base64:`, второй в `DB_PASSWORD` без префикса.

```bash
openssl rand -base64 32
openssl rand -hex 24
```

### Переход со старого .env.docker

Сохраните прежние значения, включая префикс ключа. Не генерируйте новые секреты для существующих томов.

| Старое имя | Имя в .env |
|---|---|
| SNAMI_KEY | APP_KEY |
| SNAMI_DB_PASSWORD | DB_PASSWORD |
| SNAMI_PORT | APP_PORT |
| SNAMI_URL | APP_URL |

Оставьте `DB_DATABASE=teatr_snami`, `DB_USERNAME=teatr` и прежнее имя проекта Compose.

## Запуск

```bash
docker compose up -d --build
docker compose exec php php artisan migrate
docker compose ps
```

Миграции выполняются только вручную. В production Laravel запрашивает подтверждение. До первой миграции таблицы отсутствуют и страницы могут возвращать HTTP 500.

База MariaDB и PHP-FPM доступны только внутри сети Compose. Сначала база пустая, учётная запись администратора не создаётся. Не запускайте стандартный DatabaseSeeder на сервере, в нём задан предсказуемый пароль.

## Первый администратор

На новой базе выполните команду. Замените адрес электронной почты. Пароль вводится скрыто.

```sh
docker compose exec php php artisan tinker
```

В консоли Tinker выполните одну строку и затем введите `exit`.

```php
App\Models\User::create(['name' => 'Администратор', 'email' => 'admin@example.org', 'role' => 'admin', 'password' => Laravel\Prompts\password('Пароль', required: true, validate: ['min:12'])]);
```

Откройте `/admin` и настройте двухфакторную аутентификацию.

## Обновление и остановка

```sh
git pull --ff-only
docker compose up -d --build
docker compose exec php php artisan migrate
docker compose ps
docker compose logs --tail=60 php web
```

При установке из архива вместо git pull обновите файлы в той же папке. Остановить сайт без удаления данных можно командой `docker compose down`.

Сохраняйте резервные копии `.env`, базы и файлов из тома uploads. Не удаляйте тома параметром `down -v`. Ключ APP_KEY нужен для расшифровки данных 2FA, а пароль для уже созданной базы нельзя сменить одним редактированием файла. Сохраняйте имя каталога проекта, оно определяет имена томов Compose.
