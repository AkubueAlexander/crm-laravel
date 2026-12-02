# CRM Laravel

**An Enterprise-Grade Multi-Tenant CRM & ERP Platform**

CRM Laravel is a full-stack Customer Relationship Management (CRM) and Enterprise Resource Planning (ERP) platform designed to support business operations, customer lifecycle management, sales processes, marketing automation, inventory management, and financial workflows.

Built with Laravel 13, PostgreSQL, React 18, and TypeScript, the application emphasizes modular architecture, tenant isolation, data integrity, and real-world enterprise business logic.

## Overview

The platform provides a centralized environment for managing business relationships and operational workflows, connecting different business functions through a unified application.

It uses a Laravel-powered API and a separate React frontend, with a clear separation between backend business logic, API communication, and frontend presentation.

Its architecture incorporates Domain-Driven Design principles, database-level tenant isolation, state management, optimistic concurrency control, background processing, and real-time communication.

## Technology Stack

### Backend
- **PHP** – Server-side programming language.
- **Laravel 13** – Backend framework and API development.
- **PostgreSQL 16** – Relational database management.
- **Redis** – Caching and queue infrastructure.
- **Laravel Reverb** – Real-time WebSocket communication.
- **Laravel Sanctum** – API authentication.
- **Laravel Queues** – Asynchronous background processing.

### Frontend
- **React 18** – Component-based user interface.
- **TypeScript** – Static type checking.
- **Vite** – Frontend development and build tooling.
- **TanStack Query** – Server-state management.
- **TanStack Table** – Data table management.
- **TanStack Router** – Application routing.
- **React Hook Form** – Form state management.
- **Zod** – Schema validation.
- **Tailwind CSS** – Utility-first styling.

## Core Features

### CRM
- Contact management.
- Account management.
- Contact duplicate detection using fuzzy matching.
- Customer relationship management.

### Sales Management
- Product management and product variants.
- Quote creation and management.
- Quote revisions.
- Invoice workflows.
- Tax calculations and document generation.

### Marketing
- Campaign management.
- Audience segmentation.
- Email template management.
- Marketing automation workflows.
- Lead form management.

### Inventory Management
- Inventory and stock management.
- Supplier management.
- Purchase order workflows.
- Product variant management.

### Accounting
- Ledger account management.
- Financial records.
- Accounting workflows and reporting.

### Human Resources
- Employee and organizational management.

## Architecture & Engineering

The application incorporates several architectural and engineering concepts:

- **Multi-Tenant Architecture:** Designed to isolate organizational data and enforce tenant boundaries.
- **Domain-Driven Design:** Business functionality is organized around distinct domains and responsibilities.
- **Database-Level Tenant Isolation:** Tenant-aware queries and isolation mechanisms help prevent cross-tenant data access.
- **State Machines:** Explicit state transitions for business workflows.
- **Optimistic Concurrency Control:** Helps prevent conflicting updates when multiple users modify records.
- **API-First Architecture:** A dedicated Laravel API consumed by a separate React application.
- **Real-Time Communication:** WebSocket infrastructure powered by Laravel Reverb.
- **Background Processing:** Redis-backed queue infrastructure for asynchronous operations.
- **Type-Safe Frontend:** TypeScript and schema validation for more predictable frontend development.

## Getting Started

### Prerequisites

Ensure the following are installed on your machine:

- PHP (compatible with Laravel 13).
- Composer.
- Node.js and npm.
- PostgreSQL 16.
- Redis.
- Git.

### 1. Clone the Repository

```bash
git clone https://github.com/AkubueAlexander/crm-laravel.git

cd crm-laravel
```

### 2. Install Dependencies

Install PHP dependencies:

```bash
composer install
```

Install frontend dependencies:

```bash
npm install
```

### 3. Configure Environment

Create your environment file:

```bash
cp .env.example .env
```

Generate the Laravel application key:

```bash
php artisan key:generate
```

Configure your PostgreSQL database credentials and Redis connection settings in `.env`.

Ensure the database exists before proceeding.

### 4. Run Database Migrations

```bash
php artisan migrate --seed
```

The seeders populate the database with initial application data and development records.

### 5. Start Redis

Start the Redis server:

```bash
sudo service redis-server start
```

Ensure Redis is running before starting the queue worker.

### 6. Start the Development Services

The application requires multiple services running simultaneously during development.

Open separate terminal windows from the project root.

**Terminal 1 – Laravel Backend**

```bash
php artisan serve
```

**Terminal 2 – React Frontend**

```bash
npm run dev
```

**Terminal 3 – Laravel Reverb WebSocket Server**

```bash
php artisan reverb:start
```

**Terminal 4 – Background Queue Worker**

```bash
php artisan queue:work
```

**Terminal 5 – Redis**

```bash
sudo service redis-server start
```

Redis only needs to be started once. If it is already running as a system service, you do not need to start it again.

Once all required services are running, access the application at:

http://localhost:5173/login

## Demo Login

Use the following development credentials to access the application:

| Field | Value |
|---|---|
| Email | admin@acme.test |
| Password | password |

**Login URL:** http://localhost:5173/login

*These credentials are intended for local development and demonstration purposes only.*

## Project Structure

The application separates backend and frontend responsibilities.

```text
crm-laravel/
├── app/
│   ├── Actions/
│   ├── Models/
│   ├── Http/
│   └── ...
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
├── routes/
├── tests/
├── frontend/
│   └── src/
│       ├── features/
│       ├── shared/
│       └── ...
├── composer.json
├── package.json
└── README.md
```

*The structure above is a conceptual overview; actual directory organization may vary.*

## Development Philosophy

The project emphasizes more than implementing basic CRUD functionality. It focuses on modeling real business processes and translating operational requirements into reliable software.

Key engineering priorities include:

- Separation of business logic and presentation.
- Consistent validation and data integrity.
- Secure tenant-aware operations.
- Predictable business workflow transitions.
- Maintainable and modular application structure.
- Type-safe frontend development.
- Reliable frontend and backend communication.

## Project Goals

CRM Laravel serves as an exploration and implementation of enterprise application engineering, particularly in the design of interconnected CRM and ERP business workflows.

It demonstrates how modern web technologies can be combined to build software that addresses real-world business operations while maintaining architectural clarity, scalability, and engineering discipline.

---

**Built with Laravel 13, React 18, TypeScript, and PostgreSQL.**
