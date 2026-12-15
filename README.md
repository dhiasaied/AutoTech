# AutoTech

## Overview

AutoTech is a web platform built with Symfony for vehicle sales and centralized automotive services, including maintenance, diagnostics, and spare parts. Customers can browse vehicles and products, fill a shopping cart and check out, request quotes, book workshop appointments through a calendar, and follow their repair and payment history. Technicians manage repair jobs, and administrators run a complete back office for vehicles, models, energies, categories, products, stock, sales, services, users, and customer messages. The application uses Symfony 7.1, Doctrine ORM, Twig, and MySQL.

## Project Objectives

- Centralize vehicle sales and after-sales services in a single platform.
- Simplify workshop scheduling with an online appointment calendar.
- Provide an online shop for spare parts and products with cart and checkout.
- Give technicians and administrators dedicated tools to manage repairs, stock, and sales.

## Features

### Customer area

| Feature | Routes | Description |
|---------|--------|-------------|
| Home, gallery, contact | `/`, `/contact` | Public pages and contact form. |
| Vehicles and products | `/cars_user`, `/product/list` | Browse vehicles and products. |
| Cart and checkout | `/cart`, `/add-to-cart/{id}`, `/checkout`, `/checkout/confirm` | Session-based cart with quantity updates and order confirmation. |
| Payments | `/payment/create`, `/paiement/history` | Records paid items, totals, and payment status, with a payment history. |
| Quotes | `/demande/{id}`, `/calculer-devis/{id}`, `/voir-devis/{id}`, `/premium/{id}` | Quote requests and quote calculation for vehicles. |
| Appointments | `/calender`, `/rendez-vous`, `/creneaux-disponibles/{date}` | Calendar booking with available time slots. |
| Reservations and repairs | `/reservations`, `/reservation/history`, `/repair/history` | Reservation and repair history. |
| Account | `/register`, `/login`, `/forget/password`, `/profile` | Registration, login, password recovery, and profile editing. |

### Technician area

| Feature | Description |
|---------|-------------|
| Repair management (`/repair`) | List of repair jobs with approve and reject actions, linked to vehicles and reservations. |

### Back office

| Feature | Description |
|---------|-------------|
| Dashboard (`/back`) | Administration home with charts (Chart.js). |
| Catalogue management | Create, edit, and delete vehicles, models, energies, categories, products, gallery items, and services. |
| Stock and sales | Stock and sales management with full lists and edit forms. |
| Calendar | Workshop calendar with event creation, retrieval, and deletion (`/back/calendrier`). |
| Users | User list, role changes, and deletion. |
| Messages | Contact message list and replies (`/admin/contact-list`). |

## Technologies Used

| Technology | Usage |
|------------|-------|
| PHP 8.2+ | Language |
| Symfony 7.1 (webapp pack) | Framework, security, forms, mailer, Twig |
| Doctrine ORM | Persistence (17 entities) |
| Twig | Templates (`base` for the front office, `baseback` for the back office) |
| MySQL 8 | Database (`db_demo_mercedes`) |
| Bootstrap and jQuery | Front-end layout and plugins |
| Owl Carousel, Isotope, Magnific Popup, WOW.js, Stellar, Waypoints | Front-end animations, galleries, and sliders |
| Chart.js | Back-office charts |
| Caleandar.js | Calendar component |

## UI/UX Design

- A showroom-style public website with sliders, galleries, and animated sections.
- Separate front-office and back-office layouts tailored to customers and staff.
- A visual calendar that shows available slots before booking.
- Tables with clear edit and delete actions for every managed resource.

## Project Architecture

```
src/Controller/  ->  23 controllers (Main, Vehicule, Product, Cart, Checkout, Paiement, Devis,
                     Calendar, RendezVous, Reservation, Repair, Stock, Vente, Service, User, ...)
src/Entity/      ->  User, Vehicule, Modeles, Energie, Categorie, Product, Stock, Vente, Cart,
                     CartItem, Paiement, Service, Repair, Reservation, RendezVous, Gallery, Contact
src/Form/        ->  RegistrationFormType, UserProfileType
src/Command/     ->  app:add-technician-role, app:update-user-roles
templates/       ->  Twig views grouped by feature
public/          ->  front controller, CSS, JavaScript, fonts, images, and uploads
```

Roles: `ROLE_USER` (customer), `ROLE_TECHNICIAN` (technician), and `ROLE_ADMIN` (administrator).

## Installation

Prerequisites: PHP 8.2 or later, Composer, MySQL 8, and optionally the Symfony CLI.

```bash
git clone https://github.com/dhiasaied/AutoTech.git
cd AutoTech
composer install
```

Create the database and schema:

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

## Getting Started

```bash
symfony server:start
# or
php -S 127.0.0.1:8000 -t public
```

Open `http://127.0.0.1:8000`. Roles can be assigned with the provided console commands:

```bash
php bin/console app:add-technician-role
php bin/console app:update-user-roles
```

## Project Structure

```
AutoTech/
├── bin/
├── config/
├── migrations/
├── public/
│   ├── css/, css2/
│   ├── js/, js2/
│   ├── fonts2/, elegant_font/
│   ├── images/, images2/
│   ├── modules2/
│   ├── uploads/
│   └── index.php
├── src/
│   ├── Command/
│   ├── Controller/
│   ├── Entity/
│   ├── Form/
│   └── Repository/
├── templates/
├── tests/
└── composer.json
```

## Configuration

Environment variables in `.env` (override them in `.env.local`):

```dotenv
DATABASE_URL="mysql://user:password@127.0.0.1:3306/db_demo_mercedes?serverVersion=8&charset=utf8"
MAILER_DSN=smtp://localhost:25
```

Access control rules are defined in `config/packages/security.yaml`.

## Screenshots & Preview

Screenshots have not been added to this repository yet. To preview the project, run it locally as described in [Getting Started](#getting-started).

## Video Presentation

No video presentation is currently available for this project.

## Performance & Optimization

- Minified versions of the front-end libraries are used where available.
- Available appointment slots are loaded on demand for the selected date.
- For production, use `composer install --no-dev --optimize-autoloader` and `APP_ENV=prod`.

## Responsive Design

The front office and back office are built on Bootstrap's responsive grid, so pages adapt to desktop, tablet, and mobile screens.

## Security

- Authentication and role-based access with the Symfony Security component (`ROLE_USER`, `ROLE_TECHNICIAN`, `ROLE_ADMIN`).
- `/admin` routes require `ROLE_ADMIN`, and `/repair` routes require `ROLE_TECHNICIAN`.
- The `/back` path is currently configured as `PUBLIC_ACCESS` in `security.yaml`; it should be restricted to administrators before any deployment.
- Payments are recorded in the database only; no real payment gateway is integrated.

## Future Improvements

- Restrict back-office routes to administrators.
- Integrate a real payment provider for checkout.
- Send email confirmations for appointments and orders.
- Add screenshots and a demo video to the repository.

## Author

**Dhia Eddine Saied** - Full Stack Developer and UI/UX Designer

- GitHub: [@dhiasaied](https://github.com/dhiasaied)
- LinkedIn: [saied-dhia](https://www.linkedin.com/in/saied-dhia/)
- TikTok: [@devdhia](https://www.tiktok.com/@devdhia)

## License

© Dhia Eddine Saied — All Rights Reserved.
