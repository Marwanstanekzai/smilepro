# SmilePro – Technische Structuur & ERD-voorstel (Concept)

> **Status:** Eerste technische basis en **voorstel** op basis van de ontvangen projectopdracht.  
> **Belangrijk:** Dit document bevat bewust **geen** verzonnen user stories, acceptatiecriteria of Azure DevOps-taken. Zodra de exacte User Storymap (US01–US25), Sprintplanning/Azure DevOps-export en Stitch-wireframes beschikbaar zijn, worden het datamodel en de functionele modules daar exact op afgestemd.

---

## 1. Technische Stack & Omgeving

| Onderdeel | Keuze / Lokale omgeving |
| :--- | :--- |
| Backend | PHP 8.4 + Laravel (MVC) |
| Package manager | Composer 2.10.1 |
| Database | MySQL (WAMP64 lokaal) |
| Frontend | Blade-templates, HTML5, CSS3, JavaScript, Node.js 24 / Vite |
| Authenticatie & Beveiliging | Laravel Auth, wachtwoordhashing (`bcrypt`/`argon2`), CSRF, server-side rol-middleware, policies/autorisatie, AVG/GDPR-dataminimalisatie |
| Versiebeheer | Git (`main`, `dev`, `feature/*`) + GitHub (`Marwanstanekzai/smilepro`) |

---

## 2. Laravel MVC-projectstructuur (Basis)

Om de vier rollen strikt van elkaar te scheiden (geen gedeeld dashboard voor alle gebruikers), is de basisstructuur als volgt opgezet:

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/          # Login, registratie, uitloggen
│   │   ├── PublicSite/    # Publieke patiëntwebsite (startpagina)
│   │   ├── Patient/       # Patiëntdashboard (afspraken, gegevens, facturen, berichten, feedback)
│   │   ├── Dentist/       # Tandartsomgeving (agenda, beschikbaarheid, patiënten, behandelingen)
│   │   ├── Assistant/     # Assistentomgeving (patiëntregistratie, agenda, administratie)
│   │   └── Admin/         # Praktijkmanager/admin-dashboard (statistieken, omzet, beheer)
│   ├── Middleware/
│   │   └── EnsureUserHasRole.php   # Server-side rolcontrole op routes
│   └── Requests/          # Form Request-validatie per domein
├── Models/                # Eloquent-models met relaties
└── Policies/              # Server-side toegangscontrole (o.a. patiënt-isolatie & medische dossiers)

resources/views/
├── layouts/               # Gescheiden layouts per rol (public, patient, dentist, assistant, admin)
├── components/            # Herbruikbare Blade-components
├── errors/
│   └── database.blade.php # Standalone databasefoutpagina (zonder sidebar/stacktrace/SQLSTATE)
├── patient/
├── dentist/
├── assistant/
└── admin/

routes/
├── web.php                # Publieke routes + rolgegroepeerde route-prefixen
├── patient.php            # (Uitbreidbaar per rol zodra US's definitief zijn)
├── dentist.php
├── assistant.php
└── admin.php
```

---

## 3. Rol- en Routestrategie (Server-side Beveiliging)

Elke gebruiker wordt na inloggen server-side doorgestuurd naar de eigen omgeving. Toegang tot routes van een andere rol via directe URL wordt geblokkeerd met `403 Forbidden`.

| Rol (`roles.slug`) | Doelgroep | Route-prefix (voorstel) | Startpunt na login |
| :--- | :--- | :--- | :--- |
| `patient` | Patiënt / klant | `/patient` (plus publieke website `/`) | Patiëntdashboard |
| `dentist` | Tandarts (en eventueel mondhygiënist — nog te bevestigen) | `/tandarts` | Tandartsomgeving |
| `assistant` | Tandartsassistent | `/assistent` | Assistentomgeving |
| `admin` | Praktijkmanager / admin | `/admin` | Admin-dashboard |

**AVG / Beveiligingsprincipes in de technische basis:**
- Wachtwoorden worden uitsluitend gehasht opgeslagen; nooit hardcoded wachtwoorden in code.
- Patiënten mogen via Eloquent Policies alleen eigen afspraken, facturen, berichten en (indien toegestaan) eigen medische gegevens bekijken.
- Medische dossiers worden strikt afgeschermd voor uitsluitend bevoegde rollen.
- Bij een mislukte databaseverbinding wordt altijd de standalone foutpagina (`resources/views/errors/database.blade.php`) getoond met HTTP-status `503` — zonder admin-sidebar, zonder normale pagina-inhoud en zonder technische foutdetails (`SQLSTATE`, stacktrace of inloggegevens).

---

## 4. ERD-voorstel (Op basis van de projectopdracht)

> **Let op:** Onderstaand ERD is een **eerste technisch voorstel** op basis van secties 2, 5, 6 en 11 van de opdracht. Definitieve tabellen, kolommen en Laravel-migrations worden pas aangemaakt/uitgewerkt zodra de exacte user stories (`US01–US25`) en een eventueel bestaand ERD zijn bevestigd.

```mermaid
erDiagram
    ROLES ||--o{ USERS : "heeft rol"
    USERS ||--o| PATIENTS : "profiel van"
    USERS ||--o| DENTISTS : "profiel van"
    USERS ||--o| ASSISTANTS : "profiel van"

    DENTISTS ||--o{ AVAILABILITIES : "stelt in"
    PATIENTS ||--o{ APPOINTMENTS : "maakt"
    DENTISTS ||--o{ APPOINTMENTS : "behandelt"

    PATIENTS ||--o{ MEDICAL_RECORDS : "heeft dossier"
    DENTISTS ||--o{ MEDICAL_RECORDS : "registreert"
    APPOINTMENTS ||--o{ MEDICAL_RECORDS : "gekoppeld aan"

    TREATMENTS ||--o{ APPOINTMENT_TREATMENTS : "uitgevoerd in"
    APPOINTMENTS ||--o{ APPOINTMENT_TREATMENTS : "bevat"

    PATIENTS ||--o{ INVOICES : "ontvangt"
    APPOINTMENTS ||--o| INVOICES : "factureert"
    INVOICES ||--|{ INVOICE_ITEMS : "bestaat uit"
    TREATMENTS ||--o{ INVOICE_ITEMS : "verwijst naar"
    INVOICES ||--o{ PAYMENTS : "betaald via"

    USERS ||--o{ MESSAGES : "verstuurt"
    USERS ||--o{ MESSAGES : "ontvangt"
    APPOINTMENTS ||--o{ MESSAGES : "betreft"

    PATIENTS ||--o{ FEEDBACK : "geeft"
    APPOINTMENTS ||--o| FEEDBACK : "beoordeelt"

    ROLES {
        bigint id PK
        string name
        string slug UK
        timestamp created_at
        timestamp updated_at
    }

    USERS {
        bigint id PK
        bigint role_id FK
        string name
        string email UK
        string password
        string phone
        boolean is_active
        timestamp email_verified_at
        timestamp created_at
        timestamp updated_at
    }

    PATIENTS {
        bigint id PK
        bigint user_id FK
        date date_of_birth
        string address
        string postal_code
        string city
        string insurance_number
        string emergency_contact
        timestamp created_at
        timestamp updated_at
    }

    DENTISTS {
        bigint id PK
        bigint user_id FK
        string specialization
        string big_number
        string staff_type
        timestamp created_at
        timestamp updated_at
    }

    ASSISTANTS {
        bigint id PK
        bigint user_id FK
        string department
        timestamp created_at
        timestamp updated_at
    }

    AVAILABILITIES {
        bigint id PK
        bigint dentist_id FK
        tinyint day_of_week
        date specific_date
        time start_time
        time end_time
        boolean is_available
        timestamp created_at
        timestamp updated_at
    }

    APPOINTMENTS {
        bigint id PK
        bigint patient_id FK
        bigint dentist_id FK
        bigint created_by_user_id FK
        date appointment_date
        time start_time
        time end_time
        string status
        text notes
        timestamp confirmed_at
        timestamp cancelled_at
        timestamp created_at
        timestamp updated_at
    }

    TREATMENTS {
        bigint id PK
        string code UK
        string name
        text description
        int duration_minutes
        decimal price
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    APPOINTMENT_TREATMENTS {
        bigint id PK
        bigint appointment_id FK
        bigint treatment_id FK
        int quantity
        decimal unit_price
        text notes
        timestamp created_at
        timestamp updated_at
    }

    MEDICAL_RECORDS {
        bigint id PK
        bigint patient_id FK
        bigint dentist_id FK
        bigint appointment_id FK
        date record_date
        text diagnosis
        text treatment_notes
        boolean visible_to_patient
        timestamp created_at
        timestamp updated_at
    }

    INVOICES {
        bigint id PK
        bigint patient_id FK
        bigint appointment_id FK
        string invoice_number UK
        date invoice_date
        date due_date
        decimal total_amount
        string status
        timestamp created_at
        timestamp updated_at
    }

    INVOICE_ITEMS {
        bigint id PK
        bigint invoice_id FK
        bigint treatment_id FK
        string description
        int quantity
        decimal unit_price
        decimal subtotal
        timestamp created_at
        timestamp updated_at
    }

    PAYMENTS {
        bigint id PK
        bigint invoice_id FK
        decimal amount
        string payment_method
        string status
        timestamp paid_at
        string reference
        timestamp created_at
        timestamp updated_at
    }

    MESSAGES {
        bigint id PK
        bigint sender_id FK
        bigint receiver_id FK
        bigint appointment_id FK
        string channel
        string subject
        text body
        timestamp read_at
        timestamp created_at
        timestamp updated_at
    }

    FEEDBACK {
        bigint id PK
        bigint patient_id FK
        bigint appointment_id FK
        tinyint rating
        text comment
        timestamp created_at
        timestamp updated_at
    }
```

### Belangrijke technische waarborgen in het datamodel
1. **Dubbele boekingen voorkomen:** Op `appointments` wordt zowel in applicatielogica (overlap-controle op `dentist_id`, `appointment_date`, `start_time`, `end_time` voor niet-geannuleerde afspraken) als op databaseniveau (index/unique-constraint per tijdslot) dubbele boeking voorkomen.
2. **Behandelingen & Historische prijzen:** `treatments` bevat de behandelcatalogus (standaardprijs en duur), terwijl `appointment_treatments` en `invoice_items` de vastgelegde `unit_price` bewaren zodat prijswijzigingen oude facturen niet aantasten.
3. **Mondhygiënisten (2 medewerkers uit de opdracht):** In dit voorstel kunnen mondhygiënisten via `dentists.staff_type` (bijv. `dentist` / `hygienist`) onder hetzelfde behandelaar-model vallen, of een eigen rol krijgen — dit stemmen we af op de exacte User Storymap.

---

## 5. Git-workflow

De repository gebruikt de gevraagde branchstructuur:
- `main`: stabiele, geteste versie.
- `dev`: integratiebranch waar afgeronde features samenkomen.
- `feature/*`: aparte feature-branches per technische basis of user story.

Er wordt nooit automatisch naar GitHub gepusht zonder expliciete toestemming.

---

## 6. Open vragen voordat functionele bouw start

De onderstaande bronnen zijn nodig voordat de definitieve migrations, controllers, views en tests worden gebouwd:
1. **User Storymap:** Exacte teksten van `US01` t/m `US25` (inclusief persona's, activities, tasks en release-indeling).
2. **Sprintplanning & Azure DevOps:** Sprintindeling, taken per user story, prioriteit, effort en status.
3. **Stitch-wireframes / referentieafbeeldingen:** Desktop- en mobiele ontwerpen.
4. **Bevestiging op ERD-voorstel:** Eventuele aanpassingen (bijv. specifieke velden voor AVG/BSN, mondhygiënisten als aparte rol of onder behandelaars, wachtwoord herstellen wel/niet in scope).
