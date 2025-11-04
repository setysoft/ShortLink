# URL Shortener - Installation Guide

Simple URL shortener service built with Laravel 11.

## 🚀 Quick Start

### 1. Clone Repository

```bash
git clone -b feature/add-shorter git@github.com:setysoft/ShortLink.git
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Configure Environment

```bash
cp .env.example .env
php artisan key:generate
php artisan storage:link
```

### 4. Start Development Server

```bash
php artisan serve
```

The application will be available at: **http://127.0.0.1:8000**

---

## 📡 API Usage

### Create Short URL

**Endpoint:** `GET /shorten`

**Parameters:**
- `url` (required) - The URL you want to shorten

**Example:**

```bash
curl "http://127.0.0.1:8000/shorten?url=http://google.com"
```

**Response:**

```json
{
  "success": true,
  "hash": "a1b2c3d4",
  "short_url": "http://127.0.0.1:8000/6f6bd79a",
  "original_url": "http://google.com"
}
```

---

### Redirect to Original URL

**Endpoint:** `GET /{hash}`

**Example:**

```bash
curl "http://127.0.0.1:8000/6f6bd79a"
```

**Response:**

If hash exists:
- **301 Redirect** to the original URL

If hash not found:
```json
{
  "success": false,
  "message": "Short URL not found"
}
```

---

## 📝 Additional Examples

### Create multiple short URLs

```bash
# First request
curl "http://127.0.0.1:8000/shorten?url=http://google.com"
# Returns: {"hash": "abc12345", ...}

# Second request (same URL)
curl "http://127.0.0.1:8000/shorten?url=http://google.com"
# Returns: {"hash": "def67890", ...}  ← Different hash!
```

### Follow redirect

```bash
# Use -L flag to follow redirects
curl -L "http://127.0.0.1:8000/abc12345"
# Redirects to: http://google.com
```

### Check if hash exists (without redirect)

```bash
# Use -I flag to see headers only
curl -I "http://127.0.0.1:8000/abc12345"
# Returns: HTTP/1.1 301 Moved Permanently
```

---

## 🗂 Project Structure

```
.
├── app/
│   ├── Http/Controllers/
│   │   └── UrlShortenerController.php    # API Controller
│   └── Services/
│       └── UrlShortenerService.php        # Business Logic
├── routes/
│   └── web.php                            # Web routes
├── storage/app/urls/
    └── urls.json                          # URL storage (auto-created)
```

### Storage Location

URLs are stored in: `storage/app/urls/urls.json`

Format:
```json
{
  "abc12345": "http://google.com",
  "def67890": "http://example.com"
}
```

## 📋 Requirements

- PHP 8.2 or higher
- Composer
- Laravel 11
