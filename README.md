# Laravel News Aggregator

A Laravel-based backend system that aggregates news articles from multiple live data sources (NewsAPI, The Guardian API, and The New York Times API), stores them locally in a MySQL database, and exposes APIs for frontend consumption with powerful filtering and personalization features such as user preferences.

---

## 🔍 Project Overview

This project solves the need to unify multiple external news APIs under a single, consistent system. It fetches live articles, normalizes their structure, stores them locally, and makes them searchable through clean API endpoints.

**Core features include:**
- Aggregation from multiple external APIs (minimum 3 as per requirements)
- Local storage with upsert (no duplication)
- Article search with filters (date, source, category, author, keyword)
- User-specific preferences for personalization
- Fully extendable contract-based architecture

---

## 🧠 Architecture Summary

```mermaid
flowchart TD
  APIs["Data Sources (APIs)<br/>• NewsAPI<br/>• The Guardian API<br/>• New York Times API"]
  Provider["Provider Layer<br/>(Contracts + Mappers)"]
  Sync["Sync & Upsert Layer<br/>(Transforms & Stores)"]
  DB["Local Database"]
  API["REST API Layer<br/>• /api/articles<br/>• /api/user-preferences"]

  APIs --> Provider --> Sync --> DB --> API
```

---

## 🔌 Data Source Integration (Contracts & Providers)

Each external source is integrated using three components:

| Component       | Responsibility                          |
|----------------|------------------------------------------|
| **Client**     | Handles HTTP requests to external API    |
| **Mapper**     | Transforms raw API response into our model format |
| **Provider**   | Combines client + mapper to fetch mapped articles |

**Why contract-based?**  
To allow easy addition of future sources without changing the system core. You only need to implement the shared interface.

---

## ⚙️ Technical Decisions & Justifications

### ✅ Contract-Based Architecture
- Ensures a clean separation between external APIs and internal logic.
- New providers can be added with minimal effort by implementing interfaces.

### ✅ Upsert Strategy for Storage
- Prevents duplication by using `(data_source_id, source_id)` as a unique key.
- Makes synchronization idempotent — rerunning sync never creates duplicates.

### ✅ Fast-Path Category Field (String-Based)
- Categories are stored as plain strings for simplicity and speed.
- Avoids premature optimization (no extra pivot tables).
- Easily replaceable with a normalized structure in future if needed.

### ✅ Use of `final` Classes
- Indicates the class is not meant to be extended.
- Protects core provider logic from accidental inheritance.
- Encourages clean extension via interfaces only.

### ✅ Use of `singleton` in Service Providers
- Provider services are stateless and re-instantiation is unnecessary.
- Ensures a single instance per request lifecycle.
- Improves performance and consistency.

---

## 📡 API Endpoints

### **1. Get Articles**
**Endpoint:** `GET /api/articles`

#### **Query Parameters**
| Param          | Description                      | Example                    |
|----------------|----------------------------------|----------------------------|
| query          | Search keyword                   | query=technology          |
| date_from      | Start publish date               | date_from=2025-01-01      |
| date_to        | End publish date                 | date_to=2025-01-31        |
| data_source_ids| Filter by data source IDs        | data_source_ids[]=1       |
| sources        | Filter by slugs                  | sources[]=newsapi         |
| authors        | Filter by author names           | authors[]=John%20Doe      |
| categories     | Filter by category               | categories[]=Business     |
| apply_user_id  | Apply saved preferences          | apply_user_id=5           |
| page           | Pagination page                  | page=1                    |
| per_page       | Results per page                 | per_page=50               |
| sort           | Sort field (asc/desc)            | sort=-published_at        |

#### **Example Call**
```
GET /api/articles?q=ai&sources[]=newsapi&per_page=20
```

---

### **2. User Preferences**
Allows users to personalize their feed filters.

#### **Get Preferences**
```
GET /api/user-preferences/{userId}
```

#### **Update Preferences**
```
PUT /api/user-preferences/{userId}
```

**Payload Example:**
```json
{
  "selected_data_source_ids": [1,2],
  "selected_authors": ["Jane Doe"],
  "selected_categories": ["Technology"],
  "date_from": "2025-01-01",
  "date_to": "2025-12-31"
}
```

---

## 🔄 Sync Mechanism

- Articles are fetched using `php artisan news:sync`
- Data from external APIs is normalized and stored locally
- Uses upsert to avoid duplication

---

## 🚀 Setup & Installation

```bash
git clone <repo-url>
cd laravel-news-aggregator
composer install
cp .env.example .env
php artisan key:generate
```

### Configure `.env`
```dotenv
DB_CONNECTION=mysql
DB_DATABASE=news_aggregator
DB_USERNAME=root
DB_PASSWORD=

NEWSAPI_KEY=your_api_key_here
GUARDIAN_KEY=your_key_here
NYTIMES_KEY=your_key_here
```

```bash
php artisan migrate
php artisan db:seed --class=DataSourceSeeder
php artisan serve
php artisan news:sync  # fetch live data
```

---

## ➕ Extending the System

To add a new news source:
1. Create a `Client` implementing `NewsClient`
2. Create a `Mapper` implementing `NewsMapper`
3. Create a `Provider` implementing `NewsProvider`
4. Register it in `ProviderFactoryRegister`


## How to extend to another data source:
```Checklist after adding a provider
- [ ] Implemented Client, Mapper, Provider classes under app/Domains/News/Providers/YourSource
- [ ] Added provider to ProviderFactoryRegister
- [ ] Added data source entry in DataSourceSeeder (if needed) and migrated DB
- [ ] Added API key / config to .env and config/services.php if required
- [ ] Run composer dump-autoload and clear caches

Commands (Windows PowerShell):
```


## 🐳 Running with Docker

### ✅ Prerequisites
- Docker
- Docker Compose

### 🚀 Start the Application
```bash
docker-compose up -d --build
