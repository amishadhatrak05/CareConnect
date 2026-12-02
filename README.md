# CareConnect – Clinic Management Portal

CareConnect is a full-stack, multi-role clinic management web application built with **Core PHP 8+ (MVC-inspired architecture)**, **MySQL / MariaDB (PDO)**, **Bootstrap 5**, and **JavaScript**. It provides dedicated, strictly authenticated portals for **Patients**, **Doctors**, and **Admins**.

---

## 1. Project Objectives

- Deliver a secure, database-driven clinic portal supporting exactly three user roles: `patient`, `doctor`, and `admin`.
- Enforce server-side authentication, session hardening, CSRF protection, role-based access control, and patient/doctor data ownership.
- Provide clean, responsive healthcare SaaS dashboards usable across desktop, laptop, tablet, and mobile devices.

---

## 2. Features & User Roles

### Patient (`patient`)
- **Overview**: Personalized greeting, latest vitals cards, next scheduled appointment, appointment summary, Chart.js vitals trend, and recent medical history.
- **Appointments**: Search by doctor or specialty, filter by status, book new appointments (doctor, date, time, room, mode, notes) with server-side slot-conflict validation, view consultation details, and cancel upcoming visits.
- **Health Vitals**: Log Blood Pressure (systolic/diastolic), Heart Rate, Blood Glucose, Weight, and SpO2. Every measurement persists to `vitals` and automatically appends a timeline entry in `medical_history` inside one database transaction.
- **Medical History**: Categorized timeline (`diagnosis`, `lab`, `vital`, `allergy`, `immunization`, `surgery`) with category filtering.
- **Prescriptions**: View medicine name, dosage, frequency, prescribing doctor, remaining refills, and status.
- **Profile**: Update personal details, date of birth, gender, blood group, allergies, and emergency contact.

### Doctor (`doctor`)
- **Overview**: Today's schedule, authorized patient count, pending consultations, and status breakdown.
- **Appointments**: Filter consultations (`today`, `upcoming`, `in-progress`, `completed`) and update appointment statuses directly in MySQL.
- **Authorized Patients**: Searchable directory of patients assigned to the doctor's care with chart details (allergies, emergency contact, recent vitals, clinical notes).
- **Clinical Notes**: Add and review diagnosis, treatment plan, and follow-up instructions for authorized patients.
- **Profile**: Update doctor name, specialty, room number, experience years, phone, and bio.

### Admin (`admin`)
- **Overview**: Live database counts (Total Doctors, Total Patients, Total Appointments, Audit Alerts), Chart.js appointment distribution chart, doctor availability snapshot, and recent logs.
- **Doctors Management**: Add new doctors, search/filter by specialty or status, view details, and update status (`active`, `on-leave`, `inactive`).
- **Patients Management**: Register patients and search/inspect registered patient profiles.
- **Appointments Management**: View, search, and filter all clinic appointments.
- **Audit Logs**: View security and administrative events stored in `system_logs`, filtered by `info`, `warning`, and `error` levels.

---

## 3. Technology Stack

- **Frontend**: HTML5, CSS3, Bootstrap 5.3, Bootstrap Icons, Chart.js, Vanilla JavaScript
- **Backend**: Core PHP 8+ (MVC-inspired Front Controller), PDO, PHP Sessions
- **Database**: MySQL / MariaDB (`10.4.32-MariaDB` in XAMPP on port `3307`)
- **Local Environment**: XAMPP (Apache + MariaDB + phpMyAdmin), VS Code, Git

---

## 4. Folder Structure

```text
CareConnect/
├── config/
│   ├── app.php                 # .env loader, URL/redirect helpers, XSS escaping, app logger
│   ├── auth.php                # Session hardening, CSRF tokens, auth & role guard middleware
│   └── database.php            # PDO singleton connection with native prepared statements
├── controllers/
│   ├── AdminController.php
│   ├── AppointmentController.php
│   ├── AuthController.php
│   ├── DoctorController.php
│   └── PatientController.php
├── models/
│   ├── Appointment.php
│   ├── ClinicalNote.php
│   ├── Doctor.php
│   ├── MedicalHistory.php
│   ├── Patient.php
│   ├── Prescription.php
│   ├── SystemLog.php
│   ├── User.php
│   └── Vital.php
├── views/
│   ├── admin/                  # dashboard, doctors, patients, appointments, audit_logs
│   ├── auth/                   # login, register
│   ├── doctor/                 # dashboard, appointments, patients, clinical_notes, profile
│   ├── errors/                 # 403, 404
│   ├── layouts/                # header, sidebar, topbar, alerts, footer
│   └── patient/                # dashboard, appointments, vitals, history, prescriptions, profile
├── public/                     # Web root
│   ├── index.php               # Front controller & router
│   ├── .htaccess               # Clean URL rewrites
│   └── assets/
│       ├── css/careconnect.css
│       ├── js/app.js
│       └── images/logo.svg
├── database/
│   ├── schema.sql              # Normalized schema (9 InnoDB tables)
│   └── seed.sql                # Fictional demo dataset
├── storage/logs/               # Server application logs (gitignored)
├── .htaccess                   # Root protection rules for Apache
├── .env.example                # Safe environment variable template
├── .gitignore
└── README.md
```

---

## 5. Installation & Local Setup

### Prerequisites
- PHP 8.0+ with `pdo_mysql`, `mbstring`, `openssl`, and `session` extensions enabled
- XAMPP (Apache + MariaDB/MySQL + phpMyAdmin)

### Step 1: Environment Configuration
Copy `.env.example` to `.env` in the project root and set your local values (never commit `.env`):

```ini
APP_NAME=CareConnect
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_HOST=127.0.0.1
DB_PORT=3307
DB_NAME=careconnect_db
DB_USER=root
DB_PASS=

DOCTOR_INVITE_CODE=CHANGE_ME_DOCTOR_CODE
ADMIN_INVITE_CODE=CHANGE_ME_ADMIN_CODE
```

### Step 2: MySQL / MariaDB Setup (XAMPP Port `3307`)
1. Open **XAMPP Control Panel** and start **MySQL** (running on port `3307` in `C:\xampp\mysql\bin\my.ini`) and **Apache**.
2. Import `database/schema.sql` and `database/seed.sql` via **phpMyAdmin** (`http://localhost/phpmyadmin`) or CLI:

```powershell
C:\xampp\mysql\bin\mysql.exe -h 127.0.0.1 -P 3307 -u root -e "SOURCE database/schema.sql; SOURCE database/seed.sql;"
```

### Step 3: Run the Application
**Option A – PHP Built-in Server (Recommended for local dev):**
```powershell
C:\xampp\php\php.exe -S 127.0.0.1:8000 -t public
```
Open `http://127.0.0.1:8000` in your browser.

**Option B – XAMPP Apache (`htdocs`):**
Place or symlink `CareConnect` inside `C:\xampp\htdocs\CareConnect` and visit `http://localhost/CareConnect/public/`. Both root `.htaccess` and `public/.htaccess` protect `.env`, `config/`, `models/`, `controllers/`, `database/`, and `storage/`.

---

## 6. Database Schema Overview (`careconnect_db`)

| Table | Purpose | Key Relationships & Constraints |
| :--- | :--- | :--- |
| `users` | Auth accounts & authoritative roles | `UNIQUE(email)`, `role ENUM('patient','doctor','admin')` |
| `doctors` | Doctor specialty, room & status | `FK user_id -> users(id) ON DELETE CASCADE`, `UNIQUE(license_number)` |
| `patients` | Patient demographics & emergency contact | `FK user_id -> users(id) ON DELETE CASCADE` |
| `appointments` | Consultations linking patient & doctor | `FK patient_id -> patients(id) CASCADE`, `FK doctor_id -> doctors(id) RESTRICT`, `UNIQUE(active_slot_key)` prevents double-booking |
| `vitals` | BP, HR, glucose, weight, SpO2 logs | `FK patient_id -> patients(id) CASCADE` |
| `medical_history` | Categorized clinical timeline | `FK patient_id -> patients(id) CASCADE` |
| `prescriptions` | Medications & refills | `FK patient_id CASCADE`, `FK doctor_id RESTRICT` |
| `clinical_notes` | Diagnosis, treatment & follow-up | `FK appointment_id SET NULL`, `patient_id CASCADE`, `doctor_id RESTRICT` |
| `system_logs` | Security & audit events (`info`, `warning`, `error`) | `FK user_id -> users(id) ON DELETE SET NULL` |

---

## 7. Application Routes Reference

CareConnect uses clean server-rendered PHP routes dispatched through `public/index.php`:

| Route | Method(s) | Required Role | Purpose |
| :--- | :--- | :--- | :--- |
| `/`, `/login` | `GET`, `POST` | Public | Sign-in form / authenticate & redirect by DB role |
| `/register` | `GET`, `POST` | Public | Account creation (provisioning code required for Doctor/Admin) |
| `/logout` | `POST` | Authenticated | CSRF-verified session termination |
| `/patient/dashboard` | `GET` | `patient` | Patient overview, vitals chart, next visit, recent history |
| `/patient/appointments` | `GET` | `patient` | View, search by doctor/specialty, filter by status |
| `/patient/appointments/book` | `POST` | `patient` | Conflict-checked appointment booking |
| `/patient/appointments/cancel` | `POST` | `patient` | Cancel patient's own upcoming appointment |
| `/patient/vitals` | `GET`, `POST` | `patient` | View trend/history & log new vitals (+ history entry) |
| `/patient/history` | `GET` | `patient` | Timeline with category filter |
| `/patient/prescriptions` | `GET` | `patient` | View prescribed medications & refills |
| `/patient/profile` | `GET`, `POST` | `patient` | Update personal details, blood group, allergies, emergency contact |
| `/doctor/dashboard` | `GET` | `doctor` | Today's schedule, active patients & pending consultations |
| `/doctor/appointments` | `GET` | `doctor` | View & filter appointments (`today`, status) |
| `/doctor/appointments/status` | `POST` | `doctor` | Update appointment status (`upcoming`, `in-progress`, `completed`) |
| `/doctor/patients` | `GET` | `doctor` | Search & view authorized patients only |
| `/doctor/notes` | `GET`, `POST` | `doctor` | View & add clinical notes for authorized patients |
| `/doctor/profile` | `GET`, `POST` | `doctor` | Update specialty, room, experience & bio |
| `/admin/dashboard` | `GET` | `admin` | Live clinic counts, Chart.js breakdown & recent logs |
| `/admin/doctors` | `GET`, `POST` | `admin` | Add doctors, search & filter directory |
| `/admin/doctors/status` | `POST` | `admin` | Update doctor status (`active`, `on-leave`, `inactive`) |
| `/admin/patients` | `GET`, `POST` | `admin` | Add & search patients |
| `/admin/appointments` | `GET` | `admin` | Search & filter all clinic appointments |
| `/admin/logs` | `GET` | `admin` | Filter audit logs (`info`, `warning`, `error`) |

---

## 8. Fictional Demo Credentials

> All demo accounts use fictional sample data seeded by `database/seed.sql`.

| Role | Email | Password |
| :--- | :--- | :--- |
| **Patient** | `patient@careconnect.test` | `Patient@123` |
| **Doctor** | `doctor@careconnect.test` | `Doctor@123` |
| **Admin** | `admin@careconnect.test` | `Admin@123` |

---

## 9. Security Features

- **Password Hashing**: `password_hash(..., PASSWORD_BCRYPT)` and `password_verify()` on every login.
- **Role Integrity**: Login detects `role` exclusively from MySQL; registration prevents unverified Doctor/Admin escalation via provisioning codes stored in `.env`.
- **Session Hardening**: `HttpOnly`, `SameSite=Lax`, `use_strict_mode=1`, `session_regenerate_id(true)` on login, and `Cache-Control: no-store` on protected pages.
- **Authorization & Ownership**: `requireAuth()` and `requireRole()` middleware enforce access on every route; Patients access only their own `patient_id`, and Doctors access only assigned appointments and authorized patients.
- **SQL Injection Prevention**: PDO with `ATTR_EMULATE_PREPARES => false` and parameterized queries throughout all models.
- **XSS & CSRF Protection**: Output escaped with `htmlspecialchars()` via `e()`; all `POST` mutations verify per-session cryptographic CSRF tokens (`hash_equals()`), returning HTTP `403` on failure.

---

## 10. Testing

Run PHP syntax checks across the entire codebase:
```powershell
Get-ChildItem -Recurse -Filter "*.php" | ForEach-Object { C:\xampp\php\php.exe -l $_.FullName }
```

Manual & automated checks verified:
- Role-based login redirects, session regeneration, logout cache protection, and `403` guards across roles.
- Appointment double-booking prevention, cross-patient cancel blocking, and vitals + medical history transactional inserts.
- Doctor appointment status transitions and cross-doctor unauthorized patient blocking (`403`).
- Admin doctor/patient creation, doctor status transitions, and `info`/`warning`/`error` audit log filtering.
- CSRF rejection (`403`), SQL injection resilience, XSS escaping, and private file isolation (`/.env`).

---

## 11. Challenges Faced & Future Improvements

### Challenges Faced
1. **XAMPP Port Configuration**: MariaDB was configured on port `3307` alongside a separate MySQL 8.0 installation on `3306`; configuring `DB_PORT` via `.env` ensured seamless phpMyAdmin and PDO integration.
2. **Native PDO Named Parameter Rules**: With `ATTR_EMULATE_PREPARES => false`, reusing a single named parameter (`:q`) multiple times in one `LIKE` clause triggers `HY093` on MariaDB, which we resolved by binding distinct placeholders (`:q1`–`:q4`).
3. **Windows Path Normalization**: `dirname('/index.php')` returns `\` on Windows, which initially broke relative asset URLs until normalized in `basePath()`.
4. **HTTP Status Preservation on CSRF Failure**: Redirecting with `Location` overwrites a `403` status code with `302`, so CSRF rejections were updated to render the dedicated `403` error view directly.

### Future Improvements
- Add automated **PHPUnit** unit/feature tests and an **OpenAPI / Swagger** JSON API layer.
- Add **appointment slot calendar picker**, **pagination** for large clinic datasets, and **prescription creation** directly from Doctor clinical notes.
- Add **Docker (`Dockerfile` + `docker-compose.yml`)** for one-command portable deployment.
