# SmilePro – Sprint 1 Beoordelings- en Demonstratiehandleiding

> **Doel van dit document:** Een eerlijk, volledig en eenvoudig Nederlands overzicht van de huidige code in `C:\smile pro` op branch `feature/sprint1-patient-management`, gekoppeld aan alle 9 user stories uit **Azure DevOps Sprint 1**.  
> **Belangrijk:** Alle bestandsnamen, routes, controllers, modellen, regelnummers en testresultaten in dit document zijn rechtstreeks gecontroleerd in het project.

---

## 1. Overzicht van de volledige applicatie (Sprint 1 – 9 van 9 geïmplementeerd)

| # | User story (Azure DevOps Sprint 1) | Toegewezen aan | Route | Controller | Model | View | Database | Status |
|---|---|---|---|---|---|---|---|---|
| 1 | Patiënt registreren | Furkan Keskin | `GET /register`, `POST /register` | `Auth\RegisteredUserController@create`, `@store` | `User`, `Role`, `Patient` | `resources/views/auth/register.blade.php` | `users`, `roles`, `patients` | **Volledig geïmplementeerd** |
| 2 | Patiënt gegevens wijzigen | Furkan Keskin | `GET /patient/gegevens`, `PUT /patient/gegevens` | `Patient\ProfileController@edit`, `@update` | `User`, `Patient` | `resources/views/patient/profile/edit.blade.php` | `users`, `patients` | **Volledig geïmplementeerd** |
| 3 | Patiënt gegevens bekijken en beheren | Furkan Keskin | `GET /admin/patienten`, `GET /admin/patienten/{patient}`, `GET /admin/patienten/{patient}/bewerken`, `PUT /admin/patienten/{patient}` | `Admin\PatientController@index`, `@show`, `@edit`, `@update` | `Patient`, `User`, `Appointment` | `resources/views/admin/patients/{index,show,edit}.blade.php` | `patients`, `users`, `appointments` | **Volledig geïmplementeerd** |
| 4 | Beschikbare afspraken bekijken | **Marwan Stanekzai** | `GET /patient/beschikbare-afspraken` | `Patient\AvailabilityController@index` | `Availability`, `Dentist` | `resources/views/patient/availabilities/index.blade.php` | `availabilities`, `dentists` | **Volledig geïmplementeerd** |
| 5 | Agenda bekijken | **Marwan Stanekzai** | `GET /patient/agenda` | `Patient\AgendaController@index` | `Availability`, `Appointment`, `Dentist`, `Patient` | `resources/views/patient/agenda/index.blade.php` | `availabilities`, `appointments`, `dentists`, `patients` | **Volledig geïmplementeerd** |
| 6 | Online afspraak | **Marwan Stanekzai** | `GET /patient/afspraken/nieuw`, `POST /patient/afspraken` | `Patient\AppointmentController@create`, `@store` | `Appointment`, `Availability`, `Patient`, `Dentist` | `resources/views/patient/appointments/create.blade.php` | `appointments`, `availabilities`, `patients`, `dentists` | **Volledig geïmplementeerd** |
| 7 | Account aanmaken | Ahmet Ihsan | `GET /register`, `POST /register` | `Auth\RegisteredUserController@create`, `@store` | `User`, `Role`, `Patient` | `resources/views/auth/register.blade.php` | `users`, `roles`, `patients` | **Volledig geïmplementeerd** |
| 8 | Inloggen | Ahmet Ihsan | `GET /login`, `POST /login` | `Auth\AuthenticatedSessionController@create`, `@store` | `User`, `Role` | `resources/views/auth/login.blade.php` | `users`, `roles`, `sessions` | **Volledig geïmplementeerd** |
| 9 | Uitloggen | Ahmet Ihsan | `POST /logout` | `Auth\AuthenticatedSessionController@destroy` | `User` | `layouts/admin.blade.php`, `layouts/portal.blade.php` | `sessions` | **Volledig geïmplementeerd** |

### Extra technische onderdelen in het project

* **Publieke SmilePro-homepage:** `GET /` (`routes/web.php`, r. 18) → `app/Http/Controllers/PublicSite/HomeController.php` → `resources/views/public/home.blade.php` → getest in `tests/Feature/HomePageTest.php` (3 tests).
* **Rolgescheiden dashboards:**
  * `/admin` (`routes/web.php`, r. 38–39, `middleware(['auth', 'role:admin'])`) → `app/Http/Controllers/Admin/DashboardController.php` (`index()`, r. 18–44) → `resources/views/layouts/admin.blade.php` + `resources/views/admin/dashboard.blade.php` → live DB-statistieken (`users`, `roles`, `appointments`, `availabilities`) → getest in `tests/Feature/AdminDashboardTest.php` (3 tests).
  * `/tandarts` (`routes/web.php`, r. 46–48) → `app/Http/Controllers/Dentist/DashboardController.php` → `resources/views/dentist/dashboard.blade.php`.
  * `/assistent` (`routes/web.php`, r. 50–52) → `app/Http/Controllers/Assistant/DashboardController.php` → `resources/views/assistant/dashboard.blade.php`.
  * `/patient` (`routes/web.php`, r. 54–55) → `app/Http/Controllers/Patient/DashboardController.php` → `resources/views/patient/dashboard.blade.php`.
* **Server-side rolbeveiliging & policies:** `app/Http/Middleware/EnsureUserHasRole.php` (r. 17–41), `app/Policies/AppointmentPolicy.php` (r. 14–34), `app/Policies/PatientPolicy.php` (r. 14–41), geregistreerd als `'role'` in `bootstrap/app.php` (r. 17–19).
* **Nette foutafhandeling (`503`, `403`, `404`):** `bootstrap/app.php` (r. 26–42), `resources/views/errors/database.blade.php`, `403.blade.php`, `404.blade.php`.

---

## 2. Eenvoudige uitleg van gebruikte Laravel-termen

* **Route (`routes/web.php`):** De routekaart van de website. Hier staat welke URL naar welke controller-methode gaat.
* **Controller (`app/Http/Controllers/`):** Verwerkt het verzoek van de gebruiker, communiceert met de database via models en geeft een Blade-view of redirect terug.
* **Model (`app/Models/`):** Vertegenwoordigt een database-tabel (`User`, `Role`, `Patient`, `Dentist`, `Availability`, `Appointment`) en beschrijft relaties (`belongsTo`, `hasMany`, `hasOne`).
* **Blade-view (`resources/views/`):** De HTML-pagina met Blade-code die de gebruiker ziet.
* **Form Request (`app/Http/Requests/`):** Een aparte validatieklasse die formuliergegevens controleert voordat de controller de database aanpast.
* **Middleware (`app/Http/Middleware/`):** Een beveiligingspoortje vóór een route (`guest`, `auth`, `role:admin`, `role:patient`).
* **Policy (`app/Policies/`):** Extra server-side toegangsregels per model (`AppointmentPolicy`, `PatientPolicy`).
* **Database-transactie (`DB::transaction`):** Zorgt ervoor dat meerdere database-acties (zoals `User` + `Patient` aanmaken, of een afspraak opslaan + tijdslot bezet zetten) óf helemaal slagen, óf volledig worden teruggedraaid bij een fout.
* **CSRF (`@csrf`):** Onzichtbaar beveiligingstoken in `POST`/`PUT`-formulieren tegen nepaanvragen van buitenaf.

---

## 3. Uitgebreide verdediging per Sprint 1 User Story

---

### User story 1 & 7: Patiënt registreren & Account aanmaken

* **Status:** **Volledig geïmplementeerd**

#### Wat doen deze functionaliteiten?
Een nieuwe bezoeker kan via `/register` zelf een patiëntaccount aanmaken met naam, e-mailadres, gehasht wachtwoord (met bevestiging) en optionele persoonsgegevens. In één database-transactie wordt zowel het gebruikersaccount (altijd met rol `patient`) als het bijbehorende patiëntprofiel aangemaakt, waarna de patiënt direct kan inloggen op `/login`.

#### Bestanden die ik moet laten zien
* **Routes:** `routes/web.php` (regels 20–25: `GET /register` → `register`, `POST /register` → `register.store`, beschermd met `guest`-middleware)
* **Controller:** `app/Http/Controllers/Auth/RegisteredUserController.php` → `create()` (regels 20–23) en `store(RegisterPatientRequest $request)` (regels 28–60)
* **Validatie:** `app/Http/Requests/Auth/RegisterPatientRequest.php` (`rules()` regels 23–36, `messages()` regels 43–56)
* **Models:** `app/Models/User.php`, `app/Models/Role.php`, `app/Models/Patient.php`
* **Database-tabellen & migraties:**
  * `users`: `database/migrations/0001_01_01_000000_create_users_table.php` + `2026_11_30_000002_add_role_id_to_users_table.php`
  * `roles`: `database/migrations/2026_11_30_000001_create_roles_table.php`
  * `patients`: `database/migrations/2026_11_30_000003_create_patients_table.php`
* **Blade-view:** `resources/views/auth/register.blade.php` (regels 1–217; formulier met `@csrf` op regels 33–206)
* **Autorisatie:** Alleen voor gasten (`guest`-middleware); de rol `Role::PATIENT` wordt altijd server-side vastgezet (`RegisteredUserController.php`, r. 33–39), nooit vanuit het formulier.
* **Tests:** `tests/Feature/PatientManagementTest.php`:
  * `test_patient_registration_page_loads` (r. 37–45)
  * `test_valid_patient_registration_creates_hashed_account_patient_profile_and_can_login` (r. 47–84)
  * `test_registration_rejects_invalid_email_and_short_password` (r. 86–99)
  * `test_registration_rejects_duplicate_email` (r. 101–118)

#### Hoe werkt het?
1. De bezoeker opent `/register` en vult het registratieformulier in (`register.blade.php`).
2. `RegisterPatientRequest` controleert of naam, geldig en uniek e-mailadres en wachtwoord (minimaal 8 tekens + bevestiging) kloppen.
3. `RegisteredUserController@store` start een `DB::transaction()` (r. 32–55), zoekt/garandeert de rol `patient`, slaat het account op in `users` met `Hash::make($validated['password'])` en maakt direct het gekoppelde record aan in `patients`.
4. De gebruiker gaat naar `/login` met een groene bevestigingsmelding en kan direct inloggen.

#### Wat kan ik tegen de docent zeggen?
> "Voor 'Patiënt registreren' en 'Account aanmaken' gebruiken we één gezamenlijke registratieflow op `/register` zodat er geen dubbele code is. `RegisterPatientRequest` valideert alle velden en voorkomt dubbele e-mailadressen. In `RegisteredUserController@store` maken we in één `DB::transaction` zowel de `User` (met gehasht wachtwoord en vaste rol `patient`) als het `Patient`-profiel aan, zodat beide tabellen altijd synchroon blijven."

#### Mogelijke vragen van de docent
1. **Kan iemand via het registratieformulier zichzelf de rol `admin` geven?**  
   *Antwoord:* Nee. De controller haalt de rol altijd op de server op met `Role::PATIENT` (`RegisteredUserController.php`, r. 33–39). In `PatientManagementTest.php` (r. 60–61 en 83) wordt expliciet getest dat meegestuurde `role=admin` wordt genegeerd.
2. **Waarom gebruik je een `DB::transaction` bij het registreren?**  
   *Antwoord:* Omdat er twee tabellen (`users` en `patients`) worden gevuld. Als het opslaan van het patiëntprofiel mislukt, wordt ook het nieuwe account teruggedraaid zodat er geen halve accounts ontstaan.
3. **Hoe voorkom je dubbele accounts?**  
   *Antwoord:* Zowel met de validatieregel `unique:users,email` in `RegisterPatientRequest.php` (r. 27) als met de `unique`-constraint op de kolom `email` in de database.

---

### User story 2: Patiënt gegevens wijzigen

* **Status:** **Volledig geïmplementeerd**

#### Wat doet deze functionaliteit?
Een ingelogde patiënt kan op `/patient/gegevens` zijn eigen naam, e-mailadres en profielgegevens (geboortedatum, adres, postcode, woonplaats, verzekeringsnummer en noodcontact) bekijken en aanpassen.

#### Bestanden die ik moet laten zien
* **Routes:** `routes/web.php` (regels 54, 56–57: `GET /patient/gegevens` → `patient.profile.edit`, `PUT /patient/gegevens` → `patient.profile.update`)
* **Controller:** `app/Http/Controllers/Patient/ProfileController.php` → `edit(Request $request)` (r. 18–31) en `update(UpdatePatientProfileRequest $request)` (r. 36–66)
* **Validatie:** `app/Http/Requests/Patient/UpdatePatientProfileRequest.php` (`authorize()` r. 14–17, `rules()` r. 24–43, `messages()` r. 50–60)
* **Autorisatie:** `middleware(['auth', 'role:patient'])` (`routes/web.php`, r. 54) + `app/Policies/PatientPolicy.php` (`update()`, r. 34–41) + `$request->user()` in de controller (er staat geen `patient_id` in de URL).
* **Models & DB:** `User` (`users`) en `Patient` (`patients`)
* **Blade-view:** `resources/views/patient/profile/edit.blade.php` (regels 1–157; `@csrf` en `@method('PUT')` op regels 29–30)
* **Tests:** `tests/Feature/PatientManagementTest.php`:
  * `test_patient_can_update_own_profile_data` (r. 120–165)
  * `test_patient_cannot_update_another_patients_data` (r. 167–212)
  * `test_patient_profile_update_rejects_invalid_and_duplicate_email` (r. 214–237)

#### Wat kan ik tegen de docent zeggen?
> "Op `/patient/gegevens` kan een ingelogde patiënt alleen zijn eigen profiel wijzigen. De route heeft bewust geen patiënt-ID in de URL: `ProfileController` pakt altijd `$request->user()` en controleert daarnaast `PatientPolicy::update`. `UpdatePatientProfileRequest` valideert alle velden en staat toe dat het eigen e-mailadres gelijk blijft via `Rule::unique('users', 'email')->ignore($this->user()?->id)`."

#### Mogelijke vragen van de docent
1. **Hoe voorkom je dat patiënt A de gegevens van patiënt B wijzigt?**  
   *Antwoord:* Op drie lagen: de route `/patient/gegevens` gebruikt altijd `$request->user()`, `PatientPolicy::update` controleert `$patient->user_id === $user->id`, en pogingen via `/admin/patienten/{id}` worden geblokkeerd met `403`.
2. **Waarom staat er `->ignore($this->user()?->id)` bij de `unique`-regel van e-mail (`UpdatePatientProfileRequest.php`, r. 34)?**  
   *Antwoord:* Anders zou een patiënt die alleen zijn adres wil aanpassen een foutmelding krijgen dat zijn eigen e-mailadres al bestaat.
3. **Welke HTTP-methode gebruik je hiervoor?**  
   *Antwoord:* `PUT` via `@method('PUT')` in het formulier (`patient/profile/edit.blade.php`, r. 30).

---

### User story 3: Patiënt gegevens bekijken en beheren

* **Status:** **Volledig geïmplementeerd**

#### Wat doet deze functionaliteit?
De praktijkmanager/admin heeft in de donkere admin-omgeving een eigen sectie **Patiëntenbeheer** (`/admin/patienten`) om alle geregistreerde patiënten uit de database te bekijken, te zoeken op naam/e-mail/woonplaats/polisnummer, te filteren op actief/inactief, door pagina's te bladeren (paginering) en patiëntdetails te bekijken en aan te passen.

#### Bestanden die ik moet laten zien
* **Routes:** `routes/web.php` (regels 38, 40–43: `GET /admin/patienten`, `GET /admin/patienten/{patient}`, `GET /admin/patienten/{patient}/bewerken`, `PUT /admin/patienten/{patient}`)
* **Controller:** `app/Http/Controllers/Admin/PatientController.php`:
  * `index(Request $request)` (r. 19–61) – zoeken, filteren en `paginate(10)->withQueryString()`
  * `show(Patient $patient)` (r. 66–82) – detailpagina + recente afspraken
  * `edit(Patient $patient)` (r. 87–96) – bewerkformulier
  * `update(UpdatePatientRequest $request, Patient $patient)` (r. 101–127) – opslaan in `DB::transaction`
* **Validatie:** `app/Http/Requests/Admin/UpdatePatientRequest.php` (`authorize()` r. 15–18, `rules()` r. 25–48, `messages()` r. 55–66)
* **Autorisatie:** `middleware(['auth', 'role:admin'])` (`routes/web.php`, r. 38) + `app/Policies/PatientPolicy.php` (`viewAny` r. 14–17, `view` r. 22–29, `update` r. 34–41)
* **Models & DB:** `Patient` (`patients`), `User` (`users`), `Appointment` (`appointments`)
* **Blade-views:**
  * `resources/views/admin/patients/index.blade.php` (r. 1–120)
  * `resources/views/admin/patients/show.blade.php` (r. 1–89)
  * `resources/views/admin/patients/edit.blade.php` (r. 1–165)
* **Tests:** `tests/Feature/PatientManagementTest.php`:
  * `test_admin_can_view_search_paginate_and_manage_patients` (r. 239–314)
  * `test_unauthorized_roles_and_guests_cannot_access_protected_patient_management_routes` (r. 316–337)

#### Wat kan ik tegen de docent zeggen?
> "Voor 'Patiënt gegevens bekijken en beheren' heb ik onder `/admin/patienten` een aparte beheeromgeving gemaakt in `Admin\PatientController`. Alle gegevens komen direct uit MySQL met Eloquent, inclusief veilig zoeken, statusfilter en paginering per 10 patiënten. De routes zijn dubbel beveiligd met `role:admin`-middleware én `PatientPolicy`, zodat gasten naar `/login` gaan en patiënten, tandartsen en assistenten een `403` krijgen."

#### Mogelijke vragen van de docent
1. **Is het zoekveld veilig tegen SQL-injectie?**  
   *Antwoord:* Ja. In `Admin\PatientController.php` (r. 36–47) worden alleen geparametriseerde Eloquent `where`/`like`-queries gebruikt — geen ruwe SQL met gebruikersinvoer.
2. **Waarom gebruik je `->withQueryString()` achter `paginate(10)` (`Admin\PatientController.php`, r. 54)?**  
   *Antwoord:* Zodat de ingevulde zoekterm en statusfilter bewaard blijven wanneer de admin naar pagina 2 klikt.
3. **Wat gebeurt er als een admin een patiëntaccount op "Inactief" zet?**  
   *Antwoord:* `users.is_active` wordt `false`. Omdat `AuthenticatedSessionController@store` (`is_active => true`) controleert bij het inloggen, kan dat inactieve account niet meer inloggen.

---

### User story 4: Beschikbare afspraken bekijken *(Marwan Stanekzai)*

* **Status:** **Volledig geïmplementeerd**
* **Route:** `routes/web.php` (r. 54, 58: `GET /patient/beschikbare-afspraken` → `patient.availabilities.index`)
* **Controller:** `app/Http/Controllers/Patient/AvailabilityController.php` → `index(Request $request)` (r. 17–59)
* **Models:** `app/Models/Availability.php` (`scopeBookable()` r. 59–79, `formattedTimeRange()` r. 94–97), `app/Models/Dentist.php`
* **Database:** `availabilities` (`2026_11_30_000005`), `dentists` (`2026_11_30_000004`)
* **Blade-view:** `resources/views/patient/availabilities/index.blade.php` (r. 1–110)
* **Validatie & Autorisatie:** `AvailabilityController.php` (r. 19–27), `middleware(['auth', 'role:patient'])`, `AppointmentPolicy::viewAny`
* **Test:** `tests/Feature/PatientAppointmentsTest.php` → `test_patient_can_view_available_appointments` (r. 55–85)

#### Korte uitleg voor de docent
> "`AvailabilityController@index` gebruikt de Eloquent scope `bookable()` in `Availability.php` om alleen vrije toekomstige tijdsloten zonder actieve afspraak op te halen. De patiënt kan filteren op tandarts of datum en direct doorklikken naar het boekingsformulier."

---

### User story 5: Agenda bekijken *(Marwan Stanekzai)*

* **Status:** **Volledig geïmplementeerd**
* **Route:** `routes/web.php` (r. 54, 59: `GET /patient/agenda` → `patient.agenda.index`)
* **Controller:** `app/Http/Controllers/Patient/AgendaController.php` → `index(Request $request)` (r. 18–95)
* **Models:** `Availability`, `Appointment`, `Dentist`, `Patient`
* **Database:** `availabilities`, `appointments`, `patients`, `dentists`
* **Blade-view:** `resources/views/patient/agenda/index.blade.php` (r. 1–134)
* **Validatie & Autorisatie:** `AgendaController.php` (r. 20–28, en AVG-filter `where('patient_id', $patient->id)` op r. 58), `middleware(['auth', 'role:patient'])`, `AppointmentPolicy::viewAny`
* **Test:** `tests/Feature/PatientAppointmentsTest.php` → `test_agenda_shows_available_slots_and_only_patients_own_appointments` (r. 87–138)

#### Korte uitleg voor de docent
> "`AgendaController@index` bouwt een weekoverzicht van maandag t/m zondag met vrije tijdsloten en uitsluitend de eigen afspraken van de ingelogde patiënt. Op desktop en mobiel schaalt het grid automatisch mee."

---

### User story 6: Online afspraak *(Marwan Stanekzai)*

* **Status:** **Volledig geïmplementeerd**
* **Routes:** `routes/web.php` (r. 54, 60–61: `GET /patient/afspraken/nieuw` → `patient.appointments.create`, `POST /patient/afspraken` → `patient.appointments.store`)
* **Controller:** `app/Http/Controllers/Patient/AppointmentController.php` → `create()` (r. 21–38), `store(StoreAppointmentRequest $request)` (r. 43–106)
* **Validatie:** `app/Http/Requests/Patient/StoreAppointmentRequest.php` (`authorize()` r. 13–16, `rules()` r. 23–29, `messages()` r. 36–45)
* **Autorisatie:** `middleware(['auth', 'role:patient'])`, `AppointmentPolicy::create` (`app/Policies/AppointmentPolicy.php`, r. 31–34)
* **Models & DB:** `Appointment` (`appointments`, migratie `2026_11_30_000006`), `Availability` (`availabilities`), `Patient` (`patients`), `Dentist` (`dentists`)
* **Blade-view:** `resources/views/patient/appointments/create.blade.php` (r. 1–98)
* **Dubbele boekingen voorkomen:** `DB::transaction()` + `lockForUpdate()` + hercontrole op `is_available`, `isInPast()`, overlappende afspraken en direct `is_available = false` (`AppointmentController.php`, r. 50–101).
* **Tests:** `tests/Feature/PatientAppointmentsTest.php` (r. 140–280: happy booking, gast geblokkeerd, verkeerde rol geblokkeerd, verlopen/ongeldig slot, dubbele boeking, ongeldige invoer)

#### Korte uitleg voor de docent
> "Wanneer een patiënt op `/patient/afspraken/nieuw` een tijdslot indient, controleert `StoreAppointmentRequest` eerst de invoer. In `AppointmentController@store` vergrendelt `lockForUpdate()` in een `DB::transaction` het tijdslot, controleert opnieuw op verleden en overlap, koppelt de afspraak server-side aan `$request->user()`, slaat de afspraak op in `appointments` en zet het tijdslot op bezet."

---

### User story 8 & 9: Inloggen & Uitloggen *(Ahmet Ihsan)*

* **Status:** **Volledig geïmplementeerd**
* **Routes:** `routes/web.php` (Inloggen: r. 20–22 `GET/POST /login`; Uitloggen: r. 27–28 `POST /logout`)
* **Controller:** `app/Http/Controllers/Auth/AuthenticatedSessionController.php` → `create()` (r. 17–20), `store()` (r. 25–44), `destroy()` (r. 49–59)
* **Validatie:** `app/Http/Requests/Auth/LoginRequest.php` (r. 22–42)
* **Views:** `resources/views/auth/login.blade.php` (r. 1–113), uitlogformulieren in `resources/views/layouts/admin.blade.php` (r. 65–73) en `resources/views/layouts/portal.blade.php` (r. 48–56)
* **Tests:** `tests/Feature/AuthAndDashboardTest.php` (r. 25–154) & `tests/Feature/RoleMiddlewareTest.php` (r. 24–80)

---

## 4. Samenvatting & echte testresultaten

### Volledig werkend & getest: **9 van 9 Sprint 1 user stories**
1. Patiënt registreren
2. Patiënt gegevens wijzigen
3. Patiënt gegevens bekijken en beheren
4. Beschikbare afspraken bekijken
5. Agenda bekijken
6. Online afspraak
7. Account aanmaken
8. Inloggen
9. Uitloggen

### Echte verificatieresultaten (branch `feature/sprint1-patient-management`)
* **Vite build (`npm run build`):** geslaagd (`149 ms`).
* **Laravel Pint (`php vendor/bin/pint --test`):** geslaagd (`passed`).
* **PHPUnit (`php vendor/bin/phpunit`):** **45 van 45 tests geslaagd (252 assertions, 0 mislukt)** (`HomePageTest` 3, `DatabaseErrorHandlingTest` 3, `RoleMiddlewareTest` 7, `AuthAndDashboardTest` 10, `PatientAppointmentsTest` 8, `AdminDashboardTest` 3, `PatientManagementTest` 9, `ExampleTest` 2).

### Aandachtspunt vóór de beoordeling in Azure DevOps
* Werk in Azure DevOps de statussen van alle 9 Sprint 1 user stories bij (van `New` naar `Resolved`/`Closed`) en stel de Sprint 1-iteratiedata in (`No iteration dates`).
