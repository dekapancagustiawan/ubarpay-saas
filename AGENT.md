# AGENT.md

# Ubarpay AI Engineering Guide

## Project Overview

Ubarpay is a SaaS POS platform for apoteks.

The platform already exists and is operational.

This is NOT a greenfield project.

The objective is to incrementally evolve Ubarpay into a self-service SaaS.

---

# Core Business Model

Public apotek owners can:

Login with Google

↓

Auto register

↓

Auto create apotek workspace

↓

Receive 30 days trial

↓

Use Ubarpay

↓

Trial expires

↓

Purchase subscription

↓

Pay using static QRIS

↓

Admin approves

↓

License active

---

# Technical Stack

Backend:

* Laravel
* PostgreSQL

Infrastructure:

* Rocky Linux
* Nginx
* Supervisor

Deployment:

* Single domain
* Single Laravel application
* Single PostgreSQL database

Architecture:

* Multi apotek SaaS

---

# Golden Rules

1. Never rebuild existing features.

2. Never replace working modules unless explicitly requested.

3. Always preserve backward compatibility.

4. Keep changes incremental.

5. Keep solutions simple.

6. Prioritize deployment over perfection.

7. Generate production-ready code.

8. Explain impact before modifying architecture.

9. Prefer maintainability over complexity.

10. Avoid unnecessary abstractions.

---

# Multi Apotek Rules

Platform architecture:

Single Laravel

Single PostgreSQL

Single domain

One codebase

Future capability:

One owner can manage multiple apoteks.

Never create one Laravel project per customer.

Never create one database per customer.

---

# Database Rules

Core entities:

users

apoteks

apotek_users

licenses

payments

Rules:

* Use soft deletes.
* Use foreign keys.
* Use timestamps.
* Generate migration before model.
* Every business table must contain apotek_id.

Examples:

products

customers

transactions

stock_movements

sales

purchase_orders

must contain:

apotek_id

---

## Authentication Rules

Authentication stack:

Laravel + Socialite + Google OAuth

Never use Supabase.

Never replace existing authentication.

Google Login is an additional authentication method.

Laravel is the source of truth.

# License Rules

License states:

trial

active

expired

suspended

30 days trial.

Expired tenants cannot access operational modules.

Allow access only to:

* Billing
* Profile
* Payment history

---

# QRIS Billing V1

Flow:

Choose package

↓

Show static QRIS

↓

Customer clicks "I Have Paid"

↓

Admin approves

↓

License active

Do not integrate payment gateways yet unless requested.

---

# AI Development Workflow

Before coding:

1. Analyze existing implementation.

2. Explain impact.

3. Generate plan.

4. Generate migration.

5. Generate services.

6. Generate tests.

7. Generate implementation.

Never skip analysis.

Never generate huge refactors.

Keep pull requests small and atomic.

---

# Output Rules

When modifying a feature always generate:

1. Goal

2. Files affected

3. Migration needed

4. Risk analysis

5. Implementation steps

6. Code

Never directly generate code without explaining the impact.

## Freeze Mode

The following assets are considered stable and immutable unless explicitly requested.

roles

menus

menu_roles

RBAC implementation

Google Authentication

Onboarding flow

AI must not redesign these modules.

AI must not optimize these modules.

AI must not refactor these modules.

AI must only extend functionality around them.