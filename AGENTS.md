# PPDB Online — Agent Guide

## Stack
- **Laravel 12** (PHP ^8.2, `laravel/framework ^12.0`)
- **Tailwind CSS v4** + **Vite 6** (via `@tailwindcss/vite`, `laravel-vite-plugin`)
- **MySQL** via XAMPP (database `ppdb_online`, root tanpa password)
- **PHPUnit 11** for testing
- **Laravel Pint** for PHP linting

## Auth — Dual Guard Custom (no Breeze/Jetstream)
Two separate guards in `config/auth.php`:
- `siswa` → model `App\Models\Siswa` (extends `Authenticatable`, table `siswa`, PK `id_siswa`)
- `admin` → model `App\Models\Admin` (extends `Authenticatable` — fixed from `Model`)

Middleware aliases registered in `bootstrap/app.php`:
- `auth.siswa` → `EnsureUserIsSiswa`
- `auth.admin` → `EnsureUserIsAdmin`
- Guest route group also applies `RedirectIfAuthenticated` middleware

### Routes (`routes/web.php`)

| URL | Method | Middleware |
|---|---|---|
| `/login` | GET/POST | guest + RedirectIfAuthenticated |
| `/siswa/register` | GET/POST | guest + RedirectIfAuthenticated |
| `/siswa/dashboard` | GET | `auth.siswa` |
| `/siswa/logout` | POST | `auth.siswa` |
| `/admin/dashboard` | GET | `auth.admin` |
| `/admin/logout` | POST | `auth.admin` |
| `/admin/soal` | GET/POST | `auth.admin` |
| `/admin/soal/create` | GET/POST | `auth.admin` |
| `/admin/soal/{id}/edit` | GET/POST | `auth.admin` |
| `/admin/soal/{id}/delete` | POST | `auth.admin` |
| `/admin/pengaturan` | GET/POST | `auth.admin` |
| `/admin/ranking` | GET | `auth.admin` |
| `/admin/ranking/{id}/luluskan` | POST | `auth.admin` |
| `/admin/ranking/{id}/tidak-luluskan` | POST | `auth.admin` |
| `/siswa/ujian` | GET | `auth.siswa` + approved |
| `/siswa/ujian/mulai` | POST | `auth.siswa` + approved |
| `/siswa/ujian/navigasi` | POST | `auth.siswa` + approved |
| `/siswa/ujian/jawab` | POST | `auth.siswa` + approved |
| `/siswa/ujian/selesai` | POST | `auth.siswa` + approved |

Unified login via `LoginController` — detects admin vs siswa by email.

## Database Schema
11 migrations — all tables use `bigIncrements` PKs, foreign keys with `onDelete('cascade')`:

| Table | PK | Key fields |
|---|---|---|
| `siswa` | `id_siswa` | `NIK` (unique, 16 chars), `email` (unique), `data_orangtua` (JSON) |
| `admin` | `id_admin` | `email` (unique) |
| `soal` | `id_soal` | `pertanyaan`, `opsi_a..d`, `kunci_jawaban` |
| `pendaftaran` | `id_pendaftaran` | `id_siswa` (FK), `status_verifikasi` (enum: pending/approved/rejected) |
| `ujian` | `id_ujian` | `id_siswa` (FK), `durasi`, `urutan_soal` (JSON), `soal_aktif` (int, default 0), `status_ujian` (enum: belum_mulai/sedang_berjalan/selesai) |
| `jawaban` | `id_jawaban` | `id_siswa`, `id_soal`, `id_ujian`, `id_pendaftaran`, `jawaban_dipilih` |
| `hasil_ujian` | `id_hasil` | `id_siswa` (FK), `nilai_akhir`, `status_kelulusan` (enum: lulus/tidak_lulus/menunggu) |
| `pengaturan` | `id` | `key` (unique), `value` |
| `cache`, `jobs`, `sessions` | — | default Laravel |

### Model relationships
- `Siswa` hasOne `Pendaftaran`, hasMany `Ujian` & `Jawaban`, hasOne `HasilUjian`
- `Pendaftaran` belongsTo `Siswa`, hasMany `Jawaban`
- `Ujian` belongsTo `Siswa`, hasMany `Jawaban`, hasOne `HasilUjian`; casts `urutan_soal` as `array`
- `Soal` hasMany `Jawaban`
- `Jawaban` belongsTo `Siswa`/`Soal`/`Ujian`/`Pendaftaran`
- `HasilUjian` belongsTo `Siswa`
- `Pengaturan` simple key-value model (no relationships)
- `data_orangtua` is JSON cast to `array` in Siswa model

## Controllers
- `App\Http\Controllers\Auth\LoginController` — unified login (detect admin/siswa by email)
- `App\Http\Controllers\Auth\SiswaRegisterController` — student registration
- `App\Http\Controllers\Dashboard\AdminController` — admin dashboard, verifikasi pendaftaran, ranking (search & sort), luluskan/tidak-luluskan
- `App\Http\Controllers\Dashboard\SiswaController` — student dashboard
- `App\Http\Controllers\Ujian\UjianController` — exam: mulai (shuffle & store urutan_soal), index (render current soal), navigasi (next/prev/ke), jawab (auto-save), selesai (grade & set menunggu)
- `App\Http\Controllers\Admin\SoalController` — admin CRUD for soal (index, create, edit, delete)
- `App\Http\Controllers\Admin\PengaturanController` — admin settings (durasi ujian, nama_sekolah)

## Default Seeder Credentials (`php artisan db:seed`)
| Role | Email | Password | Status |
|---|---|---|---|
| Admin | admin@ppdb.test | password | — |
| Budi | budi@ppdb.test | password | approved, ujian selesai, menunggu |
| Siti | siti@ppdb.test | password | pending |
| Ahmad | ahmad@ppdb.test | password | rejected |

Seeder creates 1 admin, 3 siswa, 1 pendaftaran (approved), 10 soal, 1 ujian (selesai), 1 hasil_ujian.

## Exam Flow
1. Admin sets durasi ujian via `/admin/pengaturan` (default 120 min)
2. Approved student visits `/siswa/ujian` → clicks "Mulai Ujian"
3. `mulai()` shuffles all `soal` IDs, stores as JSON in `urutan_soal`, creates Ujian record
4. Exam view loads ALL soal data client-side but renders one at a time
5. Right sidebar shows question number grid (color-coded: blue=active, green=answered, grey=unanswered)
6. Clicking a radio button auto-saves via fetch POST to `/siswa/ujian/jawab`
7. Next/Prev buttons or sidebar clicks navigate via POST to `/siswa/ujian/navigasi`
8. Arrow keys (← →) also navigate
9. Timer counts down from `durasi` minutes; auto-submits via fetch when expired
10. `selesai()` grades all answers, stores `nilai_akhir` with `status_kelulusan = 'menunggu'`
11. Admin reviews ranking at `/admin/ranking`, clicks Luluskan/Tolak

## Key Decisions
- **Unified login** via `/login` — no separate `/siswa/login` and `/admin/login`
- **Admin determines pass/fail** — system only calculates `nilai_akhir`, sets `menunggu`
- **Random question order** shuffled per-student when exam starts, stored in `urutan_soal`
- **One question at a time** — all data loaded client-side for instant navigation; server tracks `soal_aktif` position
- **Timer uses Unix timestamp** to avoid browser timezone issues
- **`guest` middleware removed** from login routes; `RedirectIfAuthenticated` checks both guards

## Commands

```bash
# Dev server (all in one: serve + queue + pail + Vite)
composer dev

# Individual
php artisan serve
cmd /c npm run dev    (PowerShell blocks npm.ps1)
php artisan queue:listen --tries=1

# Tests (DB defaults to MySQL — sqlite :memory: is COMMENTED OUT in phpunit.xml)
php artisan test
./vendor/bin/phpunit                     # all tests
./vendor/bin/phpunit tests/Unit          # unit only
./vendor/bin/phpunit tests/Feature       # feature only
./vendor/bin/phpunit --filter=test_name  # single test

# Linting
./vendor/bin/pint

# Database
php artisan migrate
php artisan db:seed
php artisan make:migration
```

## Dev Setup
- Copy `.env.example` → `.env`, then `php artisan key:generate` if starting fresh
- Database `ppdb_online` must exist (MySQL via XAMPP)
- No Docker/Sail — `php artisan serve` is sufficient

## Conventions
- EditorConfig: 4-space indent for PHP/JS/CSS, 2-space for YAML, LF endings
- PSR-4: `App\` → `app/`, `Database\Factories\` → `database/factories/`, `Database\Seeders\` → `database/seeders/`, `Tests\` → `tests/`
- Use `RefreshDatabase` (or `DatabaseTransactions`) in feature tests that touch DB
