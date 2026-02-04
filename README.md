# Tulis.id - Modern Blog CMS

A robust, feature-rich blog content management system built with **Laravel 12** and **FilamentPHP**. It features a distinct **Neo-Brutalist** public design and a powerful admin dashboard for content management.

![Tulis.id Preview](https://via.placeholder.com/1200x600?text=Tulis.id+Dashboard)

## Features

### for Public Users & Readers
- **Neo-Brutalist Design**: Unique, bold, and high-contrast aesthetic.
- **Blog Listing**: Filter posts by category with real-time updates (Livewire).
- **Post Details**: Rich formatted content, estimated reading time, and author info.
- **Comments System**: Interactive nested comments/replies for engaging discussions.
- **Responsive**: Fully optimized for mobile, tablet, and desktop.

### for Content Creators & Admins (Filament Panel)
- **Direct Login**: Unified login flow for Email/Password and Google OAuth.
- **Dashboard**: Overview of blog stats and recent activity.
- **Post Management**:
  - Full CRUD capabilities.
  - Rich text editor with media support.
  - **Category System**: Organize posts with auto-generated slugs.
  - **Ownership Control**: Regular users can only manage their own posts; Admins can manage all.
- **Comment Moderation**: comprehensive tools to manage user comments.

### Authentication & Security
- **Google OAuth**: One-click login using Google accounts (Laravel Socialite).
- **Role-Based Access**:
  - **Admins**: Full access to all content.
  - **Regular Users**: Sandbox environment to manage only their own posts.
- **Unified Redirects**: Intelligent routing directs all users to the Admin Panel upon login and back to the generic Login page upon logout.

## Tech Stack

- **Framework**: [Laravel 12](https://laravel.com)
- **Admin Panel**: [FilamentPHP](https://filamentphp.com)
- **Frontend**: Blade Components + [Livewire](https://livewire.laravel.com)
- **Styling**: [TailwindCSS](https://tailwindcss.com) (Custom Neo-Brutalist Theme)
- **Database**: MySQL / SQLite
- **Authentication**: Laravel Fortify + Socialite

## Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/KakaBewok/Tulis.git
   cd Tulis
   ```

2. **Install Dependencies**
   ```bash
   composer install
   npm install && npm run build
   ```

3. **Environment Setup**
   Copy the example environment file:
   ```bash
   cp .env.example .env
   ```
   
   Configure your database and **Google OAuth** credentials in `.env`:
   ```env
   APP_URL=http://localhost:8000
   
   GOOGLE_CLIENT_ID=your-google-client-id
   GOOGLE_CLIENT_SECRET=your-google-client-secret
   GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
   ```

4. **Generate Application Key**
   ```bash
   php artisan key:generate
   ```

5. **Run Migrations & Seeders**
   This will set up the database and populate it with sample data (categories, users, posts).
   ```bash
   php artisan migrate --seed
   ```

6. **Serve the Application**
   ```bash
   php artisan serve
   ```
   Visit `http://localhost:8000` to view the blog.
   Visit `http://localhost:8000/admin` or `http://localhost:8000/login` to access the backend.

## Access Control Rules

- **Admins**: Can view, edit, and delete **ALL** posts.
- **Normal Users**: Can ONLY view, edit, and delete posts **they created**. They cannot see or modify other users' posts in the admin panel.
- **Post Creation**: When creating a post, the `user_id` is automatically locked to the currently authenticated user to prevent spoofing.

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
