# Context Proyek DPMPTSP

## Identitas
- Nama proyek: Website Profile DPMPTSP Kabupaten Kediri
- Tujuan: company profile pemerintahan yang dilengkapi CMS ringan untuk admin
- Stack utama: Laravel 13, Blade, PostgreSQL, Laravel Storage

## Batasan V1
- Hanya ada 1 role: `admin`
- CMS v1 mencakup `menu`, `halaman`, dan `berita`
- Tidak ada page builder modular
- Tidak ada workflow approval berlapis
- Tidak ada multi-level menu bebas

## Entitas Utama
- `User`
  - akun admin untuk login ke panel admin
- `Menu`
  - mendukung menu utama dan sub-menu
  - relasi parent menggunakan `parent_id`
  - tipe menu: `page`, `news_index`, `custom_url`
- `Page`
  - halaman statis/profil berbasis rich text
  - status minimal: `draft`, `published`
- `News`
  - artikel berita berbasis rich text
  - status minimal: `draft`, `published`

## Aturan Domain
- Struktur menu maksimal 2 level
- Sub-menu hanya boleh berada di bawah menu utama
- Menu bertipe `page` wajib mengarah ke satu halaman
- Menu bertipe `news_index` mengarah ke listing berita
- Menu bertipe `custom_url` mengarah ke URL eksternal atau internal manual
- Halaman dan berita hanya tampil di publik jika status `published`
- Menu publik hanya tampil jika `is_active = true`
- Slug diisi manual oleh admin dan harus unik per entitas
- Upload media disimpan di Laravel `storage/app/public`

## Halaman Publik Inti
- `/` homepage
- `/halaman/{slug}` detail halaman statis
- `/berita` daftar berita
- `/berita/{slug}` detail berita

## Halaman Admin Inti
- `/admin/login`
- `/admin`
- `/admin/menus`
- `/admin/pages`
- `/admin/news`

## Prinsip Implementasi
- Gunakan Blade + controller klasik
- Hindari over-engineering
- CRUD harus mudah dipahami dan mudah dirawat
- Frontend publik mengikuti arah visual mockup yang disimpan di `resources/reference`
- Gambar publik lama sudah dipindahkan ke `public/images`

## Catatan AI
- Jangan menambahkan level menu ketiga tanpa perubahan requirement
- Jangan mengubah page/news menjadi block builder tanpa diskusi produk
- Pertahankan pemisahan jelas antara konten statis (`Page`) dan berita (`News`)
- Jika menambah fitur baru, prioritaskan kesederhanaan admin dan konsistensi URL
