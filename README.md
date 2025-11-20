<div align="center">

# 🔐 LockVault

### Secure Password Manager Built with Laravel

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12.0-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 12">
  <img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.2">
  <img src="https://img.shields.io/badge/Tests-30%20Passed-00D66B?style=for-the-badge&logo=checkmarx&logoColor=white" alt="Tests">
  <img src="https://img.shields.io/badge/Encryption-AES--256--CBC-4A90E2?style=for-the-badge&logo=letsencrypt&logoColor=white" alt="Encryption">
</p>

**LockVault** is a modern, secure password manager web application that allows users to store, manage, and organize their credentials with military-grade encryption. Built with Laravel 12 and Breeze authentication, it provides a clean interface for managing passwords securely.

[Features](#-features) • [Installation](#-installation) • [Usage](#-usage) • [Security](#-security) • [Testing](#-testing) • [Tech Stack](#-tech-stack)

</div>

---

## ✨ Features

### Core Functionality
- 🔐 **Secure Storage**: All passwords encrypted with AES-256-CBC encryption
- ✍️ **CRUD Operations**: Create, Read, Update, and Delete password entries
- 👤 **User Authentication**: Complete authentication system with Laravel Breeze
- 🔒 **Authorization**: Policy-based access control with Laravel Policies
- 📱 **Responsive Design**: Mobile-friendly interface built with Tailwind CSS
- 🎨 **Modern UI**: Clean and intuitive user experience
- 🔍 **Search & Filter**: Real-time search by service name or username
- 📄 **Smart Pagination**: 20 entries per page for optimal performance
- 🔑 **Password Generator**: Secure 16-character password generation
- 🛡️ **Rate Limiting**: API throttling (60 requests/minute) for security

### Security Features
- ✅ Password encryption at rest using Laravel's Crypt facade
- ✅ CSRF protection on all forms
- ✅ Laravel Policy-based authorization preventing unauthorized access
- ✅ Password strength validation (8+ chars, uppercase, lowercase, number, special char)
- ✅ Secure session management
- ✅ SQL injection protection via Eloquent ORM
- ✅ XSS protection with Blade templating
- ✅ Rate limiting to prevent abuse

### Password Entry Management
- **Service Name**: Name of the service (Netflix, Google, etc.)
- **Username/Email**: Account identifier
- **URL**: Website link (auto-parsed to show domain)
- **Password**: Encrypted storage with visibility toggle
- **Notes**: Additional information (encrypted)


---

## 📋 Requirements

- **PHP**: 8.2 or higher
- **Composer**: 2.x
- **Node.js**: 18.x or higher
- **NPM**: 9.x or higher
- **Database**: SQLite (default) or MySQL/PostgreSQL

---

## 🚀 Installation

### 1. Clone the Repository

```bash
git clone https://github.com/Dani1lopez/lockVault.git
cd lockVault
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Environment Configuration

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Database Setup

The project uses SQLite by default. The database file will be created automatically:

```bash
php artisan migrate
```

For **MySQL/PostgreSQL**, update your `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lockvault
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

Then run migrations:

```bash
php artisan migrate
```

### 5. Build Assets

```bash
npm run build
```

For development with hot-reload:

```bash
npm run dev
```

### 6. Start the Application

```bash
php artisan serve
```

Visit **http://localhost:8000** in your browser.

---

## 📖 Usage

### First Time Setup

1. **Register an Account**
   - Navigate to `/register`
   - Create your account with name, email, and password
   - Verify your email (if email verification is enabled)

2. **Access Your Vault**
   - Login at `/login`
   - You'll be redirected to your dashboard
   - Click "My Vault" in the navigation

### Managing Passwords

#### Creating a New Entry

```
1. Click "Add New Entry" button
2. Fill in the details:
   - Service Name (required): e.g., "Netflix"
   - Username/Email: your account email
   - Password (required): your password (hidden by default)
   - URL: https://netflix.com
   - Notes: Any additional information
3. Click "Save Password"
```

#### Editing an Entry

```
1. Find the entry in your vault list
2. Click "Edit" next to the entry
3. Modify any fields (password is shown for editing)
4. Click "Update Password"
```

#### Deleting an Entry

```
1. Click "Delete" next to the entry
2. Confirm the deletion in the popup
```

### Example Entry

| Field | Value |
|-------|-------|
| **Service Name** | Netflix |
| **Username** | user@example.com |
| **Password** | ••••••••••••• (encrypted) |
| **URL** | https://www.netflix.com |
| **Notes** | Premium subscription |

---

## 🔒 Security

### Encryption

LockVault uses **AES-256-CBC** encryption for all passwords:

```php
// Encryption on save
Crypt::encryptString($password)

// Decryption on retrieval
Crypt::decryptString($encrypted_password)
```

**Encryption Key**: Stored securely in `.env` file (`APP_KEY`)

> ⚠️ **Important**: Never commit your `.env` file or share your `APP_KEY`

### Authorization

LockVault implements **Laravel Policies** for robust authorization. Each vault entry is tied to a user ID, and the application enforces strict ownership:

```php
// VaultEntryPolicy.php
public function update(User $user, VaultEntry $vaultEntry): bool
{
    return $user->id === $vaultEntry->user_id;
}
```

Controller authorization:
```php
$this->authorize('update', $vault); // Automatic policy check
```

**Benefits**:
- ✅ Centralized authorization logic
- ✅ Reusable across controllers
- ✅ Easy to test and maintain
- ✅ Follows Laravel best practices

### Best Practices Implemented

✅ Passwords never stored in plain text  
✅ CSRF tokens on all state-changing requests  
✅ SQL injection prevention via Eloquent ORM  
✅ XSS protection with Blade escaping  
✅ Secure session management  
✅ HTTPS recommended for production

---

## 🧪 Testing

### Run All Tests

```bash
composer test
```

Or using PHPUnit directly:

```bash
php artisan test
```

### Test Coverage

```
✅ 30 tests, 78 assertions
✅ 100% pass rate
✅ Duration: ~1.4s
```

### Test Suites

| Suite | Tests | Coverage |
|-------|-------|----------|
| **Vault Entries** | 5 | CRUD operations, encryption, authorization |
| **Authentication** | 8 | Login, logout, registration, password reset |
| **Profile** | 5 | Profile update, email change, account deletion |
| **Authorization** | 3 | User isolation, 403 responses |

### Key Tests

**Encryption Verification**:
```php
test_user_can_create_vault_entry()
- Ensures passwords are encrypted in database
- Verifies decryption returns original password
```

**Authorization**:
```php
test_user_cannot_access_others_entries()
- Blocks edit/update/delete of other users' entries
- Returns 403 Forbidden for unauthorized access
```

---

## 🛠️ Tech Stack

### Backend
- **Framework**: Laravel 12.0
- **Language**: PHP 8.2+
- **Authentication**: Laravel Breeze
- **ORM**: Eloquent
- **Database**: SQLite / MySQL / PostgreSQL
- **Encryption**: AES-256-CBC

### Frontend
- **CSS Framework**: Tailwind CSS 3.x
- **JavaScript**: Alpine.js 3.x
- **Build Tool**: Vite 7.x
- **Icons**: Tailwind Forms

### Development
- **Testing**: PHPUnit 11.5
- **Code Style**: Laravel Pint
- **Package Manager**: Composer 2.x, NPM

---

## 📂 Project Structure

```
lockvault/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── VaultEntryController.php  # Main CRUD logic
│   └── Models/
│       ├── User.php                      # User model with vault relation
│       └── VaultEntry.php                # Vault entry model
├── database/
│   └── migrations/
│       └── 2025_11_05_165426_create_vault_entries_table.php
├── resources/
│   └── views/
│       └── vault/
│           ├── index.blade.php           # Vault list view
│           ├── create.blade.php          # Create form
│           └── edit.blade.php            # Edit form
├── routes/
│   └── web.php                           # Application routes
├── tests/
│   └── Feature/
│       └── VaultEntryTest.php            # Vault tests
└── .env.example                          # Environment template
```

---

## ⚙️ Configuration

### Environment Variables

Key configuration options in `.env`:

```env
APP_NAME=LockVault
APP_ENV=production
APP_KEY=base64:your-encryption-key-here
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=sqlite
# Or for MySQL:
# DB_CONNECTION=mysql
# DB_DATABASE=lockvault

SESSION_DRIVER=database
CACHE_STORE=database
```

### Production Deployment

1. **Set environment to production**:
   ```env
   APP_ENV=production
   APP_DEBUG=false
   ```

2. **Use HTTPS**:
   - Configure SSL certificate
   - Update `APP_URL` to https://

3. **Optimize application**:
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

4. **Use secure database**:
   - Switch from SQLite to MySQL/PostgreSQL
   - Enable database backups

---

## 🚧 Future Improvements

These features are planned for future releases:

- [x] 🔍 ~~Search and filter vault entries~~ **IMPLEMENTED** ✅
- [x] 🔑 ~~Strong password generator~~ **IMPLEMENTED** ✅
- [x] 📄 ~~Pagination for large vaults~~ **IMPLEMENTED** ✅
- [ ] 🏷️ Categories/tags for organization
- [ ] 📱 Mobile app (API endpoints)
- [ ] 📤 Import/Export functionality (CSV/JSON)
- [ ] 🔔 Password expiration alerts
- [ ] 📊 Password strength analyzer with visual feedback
- [ ] 🌐 Multi-language support
- [ ] 🎨 Dark mode theme
- [ ] 🔐 Two-factor authentication (2FA)
- [ ] 📋 Password history tracking
- [ ] 🌟 Browser extension for auto-fill


---

## 🤝 Contributing

Contributions are welcome! To contribute:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

Please ensure:
- All tests pass (`composer test`)
- Code follows Laravel conventions
- New features include tests

---

## 📄 License

This project is open-source and available under the [MIT License](LICENSE).

```
MIT License

Copyright (c) 2025 LockVault

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction...
```

---

## 👨‍💻 Author

**Dani López**
- GitHub: [@Dani1lopez](https://github.com/Dani1lopez)
- Project: [LockVault](https://github.com/Dani1lopez/lockVault)

---

## 🙏 Acknowledgments

- [Laravel Framework](https://laravel.com) - The web artisan framework
- [Laravel Breeze](https://laravel.com/docs/starter-kits) - Authentication scaffolding
- [Tailwind CSS](https://tailwindcss.com) - Utility-first CSS framework
- [Alpine.js](https://alpinejs.dev) - Lightweight JavaScript framework

---

<div align="center">

**⭐ Star this repository if you find it helpful!**

[Report Bug](https://github.com/Dani1lopez/lockVault/issues) • [Request Feature](https://github.com/Dani1lopez/lockVault/issues)

Made with ❤️ and Laravel

</div>
