# Laravel Research Project

## About This Project:

This repository contains our week-long research project exploring Laravel, a modern PHP framework. As part of our software development bootcamp, our team researched Laravel's documentation, built a working demo, and prepared a presentation to help other students understand and use this powerful framework.

## Team Members: Nene, Dylan, and Rory

## Project Duration: 1 week

## Presentation Time: 5 minutes

-------------------------------------------------------------------------------------------------------------------------------------------------------------------------

## What is Laravel?

Laravel is an elegant, open-source PHP framework designed to make web development enjoyable and creative. Created by Taylor Otwell in 2011, it follows the Model-View-Controller (MVC) architectural pattern and emphasizes clean, expressive syntax.

With over 11 million GitHub stars and ranking as the #1 PHP framework, Laravel has become the go-to choice for modern PHP development.

-------------------------------------------------------------------------------------------------------------------------------------------------------------------------

## Prerequisites

Before installing Laravel, ensure you have the following installed on your system:

### Required Software

- **PHP 8.1 or higher**
  - Check your version: `php -v`
  - Laravel requires modern PHP features and syntax

- **Composer** (Dependency Manager)
  - Download from: [getcomposer.org](https://getcomposer.org)
  - Composer manages all of Laravel's dependencies and packages

- **Node.js & NPM** (For Asset Compilation)
  - Download from: [nodejs.org](https://nodejs.org)
  - Required for compiling CSS/JavaScript assets with tools like Vite

### Optional (Recommended)

- A local development environment like **XAMPP**, **MAMP**, or **Laravel Valet**
- A code editor like **VS Code**
-**Git** for version control

## Vs Code Extentions useful to have:
**CORE:**
-PHP All-in-One 
-PHP Intelephense
-Laravel Blade Snippets
-Laravel Blade formatter
-Laravel Extra Intellisense
-Prettier 

**NICE TO HAVE:**
-Laravel goto view
-Laravel go-to-components
-Auto Rename Tag
-Highlight Matching Tag
-IntelliSense for CSS class names in HTML
-TailwindCSS IntelliSense
-EditorConfig for VS Code

**ADDITIONAL:**
-Laravel Artisan
-Laravel Snippets
-Laravel Blade Wrapper

-------------------------------------------------------------------------------------------------------------------------------------------------------------------------

## Installation
Create a New Laravel Project

**Option 1:** Standard Installation (All Platforms)
Open your terminal and run:

*bash*
composer create-project laravel/laravel my-app
This command creates a new Laravel project in a folder called my-app.

**Option 2:** Using Laravel Installer
You can also install the Laravel installer globally:

*bash* 
composer global require laravel/installer
laravel new my-app

Navigate to Your Project:
*bash* 
cd my-app

Start the Development Server:
*bash*
php artisan serve
Your Laravel application will now be running at[](http://localhost:8000)

### Platform-Specific Notes
Windows (Native)
If you're running PHP natively on Windows:

Use Command Prompt or PowerShell (not Git Bash for Artisan commands)
Check PHP is in PATH:

*cmd*
php -v
composer -v

```Common issue: If php artisan serve fails, try:```

*cmd*
php -S localhost:8000 -t public

**File permissions: Usually not an issue on Windows, but if you have problems with storage/cache folders, run as Administrator**

Recommended for Windows:
 Use WSL2 (see below) for a better Laravel development experience.

WSL (Windows Subsystem for Linux) - Recommended for Windows Users
WSL2 provides a full Linux environment on Windows and is the preferred way to run Laravel on Windows.

1. Install WSL2 (if not already installed):

*powershell*
wsl --install
This installs Ubuntu by default. Restart your computer.

2. Open Ubuntu terminal from Start menu
3. Install PHP, Composer, and dependencies in WSL:

*bash*
   sudo apt update
   sudo apt install php php-cli php-mbstring php-xml php-curl unzip
   
   # Install Composer
   cd ~
   curl -sS https://getcomposer.org/installer -o composer-setup.php
   sudo php composer-setup.php --install-dir=/usr/local/bin --filename=composer

### Create your Laravel project inside WSL:

*bash*
   cd ~
   composer create-project laravel/laravel my-app
   cd my-app
   php artisan serve

Access from Windows browser[](http://localhost:8000)

## WSL Pro Tips:

Store your Laravel projects in the Linux filesystem (~/projects/), not Windows (/mnt/c/)

This avoids file permission issues and is much faster

Use VS Code with the "Remote - WSL" extension to edit files

Your WSL files are accessible in Windows at \\wsl$\Ubuntu\home\yourusername\

### macOS
Laravel works great on macOS! You can use:

1. Homebrew to install PHP:

*bash*   
brew install php composer

Laravel Valet (optional but excellent):

*bash*   
composer global require laravel/valet
   valet install
   
   # In your projects directory:
   valet park

Now my-app.test automatically works for any Laravel project in that folder!

# Linux (Ubuntu/Debian)

*bash*
# Install PHP and required extensions
sudo apt update
sudo apt install php php-cli php-mbstring php-xml php-curl php-zip unzip

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Create Laravel project
composer create-project laravel/laravel my-app

-------------------------------------------------------------------------------------------------------------------------------------------------------------------------

## Key Features We Explored

### 1. Eloquent ORM (Object-Relational Mapping)

Eloquent is Laravel's beautiful implementation of the Active Record pattern for working with your database.

**What does ORM mean?**
- **O**bject-**R**elational **M**apping
- Translates database rows into PHP objects
- Translates database tables into PHP classes

**Instead of writing raw SQL:**
```sql
SELECT * FROM users WHERE id = 1;
INSERT INTO users (name, email) VALUES ('Alice', 'alice@example.com');
```

**You write clean PHP:**
```php
$user = User::find(1);

User::create([
    'name' => 'Alice',
    'email' => 'alice@example.com'
]);
```

**Why it's powerful:**
- Type-safe database interactions
- Automatic protection against SQL injection
- Relationships between models are simple and intuitive
- Query builder for complex database operations

### 2. Routing

Laravel makes routing incredibly simple and readable. Routes define how your application responds to HTTP requests.

**Example:**
```php
Route::get('/users', function () {
    return User::all();
});
```

This single line creates a route that returns all users when you visit `/users`.

**Key routing features:**
- RESTful resource routing
- Route parameters
- Named routes for easy URL generation
- Route groups for middleware and prefixes

### 3. Blade Templates

Blade is Laravel's powerful, elegant templating engine that makes it easy to create reusable layouts and components.

**Example layout (layout.blade.php):**
```php
@props(['title' => 'Learning Laravel'])

<!DOCTYPE html>
<html>
<head>
    <title>{{ $title }}</title>
</head>
<body>
    <main>
        {{ $slot }}
    </main>
</body>
</html>
```

**Why Blade is great:**
- Clean, readable syntax
- Template inheritance (extend layouts)
- Components and slots for reusability
- Automatic XSS protection with `{{ }}` syntax
- Mix PHP logic with HTML seamlessly

### 4. Other Notable Features

- **Artisan CLI:** Powerful command-line tool for scaffolding code and running tasks
- **Built-in Security:** CSRF protection, SQL injection prevention, XSS protection
- **Package Ecosystem:** Thousands of packages available via Composer
- **Authentication:** Built-in user authentication scaffolding
- **Database Migrations:** Version control for your database schema

-------------------------------------------------------------------------------------------------------------------------------------------------------------------------

## Use Cases

Laravel is perfect for:

- **Web Applications:** Full-stack apps with Blade templating or modern frontends (Vue, React)
- **RESTful APIs:** Build robust APIs with built-in authentication and rate limiting
- **E-commerce Platforms:** Shopping carts, payment gateways, inventory management
- **SaaS Products:** Multi-tenant applications with subscription billing
- **Content Management Systems:** Custom CMS solutions
- **Microservices:** Lightweight APIs and services

-------------------------------------------------------------------------------------------------------------------------------------------------------------------------

## Our Demo

...

-------------------------------------------------------------------------------------------------------------------------------------------------------------------------

## Team Contributions

### Rory
- Deep-dived into Eloquent ORM and database interactions
- Created the ORM demonstration code and examples for the presentation
- Researched Laravel's routing system and created routing examples
- Developed the installation guide and prerequisites documentation
- Set up the README structure


### Nene
- General project management 
- Coordinated team meetings and task distribution via Trello 
- Designed presentation slides covering 
→intro/agenda
→about/installation & setup
→size & structure
→database setup
- Individual deep dive on Laravel setup, debugging setup, extensions and tools, and documentation project README

### Dylan
- Investigated Blade templating engine and component system
- Built the demo application's frontend using Blade / routing ect .. 
-


**Collaboration Tools Used:**
- **Trello:** For task management and progress tracking
- **Git/GitHub:** ...
- **Discord:** For daily standups and quick communications
- **Pair Programming Sessions:** ...

-------------------------------------------------------------------------------------------------------------------------------------------------------------------------

## Reflections

### Rory
Since I had no prior experience with PHP, working with Laravel’s documentation was especially eye-opening. The documentation is very well-structured and beginner-friendly, which made learning both the framework and the language much more manageable. At first, the MVC pattern felt abstract, but seeing how Laravel applies it in a clear and consistent way helped the concept make sense. I really enjoyed using features like the ORM and Blade templates, and overall the framework felt intuitive even as a newcomer to PHP. The routing system was particularly impressive and much easier to understand than I expected. This project showed me how important good documentation is and how choosing the right framework can greatly improve the developer experience. If I were to do this project again, I would spend more time exploring the Artisan CLI commands, as they seem like powerful tools for increasing productivity.

### Nene
Though I found it a very different style of work I haven’t done in a while so some difficulty with the abstract style of assignment. 
My ability to independently dive into a topic and discern the most useful resources have sharpened significantly. Laravel is a very intuitive piece of kit that I could see myself working with in the future.
Post-course, it may well be something I add to my upskill to-do list. Day 1 housekeeping proved instrumental e.g. setting up Trello, group chat and daily schedule/ground rules to ensure that role transitions went smoothly during my absence for half a day. Great collaboration on shared vision, fluidity in the sharing of information, frequent check-ins  and constant communication made it a positive experience and would be happy to be part of this team again in the future.

### Dylan
...

### As a Team
...

-------------------------------------------------------------------------------------------------------------------------------------------------------------------------

## Resources & Further Learning

### Official Documentation
- **Laravel Docs:** [laravel.com/docs](https://laravel.com/docs) - Comprehensive and well-organized
- **Laravel API:** [laravel.com/api](https://laravel.com/api) - Complete API reference

### Video Tutorials
- **Laracasts:** [laracasts.com](https://laracasts.com) - High-quality video tutorials by Jeffrey Way
- **Laravel Bootcamp:** [bootcamp.laravel.com](https://bootcamp.laravel.com) - Official interactive tutorial

### Community & Support
- **Laravel News:** [laravel-news.com](https://laravel-news.com) - Latest updates and articles
- **Laracasts Forum:** [laracasts.com/discuss](https://laracasts.com/discuss) - Active community discussions
- **Laravel Discord:** Community chat for real-time help

### Package Discovery
- **Packagist:** [packagist.org](https://packagist.org) - Find Laravel packages
- **Spatie Packages:** [spatie.be/open-source](https://spatie.be/open-source) - High-quality Laravel packages


-------------------------------------------------------------------------------------------------------------------------------------------------------------------------

## Documentation Quality Comparison

Throughout our research, we compared documentation from multiple sources:

### Laravel Official Docs ⭐⭐⭐⭐⭐
**Strengths:**
- Extremely well-organized with clear navigation
- Practical, copy-paste examples for every feature
- Assumes appropriate skill level without being condescending
- Regularly updated with each Laravel version

**Areas for Improvement:**
- Some advanced topics could use more detailed explanations
- Would benefit from more real-world application examples

### Laracasts ⭐⭐⭐⭐
**Strengths:**
- Video format makes complex topics easier to digest
- Engaging teaching style with personality
- Active community for questions

**Considerations:**
- Requires subscription for full access
- Can be time-consuming compared to reading docs

### Stack Overflow & Community Resources ⭐⭐⭐
**Strengths:**
- Real-world problem-solving
- Multiple approaches to same problems

**Considerations:**
- Quality varies significantly
- Solutions may be outdated
- Need to verify Laravel version compatibility

-------------------------------------------------------------------------------------------------------------------------------------------------------------------------

# License

This project is for educational purposes as part of our development bootcamp.

-------------------------------------------------------------------------------------------------------------------------------------------------------------------------

## Acknowledgments

- **Taylor Otwell** - For creating Laravel
- **Our Instructors** - For guidance and support
- **Laravel Community** - For excellent documentation and resources


-------------------------------------------------------------------------------------------------------------------------------------------------------------------------

**Questions?** Feel free to reach out to any of us or check the resources section above.

**Presentation Date:** 06/02/2026


DOCUMENTATION / REFLECTION END


----------------------------------------------------------------------------------------------------------------------------------------------------------------------------

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
