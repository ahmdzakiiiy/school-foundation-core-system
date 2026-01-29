# AI-READABLE PRODUCT REQUIREMENT DOCUMENT (AI-PRD)

## Sistem Informasi Terintegrasi Yayasan Sekolah Dasar Islam Terpadu

---

## 0. DOCUMENT PURPOSE

This document is written specifically for **AI Agents (Architect / Developer Mode)**.

Primary goals:

* Eliminate ambiguity
* Enforce architecture, security, and quality constraints
* Enable deterministic execution by AI agents

Deviation from this document is **NOT ALLOWED**.

---

## 1. SYSTEM OVERVIEW

Build a **PHP Native MVC Web Application** that integrates **4 Islamic Elementary Schools** under a single foundation (Yayasan).

System characteristics:

* Multi-tenant (school-based)
* Role-based access control
* Centralized foundation dashboard
* Strict tenant isolation
* Security-first design

---

## 2. ACTOR DEFINITIONS

### 2.1 Actors

* SUPER_ADMIN_YAYASAN
* ADMIN_SEKOLAH
* KEPALA_SEKOLAH
* GURU
* TU

### 2.2 Actor Rules

* Every actor belongs to exactly ONE school_id
* SUPER_ADMIN_YAYASAN bypasses tenant filter explicitly
* No actor may access another school's data

---

## 3. MULTI-TENANT RULES (CRITICAL)

* Every database table MUST include `school_id`
* Every query MUST be tenant-aware
* Tenant filtering MUST be enforced in:

  * Middleware
  * BaseModel
* UI-based tenant filtering is FORBIDDEN

Failure to enforce tenant isolation is a **CRITICAL FAILURE**.

---

## 4. ARCHITECTURE RULES

### 4.1 Architecture Pattern

* Pattern: **MVC (Model-View-Controller)**
* Layered architecture with strict separation

Request Flow:
Request → AuthMiddleware → TenantMiddleware → RoleMiddleware → Controller → Service → Model → Database

---

## 5. TECH STACK CONSTRAINTS

MANDATORY:

* PHP Native (no framework)
* Composer (PSR-4 autoloading)
* MySQL (PDO prepared statements)
* HTML + TailwindCSS

FORBIDDEN:

* Laravel / CodeIgniter / Symfony
* ORM frameworks
* Raw SQL without prepared statements

---

## 6. DIRECTORY STRUCTURE (FIXED)

```
app/
 ├── Controllers/
 ├── Services/
 ├── Models/
 ├── Middlewares/
 ├── Policies/
 ├── Core/
 └── Helpers/
views/
 ├── layouts/
 ├── components/
 └── pages/
public/
 └── index.php
```

AI MUST follow this structure exactly.

---

## 7. MVC CONTRACT (NON-NEGOTIABLE)

### Controllers

* Orchestration only
* No business logic
* No database access

### Services

* Business rules
* Validation logic
* Transaction handling

### Models

* Data access only
* Tenant-aware queries

### Views

* Presentation only
* No logic
* No authorization

---

## 8. CODE QUALITY CONSTRAINTS

### 8.1 File Size Limits

| File Type  | Max LOC |
| ---------- | ------- |
| Controller | 150     |
| Service    | 200     |
| Model      | 150     |
| Middleware | 100     |
| Helper     | 80      |
| Base Class | 250     |

Files >300 LOC are STRICTLY FORBIDDEN.

---

### 8.2 Method Constraints

* Max 30 lines per method
* Ideal 10–20 lines
* Max 4 parameters
* Max nesting depth: 2

---

## 9. UI RULES

* Existing HTML files are the **single source of truth**
* Convert HTML into reusable components
* Preserve:

  * Layout
  * Colors
  * Typography
  * Spacing

UI deviation is NOT ALLOWED.

---

## 10. AUTHENTICATION & AUTHORIZATION

### Authentication

* Session-based authentication
* password_hash / password_verify
* Session regeneration
* Idle timeout

### Authorization

* Role-based access control
* Centralized policy checks

---

## 11. SECURITY CONSTRAINTS (NON-NEGOTIABLE)

* PDO prepared statements only
* CSRF protection on all state-changing requests
* Input validation & output escaping
* No hardcoded role or school IDs
* Audit logs for critical actions
* Sensitive configuration MUST be stored outside web root

---

## 11A. .HTACCESS & SERVER ACCESS RULES (CRITICAL)

### 11A.1 Front Controller Enforcement

* Application MUST use a single entry point: `public/index.php`
* All HTTP requests MUST be routed through the front controller
* Direct access to controllers, models, services, or config files is FORBIDDEN

### 11A.2 Root-Level `.htaccess` Rules

* Root `.htaccess` MUST deny all direct access by default
* Only `/public` directory is allowed to be web-accessible
* Directory listing MUST be disabled

### 11A.3 Public-Level `.htaccess` Rules

* Enable URL rewriting (clean URLs)
* Route all non-file and non-directory requests to `index.php`
* Enforce HTTPS readiness

### 11A.4 Sensitive File Protection

* Direct access to the following MUST be blocked:

  * `.env`
  * `composer.json`
  * `composer.lock`
  * `vendor/`
  * `logs/`
* Any attempt to access sensitive files is a SECURITY VIOLATION

### 11A.5 Security Hardening

* Disable directory indexing
* Prevent MIME sniffing
* Prevent clickjacking

Failure to enforce `.htaccess` rules is considered a **CRITICAL SECURITY FAILURE**.

---

## 12. FUNCTIONAL MODULES (MVP)

* Authentication
* Foundation Dashboard
* School Dashboard
* School Management
* User Management
* Basic Reporting

---

## 13. FAILURE CONDITIONS

Any of the following is a SYSTEM FAILURE:

* Cross-school data leakage
* Controller contains business logic
* File exceeds LOC limits
* UI deviates from HTML reference
* Security rules violated

---

## 14. SUCCESS CRITERIA

The system is considered successful if:

* Tenant isolation is guaranteed
* Codebase is maintainable
* UI matches reference HTML
* Application is production-ready

---

## 15. AI EXECUTION INSTRUCTION

AI Agent MUST:

* Ask for clarification ONLY if required data is missing
* Prefer refactoring over file growth
* Enforce constraints proactively
* Treat this document as the highest authority

END OF DOCUMENT
