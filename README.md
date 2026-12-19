# Learning Management System

> Corporate training & performance platform built with Laravel 10

A full-featured corporate LMS for planning training events, tracking attendance by QR code, collecting feedback and running goal-based performance reviews. Built to serve an organisation of ~3,000 employees.

## Features

**Training**
- Training events with sessions and multi-day schedules, a calendar view and an Excel export of the monthly training calendar
- QR-code attendance: a code is generated for each session day and scanned in the browser
- Zoom meeting creation (Server-to-Server OAuth) and Outlook calendar sync through Microsoft Graph
- Participant management with queued email invitations and scheduled reminders
- Training documents with per-file visibility for employees
- Feedback questionnaires with a configurable rating scale, plus a drag-and-drop form builder

**Performance**
- Goal objectives with weighted functional and behavioural goals
- Approval workflow: goals assigned by the manager → accepted by the employee → approved by the head of department → locked by HR
- Mid-year and final-year reviews with self-assessment, manager, HOD and HR stages, configurable review windows and PDF output

**Administration**
- Employee sync from Microsoft Dynamics 365 over OData (`workers:sync`, `employments:sync`) on a configurable schedule
- Route-level permissions generated from the route list (Spatie Permission), roles and bulk user import from Excel

## Tech stack

`PHP 8.1+` · `Laravel 10` · `MySQL` · `Blade` · `Bootstrap / AdminLTE` · `jQuery & AJAX` · `Microsoft Graph` · `Zoom API` · `Maatwebsite Excel` · `DomPDF` · `Spatie Permission`

## Data model

| Area | Tables |
|---|---|
| Training | `events` → `event_sessions` → `event_session_days`, `participants`, `attendances`, `event_documents`, `outlook_calendar_sync_logs` |
| Feedback | `feedback_types`, `feedback_questions`, `answers`, `employee_feedback`, `form_builders`, `forms` |
| Performance | `goal_objectives` → `goals`, `goal_objective_users`, `goal_approvals`, `goal_feedbacks`, `mid_year_reviews` / `mid_year_feedbacks`, `final_year_reviews` / `final_year_feedbacks`, `goal_statuses` |
| Organisation | `users`, `users_detail`, `business_units`, `departments`, `locations`, `holidays`, `configurations` |

## Getting started

```bash
git clone https://github.com/maheenmukhtar03/laravel-learning-management-system.git
cd laravel-learning-management-system
composer install
cp .env.example .env
php artisan key:generate
# create a MySQL database called learning_management_system and set DB_* in .env
php artisan migrate
php artisan permission:create-permission-routes   # creates a permission for every named route
php artisan db:seed                                # lookup data + admin user
npm install && npm run build
php artisan serve
```

**Demo login:** `admin@example.com` / `admin123`

Zoom, Outlook (Azure) and Dynamics 365 credentials are optional. Add them to `.env` and the API settings screen to enable those integrations.

Reminders and employee syncs run through the Laravel scheduler, so add the usual cron entry in production:

```
* * * * * php /path/to/project/artisan schedule:run >> /dev/null 2>&1
```

## Author

Designed and developed by **Maheen Mukhtar**, Laravel / full-stack developer.
[LinkedIn](https://www.linkedin.com/in/maheen-mukhtar-745627236) · [Portfolio](https://maheenmukhtar03.github.io)
