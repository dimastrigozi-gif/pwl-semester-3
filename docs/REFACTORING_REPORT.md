# Laporan Refactoring Tahap 2

Tanggal: 17 Desember 2026
Branch: `refactor-tahap-2`
Checkpoint: commit `checkpoint sebelum refactoring tahap 2` (mempertahankan perubahan lokal yang sudah ada sebelum refactoring).

## 1. Kondisi Awal

- Laravel 13.42.0, PHP 8.3, Blade, Tailwind CDN, tanpa package.json/Vite.
- Route: 51 route (`php artisan route:list --except-vendor`).
- Test awal: 10 passed (39 assertions) pada `ArenaHubRefactorSmokeTest`, `ExampleTest` Feature & Unit.
- Controller besar yang ditemukan:
  - `PageController.php` 1.129 baris (publik + auth + admin + peserta).
  - `OrganizerController.php` 345 baris.
  - `AdminController.php` 299 baris.
  - `AuthController.php` 169 baris.
- Closure besar di `TournamentRoutes/web.php` berisi data statis premium dan demo.
- File temporary di root: `_tmp_list.php`, `_tmp_roles.php`, `_tmp_search.php`, `_tmp_tinker.php`, `dbcheck.php`, `role`.
- Folder kosong di beberapa lokasi `app/`.
- Akun demo: `admin@arenahub.id`, `organizer@arenahub.id`, `budi.santoso@email.com` (semua password `password` sesuai seeder; tidak diubah).

## 2. File yang Dipindahkan / Dipecah / Diganti Nama

| Jenis | Detail |
|---|---|
| Dipindahkan | Logika halaman publik dari `PageController` ke modul `PublicPages` (controller + route). |
| Dipindahkan | Logika paket penyelenggara dari `PageController` ke `OrganizerPackageController`. |
| Dipindahkan | Route aksi match dari `OrganizerController` ke `OrganizerMatchController`; route tetap di `Matches/Routes/web.php`. |
| Dipindahkan | Data statis premium/demo dari closure route ke `StaticTournamentCatalogService`. |
| Dipecah | `PageController` -> controller publik, auth, admin, dan peserta baru. |
| Dipecah | `OrganizerController` -> 5 controller role penyelenggara. |
| Dipecah | `AdminController` -> 7 controller admin. |
| Dipecah | `AuthController` -> `AuthController`, `SignUpController`, `DemoSuperAdminController`. |
| Ditulis ulang | Logika controller dipindah ke service domain/khusus role dan Form Request. |

Daftar lengkap ada di `docs/FILE_MAPPING.md`.

## 3. File yang Dihapus

| File | Alasan |
|---|---|
| `_tmp_list.php` | Script temporary dengan import model lama, tidak dipakai. |
| `_tmp_roles.php` | Script debug role temporary. |
| `_tmp_search.php` | Script pencarian database temporary. |
| `_tmp_tinker.php` | Script debug tinker temporary. |
| `dbcheck.php` | Script cek user temporary. |
| `role` | Output error artisan, bukan kode aplikasi. |
| `PageController.php`, `OrganizerController.php`, `AdminController.php`, `Tournaments/Routes/web.php` | Sudah digantikan file baru; seluruh referensi diperbarui. |
| Folder kosong di `app/` | Tidak berisi file dan tidak diperlukan. |

Tidak ada migration, seeder, factory, view, model domain, konfigurasi Laravel, `.env`, atau data database yang dihapus.

## 4. Namespace Baru

| Namespace | Lokasi |
|---|---|
| `App\Modules\PublicPages\Controllers\*` | `app/Modules/PublicPages/Controllers` |
| `App\Modules\PublicPages\Routes` | `app/Modules/PublicPages/Routes/web.php` |
| `App\Modules\Games\Services\GameCatalog` | `app/Modules/Games/Services/GameCatalog.php` |
| `App\Modules\Notifications\Services\NotificationService` | `app/Modules/Notifications/Services/NotificationService.php` |
| `App\Modules\Admin\Controllers\*` | 7 controller admin baru |
| `App\Modules\Admin\Services\*` | 5 service admin baru |
| `App\Modules\Organizers\Controllers\*` | 5 controller organizer baru |
| `App\Modules\Organizers\Requests\*` | 4 Form Request organizer |
| `App\Modules\Organizers\Services\OrganizerDashboardService` | service dashboard organizer |
| `App\Modules\Participants\Controllers\*` | 6 controller peserta baru |
| `App\Modules\Participants\Services\*` | 2 service peserta baru |
| `App\Modules\Tournaments\Services\TournamentCatalogService` | katalog turnamen publik |
| `App\Modules\Tournaments\Services\StaticTournamentCatalogService` | katalog statis premium/demo |
| `App\Modules\Tournaments\Services\TournamentService` | logika buat/mulai turnamen |
| `App\Modules\Authentication\Services\AuthService` | logika autentikasi |
| `App\Modules\Authentication\Requests\{SignInRequest,SignUpRequest}` | Form Request auth |

Namespace model domain, `App\Modules\*\Models`, dan `App\Shared\*` tidak berubah dari tahap 1.

## 5. Route yang Diperiksa

`php artisan route:list --except-vendor` menunjukkan 51 route (jumlah sama dengan kondisi awal). Perubahan hanya pada controller yang menangani route; URL, HTTP method, dan route name dipertahankan.

Route penting yang diverifikasi:
- Publik: `/`, `/daftar-turnamen`, `/turnamen`, `/cari-turnamen`, `/tentang`, `/paket-penyelenggara`, `/turnamen/{id}`, `/turnamen/{slug}`, `/tournaments/{slug}`.
- Auth: `/login`, `/signin`, `/signup`, `/logout`, `/masuk-superadmin`.
- Peserta: `/dashboard`, `/dashboard/peserta`, `/dashboard/peserta/notifikasi/read`, `/profil`, `/pengaturan`, `/turnamen-saya`, `/jadwal`, `/turnamen/{id}/daftar`, `/turnamen/{id}/bayar`.
- Penyelenggara: `/dashboard/penyelenggara`, `/organizer/dashboard`, `/organizer/turnamen-saya`, `/organizer/buat-turnamen`, `/organizer/status-pembayaran`, `/organizer/turnamen/{id}/bracket`, `/organizer/turnamen/{id}/mulai`, `/organizer/match/{match}/room`, `/organizer/match/{match}/winner`.
- Admin: seluruh `/dashboard/admin*` termasuk verifikasi dan pencairan.
- API: `GET /api/tournaments`, `GET /api/tournaments/{id}`.

## 6. Pengujian

Perintah yang dijalankan:
```bash
composer dump-autoload
php artisan optimize:clear
php artisan route:list --except-vendor
php -l (seluruh file PHP di app/)
php artisan test
```

Hasil:
- PHP syntax check: tidak ada parse/fatal error.
- Test: **16 passed (102 assertions)**.
  - `ArenaHubRefactorSmokeTest`: 8 test lama tetap pass.
  - `RefactorTahap2SmokeTest`: 6 test regresi baru untuk semua halaman publik, auth, peserta, penyelenggara, admin, proteksi role, bracket, room, laporan pemenang, mulai turnamen, verifikasi admin, dan pencairan escrow.
  - `ExampleTest` Feature & Unit: pass.
- `php artisan serve` diuji pada port sementara `8765`; HTTP check mengembalikan `200` untuk `/`, `/daftar-turnamen`, `/cari-turnamen`, `/tentang`, `/paket-penyelenggara`, `/signin`, `/signup`, dan `/api/tournaments`.
- Log `storage/logs/laravel.log` tidak menemukan error baru setelah refactoring; error `Class "App\Models\User" not found` yang ada di log berasal dari timestamp 16 Desember 2026 sebelum tahap 2.

Catatan pengujian:
- Browser automation tidak tersedia di environment ini; rendering halaman diuji lewat Laravel feature test (Blade dirender) dan HTTP request ke server lokal untuk halaman publik.
- `npm run build` tidak dijalankan karena project tidak memakai Vite/package.json.

## 7. Kendala dan Hal yang Belum Selesai

- Tidak ada browser automation sehingga pengujian visual interaksi JavaScript (modal, dropdown, dsb.) belum diuji otomatis; disarankan cek manual di Chrome.
- `AdminReportService` masih mempertahankan fallback angka demo lama dan query `DB::table('matches')` yang dibungkus try/catch seperti perilaku sebelumnya. Perbaikan nama tabel (`tournament_matches`) dapat dilakukan terpisah bila angka laporan riil diinginkan; tidak diubah agar tidak mengubah perilaku fitur di luar lingkup refactoring.
- Akun demo `budi.santoso@email.com` tetap memiliki role ganda `peserta` + `organizer` sesuai seeder lama; tidak diubah karena instruksi mempertahankan data demo.
- View sengaja tidak dipindahkan pada tahap 2 karena sudah terpisah per role dan untuk mencegah risiko regresi tampilan. Jika ingin subfolder lebih dalam di dalam `pages/peserta`, dapat dilakukan bertahap dengan update seluruh referensi `view()`.
