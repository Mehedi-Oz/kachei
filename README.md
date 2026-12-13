<div align="center">

# Kachei

### Find trusted local services. Book with confidence.

A local-services marketplace connecting customers with reliable professionals in Bangladesh.

</div>

Kachei is being built to make finding and booking local help easier. Customers will be able to compare providers and request services, while professionals can manage their profiles, availability, and bookings.

## What we're building

| For customers | For professionals | For admins |
| --- | --- | --- |
| Discover and compare services | Create a verified profile | Review provider verification |
| Book and manage appointments | Set services and availability | Moderate reviews and disputes |
| Pay, message, and leave reviews | Manage bookings and reputation | Oversee marketplace activity |

Planned capabilities also include secure payments, notifications, and booking-based reviews.

## Planned stack

| Area | Technology |
| --- | --- |
| Backend | Laravel 13, PHP 8.3+ |
| Frontend | Vue |
| Database | MySQL |
| Background work | Laravel Queues and Task Scheduling |
| Tests | Pest |

## Get started

You'll need PHP 8.3+, Composer, Node.js/npm, and MySQL.

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Set your database credentials in `.env`, then run:

```bash
php artisan migrate
npm install
npm run build
php artisan serve
```

## License

Kachei is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
