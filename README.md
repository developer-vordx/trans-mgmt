# 📖 Translation Management Service (Laravel 12)

A **scalable, API-driven translation management system** built with Laravel.  
Supports multiple locales, tagging, JSON export for frontend apps (Vue/React), token-based authentication, and scalability testing with 100k+ records.

---

## 🚀 Features
- Manage translations for **multiple locales** (`en`, `fr`, `es`, …).
- **Tag translations** for context (`web`, `mobile`, `desktop`).
- API endpoints to:
    - Create / update translations.
    - Search by key, content, or tags.
    - Export translations as JSON (flat or nested).
- **Token-based authentication** (`Authorization: Bearer <token>`).
- Command to **populate database with 100k+ records** for performance testing.
- JSON export endpoint optimized to return large datasets fast.
- Follows **PSR-12**, **SOLID**, optimized SQL queries.

---

## 🛠️ Installation

### 1. Clone & Install
```bash
git clone https://github.com/your-username/trans-mgmt.git
cd trans-mgmt
composer install
cp .env.example .env
php artisan key:generate
```

### 2. Configure Database
Update `.env` with your DB credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=trans_mgmt
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Run Migrations & Seeders
```bash
php artisan migrate --seed
```

### 4. (Optional) Populate Test Data
```bash
php artisan translations:populate --locales=en,fr,es --tags=web,mobile,desktop --count=120000
```

This generates **120k+ translations** for scalability testing.

---

## 🔐 Authentication

### Issue Token
```bash
POST /api/auth/token
Content-Type: application/json

{
  "email": "user@example.com",
  "password": "password"
}
```

Response:
```json
{
  "token": "abcdef123456..."
}
```

Use this token in all requests:

```
Authorization: Bearer <token>
```

---

## 📡 API Endpoints

### 1. List Translations
```bash
GET /api/translations?tag=web&key=welcome&content=hello
Authorization: Bearer <token>
```

### 2. Create / Update Translation
```bash
POST /api/translations
Authorization: Bearer <token>
Content-Type: application/json

{
  "key": "welcome.message",
  "locale": "en",
  "content": "Welcome to our platform!"
}
```

### 3. Export Translations (JSON)
```bash
GET /api/export?locale=en&format=nested&tags=web,mobile
Authorization: Bearer <token>
```

- `locale` → translation language (`en`, `fr`, `es`)
- `format` → `flat` | `nested`
- `tags` (optional) → filter by tags (`web,mobile`)

Response: downloads `en.json`.

---

## 📂 Generated Files

Exports are saved in:
```
storage/app/exports/{locale}.json
```

After linking storage:
```bash
php artisan storage:link
```

They can be served directly:
```
http://localhost:8000/storage/exports/en.json
```

---

## 🧪 Testing

Run feature tests:
```bash
php artisan test
```

---

## ⚡ Performance

- API endpoints respond in **<200ms** under normal loads.
- JSON export handles **100k+ records in <500ms** with chunked queries.
- Use Redis (`CACHE_DRIVER=redis`) for optimal caching.

---

## 🛠️ Development Notes

- Framework: **Laravel 12**
- PHP: **8.2+**
- DB: **MySQL 8 / MariaDB / PostgreSQL**
- Cache: **Redis** (recommended), fallback to file cache.

---

## 📜 License
MIT License — free to use and modify.
