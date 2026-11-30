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

## Marketplace UMKM

KREVA menyediakan katalog produk UMKM dan pengelolaan produk untuk penjual.

- Daftar melalui `/register` sebagai **Pembeli UMKM** atau **Penjual UMKM**.
- Pembeli dapat melihat produk terbaru di beranda, mencari produk di `/marketplace`, mengelola keranjang di `/cart`, dan checkout ke `/checkout` untuk membuat pesanan berstatus menunggu konfirmasi.
- Penjual dapat mengelola produk sendiri di `/seller/products`; produk yang tersedia otomatis tampil di beranda dan katalog.
- Dari halaman detail setiap produk, pembeli dapat bertanya kepada asisten AI berdasarkan informasi produk tersebut atau mengirim pesan langsung ke penjual. Atur `OPENAI_API_KEY` dan (opsional) `OPENAI_MODEL` di `.env`. Informasi produk dan isi percakapan AI dikirim ke OpenAI; jangan masukkan informasi rahasia ke data produk atau chat.
- Atur koneksi database melalui variabel `DB_*` di `.env`, lalu jalankan `php artisan migrate` untuk membuat skema akun dan produk. Di Railway, hubungkan host dan kredensial MySQL internal ke variabel `MYSQLHOST`, `MYSQLPORT`, `MYSQLDATABASE`, `MYSQLUSER`, dan `MYSQLPASSWORD` pada layanan aplikasi; konfigurasi memprioritaskan variabel ini jika tersedia.
- Untuk menyiapkan dua akun admin, isi `KREVA_ADMIN_1_NAME`, `KREVA_ADMIN_1_EMAIL`, `KREVA_ADMIN_1_PASSWORD`, dan variabel `_2_` pasangannya di `.env` dengan username/email unik dan password minimal 12 karakter. Jalankan `php artisan db:seed --class=AdminAccountSeeder`; login melalui pilihan **Admin** di `/login`. Password tidak disimpan di source code.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
