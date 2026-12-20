# Smart Attendance System Using Face Recognition

A full-stack web application for automated student attendance tracking using browser-based facial recognition (**face-api.js** / TensorFlow.js), **PHP (PDO)**, and **PostgreSQL**.

![login page](public/uploads/loginpage.png)

![dashboard](public/uploads/dashboard.png)


## 1. Required Software & Prerequisites

Install the following software before running the project:

1. **PHP 8.0 or higher** (tested with PHP 8.0 / 8.3)
   - Required PHP extensions: `pdo_pgsql`, `pgsql`, `json`, `mbstring`, `openssl`
   - Can be installed standalone or via **WAMP Server** (Windows) / **XAMPP**
2. **PostgreSQL** (version 14 or higher) + **psql** CLI / **pgAdmin 4**
3. **Web Server** (any one):
   - **PHP Built-in Server** (quick local run via CLI)
   - **Apache** (via WAMP Server or Docker)
4. **Modern Web Browser** (Google Chrome, Microsoft Edge, or Firefox with **WebGL** and **Webcam** access enabled for live face scanning)
5. **Optional**:
   - **Docker** (to build and run using the included `Dockerfile`)
   - **Git** (for cloning the repository)

> **Note:** Client-side face detection models are already included in `public/models/`. Internet access is only needed for CDN UI libraries (Bootstrap 5, FontAwesome, Chart.js, SheetJS, ExcelJS, jsPDF) or if you re-run `downloader.php`.

---

## 2. Database Setup & Connection (PostgreSQL)

The application connects to **PostgreSQL** using `PDO` in `config/database.php`.

### Step 1: Create the Database
Open a terminal (or **pgAdmin** / **SQL Shell (`psql`)**) and create the `smart_attendance` database:

```bash
psql -U postgres -c "CREATE DATABASE smart_attendance;"
```

### Step 2: Import the Schema & Sample Data
Run `database_pgsql.sql` to create all tables, enums, triggers, indexes, default admin user, and sample data:

```bash
psql -U postgres -d smart_attendance -f database_pgsql.sql
```

*(Note: `database.sql` is also included in the repository as a MySQL schema reference, while `config/database.php` is configured for PostgreSQL `pgsql`.)*

### Step 3: Configure Database Connection (`config/database.php`)
`config/database.php` reads connection settings from environment variables or falls back to local defaults:

| Variable | Default Value | Description |
| :--- | :--- | :--- |
| `DB_HOST` | `localhost` | PostgreSQL server host |
| `DB_PORT` | `5432` | PostgreSQL port |
| `DB_NAME` | `smart_attendance` | Database name |
| `DB_USER` | `postgres` | PostgreSQL username |
| `DB_PASS` | `jay` | PostgreSQL password |
| `DB_SSLMODE` | `prefer` | SSL mode (`prefer`, `require`, `disable`) |

Update the default values in `config/database.php` if your local PostgreSQL password or username is different, **or** set environment variables before starting the server:

**Windows PowerShell:**
```powershell
$env:DB_HOST="localhost"
$env:DB_PORT="5432"
$env:DB_NAME="smart_attendance"
$env:DB_USER="postgres"
$env:DB_PASS="your_postgres_password"
```

**Linux / macOS (bash):**
```bash
export DB_HOST=localhost
export DB_PORT=5432
export DB_NAME=smart_attendance
export DB_USER=postgres
export DB_PASS=your_postgres_password
```

### Step 4: Verify Database & Admin Account (Optional)
Run `check_admin.php` from the project root to verify the database connection and ensure the default `admin` password hash works:

```bash
php check_admin.php
```

---

## 3. Commands to Run the Project

### Option A: Run Using PHP Built-in Server (Fastest Local Run)
From the project root folder (`e:\Wamp\www\SMART ATTENDANCE SYSTEM`):

```bash
php -S localhost:8000
```

If `php` is not in your system `PATH` on Windows WAMP, run using your WAMP PHP binary directly:

```powershell
& "E:\Wamp\bin\php\php8.0.30\php.exe" -S localhost:8000
```

Then open in your browser:
- `http://localhost:8000/index.php`

### Option B: Run Using WAMP / Apache
1. Start **WAMP Server** (ensure Apache and PostgreSQL services are running).
2. Place the project folder inside `E:\Wamp\www\SMART ATTENDANCE SYSTEM`.
3. Open in your browser:
   - `http://localhost/SMART%20ATTENDANCE%20SYSTEM/index.php`

### Option C: Run Using Docker
Build and run the container using the included `Dockerfile`:

```bash
docker build -t smart-attendance-system .
docker run -d -p 10000:10000 \
  -e PORT=10000 \
  -e DB_HOST=host.docker.internal \
  -e DB_PORT=5432 \
  -e DB_NAME=smart_attendance \
  -e DB_USER=postgres \
  -e DB_PASS=your_postgres_password \
  -e DB_SSLMODE=disable \
  --name smart-attendance \
  smart-attendance-system
```

Then open `http://localhost:10000/index.php`.

### Default Admin Login Credentials
- **Username:** `admin`
- **Password:** `admin123`

### Optional Utility Commands
- **Seed 7-day sample attendance & 12 test students:**
  ```bash
  php seed.php
  ```
- **Re-download `face-api.js` model weights into `public/models/` (if missing):**
  ```bash
  php downloader.php
  ```

---

## 4. Abstract & System Architecture

The **Smart Attendance System Using Face Recognition** automates classroom check-ins by running real-time face detection, 68-point facial landmark extraction, and 128-dimension descriptor matching directly in the browser via **face-api.js** (TensorFlow.js + WebGL).

### Project Directory Layout
* `config/` — PostgreSQL PDO connection (`database.php`) and session/CSRF/XSS security helpers.
* `models/` — Data access classes (`Admin`, `Student`, `Department`, `FaceData`, `Attendance`).
* `api/` — JSON endpoints (`auth.php`, `students.php`, `face-registration.php`, `attendance.php`, `analytics.php`, `departments.php`).
* `public/` — Styles (`css/style.css`), frontend scripts (`js/main.js`, `js/face-recognition.js`, `js/face-registration.js`, `js/face-api.min.js`), pre-trained weights (`models/`), and uploaded photos (`uploads/`).
* `views/` — UI templates (`login.php`, `dashboard.php`, `students/`, `attendance/`, `reports/`, `layouts/`).
* `index.php` — Application router and authenticated layout shell.

---

## 5. System Flowchart

```mermaid
graph TD
    A[Start: Visit index.php] --> B{Is Admin Logged In?}
    B -- No --> C[Display views/login.php]
    C --> D[Submit Username & Password]
    D --> E{Verify Hash in PostgreSQL?}
    E -- No --> C
    E -- Yes --> F[Initialize Session & Redirect]
    
    B -- Yes --> G[Display views/dashboard.php]
    
    G --> H[Student Details]
    H --> H1[Add Student & Capture/Upload Photo]
    H1 --> H2[Extract 128-float Face Descriptor]
    H2 --> H3[Save Descriptor & Photo to DB]
    
    G --> I[Real-Time Face Scanner]
    I --> I1[Load face-api models & DB descriptors]
    I1 --> I2[Start Webcam Stream]
    I2 --> I3[Continuous Face Detection Loop]
    I3 --> I4{Face Matches Registered Student?}
    I4 -- Yes --> I5{Check Cooldown & Daily Duplicate?}
    I5 -- No --> I6[POST to api/attendance.php]
    I6 --> I7[Save Attendance, Play Beep, Update HUD]
    I5 -- Yes --> I2
    I4 -- No --> I8[Label Box as Unknown]
    I8 --> I2
    
    G --> J[Attendance Logs & Reports]
    J --> J1[Filter by Date / Dept / Study Year]
    J1 --> J2[Manual Attendance Adjustments]
    J1 --> J3[Export Report: Print / PDF / Excel]
```

---

## 6. Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    DEPARTMENTS ||--o{ STUDENTS : "belongs to"
    STUDENTS ||--o{ FACE_DATA : "has"
    STUDENTS ||--o{ ATTENDANCE : "registers"
    STUDENTS ||--o{ EMAIL_NOTIFICATIONS : "receives"
    ADMINS ||--o{ ACTIVITY_LOG : "performs"

    DEPARTMENTS {
        serial id PK
        varchar name UK
        text description
        timestamp created_at
    }

    ADMINS {
        serial id PK
        varchar username UK
        varchar password
        varchar email UK
        varchar full_name
        timestamp last_login
        timestamp created_at
    }

    STUDENTS {
        serial id PK
        varchar student_id UK
        varchar name
        int department_id FK
        student_year year
        varchar photo
        varchar email
        varchar phone
        student_status status
        timestamp created_at
        timestamp updated_at
    }

    FACE_DATA {
        serial id PK
        int student_id FK
        text descriptor
        varchar image_path
        timestamp created_at
    }

    ATTENDANCE {
        serial id PK
        int student_id FK
        date attendance_date
        time attendance_time
        decimal confidence
        attendance_status status
        marked_by marked_by
        varchar remarks
        timestamp created_at
    }

    ACTIVITY_LOG {
        serial id PK
        int admin_id FK
        varchar action
        text description
        varchar ip_address
        timestamp created_at
    }

    EMAIL_NOTIFICATIONS {
        serial id PK
        int student_id FK
        varchar subject
        text message
        timestamp sent_at
        email_status status
    }
```

---

## 7. Security Features

1. **SQL Injection Prevention:** All queries in `models/` use PDO parameterized prepared statements (`ATTR_EMULATE_PREPARES => false`).
2. **XSS Protection:** View output is escaped via `escape()` (`htmlspecialchars` with `ENT_QUOTES`, `UTF-8`).
3. **Session Security:** Cookies enforce `HttpOnly`, `SameSite=Strict`, and automatic timeout after 30 minutes (`SESSION_TIMEOUT = 1800`) of inactivity.
4. **CSRF Protection:** State-changing requests validate session-bound tokens via `verify_csrf_token()`.
