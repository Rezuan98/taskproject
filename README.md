# Inactive User Reminder

A Laravel application that automatically detects inactive users and queues a job to send them a reminder message.

## How It Works

- Users who have not logged in for 7 days (configurable) are considered inactive.
- A scheduled command runs daily, finds inactive users, and dispatches a queued job for each one.
- The job logs a reminder and records the timestamp so users are not processed more than once per day.

## Requirements

- PHP 8.2+
- Composer
- MySQL
- XAMPP or any local server environment

## Setup Instructions

### 1. Clone the repository

bash
git clone https://github.com/your-username/your-repo.git
cd 
------

### 2. Install dependencies


composer install


### 3. Configure environment

cp .env.example .env
php artisan key:generate


Edit `.env` and set your database credentials:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task
DB_USERNAME=root
DB_PASSWORD=

QUEUE_CONNECTION=database


Optionally configure the inactivity period (default: 7 days):


USER_INACTIVITY_DAYS=7


### 4. Run migrations


php artisan migrate


## Running the Scheduler

The scheduler is configured to run the `app:remind-inactive-users` command daily (at midnight).

**For local testing**, run the command directly (bypasses the schedule):


php artisan app:remind-inactive-users


Or use Laravel's interactive scheduler test to force-run any scheduled command:


php artisan schedule:test


> Note: `php artisan schedule:run` only runs commands that are due at the current time.
> Since the command is scheduled daily at midnight, it will show "No scheduled commands are ready to run" at other times — this is expected.

**For production**, add a cron entry to your server that runs every minute:


* * * * * cd /project && php artisan schedule:run >> /dev/null 2>&1



## Running the Queue Worker

Jobs are dispatched to the database queue. Start the worker with:


php artisan queue:work




Reminder logs can be found in `storage/logs/laravel.log`.
