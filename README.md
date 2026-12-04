# Student Records Manager

A small CRUD web app for managing student records (name, course, year level).
Frontend: HTML, CSS and JavaScript (`fetch()`, no page reloads).
Backend: PHP with PDO and prepared statements, returning JSON, on a MySQL/MariaDB database.
Built by a team of five using Git, GitHub and VS Code.

## Team

| Member | Role | Feature | Branch |
|---|---|---|---|
| Member 1: Billy John Jocson | Team Leader / Repo Maintainer | Setup, database, docs | `feature/setup-docs` |
| Member 2: Crystel Jade Labine | Full-stack developer | Create: add a student | `feature/create` |
| Member 3: Billy John Jocson | Full-stack developer | Read: list + search | `feature/read` |
| Member 4: Von Lagata | Full-stack developer | Update: edit a student | `feature/update` |
| Member 5: Jeremiah Jesalva | Full-stack developer / UI | Delete + styling | `feature/delete` |

## Setup

### 1. Requirements
- Git
- Visual Studio Code
- Docker Desktop (Apache, PHP 8.3, MySQL/MariaDB and phpMyAdmin)

### 2. Start Docker
1. Open Docker Desktop and wait until the engine is running.
2. In the `docker-php83` folder (for example `C:\docker-php83`), run:
   ```
   docker compose up -d
   ```
3. The web root is the `src` folder. Phpmyadmin is available in your browser (check your Docker setup for its port).

### 3. Clone the repository
Clone it inside the Docker web folder:
```
cd C:\docker-php83\src
git clone https://github.com/billy-jocson/student-records-crud.git
```

### 4. Import the database
1. Open phpMyAdmin and click **Import**.
2. Choose `database/database.sql` and click **Import** (or **Go**). This creates the `student_records` database and the `students` table.
3. Optional: import `database/seed.sql` the same way to add 5 sample students.

### 5. Check the database login
`config/db.php` uses the Docker default login (user `root`). If your MySQL password is different, change `config/db.php` **on your own computer only** and do not commit that change.

### 6. Run the app
Open `http://localhost:8083/student-records-crud/` in your browser. You should see the form and the student table.

### Alternative: XAMPP
If you don't use Docker, install XAMPP, start Apache and MySQL, clone the repo into `C:\xampp\htdocs`, import the database in `http://localhost/phpmyadmin`, and open `http://localhost/student-records-crud/`.


## Folder structure

```
student-records-crud/
├── index.html
├── README.md
├── database/
│   ├── database.sql
│   └── seed.sql
├── config/
│   └── db.php
├── api/            (PHP backend)
│   ├── create.php
│   ├── read.php
│   ├── update.php
│   └── delete.php
├── js/             (JavaScript frontend)
│   ├── api.js
│   ├── create.js
│   ├── read.js
│   ├── update.js
│   └── delete.js
└── css/
    └── style.css
```

## Team rules

1. Nobody pushes directly to `main`. All changes go through a pull request.
2. Every pull request needs at least one approval from the assigned reviewer.
3. Pull the latest `main` before starting work each session.
4. Commit small and often, with messages like `feat: validate year level in create.php`.
5. Database structure changes go into `database/database.sql` through a pull request, and the leader announces it so everyone re-imports it.

## Commit message prefixes

`feat:` new feature, `fix:` bug fix, `docs:` documentation, `style:` formatting or CSS, `chore:` setup or maintenance.

## Team motto


Team motto: 
- Every commit counts, every review matters.
- Ship clean code, break zero builds.
- Eat. Sleep. Code. Repeat.
- Go with code flow.

