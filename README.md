# MD5 Hash Lookup Tool (web based)

A local web tool for looking up MD5 hashes against a precomputed database of common passwords (rainbow table style lookup). Built with HTML, PHP, and MySQL for use with XAMPP.

## How it works

- `index.html` — form to submit an MD5 hash
- `lookup.php` — validates the hash format, queries the database, and displays whether a plaintext match was found
- `config.php` — database connection settings (not included in this repo, see setup below)
- `database.sql` — schema and 10,000 seeded common-password hashes

## Setup (XAMPP)

1. Clone this repo into your XAMPP `htdocs` folder:
   ```
   git clone <your-repo-url> C:\xampp\htdocs\hash_cracker
   ```
   (or `/opt/lampp/htdocs/hash_cracker` on Linux)

2. Copy the config template and fill in your own database credentials:
   ```
   cp config.example.php config.php
   ```
   Default XAMPP credentials (`root` / no password) are already filled in — usually no changes needed for local use.

3. Start Apache and MySQL in the XAMPP control panel.

4. Open phpMyAdmin (`http://localhost/phpmyadmin`), go to **Import**, and import `database.sql`. This creates the `hash_cracker` database and table with 10,000 seeded password hashes.

5. Visit `http://localhost/hash_cracker/index.html`, enter an MD5 hash, and click Lookup.

## Notes

- `config.php` is gitignored on purpose so real database credentials never get pushed. Always use `config.example.php` as the template.
- This tool is intended for educational/coursework use (cybersecurity lab context) — looking up hashes against a known wordlist, not brute-forcing.

## Wordlist source

`database.sql` is seeded from SecLists' `10k-most-common.txt` password list.
