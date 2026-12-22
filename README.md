# StudySpace

A small educational website for the Modern Web Development Workflow project.
Built with HTML, CSS, JavaScript, PHP and MySQL.

## Run locally (XAMPP)
1. Install XAMPP and start **Apache** and **MySQL**.
2. Copy the `studyspace` folder into `htdocs`.
3. Open http://localhost/phpmyadmin, create a database named `studyspace`, select it and import `database.sql`.
4. If `config.php` is missing (for example after cloning), copy `config.example.php` to `config.php`.
5. Open http://localhost/studyspace/

Demo login: `student@studyspace.test` / `Study@123`

PHP files do not run by double-clicking them. They need a server such as Apache.

## Push to GitHub
Install Git, then create an **empty** repository named `studyspace` on github.com (no README).
Open a terminal inside the project folder:

    git init
    git add .
    git status          # config.php must NOT be listed
    git commit -m "Initial StudySpace website"
    git branch -M main
    git remote add origin https://github.com/YOUR-USERNAME/studyspace.git
    git push -u origin main

Sign in through the browser window if Git asks. For later changes:

    git add .
    git commit -m "Describe your change"
    git push

Open the **Actions** tab to see the PHP check. A green tick means it passed.

## Deploy
GitHub Pages **cannot** run PHP or MySQL. Use a PHP host, such as InfinityFree (free plan; check its current terms).

1. Create a hosting account and a website.
2. In the control panel, create a MySQL database. Note the host, username, password and database name.
3. Open phpMyAdmin, select that database and import `database.sql`.
4. Edit a copy of `config.php` with the hosting database details.
5. Using the File Manager or FileZilla, upload into `htdocs`: `index.html`, the four `.php` pages and config files, `css/` and `js/`.
6. Open your site address, turn on HTTPS (SSL) and test login and logout.

Pushing to GitHub does not update the live site. Upload changed files again.

## Explaining it to your teacher
**Workflow:** write code, test locally, commit with Git, push to GitHub, automatic check, deploy.

| Question | Short answer |
|---|---|
| Why validate twice? | JavaScript gives quick feedback; PHP is the real check because JavaScript can be bypassed. |
| How are passwords stored? | As a one-way hash, checked with `password_verify()`. |
| What stops SQL injection? | Prepared statements keep input separate from the SQL. |
| How does the site remember a login? | A PHP session. |
| What stops XSS? | `htmlspecialchars()` escapes output. |
| Why ignore `config.php`? | It holds the database password. |
| What does GitHub Actions do? | Runs `php -l` on every push and pull request. It checks syntax only, not behaviour. |

**Demo order:** homepage, resize the window, submit an empty form, wrong password, correct login, logout, open `welcome.php` directly (it redirects), show the Actions tick.

**Limitations:** no registration or password reset, and no limit on repeated login attempts. The demo password is public, so never reuse it.
