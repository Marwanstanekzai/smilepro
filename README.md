# SmilePro – Tandartspraktijk Webapplicatie

Webapplicatie voor tandartspraktijk **SmilePro**, gebouwd met **PHP 8.4**, **Laravel (MVC)** en **MySQL (WAMP64)**.

## Technische documentatie & ERD-voorstel

Zie [`docs/technische-structuur-en-erd.md`](docs/technische-structuur-en-erd.md) voor de volledige basisarchitectuur, rol- en routestrategie en het eerste ERD-voorstel.

## Lokale installatie (WAMP64)

1. Zorg dat **WAMP64** draait met MySQL actief (standaard `127.0.0.1:3306`).
2. Maak een MySQL-database aan met de naam `smilepro` (bijv. via phpMyAdmin).
3. Installeer dependencies:
   ```bash
   composer install
   npm install
   ```
4. Kopieer `.env.example` naar `.env` (indien nog niet aanwezig) en genereer een app-key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
5. Controleer de MySQL-instellingen in `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=smilepro
   DB_USERNAME=root
   DB_PASSWORD=
   ```
6. Voer migraties uit en start de ontwikkelserver:
   ```bash
   php artisan migrate
   php artisan serve
   ```

## Testen

```bash
php artisan test
```

## Git-branchstructuur

- `main` – stabiele, geteste versie
- `dev` – integratiebranch voor afgeronde features
- `feature/*` – ontwikkelbranches per onderdeel of user story
