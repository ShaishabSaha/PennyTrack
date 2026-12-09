# PennyTrack

A personal expense tracker built with Core PHP and MySQL.

## Run locally with XAMPP
1. Copy this folder into `C:\xampp\htdocs\` and name it `pennytrack`.
2. Open the XAMPP Control Panel and start **Apache** and **MySQL**.
3. Open `http://localhost/phpmyadmin`, go to the **Import** tab, choose `sql/pennytrack.sql` and click **Import**. This creates the `pennytrack` database, the tables and a demo account.
4. Browse to `http://localhost/pennytrack/`.

`config/config.php` is set for a default XAMPP install (host `localhost`, user `root`, empty password, database `pennytrack`). Change it only if your MySQL credentials are different.

## Demo account
`demo@pennytrack.test` with password `password`.
