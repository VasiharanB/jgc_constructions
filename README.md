# JGC Constructions ERP

> Construction management system with PHP, MySQL, JavaScript, and modular ERP workflows.

## Overview

JGC Constructions is a web-based construction ERP that connects day-to-day site operations with centralized business data.

The repository contains PHP/MySQL application logic, client-side JavaScript, dashboard styling, and SQL migrations for construction-focused workflows.

## Core Modules

- 🏗️ **Projects & Sites** — manage construction projects and site-level information.
- 👥 **CRM & Leads** — lead management, activities, follow-ups, site visits, quotations, and BOQ-oriented workflows.
- 📦 **Materials & Inventory** — material master data, stock tracking, transactions, minimum-stock indicators, vendors, and analytics.
- 📊 **Dashboard** — live project summaries and operational metrics.
- 🗄️ **Database Layer** — MySQL-backed application with versioned SQL schema and migration patches.

## Technology

| Layer | Technology |
|---|---|
| Frontend | HTML, CSS, JavaScript |
| Backend | PHP |
| Database | MySQL |
| Styling | Custom CSS / dashboard UI |
| Data | SQL schema + migration patches |

## Repository Highlights

- `db.php` — MySQL connection layer.
- `projects.php` — project/site management interface.
- `materials.php` — materials and inventory operations.
- `js/dashboard.js` — dashboard data and UI synchronization.
- `js/leads.js` — CRM lead-management logic with PHP/MySQL integration.
- `sql/` — schema definitions and incremental database patches.

## Database Architecture

The SQL layer includes dedicated construction ERP structures for materials management, multi-site tracking, transactions, vendors, analytics, CRM customer journeys, and quotation/BOQ workflows.

## Getting Started

This project is designed for a PHP + MySQL local environment.

1. Clone the repository.
2. Create the required MySQL database.
3. Import the SQL schema and migration files from `sql/`.
4. Configure the database connection in `db.php`.
5. Serve the project through Apache/PHP.
6. Open the application entry point in your browser.

> Local database credentials are environment-specific. Do not commit production credentials to source control.

## Engineering Focus

JGC Constructions demonstrates practical work across relational data modelling, CRUD-heavy ERP workflows, PHP/MySQL integration, inventory management, CRM operations, and dashboard-driven business software.

---

**Author / Repository Owner:** [Vasiharan B](https://github.com/VasiharanB)
