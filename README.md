# Garuda-Hub (Laravel)

Refactoring dari prototipe PHP Native ("spaghetti code") menjadi aplikasi **Laravel 13** dengan arsitektur **MVC** dan **Eloquent ORM**. Garuda-Hub adalah platform lelang proyek IT: klien memasang proyek, developer mengajukan penawaran, lalu klien memilih pemenang.

Mahasiswa: Veronika Nazwa Azzahra, NIM 252410102089

## Fitur
- Daftar, login, dan logout (peran: client, developer, admin)
- CRUD proyek (hanya pemilik; admin boleh menghapus)
- Penawaran: satu developer satu penawaran per proyek
- Pemilihan pemenang dalam satu transaksi database
- Dasbor per peran dan panel admin (ubah peran, hapus user)

## Arsitektur
| Legacy (index.php) | Laravel |
|---|---|
| Fungsi `page_*` | Controller (`AuthController`, `ProjectController`, `BidController`, `DashboardController`, `AdminController`) |
| Query mysqli manual | Model Eloquent (`User`, `Project`, `Bid`) |
| HTML campur PHP | View Blade (`resources/views`) |
| `csrf_field()`, `e()` | `@csrf`, `{{ }}` (otomatis di-escape) |
| Cek peran manual | Policy (`ProjectPolicy`, `UserPolicy`) |

## Skema database
Lihat [docs/database-design.md](docs/database-design.md) untuk ERD dan daftar perbaikan dari skema legacy (misalnya `is_winner` diganti `bids.status`).

## Cara menjalankan
1. `composer install`
2. `copy .env.example .env`
3. `php artisan key:generate`
4. Buat database MySQL `garuda_hub`, lalu atur `DB_CONNECTION=mysql`, `DB_DATABASE=garuda_hub`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`
5. `php artisan migrate:fresh --seed`
6. `php artisan serve`, lalu buka http://127.0.0.1:8000

## Akun demo (password: `password`)
| Peran | Email |
|---|---|
| Admin | admin@example.com |
| Klien | budi@example.com, siti@example.com, agus@example.com |
| Developer | dewi@example.com, eko@example.com, fitri@example.com, gilang@example.com |

## Riwayat pengerjaan
Dikerjakan bertahap dengan Git: migration, model, seeder, autentikasi, CRUD proyek, lelang, dasbor dan admin, dokumentasi.
