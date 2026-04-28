# 🚄 RailBook Pro — Railway Reservation System

A full-stack Railway Reservation System built with **PHP + MySQL** backend and **HTML + CSS + Bootstrap 5** frontend, featuring a premium dark glassmorphism UI.

---

## 📋 Features

| Module | Description |
|--------|-------------|
| 🔐 User Auth | Registration & Login with bcrypt password hashing |
| 🔍 Train Search | Search trains by source, destination & date |
| 🎫 Ticket Booking | Book tickets with class selection & live fare calculation |
| 🎟️ My Tickets | View all bookings, filter by status |
| ❌ Cancellation | Cancel confirmed tickets (status → CANCELLED) |
| ⚙️ Admin Dashboard | Stats overview, revenue, recent bookings |
| 🚄 Train Management | Add/delete trains (Admin only) |
| 👥 User Management | View/delete users (Admin only) |

---

## 🗄️ Database Setup

1. Open **phpMyAdmin** or run via terminal:
   ```bash
   mysql -u root -p < railway.sql
   ```
2. This creates the `railway` database with all tables and seed data.

### Tables
- `user(id, emailid, password, mobileno, dob)`
- `train(trainno, tname, sp, dp, st, dt)`
- `resv(pnr, id, trainno, sp, dp, doj, tfare, class, nos, status)`
- `station(sname)`

---

## 🚀 Setup & Run

### Requirements
- PHP 7.4+
- MySQL 5.7+
- Apache/XAMPP/WAMP

### Steps
1. Copy the project folder to your web server root (e.g., `C:\xampp\htdocs\RailwayReservationSystem`)
2. Import `railway.sql` into MySQL
3. Edit **`includes/db.php`** if your MySQL password is not empty:
   ```php
   define('DB_PASS', 'your_password');
   ```
4. Open `http://localhost/RailwayReservationSystem/` in your browser

---

## 🔑 Demo Credentials

| Role | Email | Password |
|------|-------|----------|
| Admin | `admin@railway.com` | `admin123` |
| User | `demo@railway.com` | `demo123` |

---

## 📁 Project Structure

```
RailwayReservationSystem/
├── index.php               # Login
├── register.php            # Registration
├── home.php                # User dashboard
├── search.php              # Train search
├── book.php                # Ticket booking
├── my_tickets.php          # Ticket status & cancellation
├── logout.php              # Session logout
├── admin/
│   ├── dashboard.php       # Admin overview
│   ├── manage_trains.php   # Train CRUD
│   └── manage_users.php    # User management
├── includes/
│   ├── db.php              # Database connection
│   ├── auth.php            # Session helpers
│   ├── functions.php       # PNR gen, fare calc, etc.
│   ├── header.php          # Shared navbar
│   └── footer.php          # Shared footer
├── assets/
│   ├── css/style.css       # Custom glassmorphism theme
│   └── js/main.js          # Fare calc, confirmations
└── railway.sql             # DB schema + seed data
```

---

## 🎨 Tech Stack

- **Frontend**: HTML5, CSS3 (Glassmorphism), Bootstrap 5, Bootstrap Icons, Google Fonts (Inter)
- **Backend**: PHP 7.4+
- **Database**: MySQL
- **Security**: `password_hash()` / `password_verify()`, `mysqli_real_escape_string()`

---

## 📸 Pages

1. **Login** — Glass card login with demo credentials panel
2. **Register** — Account creation form
3. **Home** — Stats + quick actions + recent bookings
4. **Search** — Station dropdowns + date picker + results table
5. **Book** — Train details card + class selector + live fare display
6. **My Tickets** — Filterable table with cancel button
7. **Admin Dashboard** — System stats + revenue banner + recent bookings
8. **Manage Trains** — Add/delete trains
9. **Manage Users** — View/delete users
