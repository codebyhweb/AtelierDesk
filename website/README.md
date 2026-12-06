<p align="center">
  <img src="assets/logo.png" alt="AtelierDesk Logo" width="350">
</p>

# AtelierDesk
> **All-in-One Studio & Apparel Business Management Platform**

AtelierDesk is an enterprise SaaS application designed specifically for fashion designers, tailors, boutiques, and custom apparel studios. Built on top of the high-speed, lightweight **NexaPHP** framework, AtelierDesk empowers fashion businesses to seamlessly manage clients, detailed measurements, order lifecycles, inventory, financial reports, team tasks, and AI-driven business insights.

---

## 🌟 Key Features

### 📐 Client & Measurement Management
- **Detailed Body Profiles**: Store comprehensive measurements for male and female clients (bust, waist, hips, shoulders, inseam, sleeve, neck, etc.).
- **Measurement History**: Track changes in client measurements over time with duplicate and version history support.
- **Client CRM**: Maintain client contacts, referral sources, measurement notes, and order histories.

### 👗 Order Lifecycle & Public Tracking
- **Production Pipeline**: Track orders from draft, deposit paid, fitting, in-progress, ready for pickup, to delivered.
- **Public Order Tracking**: Clients can track their order progress in real-time via `/track` using their unique order tracking code.
- **Order Attachments**: Upload design sketches, fabric swatches, reference images, and customer notes.

### 🧵 Fabric & Inventory Management
- **Raw Material Stock**: Track fabrics, buttons, zippers, linings, thread, and accessories.
- **Stock Alerts**: Real-time monitoring of item quantities and low-stock warnings.

### 🤖 AI Studio Assistant
- **DeepSeek AI Integration**: Analyze studio productivity, generate automated garment descriptions, optimize pricing strategies, and detect production bottlenecks (`/app/assistant`).

### 💰 Payments, Receipts & Billing
- **Financial Receipts**: Generate and download professional PDF receipts for client payments using Dompdf.
- **Partial & Split Payments**: Handle deposit/balance billing workflows.
- **SaaS Subscriptions**: Integrated tier billing and subscription renewal management (`/app/billing`).

### 👥 Staff Management & Task Delegation
- **Role-Based Access**: Manage studio tailors, assistants, and managers (`/app/staff`).
- **Task Pipeline**: Assign garment construction tasks to specific staff members with status updates (`/app/tasks`).

### 📊 Reports & Analytics
- **Business Performance**: Revenue charts, order completion metrics, expense tracking, and profit margin analysis.
- **Data Export**: Export sales and financial reports to CSV (`League/CSV`) or PDF formats.

### 🔐 Multi-Tenant SaaS & Super Admin
- **Studio Isolation**: Multi-tenant database architecture where each fashion business manages their own data securely.
- **Super Admin Portal**: Manage registered studios, subscription tiers, platform announcements, support tickets, and system audit logs (`/manage`).

---

## 🛠️ Technology Stack

- **Core Engine:** PHP 8.1+ (NexaPHP MVC Architecture)
- **Database:** MySQL / SQLite
- **Templating & UI:** PHP Views with Responsive Tailwind CSS UI Design System
- **PDF Engine:** `dompdf/dompdf`
- **Data Export:** `league/csv`
- **Email Gateway:** `phpmailer/phpmailer` with SMTP Support
- **AI Processing:** DeepSeek API
- **CLI Tooling:** Dedicated `nexa` CLI runner

---

## 🚀 Getting Started

### Prerequisites

Ensure your system meets the following requirements:
- PHP >= 8.1
- Composer
- MySQL 8.0+ or SQLite 3
- Web server (Nginx, Apache, or built-in Nexa PHP server)

### Installation

1. **Clone the repository:**
   ```bash
   git clone https://github.com/hwebtech/atelierdesk.git
   cd AtelierDesk
   ```

2. **Install PHP dependencies:**
   ```bash
   composer install
   ```

3. **Configure Environment:**
   Copy the sample environment file and adjust your database and mail configuration:
   ```bash
   cp .env.example .env
   ```

4. **Generate Application Key:**
   ```bash
   php nexa key:generate
   ```

5. **Run Database Migrations:**
   ```bash
   php nexa migrate
   ```

6. **Launch Development Server:**
   ```bash
   php nexa serve
   ```
   Access the application at `http://localhost:7272` (production: `https://atelierdesk.hwebtechnologies.com`).

---

## cPanel Sync Security

The H-Web Sync bridge reads credentials from server-only environment settings. Configure `HWEB_SYNC_TOKEN` with a unique random value of at least 32 characters on cPanel, then use the same value in the local sync client. Do not commit or sync either credential.

The sync token is limited to file synchronization. Configure a separate `HWEB_ADMIN_TOKEN` only when administrative bridge actions are required. Shell execution is disabled by default; leave `HWEB_SYNC_ALLOW_SHELL` unset or set to `false` unless there is a specific operational need.

For cutover, configure the new server-side token first, deploy the updated bridge using the existing sync session, then immediately replace the local sync-client token. The previous embedded credential is no longer accepted by the updated bridge.

## 💻 CLI Commands (`php nexa`)

AtelierDesk comes with a high-performance terminal utility for development and management:

### Server & Database
- `php nexa serve [PORT]` — Start local server (default: 7272)
- `php nexa migrate` — Apply pending database migrations
- `php nexa key:generate` — Generate application secure encryption key

### Scaffolding
- `php nexa make:controller NAME` — Generate a new controller
- `php nexa make:model NAME` — Generate a new model
- `php nexa make:migration NAME` — Create a new database migration file
- `php nexa make:middleware NAME` — Scaffold custom middleware

### Utility & Maintenance
- `php nexa route:list` — Display all registered application routes
- `php nexa clear:logs` — Flush application error logs
- `php nexa down` / `php nexa up` — Toggle maintenance mode

---

## 📁 Directory Structure

```
AtelierDesk/
├── app/
│   ├── controllers/      # Marketing, Auth, App Portal, and Admin Controllers
│   ├── models/           # User, Studio, Customer, Order, Payment, System Models
│   └── views/            # UI Blade/PHP views (App, Auth, Admin, Marketing)
├── assets/               # Brand assets & graphics
├── core/                 # NexaPHP Framework Core (Router, DB, Auth, Container)
├── migrations/           # Database migration files
├── public/               # Public entry point & uploaded media
├── routes/               # Route definitions (web.php)
├── storage/              # Database files, logs, cached templates, receipts
├── config.php            # Main framework configuration
├── nexa                  # Nexa CLI runner
└── composer.json         # Dependency definitions
```

---

## 📄 License & Copyright

© 2026 **H-Web Technologies Limited**. All Rights Reserved.  
Built with **NexaPHP** — *Build faster. Scale smarter.*
