# Stationery Store Management System

An E-Commerce & Inventory Management Web Application for a Stationery Store built with **PHP**, **MySQL**, **HTML5/CSS3**, and **JavaScript**.

It also includes a **static HTML/JS interactive demo** inside the `/docs` folder so the Customer Store works live directly on **GitHub Pages** (powered by `localStorage` for cart, orders, stock, and user sessions).

---

## Project Structure

```text
StationeryProject/
├── index.php                  # Root portal entry (Customer Store)
├── UserModule/                # Full PHP Customer Storefront
│   ├── login.php
│   ├── loginsignup.php
│   ├── Dashboard.php
│   ├── shopping.php
│   ├── cart.php
│   ├── removeCart.php
│   ├── checkout.php
│   ├── customerOrderStatus.php
│   ├── reciept.php
│   ├── userProfile.php
│   ├── userSettings.php
│   └── contactUs.php
├── AdminModule/               # Full PHP Admin Back-Office (Direct URL access)
│   ├── adminLogin.php
│   ├── adminDashboard.php
│   ├── addStock.php
│   ├── viewStock.php
│   ├── updateStock.php
│   ├── orderHistory.php
│   ├── paymentHistory.php
│   ├── Report.php             # Chart.js analytics dashboard
│   ├── salesreport.php
│   ├── stockreport.php
│   ├── topproducts.php
│   └── paymentreport.php
├── database/
│   └── sationarydb.sql        # MySQL database schema & seed products
└── docs/                      # Static HTML/CSS/JS site for GitHub Pages
```

---

## Running Locally (XAMPP - Full PHP + MySQL Version)

1. Place this folder inside `C:\xampp\htdocs\StationeryProject\`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open **phpMyAdmin** (`http://localhost/phpmyadmin`) and import `database/sationarydb.sql`.
4. Update the MySQL port in `UserModule/dbconnection.php` and `AdminModule/dbconnection.php` if your MySQL runs on `3306` instead of `3307`.
5. Visit:
   - **Customer Store**: `http://localhost/StationeryProject/`
   - **Admin Panel**: `http://localhost/StationeryProject/AdminModule/adminLogin.php`

---

## Hosting the Working Demo on GitHub Pages

1. Push this repository to GitHub.
2. In your GitHub repository, open **Settings → Pages**.
3. Under **Build and deployment**:
   - **Source**: `Deploy from a branch`
   - **Branch**: `main` (or `master`) and folder **`/docs`**
4. Click **Save** — GitHub Pages will publish the working Customer Store at `https://<your-username>.github.io/<repo-name>/`.
