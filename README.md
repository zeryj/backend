# Sekotsu API (Backend) — Platform Aspirasi Siswa

> **RESTful API untuk platform manajemen aspirasi siswa**, dibangun dengan **Laravel 12** dan **Laravel Sanctum** dengan fitur *role-based access control* (RBAC), *soft deletes audit trail*, manajemen berkas, serta ringkasan statistik dashboard.

🔗 **Frontend Repository:** [github.com/zeryj/NAMA-REPO-FRONTEND](https://github.com/zeryj/NAMA-REPO-FRONTEND) *(sesuaikan nama repo frontend kamu)*

---

## 🎯 Overview

Repository ini menyediakan layanan backend dan REST API untuk sistem **Sekotsu**:
- **Autentikasi & Otorisasi:** Manajemen token API menggunakan **Laravel Sanctum** dan *middleware* kustom untuk memisahkan hak akses `student` dan `admin`.
- **Manajemen Siklus Aspirasi:** Mendukung pembuatan aspirasi dalam mode `Draft` maupun `Pending`, pembaruan status (`InProgress`, `Completed`, `Rejected`), pemberian *feedback* admin, serta penghapusan bertahap (*Soft Delete* & *Force Delete*).
- **Manajemen Media & Audit:** Penyimpanan unggahan foto aspirasi serta pencatatan `deleted_by` untuk pelacakan audit data.

---

## 🛠 Tech Stack

| Layer | Technology | Version |
|-------|------------|---------|
| **Framework** | Laravel | 12.x |
| **Language** | PHP | 8.2+ |
| **API Authentication** | Laravel Sanctum | 4.x |
| **Database** | MySQL / PostgreSQL | 8+ / 15+ |

---

## 📂 Project Structure

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── AspirasiController.php        # CRUD, draft, trash & force delete aspirasi
│   │   ├── CategoryController.php        # Manajemen kategori aspirasi
│   │   ├── auth/
│   │   │   ├── authUserController.php    # Registrasi, login & logout
│   │   │   └── createUserController.php  # Pembuatan user oleh admin
│   │   └── admin/
│   │       └── AdminController.php       # Statistik dashboard & manajemen admin
│   └── Middleware/
│       └── roleMiddleware.php            # Validasi hak akses (admin | student)
├── Models/
│   ├── Aspirasi.php                      # Relasi & konfigurasi SoftDeletes
│   ├── User.php                          # HasApiTokens & role user
│   ├── Category.php
│   └── Feedback.php
database/
├── migrations/                           # Skema tabel users, aspirasi, categories, feedbacks
├── factories/
└── seeders/
routes/
└── api.php                               # Definisi seluruh route REST API
```

---

## 🗄 Database Schema

- **`users`**: `id`, `username`, `email`, `password`, `kelas`, `nis`, `role` (`student` | `admin`), `deleted_by`, `deleted_at`
- **`aspirasi`**: `id`, `title`, `deskripsi`, `foto`, `lokasi`, `id_user`, `category_id`, `status` (`Draft` | `Pending` | `InProgress` | `Completed` | `Rejected`), `deleted_by`, `deleted_at`
- **`categories`**: `id`, `name`
- **`feedbacks`**: `id`, `aspirasi_id`, `author`, `content`

---

## 🔌 API Endpoints

### Auth
| Method | Endpoint | Description | Access |
|--------|----------|-------------|--------|
| `POST` | `/api/register` | Registrasi akun siswa baru | Public |
| `POST` | `/api/login` | Login & menghasilkan token Sanctum | Public |
| `POST` | `/api/logout` | Mencabut (*revoke*) token aktif | Authenticated |
| `GET` | `/api/user` | Mengambil profil pengguna aktif | Authenticated |

### Aspirasi (Student)
| Method | Endpoint | Description | Access |
|--------|----------|-------------|--------|
| `GET` | `/api/aspirasi` | Daftar aspirasi milik siswa | Student |
| `POST` | `/api/aspirasi` | Membuat aspirasi baru (`Draft` / `Pending`) | Student |
| `PUT` | `/api/aspirasi/{id}` | Mengubah *draft* atau mempublikasikan ke `Pending` | Student |
| `DELETE` | `/api/aspirasi/{id}` | *Soft delete* aspirasi ke *trash* | Student |
| `DELETE` | `/api/aspirasi/{id}/force` | Menghapus permanen aspirasi dari *trash* | Student |
| `DELETE` | `/api/aspirasi/{id}/destroy` | Menghapus *draft* secara permanen | Student |

### Aspirasi & Feedback (Admin)
| Method | Endpoint | Description | Access |
|--------|----------|-------------|--------|
| `GET` | `/api/admin/aspirasi` | Mengambil seluruh aspirasi (filter & paginasi) | Admin |
| `PUT` | `/api/admin/aspirasi/{id}/status` | Memperbarui status tindak lanjut aspirasi | Admin |
| `POST` | `/api/admin/aspirasi/{id}/feedback` | Menambahkan tanggapan resmi pada aspirasi | Admin |

### Categories, Users & Dashboard (Admin)
| Method | Endpoint | Description | Access |
|--------|----------|-------------|--------|
| `GET` | `/api/categories` | Mengambil daftar kategori | Authenticated |
| `POST / PUT / DELETE` | `/api/categories/{id}` | Manajemen CRUD kategori | Admin |
| `GET / POST / PUT / DELETE` | `/api/admin/users/{id}` | Manajemen data pengguna & *role* | Admin |
| `GET` | `/api/admin/dashboard` | Ringkasan statistik jumlah aspirasi per status | Admin |

---

## 🚀 Getting Started

### Prerequisites
- **PHP** ≥ 8.2 & Composer
- **MySQL** ≥ 8.0 atau **PostgreSQL** ≥ 15

### Instalasi & Menjalankan di Lokal
1. **Clone repository:**
   ```bash
   git clone https://github.com/zeryj/backend.git
   cd backend
   ```

2. **Install dependencies:**
   ```bash
   composer install
   ```

3. **Konfigurasi Environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan pengaturan database (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) serta URL frontend di file `.env`:
   ```env
   APP_URL=http://localhost:8000
   FRONTEND_URL=http://localhost:3000
   SANCTUM_STATEFUL_DOMAINS=localhost:3000
   ```

4. **Migrasi Database & Symbolic Link Storage:**
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```

5. **Jalankan server API:**
   ```bash
   php artisan serve
   ```
   API akan berjalan di `http://localhost:8000`.
