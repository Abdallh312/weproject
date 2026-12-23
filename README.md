# NOIR TABLE — Pop-Up Supper Club Website (CET214 Project 1)

A simple, beginner-friendly full-stack multi-page web application for **CET214 – Web Programming (Project 1: Pop-Up Supper Club Website)**.
Designed in strict **Black & White** editorial monochrome with **zero gradients** and **Bootstrap Icons** (no emojis).

---

## Tech Stack

- **Front-End**: Semantic HTML5, CSS3 (CSS Grid & Flexbox), Bootstrap 5.3, Tailwind CSS (utility classes for cards & hover states), Vanilla JavaScript, Bootstrap Icons
- **Back-End**: Simple Procedural PHP 8+ (`mysqli_connect` & `mysqli_query`)
- **Database**: MySQL (`supper_club_db` with a single `reservations` table)

---

## Project Structure

```text
weproject/
├── index.php               # Home page (hero, how it works, upcoming dinner)
├── menus.php               # Themed dinner menus (CSS Grid + Tailwind hover cards + JS filter & modal)
├── chefs.php               # Guest chef stories + monochrome photo gallery & lightbox modal
├── reserve.php             # Bootstrap reservation form + JS live summary + PHP MySQL INSERT
├── admin.php               # Admin reservations view (Bootstrap table + Confirm/Cancel/Delete)
├── config/
│   └── db.php              # Simple procedural MySQLi database connection
├── includes/
│   ├── header.php          # Shared <head>, CDNs, Bootstrap Navbar, active page highlight
│   └── footer.php          # Shared semantic footer + Bootstrap JS + main.js
├── assets/
│   ├── css/style.css       # Strict Black & White theme, CSS Grid & Flexbox rules
│   ├── js/main.js          # Active nav highlight, menu filters, modals, live preview, admin filter
│   └── images/             # Six local black-and-white editorial photography assets
├── database/
│   └── schema.sql          # Creates supper_club_db + reservations table + 5 sample records
└── presentation/
    ├── slides.html                          # Interactive browser slide deck (11 slides, speaker notes)
    ├── PopUp_Supper_Club_Presentation.pptx  # PowerPoint file for university presentation
    └── UNIVERSITY_SPEAKING_GUIDE.md         # Easy speaking script and Q&A cheat sheet
```

---

## How to Run Locally on Windows (XAMPP)

1. **Copy the folder** into your XAMPP `htdocs` folder:
   `C:\xampp\htdocs\weproject`
2. **Start services**: Open **XAMPP Control Panel** and click **Start** on **Apache** and **MySQL**.
3. **Import the database**:
   - Visit `http://localhost/phpmyadmin`
   - Click **Import** at the top
   - Select `database/schema.sql` and click **Import**
4. **Open the site** in your browser:
   `http://localhost/weproject/`

---

## CET214 Project 1 Requirements Checklist

- [x] Multi-page website showcasing themed dinner menus, chef stories, photos, and a reservation form
- [x] CSS Grid layout for the themed menu cards (`menus.php` + `assets/css/style.css`)
- [x] Responsive design across mobile, tablet, and desktop
- [x] Interactive navigation highlighting the current page (PHP + JavaScript)
- [x] Bootstrap 5 for navbar, modals, tables, and reservation form components
- [x] Tailwind CSS utility classes for menu-card styling and hover effects (`preflight: false`)
- [x] Simple, beginner-friendly PHP + MySQL backend (`reserve.php` INSERT + `admin.php` SELECT/UPDATE/DELETE using `mysqli_query`, `mysqli_real_escape_string`, and `htmlspecialchars`)
