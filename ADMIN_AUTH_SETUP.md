# Admin Authentication System

This document explains the admin authentication system that has been implemented for the PataHome application.

## Features Implemented

1. **Admin Login Page** - Beautiful, responsive login form at `/admin/login`
2. **Admin Authentication** - Secure login/logout functionality
3. **Admin Middleware** - Protects all admin routes
4. **User Role System** - Added `is_admin` field to users table
5. **Admin Dashboard Access** - Only admin users can access admin panel

## Routes

### Authentication Routes (Public)

-   `GET /admin/login` - Show login form
-   `POST /admin/login` - Process login
-   `POST /admin/logout` - Logout admin user

### Protected Admin Routes (Requires Admin Access)

-   `GET /admin/` - Admin dashboard
-   All existing admin routes for properties, images, etc.

## Database Changes

### Migration Added

-   Added `is_admin` boolean column to `users` table (defaults to `false`)

### Admin User Created

-   **Email:** `admin@patahome.com`
-   **Password:** `password`
-   **Admin Status:** `true`

## Files Created/Modified

### New Files

-   `app/Http/Controllers/Admin/AuthController.php` - Handles login/logout
-   `app/Http/Middleware/AdminMiddleware.php` - Protects admin routes
-   `resources/views/admin/auth/login.blade.php` - Login page
-   `database/migrations/2025_06_05_134442_add_is_admin_to_users_table.php`
-   `database/seeders/AdminUserSeeder.php` - Creates admin user

### Modified Files

-   `app/Models/User.php` - Added `is_admin` field
-   `app/Http/Kernel.php` - Registered admin middleware
-   `routes/web.php` - Added auth routes and protected admin routes
-   `resources/views/admin/layouts/app.blade.php` - Added logout dropdown
-   `app/Http/Middleware/RedirectIfAuthenticated.php` - Handle admin redirects

## How to Use

1. **Access Admin Panel:**

    - Go to `/admin` - you'll be redirected to login if not authenticated
    - Or go directly to `/admin/login`

2. **Login Credentials:**

    - Email: `admin@patahome.com`
    - Password: `password`

3. **Create Additional Admin Users:**

    ```php
    User::create([
        'name' => 'New Admin',
        'email' => 'newadmin@example.com',
        'password' => Hash::make('password'),
        'is_admin' => true,
        'email_verified_at' => now(),
    ]);
    ```

4. **Logout:**
    - Click on the user dropdown in the admin header and select "Logout"

## Security Features

-   **CSRF Protection** - All forms include CSRF tokens
-   **Password Hashing** - Passwords are securely hashed
-   **Session Management** - Proper session handling and regeneration
-   **Admin-Only Access** - Non-admin users are denied access and logged out
-   **Remember Me** - Optional persistent login
-   **Input Validation** - Email and password validation

## Styling

The login page uses the same design language as the admin panel:

-   Bootstrap 5 for responsive design
-   Gradient backgrounds matching admin theme
-   Modern card-based layout
-   Consistent typography and spacing
-   Smooth animations and transitions

## Next Steps

You can now:

1. Access the admin panel securely
2. Create additional admin users as needed
3. Customize the login page styling if desired
4. Add password reset functionality if needed
5. Implement role-based permissions for different admin levels
