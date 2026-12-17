# Niagara Fresh Sweets: PHP + SQLite Product Catalog
 
A multi-page bakery storefront built for **COSC 2P89 (Internet Technologies) at Brock University**, Assignment 4. Visitors can browse and search the menu, keep a wishlist (even without an account), and share it. Administrators can manage products, tags and users.
 
**Live demo:** https://www.cosc.brocku.ca/~rw24zt/A4/
*(Hosted on Brock's COSC "sandcastle" server. 
## Features
 
### Shopping
- **Product listing** with 12 menu items (pies, cakes, drinks, desserts), each linking to its own detail page.
- **One product page for everything**: `product.php?id=5` displays any product from the database.
- **Live search**: results update while you type, with no page reload (Ajax). A search matches the start of any word in a product name or tag, so `p` finds pies and pudding, and `choc` finds the chocolate items.
- **Tags** under each product name (for example `pie`, `dessert`, `chocolate`).
- **Night mode** toggle, remembered in the browser.
 
### Accounts
- **Sign up / sign in / sign out** with usernames and passwords.
- Passwords are stored as **salted hashes** (`password_hash`), never as plain text.
- Login status is shown on every page, and the menu changes to match.
 
### Wishlist
- **Signed out:** the wishlist lives in the browser (`localStorage`).
- **Signed in:** the wishlist is stored in the database, so it follows you to any computer.
- **Merging:** logging in merges the browser list into the saved list, ignores duplicates, and quietly drops products that an admin has since deleted.
- Adding and removing items uses **Ajax**, so the page never reloads.
- **Printable version:** `wishlist.php?print=1`.
- **Shareable link:** `share.php?user=NAME` is a read-only page showing the owner's name and products. It never exposes a password or a session.
 
### Admin (hidden from everyone else)
| Page / action | What it does |
|---|---|
| **Manage Products** | Add a product (name, price, image, tags, description) or delete one. Deleting also removes it from every user's wishlist, and clicking Delete twice is safe. |
| **Manage Users** | See every user, **ban** an account (clears its password hash so it can no longer sign in), and make or remove admins. |
| **Tags** | On a product page, add or remove tags. On the product list, clicking a tag adds it as a filter chip (with an ✕) under the search bar. |
 
Admin links only appear when the server says you are an admin, and every admin page checks again on the server. To everyone else those pages respond as **404 Not found**.
 
---
 
## Admin access for testing
 
The sign-in page shows a small box with a demo admin account so the project can be tested:
 
| Username | Password |
|---|---|
| `admin` | `iamAdmin182` |
 
Sign in with it and the **Manage Products** and **Manage Users** links appear in the menu. This account is public on purpose for demonstration. Change the password in `proddata_db.php` before using the code for anything real.
 
---
 
## Tech stack
 
| Layer | Used |
|---|---|
| Server-side | **PHP** (run as CGI through `php-cgi`) |
| Database | **SQLite** through PDO, with prepared statements |
| Client-side | Vanilla **JavaScript** (`fetch` for Ajax, `localStorage`) |
| Markup / style | **HTML5** and **CSS3** (flexbox, CSS variables for the night-mode theme, print styles, responsive media queries) |
| Hosting | Apache on Brock University's sandcastle server |
| Fonts | Google Fonts, a different family per page |
 
---
 
## Project structure
 
```
index.php, Contact.php     static pages
products.php               product list + search box + tag chips
product.php                one product (any id), admin tag editing
wishlist.php               wishlist, printable view, share link
share.php                  public read-only wishlist
login.php, signup.php, logout.php
admin_products.php         admin: add/delete products
admin_users.php            admin: ban users, manage admins
 
functions.php              database connection, login status, search, product cards
head.php, Banner.php, footer.php   shared page layout
search_ajax.php            returns product cards while typing
wishlist_ajax.php          wishlist actions (JSON)
prodscript.js              wishlist, merge, live search, night mode
styless.css                styling and themes
proddata_db.php            builds the database and adds the 12 products + admin
diag.php                   checks the server (PHP version, SQLite, folder permissions)
data/                      seed copy of the database
```
 
### Database
 
| Table | Purpose |
|---|---|
| `users` | `id`, `username` (unique, case-insensitive), `pass_hash`, `is_admin` |
| `products` | `id`, `name`, `description`, `price`, `image` |
| `product_tags` | `product_id`, `tag` (one row per product and tag) |
| `wishlist` | `user_id`, `product_id`. The primary key stops duplicates, and rows are removed automatically when a product or user is deleted |
 
### Security notes
- Every query uses **prepared statements** (no SQL injection).
- All output goes through `htmlspecialchars` (no script injection).
- Passwords are hashed with `password_hash` and checked with `password_verify`. Admins can only ever see the hash.
- A new session id is created on sign-in, and the session cookie is `HttpOnly`.
- Admin permissions are checked on the server on every request, not only by hiding links.
 
### A note on the database location
The assignment folder lives on a network drive, where SQLite file locking was unreliable ("database is locked"). So the **live database sits on the server's local disk (`/tmp`)** and `data/a4.db` is the seed copy that is used to create it. Running `proddata_db.php` builds both.
 
---
 
## Running it yourself
 
You need a server that runs PHP with the `pdo_sqlite` extension. These steps match Brock's sandcastle:
 
1. Upload the files (and the product images) into one folder, for example `public_html/A4`.
2. In the terminal:
   ```bash
   cd ~/public_html/A4
   dos2unix *.php *.js *.css     # the server needs Unix line endings
   chmod 700 *.php               # CGI pages must be executable
   chmod 644 *.js *.css *.jpg *.webp
   ```
3. Open `diag.php` and check that SQLite and the `data/` folder are working.
4. Run `php proddata_db.php` once. It prints `Done: 12 products` and creates the database. **Running it again wipes all users and wishlists**, so delete or rename it afterwards.
5. Visit `index.php`.
 
On a standard Apache + PHP-module server you can skip the `chmod 700` step and the shebang lines.
 
---
 
## Credits
- Course material, labs and lecture slides for COSC 2P89 (Brock University)
- PHP manual (php.net) and several YouTube tutorials on PHP, PDO/SQLite, `password_hash` and `localStorage`
- Fonts from Google Fonts. The product and page images come from public web sources.
 
*Built as coursework. If you are a student, please use this for reference only and follow your own course's academic integrity policy.*
