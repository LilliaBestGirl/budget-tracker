# Simple Budget Tracker

A simple budget tracker with data visualization, made using the TALL (Tailwind, Alpine JS, Laravel, Livewire/Standard Laravel) Stack. This project is a step towards mastering Laravel beyond the Chirper tutorial by implementing custom database architectures, user preferences, archived data, and data visualization.

### Tech Stack

- Framework: Laravel 11
- Frontend: Alpine.js (Reactive UI) & Tailwind CSS (Styling)
- Database: SQLite (Local/Dev)
- Charts: ApexCharts (JSON-fed API endpoints)
- Containerization: Laravel Sail (Docker)

### Key Features

- **Secure CRUD**: utilizes Laravel's Policies feature to ensure proper authorization on data.
- **User Preferences**: users can set the currency and budget limit, which they could update any time, right after registration.
- **Data Visualization**: custom API endpoints to provide data in JSON format for ApexCharts for visualization
- **Archive System**: a dedicated archive page allowing users to query historical data by month and year

### Installation

Clone this repository and go to the root folder of the project:

```
git clone https://github.com/LilliaBestGirl/budget-tracker.git
cd budget-tracker
```

Set up the environment with these commands:

```
cp .env.example .env
composer install
```

This project is dockerized, if you do not have it on your device, please install [Docker](https://www.docker.com/pricing/).

Once Docker is installed, simply go to the root folder of the project in your terminal and enter this command to launch Docker:

```
vendor/bin/sail up -d
```

Optional: run this command to generate mock data:

```
./vendor/bin/sail artisan migrate --seed
```

### Future Improvements

- Cleaner UI
- Proper automated testing using Pest to ensure features are working as intended
- Export functionality to allow users to download their data in a CSV file.
