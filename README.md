# DNEIGHTT COFFEE — Customer Website UI (Laravel Edition)

Digital ordering web application for **DNEIGHTT COFFEE** built with **Laravel 11+**, **Blade Templates**, **Bootstrap 5.3**, and **Vanilla JavaScript**.

---

## 1. Technology Stack & Framework

- **Framework:** Laravel 11+ (PHP 8.4+)
- **Templating Engine:** Laravel Blade (`resources/views/`)
- **Routing:** Laravel Expressive Named Routes (`routes/web.php`)
- **State & Storage:** Laravel Session Manager (`session()`), JSON-based Order Repository (`database/orders.json`), SQLite database ready (`database/database.sqlite`)
- **Frontend:** Bootstrap 5.3.3, Bootstrap Icons, Custom CSS theme (`public/assets/css/dneightt-style.css`), Vanilla JavaScript (`public/assets/js/dneightt-app.js`)

---

## 2. Brand Identity & Visual Guidelines

- **Brand:** DNEIGHTT COFFEE (D8)
- **Palette:**
  - **Midnight Navy (`#13152E`)**: Dark hero accents, "MY ORDERS" button, and sticky ordering footer.
  - **Butter Cream (`#F9F7CD`)**: Splash screen background, "ORDER NOW" CTA button, header bars.
  - **Espresso (`#30211D`)**: Customer welcome modal header.
  - **Caramel (`#C3915B`)**: Currency and specialty coffee accents.
  - **White (`#FFFFFF`)**: Clean product catalog listing cards and shopping cart surfaces.
- **Exact D8 Logo Assets:** Extracted directly from `design-reference/Frame 1.png` and rendered in the splash screen, sticky footer, and UI badges.

---

## 3. Customer User Flow (Frames 1–16 & My Orders)

| Frame | Screen | Route Name | Controller Action |
| :--- | :--- | :--- | :--- |
| **Frame 1** | Splash Screen | `splash` | `HomeController@index` / `splash` |
| **Frames 2–4** | Hero Carousel | `home` | `HomeController@home` |
| **Frame 6** | Customer Welcome Modal | `menu?welcome=1` | `MenuController@index` (Overlay Component) |
| **Frame 7** | Menu Catalog | `menu` | `MenuController@index` |
| **Frame 8** | Product Detail | `product.show` | `ProductController@show` |
| **Frame 9** | Shopping Cart | `cart` | `CartController@index` |
| **Frame 10** | Checkout Recap | `checkout` | `CartController@checkout` |
| **Frame 11** | Payment Selection | `payment.select` | `PaymentController@select` |
| **Frame 12** | Payment Details | `payment.detail` | `PaymentController@detail` |
| **Frame 13** | Payment Result | `payment.result` | `PaymentController@result` |
| **Frame 14** | Order Tracking | `order.track` | `OrderController@track` |
| **Frame 15** | Change Table | `order.change-table` | `OrderController@changeTable` |
| **Frame 16** | Order Completed | `order.completed` | `OrderController@completed` |
| **My Orders** | Guest Order Lookup | `my-orders` | `HomeController@myOrders` |

---

## 4. How to Run Locally

### Running with Artisan Serve (Recommended)

From the project root:

```bash
php artisan serve --port=8080
```

Access the site at:
- **Splash & Home Screen:** [http://localhost:8080/](http://localhost:8080/)
- **Menu & Welcome Modal:** [http://localhost:8080/menu?welcome=1](http://localhost:8080/menu?welcome=1)
- **Table QR Scan Simulation:** [http://localhost:8080/?table=LT1-OUTDOOR-003](http://localhost:8080/?table=LT1-OUTDOOR-003)
- **Guest Orders:** [http://localhost:8080/my-orders](http://localhost:8080/my-orders)

### Running with Laragon / Apache

The project can be opened directly inside Laragon `www/` root or via virtual host:
`http://pos-dneightt.test/`

All asset links use standard Laravel `asset('assets/...')` helpers, adapting seamlessly to any virtual host or subpath.

---

## 5. Project Directory Structure

```
c:\POS_DNEIGHTT\
├── app/
│   ├── Helpers/
│   │   └── Format.php               # Currency & Order code helpers
│   ├── Http/
│   │   └── Controllers/
│   │       ├── HomeController.php   # Splash, Hero, My Orders
│   │       ├── MenuController.php   # Catalog, Subcategories, Modal
│   │       ├── ProductController.php# Product customization & details
│   │       ├── CartController.php   # Shopping cart & checkout
│   │       ├── PaymentController.php# Payment flow & simulation
│   │       └── OrderController.php  # Tracking & Change table
│   └── Models/
│       ├── Cart.php                 # Session cart model
│       ├── Order.php                # Order transaction model
│       └── Product.php              # Product catalog model
├── config/
│   ├── dneightt.php                 # Brand identity config
│   └── ...                          # Laravel configuration
├── database/
│   ├── database.sqlite              # SQLite database
│   ├── migrations/                  # Database migrations
│   └── orders.json                  # Order JSON storage
├── design-reference/                # Supplied design frames
├── public/
│   ├── assets/
│   │   ├── css/                     # dneightt-style.css, bootstrap.min.css
│   │   ├── js/                      # dneightt-app.js, bootstrap.bundle.min.js
│   │   └── images/                  # brand, icons, products, promotions
│   └── index.php                    # Laravel entrypoint
├── resources/
│   └── views/
│       ├── components/              # Blade UI components
│       ├── customer/                # Blade customer screen views
│       └── layouts/                 # main.blade.php, blank.blade.php
├── routes/
│   └── web.php                      # Web application routes
├── artisan
├── composer.json
└── README.md
```
