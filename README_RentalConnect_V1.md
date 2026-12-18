# RentalConnect v1

Target environment:
- Laravel 12.x
- PHP 8.2.x
- Existing project: C:\Users\HP\rentalconnect
- Existing RentalConnect database/migrations are preserved.

## Included

- Role model and role-aware User model
- Tanzania location hierarchy models
- Property CRUD
- Property image uploads
- Property approval workflow
- Public property search
- Favorites
- Tenant inquiries
- Basic dashboard
- Admin property approval page
- Safe migration for V1 auxiliary tables
- Development seed data

## Important

This is an overlay package for the already-created RentalConnect Laravel project. Do not delete your existing migrations. Copy these files into the existing project and allow the files here to replace matching files.

The included migration creates only missing V1 auxiliary tables. Existing RentalConnect tables are not dropped or recreated.

## Commands

From C:\Users\HP\rentalconnect:

```bash
php artisan optimize:clear
php artisan migrate
php artisan db:seed
php artisan storage:link
npm run build
php artisan serve
```

Open:
http://127.0.0.1:8000

Development admin:
Email: admin@rentalconnect.test
Password: Admin@12345

Change the admin password before using the system outside local development.

## Registration roles

The default Breeze registration creates users. If your existing registration controller does not assign a role, set the desired role after registration in Tinker, for example:

```bash
php artisan tinker
```

```php
$user = App\Models\User::where('email','your@email.com')->first();
$user->update(['role_id' => App\Models\Role::where('name','tenant')->value('id')]);
```

## Notes about the existing schema

The package assumes the RentalConnect schema already established in the project:
- roles
- users
- regions
- districts
- wards
- areas
- properties
- agent_profiles
- landlord_profiles

The known `properties` structure is:
id, user_id, area_id, title, description, property_type, rent_amount,
rent_period, bedrooms, bathrooms, size, address, latitude, longitude,
status, created_at, updated_at.

Property status values:
draft, pending, published, rented, rejected, inactive.
