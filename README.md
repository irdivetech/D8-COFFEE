# DNEIGHTT COFFEE — Customer Website UI (Phase 1)

Welcome to the **DNEIGHTT COFFEE** customer-facing digital ordering system. Built from scratch with modern **PHP 8+ Native OOP**, clean MVC architecture, **Bootstrap 5**, Vanilla JavaScript, and an authentic **Hybrid Dark & Warm** specialty coffee brand identity.

---

## 1. Brand Identity & Visual System

- **Brand:** DNEIGHTT COFFEE (D8)
- **Primary Viewport:** Mobile-First 390 × 844 px (responsive for 360px, 430px, Tablet & Desktop)
- **Color Palette:**
  - **Midnight Navy:** `#13152E` — Brand buttons, headers, and sticky ordering footer.
  - **Butter Cream:** `#F9F7CD` — Splash screen background, primary CTA buttons, and header bars.
  - **Espresso:** `#30211D` — Welcome modal header and rich accents.
  - **Caramel:** `#C3915B` — Price highlights and special coffee tags.
  - **White:** `#FFFFFF` — Clean, modern content cards and product lists.
- **Exact Logo Assets:** Center D8 container logo extracted directly from original design references (`public/assets/images/brand/`).

---

## 2. Customer User Flow (Frames 1–16 & My Orders)

| Frame | Screen | Key Features |
| :--- | :--- | :--- |
| **Frame 1** | **Splash Screen** | Full-screen Butter Cream background, center D8 logo with pulse loading animation, auto-transitions to homepage after 2.2s. |
| **Frames 2–4** | **Homepage Hero Carousel** | 3 promotional coffee photography slides on ONE homepage, touch swipe navigation, indicators, "MY ORDERS", and "ORDER NOW" CTA. |
| **Frame 6** | **Customer Welcome Modal** | Dark Espresso header ("Hi, welcome to D8", "DNEIGHTT", active table code), Customer Name & Previous Name input, "START ORDER", "CANCEL", and "CHANGE TABLE" buttons. No account registration required. |
| **Frame 7** | **Menu Catalog** | Dine-in status & table indicator, instant search bar, primary categories (`BEVERAGES`, `PASTRY`, `FOODS`), vertical subcategory navigation with custom SVG icons (Classic, Slow Bar, Cloud Series, Dirty Coffee, Sparkling Coffee, Tea), item cards, and persistent bottom ordering footer with total price. |
| **Frame 8** | **Product Detail** | High-resolution product photography, item description & price, customization options (temperature, sweetness, milk variants, extra shots), item notes input, quantity selector, and live Add to Cart bar. |
| **Frame 9** | **Shopping Cart** | Selected items with itemized custom notes, quantity increment/decrement, inline note editing, item removal, price breakdown, and checkout CTA. |
| **Frame 10** | **Checkout Summary** | Customer identity check, table destination verification, full item recap with notes, final total calculation, and "Confirm Order" action. |
| **Frame 11** | **Payment Selection** | Selection cards for **QRIS Instant Payment** and **Cash at Cashier**. |
| **Frame 12** | **Payment Details** | Dynamic QRIS code with countdown timer and pending status indicator; or Cash instructions with prominent Order Code to show barista. Includes Phase 1 interactive simulation panel. |
| **Frame 13** | **Payment Result** | Dedicated screens for Payment Successful (with receipt), Payment Failed (with retry), and Payment Expired (with reorder). |
| **Frame 14** | **Order Tracking** | Live 5-stage timeline: `Confirmed` → `Preparing` → `Ready` → `Delivering` → `Completed`, with itemized notes recap and interactive kitchen progression tester. |
| **Frame 15** | **Change Table** | Table QR destination change workflow. Compares previous table with new table and updates only the specific order without affecting others. |
| **Frame 16** | **Order Completed** | Finish screen thanking the customer, itemized receipt breakdown, and "Return to Homepage" button. |
| **My Orders** | **Guest Order Lookup** | Accessible via Homepage button. Allows guests to browse recent orders or look up any order code securely without user registration. |

---

## 3. Technology Stack & Architecture

- **Backend:** PHP 8+ Native OOP (MVC Pattern)
  - `app/Core/`: Lightweight custom Router, Controller, Session, and View renderer.
  - `app/Models/`: `Product`, `Category`, `Cart`, and `Order` models.
  - `app/Controllers/`: `HomeController`, `MenuController`, `ProductController`, `CartController`, `PaymentController`, `OrderController`.
  - `app/Helpers/`: Currency formatter (`Format::rupiah`) and URL generator (`Url::to`).
- **Frontend:**
  - Bootstrap 5.3.3 + Bootstrap Icons
  - Custom CSS theme (`public/assets/css/dneightt-style.css`)
  - Vanilla JavaScript (`public/assets/js/dneightt-app.js`)
- **No Heavy Frameworks:** Clean, dependency-free, high-performance architecture.

---

## 4. How to Run Locally

### Option A: Using PHP Built-in Server (Recommended for Fast Testing)

From the project root directory (`c:\POS_DNEIGHTT`):

```bash
php -S localhost:8080 server.php
```

Then open your browser and navigate to:
[http://localhost:8080/](http://localhost:8080/)

To test a specific table QR scan:
[http://localhost:8080/?table=LT1-OUTDOOR-003](http://localhost:8080/?table=LT1-OUTDOOR-003)

### Option B: Using XAMPP / Apache

1. Move or clone the project directory into your XAMPP `htdocs` folder:
   `C:\xampp\htdocs\POS_DNEIGHTT`
2. Point your virtual host or browser to:
   `http://localhost/POS_DNEIGHTT/public/`
3. All asset paths and routes auto-detect subdirectory prefixes automatically.

---

## 5. Directory Structure

```
POS_DNEIGHTT/
├── app/
│   ├── Controllers/
│   ├── Core/
│   ├── Helpers/
│   ├── Models/
│   └── Views/
│       ├── components/
│       ├── customer/
│       └── layouts/
├── config/
│   └── app.php
├── database/
│   └── orders.json
├── design-reference/
├── public/
│   ├── assets/
│   │   ├── css/
│   │   ├── js/
│   │   └── images/
│   │       ├── brand/
│   │       ├── icons/
│   │       ├── products/
│   │       └── promotions/
│   └── index.php
├── screenshots/
├── server.php
└── README.md
```
