# University Presentation & Speaking Guide — NOIR TABLE (Project 1)

This guide makes it simple for you and your teammates to explain every part of the **Pop-Up Supper Club Website (Project 1)** clearly in 4–6 minutes at university.

---

## 1. Suggested Team Split (If Presenting in a Group of 3–4)

- **Member 1 (Introduction & Design — Slides 1–4)**: Introduces the Pop-Up Supper Club idea, Black & White design choice, and project structure.
- **Member 2 (Front-End HTML/CSS/Bootstrap/Tailwind — Slides 5–6)**: Explains `header.php`, active page highlighting, CSS Grid menu layout, and Tailwind hover effects.
- **Member 3 (JavaScript Interactivity — Slide 7)**: Demonstrates menu filtering, modals, photo gallery lightbox, and live price/seat calculation.
- **Member 4 (PHP & MySQL Back-End — Slides 8–11)**: Explains `db.php`, `schema.sql`, `reserve.php` (`INSERT`), `admin.php` (`SELECT/UPDATE/DELETE`), and security (`mysqli_real_escape_string` + `htmlspecialchars`).

---

## 2. Easy Script — What to Say for Each Slide

### Slide 1–2: Introduction & Project Idea
> "Hello Doctors and Teaching Assistants. Our project is **Project 1: Pop-Up Supper Club Website**, called **NOIR TABLE**. A pop-up supper club is a rotating weekend dining experience with themed three-course menus, guest chefs, and limited seats. We designed the entire interface in strict Black and White with no gradients and clean vector icons so the food photography and typography stand out clearly."

### Slide 3–4: Tools & Course Requirements
> "We used the exact four technologies required by CET214:
> - **Bootstrap 5** for the responsive navigation bar, modal popups, reservation form inputs, and the admin management table.
> - **Tailwind CSS** utility classes for menu card spacing, borders, and smooth hover lift animations.
> - **CSS Grid and Flexbox** for the 3-column responsive menu layout and photo gallery.
> - **JavaScript** for interactive filtering, live seat summary updates, and modal previews.
> - **PHP and MySQL** for storing and managing seat reservations."

### Slide 5–6: Multi-Page Structure, Active Nav & CSS Grid
> "To avoid repeating code across pages, we created `includes/header.php` and `includes/footer.php`. Every page sets a variable called `$currentPage` so the navbar highlights the active page in black, and our JavaScript `highlightCurrentNav()` also verifies the current URL.
> On `menus.php`, the three themed dinner cards sit inside `.menu-css-grid`, which automatically switches from 3 columns on desktop to 2 on tablet and 1 on mobile."

### Slide 7: JavaScript Interactivity
> "All JavaScript lives cleanly inside one file: `assets/js/main.js`. It handles:
> 1. Filtering menus between **All**, **Signature**, and **Vegetarian** without reloading the page.
> 2. Filling the **Course Details** and **Photo Lightbox** modals dynamically when clicked.
> 3. Updating the **Live Table Summary** in `reserve.php` as the guest types their name, theme, and number of seats."

### Slide 8–9: Simple PHP & MySQL Back-End
> "We kept our back-end lightweight, clean, and secure. Our MySQL database `supper_club_db` has one clean table named `reservations` storing the guest's name, email, phone, chosen dinner theme, seats, dietary notes, and booking status (`Pending`, `Confirmed`, or `Cancelled`).
> When a user submits `reserve.php`, PHP validates the fields on the server, cleans the strings with `mysqli_real_escape_string()`, and inserts the booking into MySQL using `mysqli_query()`."

### Slide 10: Security & Admin View
> "In `admin.php`, the organizer sees live seat totals and can **Confirm**, **Cancel**, or **Delete** any reservation using simple POST forms.
> For security, we sanitize text with **`mysqli_real_escape_string()`**, cast IDs and seats to **`(int)`**, and wrap every printed value in **`htmlspecialchars()`** to prevent XSS attacks."

### Slide 11: Live Demo Order
1. Open `index.php` -> Show hero, clean Black & White UI, and active Home link.
2. Click **Menus** -> Click **Vegetarian** filter -> Click **Details** modal -> Click **Reserve This Menu**.
3. Click **Chefs & Photos** -> Show chef stories -> Click any photo to open the Lightbox modal.
4. Click **Reserve** -> Type a guest name & change seats -> Show Live Summary updating -> Submit form -> Show Confirmation Ticket (`#NT-...`).
5. Click **Admin** -> Search for the new booking -> Click the Confirm checkmark button -> Show status changing to **Confirmed**.

---

## 3. Common University Questions & Quick Answers

**Q1: Why did you disable `preflight` in Tailwind CSS?**
> "Because Bootstrap already includes its own CSS reset (`Reboot`). Turning `preflight: false` in `header.php` lets us use Tailwind utility classes like `hover:-translate-y-1` and `p-5` without breaking Bootstrap's navbar or form layout."

**Q2: Where did you use CSS Grid vs. Flexbox?**
> "We used **CSS Grid** (`menu-css-grid` and `gallery-css-grid` in `assets/css/style.css`) for the multi-column menu cards and photo wall, and **Flexbox** (`d-flex` and `.bw-flex-row`) for aligning items inside cards, buttons, and header bars."

**Q3: How do you protect the database against SQL Injection?**
> "In `reserve.php`, we clean every text input with `mysqli_real_escape_string($conn, ...)` before building the `INSERT` query, and in `admin.php` we cast `$id` to `(int)` so only a valid positive integer can ever be used in `UPDATE` or `DELETE`."

**Q4: How do you protect against XSS (Cross-Site Scripting)?**
> "Every value retrieved from `$_POST` or MySQL is printed through `htmlspecialchars()`, which converts `<` and `>` into safe text so scripts cannot execute."

**Q5: Why is `admin.php` so clean and easy to maintain?**
> "Every action button (`Confirm`, `Cancel`, `Delete`) submits a small HTML `<form method='POST'>` containing only the booking ID and action name, so state changes never happen over unsafe GET links."
