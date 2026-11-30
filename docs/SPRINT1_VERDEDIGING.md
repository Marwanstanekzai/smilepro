# SmilePro – Sprint 1 Beoordelings- en Demonstratiehandleiding

> **Doel van dit document:** Een eerlijk, volledig en eenvoudig Nederlands overzicht van de huidige code in `C:\smile pro` op branch `feature/sprint1-appointments`, gekoppeld aan alle 9 user stories uit **Azure DevOps Sprint 1**.  
> **Belangrijk:** Alle bestandsnamen, routes, controllers, modellen, regelnummers en testresultaten in dit document zijn rechtstreeks gecontroleerd in het project.

---

## 1. Overzicht van de volledige applicatie (Sprint 1)

| # | User story (Azure DevOps Sprint 1) | Toegewezen aan | Route | Controller | Model | View | Database | Status |
|---|---|---|---|---|---|---|---|---|
| 1 | Patiënt registreren | Furkan Keskin | Ontbreekt | Ontbreekt | `Patient` (basismodel aanwezig) | Ontbreekt | `patients` (migratie aanwezig) | **Ontbreekt** *(alleen DB-basis)* |
| 2 | Patiënt gegevens wijzigen | Furkan Keskin | Ontbreekt | Ontbreekt | `Patient` (basismodel aanwezig) | Ontbreekt | `patients` | **Ontbreekt** |
| 3 | Patiënt gegevens bekijken en beheren | Furkan Keskin | Ontbreekt | Ontbreekt | `Patient` (basismodel aanwezig) | Ontbreekt | `patients` | **Ontbreekt** |
| 4 | Beschikbare afspraken bekijken | **Marwan Stanekzai** | `GET /patient/beschikbare-afspraken` | `Patient\AvailabilityController@index` | `Availability`, `Dentist` | `resources/views/patient/availabilities/index.blade.php` | `availabilities`, `dentists` | **Volledig geïmplementeerd** |
| 5 | Agenda bekijken | **Marwan Stanekzai** | `GET /patient/agenda` | `Patient\AgendaController@index` | `Availability`, `Appointment`, `Dentist`, `Patient` | `resources/views/patient/agenda/index.blade.php` | `availabilities`, `appointments`, `dentists`, `patients` | **Volledig geïmplementeerd** |
| 6 | Online afspraak | **Marwan Stanekzai** | `GET /patient/afspraken/nieuw`, `POST /patient/afspraken` | `Patient\AppointmentController@create`, `@store` | `Appointment`, `Availability`, `Patient`, `Dentist` | `resources/views/patient/appointments/create.blade.php` | `appointments`, `availabilities`, `patients`, `dentists` | **Volledig geïmplementeerd** |
| 7 | Account aanmaken | Ahmet Ihsan | Ontbreekt (geen `/register`) | Ontbreekt | `User`, `Role` (basis aanwezig) | Ontbreekt | `users`, `roles` (basis aanwezig) | **Ontbreekt** *(alleen DB-basis)* |
| 8 | Inloggen | Ahmet Ihsan | `GET /login`, `POST /login` | `Auth\AuthenticatedSessionController@create`, `@store` | `User`, `Role` | `resources/views/auth/login.blade.php` | `users`, `roles`, `sessions` | **Volledig geïmplementeerd** |
| 9 | Uitloggen | Ahmet Ihsan | `POST /logout` | `Auth\AuthenticatedSessionController@destroy` | `User` | `layouts/admin.blade.php`, `layouts/portal.blade.php` | `sessions` | **Volledig geïmplementeerd** |

### Extra technische onderdelen die werken in het project

* **Publieke SmilePro-homepage:** `GET /` (`routes/web.php`, r. 15) → `app/Http/Controllers/PublicSite/HomeController.php` → `resources/views/public/home.blade.php` → getest in `tests/Feature/HomePageTest.php` (3 tests).
* **Rolgescheiden dashboards:**
  * `/admin` (`routes/web.php`, r. 33–35, `middleware(['auth', 'role:admin'])`) → `app/Http/Controllers/Admin/DashboardController.php` (`index()`, r. 18–44) → `resources/views/layouts/admin.blade.php` (r. 1–91) + `resources/views/admin/dashboard.blade.php` (r. 1–84) → live DB-statistieken (`users`, `roles` met `withCount('users')`, `appointments` en boekbare `availabilities`) → getest in `tests/Feature/AdminDashboardTest.php` (3 tests)
  * `/tandarts` (`routes/web.php`, r. 37–39) → `app/Http/Controllers/Dentist/DashboardController.php` → `resources/views/dentist/dashboard.blade.php`
  * `/assistent` (`routes/web.php`, r. 41–43) → `app/Http/Controllers/Assistant/DashboardController.php` → `resources/views/assistant/dashboard.blade.php`
  * `/patient` (`routes/web.php`, r. 45–46) → `app/Http/Controllers/Patient/DashboardController.php` → `resources/views/patient/dashboard.blade.php`
* **Server-side rolbeveiliging & policies:** `app/Http/Middleware/EnsureUserHasRole.php` (r. 17–41), `app/Policies/AppointmentPolicy.php` (r. 14–34), geregistreerd als `'role'` in `bootstrap/app.php` (r. 17–19).
* **Nette foutafhandeling (`503`, `403`, `404`):** `bootstrap/app.php` (r. 26–42), `resources/views/errors/database.blade.php`, `403.blade.php`, `404.blade.php`.

---

## 2. Eenvoudige uitleg van gebruikte Laravel-termen

* **Route (`routes/web.php`):** De routekaart van de website. Hier staat welke URL naar welke controller-methode gaat.
* **Controller (`app/Http/Controllers/`):** Verwerkt het verzoek van de gebruiker, haalt gegevens op uit de database of slaat ze op, en geeft een pagina of redirect terug.
* **Model (`app/Models/`):** Vertegenwoordigt een database-tabel (zoals `Appointment` voor `appointments`) en legt relaties vast (`belongsTo`, `hasMany`, `hasOne`).
* **Blade-view (`resources/views/`):** De HTML-pagina met Blade-code die de gebruiker in de browser ziet.
* **Form Request (`app/Http/Requests/`):** Een aparte klasse die formuliergegevens controleert voordat de controller ze opslaat.
* **Middleware (`app/Http/Middleware/`):** Controleert vóór een route of de gebruiker is ingelogd (`auth`) en de juiste rol heeft (`role:patient`, `role:admin`).
* **Policy (`app/Policies/`):** Extra beveiligingsregels per model (bijv. `AppointmentPolicy`: alleen patiënten mogen online afspraken maken en alleen eigen afspraken zien).
* **Database-transactie (`DB::transaction`) & `lockForUpdate()`:** Zorgt ervoor dat het controleren van een tijdslot, het opslaan van de afspraak en het op "bezet" zetten als één geheel gebeuren, zodat twee patiënten nooit tegelijk hetzelfde tijdslot kunnen boeken.
* **CSRF (`@csrf`):** Een beveiligingstoken in `POST`-formulieren tegen nepaanvragen van andere websites.

---

## 3. Jouw 3 eigen User Stories (Marwan Stanekzai) – Volledig uitgewerkt

---

### User story 4 (US01): Beschikbare afspraken bekijken

* **Status:** **Volledig geïmplementeerd** *(toegewezen aan Marwan Stanekzai)*

#### Wat doet deze functionaliteit?
Een ingelogde patiënt kan alle vrije toekomstige afspraakmomenten bekijken, zien bij welke tandarts het tijdslot hoort, filteren op behandelaar of datum en direct op **Afspraak maken** klikken.

#### Bestanden die ik moet laten zien
* **Route:** `routes/web.php` (regels 45–47: `GET /patient/beschikbare-afspraken`, naam `patient.availabilities.index`)
* **Controller:** `app/Http/Controllers/Patient/AvailabilityController.php` → methode `index(Request $request)` (regels 17–59)
* **Model:**
  * `app/Models/Availability.php` (regels 20–98, met `scopeBookable()` op regels 59–79 en `formattedTimeRange()` op regels 94–97)
  * `app/Models/Dentist.php` (regels 10–45)
* **View:** `resources/views/patient/availabilities/index.blade.php` (regels 1–110: filterformulier r. 22–62, tijdslotkaarten r. 73–107)
* **Database & migraties:**
  * Tabel `dentists`: `database/migrations/2026_11_30_000004_create_dentists_table.php` (r. 14–21)
  * Tabel `availabilities`: `database/migrations/2026_11_30_000005_create_availabilities_table.php` (r. 14–26)
  * Seeder met test-tijdsloten: `database/seeders/AppointmentDemoSeeder.php` (r. 113–146)
* **Validatie:** `app/Http/Controllers/Patient/AvailabilityController.php` (regels 21–27: controleert optionele filters `dentist_id` en `date`)
* **Middleware & autorisatie:** `middleware(['auth', 'role:patient'])` (`routes/web.php`, r. 45) + `$this->authorize('viewAny', Appointment::class)` (`AvailabilityController.php`, r. 19 → `AppointmentPolicy.php`, r. 14–17)
* **Test:** `tests/Feature/PatientAppointmentsTest.php` → `test_patient_can_view_available_appointments` (regels 55–85)

#### Hoe werkt het?
1. De ingelogde patiënt klikt in het patiëntportaal op **Beschikbare afspraken** (`/patient/beschikbare-afspraken`).
2. `routes/web.php` (r. 45–47) controleert eerst via `auth` en `role:patient` of het een ingelogde patiënt is.
3. `AvailabilityController@index` controleert de policy (`viewAny`) en valideert eventuele filters (`dentist_id` en `date`).
4. De query gebruikt `Availability::query()->bookable()` (`Availability.php`, r. 59–79). Die scope haalt alleen tijdsloten op waarvoor geldt: `is_available = true`, de datum/tijd ligt in de toekomst, én er is geen actieve (niet-geannuleerde) afspraak op gekoppeld.
5. `patient/availabilities/index.blade.php` toont de vrije tijdsloten als responsive kaarten met datum, tijd, tandarts, specialisatie en een knop **Afspraak maken** die het `availability_id` direct doorgeeft naar het afspraakformulier (r. 100).

#### Wat kan ik tegen de docent zeggen?
> "Als een patiënt op 'Beschikbare afspraken' klikt, komt hij via `routes/web.php` (regel 47) bij `AvailabilityController@index`. Ik gebruik een Eloquent scope `bookable()` in `Availability.php` die automatisch alleen vrije tijdsloten in de toekomst ophaalt waarop nog geen actieve afspraak staat. De patiënt kan ook filteren op tandarts of datum, en direct op 'Afspraak maken' klikken."

#### Wat kan de docent vragen?
1. **Hoe voorkom je dat al geboekte of verlopen tijdsloten toch zichtbaar blijven?**  
   *Antwoord:* In `Availability::scopeBookable()` (`Availability.php`, r. 59–79) filter ik op `is_available = true`, op datum/tijd groter dan `now()`, én met `whereDoesntHave('appointment', ...)` dat er geen actieve afspraak op dat tijdslot staat.
2. **Waarom gebruik je `with('dentist.user')` in de controller (`AvailabilityController.php`, r. 34)?**  
   *Antwoord:* Dat is *eager loading*: zo laadt Laravel de tandarts en de bijbehorende gebruikersnaam in één keer in plaats van voor elk tijdslot apart een SQL-query uit te voeren (voorkomt het N+1 queryprobleem).
3. **Mag een gast of admin deze patiëntpagina openen?**  
   *Antwoord:* Nee, op de routegroep staat `middleware(['auth', 'role:patient'])` (`routes/web.php`, r. 45) en in de controller staat ook `AppointmentPolicy::viewAny`. Gasten gaan naar `/login` en andere rollen krijgen `403`.

---

### User story 5 (US02): Agenda bekijken

* **Status:** **Volledig geïmplementeerd** *(toegewezen aan Marwan Stanekzai)*

#### Wat doet deze functionaliteit?
De patiënt bekijkt een overzichtelijke, responsive weekagenda (maandag t/m zondag) met daarin per dag zowel de beschikbare tijdsloten als de eigen geboekte afspraken. De patiënt kan bladeren naar vorige/volgende weken en filteren op behandelaar.

#### Bestanden die ik moet laten zien
* **Route:** `routes/web.php` (regels 45 en 48: `GET /patient/agenda`, naam `patient.agenda.index`)
* **Controller:** `app/Http/Controllers/Patient/AgendaController.php` → methode `index(Request $request)` (regels 18–95)
* **Models:**
  * `app/Models/Availability.php` (regels 59–79)
  * `app/Models/Appointment.php` (regels 22–89)
  * `app/Models/Dentist.php` en `app/Models/Patient.php`
* **View:** `resources/views/patient/agenda/index.blade.php` (regels 1–134: weeknavigatie r. 18–37, behandelaarfilter & legenda r. 41–72, responsive weekgrid r. 75–132)
* **Database & migraties:** `availabilities` (`2026_11_30_000005`), `appointments` (`2026_11_30_000006`), `patients` (`2026_11_30_000003`), `dentists` (`2026_11_30_000004`)
* **Validatie:** `app/Http/Controllers/Patient/AgendaController.php` (regels 22–28: valideert `week` als datum en `dentist_id` in `dentists`)
* **Middleware & autorisatie:** `middleware(['auth', 'role:patient'])` (`routes/web.php`, r. 45) + `$this->authorize('viewAny', Appointment::class)` (`AgendaController.php`, r. 20) + filter `where('patient_id', $patient->id)` (r. 58) zodat nooit afspraken van andere patiënten zichtbaar zijn!
* **Test:** `tests/Feature/PatientAppointmentsTest.php` → `test_agenda_shows_available_slots_and_only_patients_own_appointments` (regels 87–138)

#### Hoe werkt het?
1. De patiënt opent `/patient/agenda`.
2. `AgendaController@index` berekent de maandag (`$weekStart`) en zondag (`$weekEnd`) van de gekozen week (r. 31–36).
3. Alle vrije tijdsloten in die week worden opgehaald via `Availability::bookable()->whereBetween(...)` en per datum gegroepeerd (r. 38–51).
4. De eigen afspraken van de ingelogde patiënt worden apart opgehaald met `where('patient_id', $patient->id)` en ook per datum gegroepeerd (r. 53–66).
5. Voor alle 7 dagen van de week wordt een lijst `$days` gemaakt (r. 68–79) en naar `resources/views/patient/agenda/index.blade.php` gestuurd.
6. In de view staan eigen afspraken als blauwe **Geboekt**-blokken (r. 96–109) en vrije tijdsloten als klikbare **Vrij →**-kaarten die direct naar het afspraakformulier leiden (r. 111–124). Op mobiel staan de dagen onder elkaar (`grid-cols-1`), op tablet in 2 kolommen (`md:grid-cols-2`) en op brede schermen in 4 kolommen (`xl:grid-cols-4`).

#### Wat kan ik tegen de docent zeggen?
> "In `AgendaController@index` bereken ik met Carbon de maandag tot en met zondag van de gekozen week. Ik haal de vrije tijdsloten én alleen de eigen afspraken van de ingelogde patiënt op en groepeer ze per dag. In `patient/agenda/index.blade.php` worden de 7 dagen responsive getoond, waarbij eigen afspraken blauw zijn gemarkeerd en vrije tijdsloten direct klikbaar zijn om te boeken."

#### Wat kan de docent vragen?
1. **Hoe voorkom je dat een patiënt in de agenda afspraken van andere patiënten ziet (AVG)?**  
   *Antwoord:* In `AgendaController.php` (r. 53–58) haal ik het patiëntprofiel op via `$request->user()->patient` en filter ik de query streng op `where('patient_id', $patient->id)`. In `PatientAppointmentsTest.php` (r. 112–137) is expliciet getest dat opmerkingen van een andere patiënt niet zichtbaar zijn (`assertDontSee`).
2. **Hoe werkt het bladeren naar de vorige en volgende week?**  
   *Antwoord:* De controller geeft `$previousWeek` en `$nextWeek` mee als datum-strings (`AgendaController.php`, r. 90–91), die als `?week=YYYY-MM-DD` in de navigatielinks staan (`agenda/index.blade.php`, r. 20 en 32).
3. **Is de agenda goed bruikbaar op een telefoon?**  
   *Antwoord:* Ja, de layout gebruikt een responsive Tailwind grid (`grid-cols-1 md:grid-cols-2 xl:grid-cols-4`) en in `layouts/portal.blade.php` zit een mobiel hamburgermenu (`data-portal-menu-toggle`).

---

### User story 6 (US03): Online afspraak *(Volledige 12-stappenuitleg)*

* **Status:** **Volledig geïmplementeerd** *(toegewezen aan Marwan Stanekzai)*

#### Wat doet deze functionaliteit?
Een ingelogde patiënt kan online een vrij tijdslot kiezen, eventueel een opmerking toevoegen en de afspraak definitief vastleggen in MySQL. Op de server wordt in een database-transactie met rij-vergrendeling opnieuw gecontroleerd of het tijdslot nog vrij is, zodat dubbele boekingen onmogelijk zijn.

#### Bestanden die ik in volgorde moet openen om het te demonstreren
1. `routes/web.php` (regels 45, 49–50)
2. `resources/views/patient/appointments/create.blade.php` (regels 1–98)
3. `app/Http/Requests/Patient/StoreAppointmentRequest.php` (regels 1–46)
4. `app/Policies/AppointmentPolicy.php` (regels 28–34)
5. `app/Http/Controllers/Patient/AppointmentController.php` (regels 16–107)
6. `app/Models/Appointment.php` (regels 9–89) en `app/Models/Availability.php` (regels 59–97)
7. `database/migrations/2026_11_30_000006_create_appointments_table.php` (regels 14–31)
8. `tests/Feature/PatientAppointmentsTest.php` (regels 140–280)

#### Volledige werking van begin tot eind (alle 12 stappen)
1. **Welke pagina opent de patiënt?**  
   De patiënt opent `/patient/afspraken/nieuw` (rechtstreeks via het menu of via een gekozen tijdslot uit Beschikbare afspraken / Agenda). De pagina wordt gerenderd door `resources/views/patient/appointments/create.blade.php`.
2. **Welke route wordt aangeroepen?**  
   * Formulier openen: `GET /patient/afspraken/nieuw` (`patient.appointments.create`) in `routes/web.php` (regel 49).
   * Formulier versturen: `POST /patient/afspraken` (`patient.appointments.store`) in `routes/web.php` (regel 50).
   Beide routes zitten achter `middleware(['auth', 'role:patient'])` (`routes/web.php`, regel 45).
3. **Welke controller en methodenaam worden uitgevoerd?**  
   `App\Http\Controllers\Patient\AppointmentController`:
   * `create(Request $request)` (regels 21–38) toont het formulier met alle boekbare tijdsloten en selecteert optioneel `?availability_id=...` voor.
   * `store(StoreAppointmentRequest $request)` (regels 43–106) verwerkt en bewaart de afspraak.
4. **Welke gegevens worden vanuit het formulier verstuurd?**  
   In `resources/views/patient/appointments/create.blade.php` (regels 37–94) worden `@csrf`, `availability_id` (verplicht, gekozen tijdslot) en `notes` (optioneel, max 500 tekens) via `POST` verstuurd.
5. **Waar wordt de invoer gevalideerd?**  
   In `app/Http/Requests/Patient/StoreAppointmentRequest.php`:
   * `authorize()` (r. 13–16) controleert of de gebruiker de rol `patient` heeft.
   * `rules()` (r. 23–29) controleert `availability_id` (`required|integer|exists:availabilities,id`) en `notes` (`nullable|string|max:500`).
   * `messages()` (r. 36–45) geeft duidelijke Nederlandse foutmeldingen.
6. **Welk model wordt gebruikt?**  
   `App\Models\Appointment` (voor het opslaan van de afspraak), samen met `Availability` (het tijdslot), `Patient` (het patiëntprofiel) en `Dentist` (de gekoppelde tandarts).
7. **In welke database-tabel wordt de afspraak opgeslagen?**  
   In de tabel `appointments` (`database/migrations/2026_11_30_000006_create_appointments_table.php`, r. 14–31), met foreign keys naar `patients`, `dentists`, `availabilities` en `users`.
8. **Hoe wordt de patiënt aan de afspraak gekoppeld?**  
   Niet via een hidden input, maar veilig op de server via `$user = $request->user()` en `Patient::query()->firstOrCreate(['user_id' => $user->id])` (`AppointmentController.php`, r. 48 en 79–81). Daarna worden `patient_id` en `created_by_user_id` vastgelegd (r. 84 en 87).
9. **Hoe wordt gecontroleerd of het tijdslot beschikbaar is?**  
   In `AppointmentController@store` gebeurt alles binnen `DB::transaction(...)` (r. 50–101):
   * De rij in `availabilities` wordt vergrendeld met `lockForUpdate()` (r. 51–54).
   * Er wordt opnieuw gecontroleerd of het slot bestaat, `is_available === true` is én niet in het verleden ligt (`isInPast()`, r. 56–60).
   * Er wordt extra gecontroleerd of er geen overlappende, niet-geannuleerde afspraak voor die tandarts op die datum en tijd bestaat (r. 62–77).
   * Direct na het aanmaken van de afspraak wordt `$availability->update(['is_available' => false])` uitgevoerd (r. 96–98).
10. **Wat gebeurt er wanneer de afspraak succesvol wordt opgeslagen?**  
    De patiënt wordt doorgestuurd naar zijn weekagenda (`patient.agenda.index` op de geboekte week) met een groene Nederlandse succesmelding in de sessie (`AppointmentController.php`, r. 103–105), getoond via `resources/views/layouts/portal.blade.php` (r. 106–110).
11. **Wat gebeurt er bij ongeldige invoer of een fout?**  
    * Bij ongeldige invoer, verlopen tijdslot of dubbele boeking krijgt de gebruiker een nette Nederlandse validatiefout terug op het formulier (`create.blade.php`, r. 17–26 en 60–62) en wordt er niets opgeslagen.
    * Bij een databaseverbindingsfout vangt `bootstrap/app.php` (r. 26–42) de fout op en toont de nette pagina `resources/views/errors/database.blade.php` zonder SQL-fouten of stacktrace.
12. **Welke tests controleren deze functionaliteit?**  
    In `tests/Feature/PatientAppointmentsTest.php`:
    * `test_patient_can_book_an_online_appointment_and_saves_to_database` (r. 140–174)
    * `test_guest_cannot_view_or_create_online_appointment` (r. 176–186)
    * `test_non_patient_role_cannot_book_online_appointment` (r. 188–198)
    * `test_invalid_or_past_time_slot_is_rejected` (r. 200–232)
    * `test_double_booking_same_time_slot_is_rejected` (r. 234–266)
    * `test_invalid_form_input_is_handled_gracefully` (r. 268–280)

#### Wat kan ik tegen de docent zeggen?
> "Voor 'Online afspraak' opent een ingelogde patiënt `/patient/afspraken/nieuw`, wat wordt afgehandeld door `AppointmentController@create`. Wanneer het formulier met `@csrf` wordt verstuurd naar `POST /patient/afspraken`, controleert `StoreAppointmentRequest` eerst de invoer. In `AppointmentController@store` start ik een `DB::transaction` met `lockForUpdate()` op het gekozen tijdslot. Op de server controleer ik nog een keer of het slot echt nog vrij is, niet in het verleden ligt en niet overlapt met een andere afspraak. Daarna koppel ik de afspraak aan de ingelogde patiënt via `$request->user()`, sla ik hem op in `appointments` en zet ik het tijdslot direct op `is_available = false`. Tot slot stuur ik de patiënt terug naar de weekagenda met een duidelijke succesmelding."

#### Wat kan de docent vragen?
1. **Waarom gebruik je `DB::transaction()` en `lockForUpdate()` in `AppointmentController@store` (r. 50–54)?**  
   *Antwoord:* Als twee patiënten op precies hetzelfde moment op hetzelfde tijdslot klikken, blokkeert `lockForUpdate()` de tweede aanvraag totdat de eerste transactie klaar is. De tweede ziet dan direct dat `is_available` op `false` staat en krijgt netjes een foutmelding in plaats van een dubbele boeking.
2. **Waarom vertrouw je niet alleen op het dropdown-menu in HTML?**  
   *Antwoord:* Een gebruiker kan in de browser via Inspect Element een ander `availability_id` (bijv. een oud of al geboekt slot) meesturen. Daarom valideert `StoreAppointmentRequest` de invoer én controleert `AppointmentController@store` op de server opnieuw beschikbaarheid, tijd en overlap.
3. **Hoe weet je zeker dat deze code werkt bij foute invoer en dubbele boekingen?**  
   *Antwoord:* Ik heb hiervoor 8 geautomatiseerde PHPUnit-featuretests geschreven in `tests/Feature/PatientAppointmentsTest.php` die zowel het happy scenario als alle unhappy scenario's (gast, verkeerde rol, verlopen slot, niet-bestaand slot, dubbele boeking en lege/te lange invoer) testen.

---

## 4. Overige Sprint 1 User Stories (Teamgenoten)

### User story 1, 2 & 3: Patiënt registreren / gegevens wijzigen / bekijken en beheren *(Furkan Keskin)*
* **Status:** **Ontbreekt** (alleen de `patients`-tabel en het basismodel `app/Models/Patient.php` zijn nu als database-basis aanwezig voor afspraken; er zijn nog geen patiëntbeheer-routes, controllers, formulieren of tests).

### User story 7: Account aanmaken *(Ahmet Ihsan)*
* **Status:** **Ontbreekt** (alleen de `users`- en `roles`-tabellen en wachtwoordhashing in `User.php` zijn aanwezig; er is nog geen `/register`-route of registratieformulier).

### User story 8: Inloggen *(Ahmet Ihsan)*
* **Status:** **Volledig geïmplementeerd**
* **Route:** `GET /login` (`login`), `POST /login` (`login.store`) in `routes/web.php` (r. 17–20)
* **Controller:** `app/Http/Controllers/Auth/AuthenticatedSessionController.php` → `create()` (r. 17–20), `store(LoginRequest $request)` (r. 25–44)
* **Validatie:** `app/Http/Requests/Auth/LoginRequest.php` (r. 22–42)
* **View:** `resources/views/auth/login.blade.php` (r. 1–105)
* **Models & DB:** `User.php`, `Role.php`, migraties `0001_01_01_000000`, `2026_11_30_000001`, `2026_11_30_000002`
* **Tests:** `tests/Feature/AuthAndDashboardTest.php` (r. 25–139) en `tests/Feature/RoleMiddlewareTest.php` (r. 24–80)

### User story 9: Uitloggen *(Ahmet Ihsan)*
* **Status:** **Volledig geïmplementeerd**
* **Route:** `POST /logout` (`logout`) in `routes/web.php` (r. 22–23)
* **Controller:** `app/Http/Controllers/Auth/AuthenticatedSessionController.php` → `destroy(Request $request)` (r. 49–59)
* **Views:** `resources/views/layouts/admin.blade.php` (r. 59–67) en `resources/views/layouts/portal.blade.php` (r. 45–53, 94–99)
* **Test:** `tests/Feature/AuthAndDashboardTest.php` → `test_logout_logs_user_out_and_blocks_admin_access` (r. 141–154)

---

## 5. Samenvatting & laatste actiepunten vóór de beoordeling

### Volledig werkend & getest (5 van 9 Sprint 1 user stories)
1. **Beschikbare afspraken bekijken** *(Marwan Stanekzai)*
2. **Agenda bekijken** *(Marwan Stanekzai)*
3. **Online afspraak** *(Marwan Stanekzai)*
4. **Inloggen** *(Ahmet Ihsan)*
5. **Uitloggen** *(Ahmet Ihsan)*

### Nog niet gebouwd (4 van 9 Sprint 1 user stories — teamgenoten)
1. **Patiënt registreren** *(Furkan Keskin)*
2. **Patiënt gegevens wijzigen** *(Furkan Keskin)*
3. **Patiënt gegevens bekijken en beheren** *(Furkan Keskin)*
4. **Account aanmaken** *(Ahmet Ihsan)*

### Echte testresultaten (gecontroleerd met PHPUnit & Laravel Pint)
* **PHPUnit (`php vendor/bin/phpunit`):** **36 van 36 tests geslaagd (167 assertions, 0 mislukt)**
  * `HomePageTest`: 3 tests
  * `DatabaseErrorHandlingTest`: 3 tests
  * `RoleMiddlewareTest`: 7 tests
  * `AuthAndDashboardTest`: 10 tests
  * `PatientAppointmentsTest`: 8 tests
  * `AdminDashboardTest`: 3 tests (echte DB-statistieken & roltellingen, toegangsbeveiliging per rol, responsive zijbalk & uitlogformulier)
  * `ExampleTest` (Unit & Feature): 2 tests
* **Laravel Pint (`php vendor/bin/pint --test`):** geslaagd (`passed`).
* **Vite build (`npm run build`):** geslaagd (`175 ms`).

### Actiepunten in Azure DevOps vóór de beoordeling
1. Zet jouw 3 user stories (`Beschikbare afspraken bekijken`, `Agenda bekijken`, `Online afspraak`) in Azure DevOps van **`New`** op de juiste status (`Resolved` / `Closed`) en koppel de taken + uren.
2. Vul in Azure DevOps de **Sprint 1 iteratiedata** in (staat nu nog op `No iteration dates`).
3. Stem met Furkan en Ahmet af wanneer hun user stories worden gemerged naar `dev`.
