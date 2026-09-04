# Career Pathfinder — Team Setup & Workflow Guide

This is everything you need to get the project running on your own computer, and how we'll work together without stepping on each other's changes.

---

## 1. Install these first (one-time)

- [XAMPP](https://www.apachefriends.org) — gives you Apache, MySQL, and PHP together
- [Composer](https://getcomposer.org/download/) — PHP's package manager
- [Git](https://git-scm.com/downloads)
- [VS Code](https://code.visualstudio.com/) (or any code editor you prefer)

Check they installed correctly by opening a terminal and running:
```
php -v
composer -v
git -v
```
Each should print a version number, not an error.

---

## 2. Get access to the repo

You should receive a GitHub invite by email or see it under your GitHub notifications. Accept it — you now have push access to:

`https://github.com/Bristi148/CareerPathFinder`

---

## 3. Clone the project

Open a terminal, go to wherever you want the project to live (e.g. `C:\LaravelProjects`), and run:

```
git clone https://github.com/Bristi148/CareerPathFinder.git
cd CareerPathFinder/firstproject
```

---

## 4. Install PHP dependencies

```
composer install
```
This rebuilds the `vendor/` folder from `composer.lock`. It's not stored on GitHub (too large, and regenerable), so this step is required every time you clone fresh.

Also install the PDF package used by the CV Builder feature:
```
composer require barryvdh/laravel-dompdf
```

---

## 5. Set up your own local `.env`

```
copy .env.example .env
php artisan key:generate
```

Open the new `.env` file and set:
```
DB_DATABASE=career_pathfinder
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

If you got an OpenAI API key from the team for the CV Builder feature, also add:
```
OPENAI_API_KEY=sk-your-key-here
```
If not, leave that line out entirely — the feature still works without it (it falls back to a non-AI version automatically).

**Never commit your `.env` file.** It's already listed in `.gitignore`, so `git add .` won't pick it up — leave it that way.

---

## 6. Set up your own local database

1. Open XAMPP, start **Apache** and **MySQL**
2. Go to `http://localhost/phpmyadmin`
3. Create a new database called `career_pathfinder`
4. Click into it → **Import** → choose `career_pathfinder_schema.sql` (attached separately) → **Go**

This creates all 18 tables in one step — no separate ALTER statements needed.

---

## 7. Run it

```
php artisan serve
```
Visit `http://localhost:8000` — it should redirect you to a login page. Register a test account to confirm everything works before you start changing code.

---

## 8. The most important rule: we only use the `main` branch

Do not create a branch called `master`. If you ever see your terminal say `On branch master` after cloning, something went wrong — stop and ask before pushing anything.

---

## 9. Daily workflow

**Before you start working, every time:**
```
git pull
```
This brings in whatever teammates pushed since you last worked, so you're not building on an outdated copy.

**While working:** save your files normally, test in the browser as you go.

**When you finish a chunk of work:**
```
git add .
git commit -m "short description of what you did"
git push
```

Commit often — after finishing one feature or one meaningful piece, not just once at the end of the day. Smaller commits are easier for everyone to understand and easier to undo if something breaks.

---

## 10. Avoiding conflicts

The main risk with 4 people in one repo is two people editing the same file at the same time — usually `routes/web.php` or `resources/views/layout.blade.php`, since those get touched by almost every feature.

- **Say out loud (in your group chat) what you're about to work on** before starting, so nobody duplicates or collides with someone else's changes.
- **`git pull` before you start, `git push` as soon as you're done** — the smaller the gap, the less likely a conflict happens.
- If `git push` gets rejected because someone else pushed first:
  ```
  git pull
  ```
  Git will try to merge automatically. If it can't, it'll mark the conflicting lines directly in the file with `<<<<<<<`, `=======`, `>>>>>>>` — open that file, decide which version (or both) should stay, delete the marker lines, save, then:
  ```
  git add .
  git commit -m "resolve merge conflict"
  git push
  ```
  If you're not sure what to keep, stop and ask rather than guessing — send a screenshot of the conflict.

---

## 11. Where things live (so you know where to add your feature)

```
app/Models/            → one file per database table
app/Http/Controllers/  → one file per feature, handles requests and logic
resources/views/       → one folder per feature, holds the .blade.php pages
routes/web.php         → connects URLs to controller methods
```

Every existing feature follows this same shape: a Model, a Controller, a view folder, and a few lines added to `routes/web.php`. Use an existing one (e.g. `ProfileController.php`) as a reference for the pattern when building your own.

---

## 12. If something breaks

Copy the exact error message (the full red error page, not just a summary) and share it in the group chat, or bring it to whoever's helping debug. Screenshots of the full error page are more useful than a description — they usually contain the exact file and line number where it broke.
