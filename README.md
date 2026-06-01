# Portfolio Website

Website Portfolio pribadi yang dibangun menggunakan Laravel 12, Livewire, Filament v3, MariaDB, dan Docker.

## Deskripsi

Project ini merupakan website portfolio yang menampilkan informasi pribadi, daftar project yang pernah dikerjakan, serta form contact yang dapat digunakan pengunjung untuk mengirim pesan.

Data portfolio, project, dan contact dikelola melalui Admin Panel Filament.

---

## Fitur

### Landing Page
- Menampilkan profil developer
- Menampilkan foto profile
- Menampilkan deskripsi singkat
- Menampilkan daftar project unggulan

### Project Management
- CRUD Project menggunakan Filament
- Upload thumbnail project
- Detail project berdasarkan slug
- Menampilkan teknologi yang digunakan

### Contact Form
- Form kirim pesan
- Data tersimpan ke database
- Data dapat dilihat melalui admin panel

### Admin Panel
- Login admin
- Manajemen Portfolio
- Manajemen Project
- Manajemen Contact
- Role & Permission menggunakan Filament Shield

---

## Tech Stack

### Backend
- Laravel 12
- Livewire 3
- Filament v3

### Database
- MariaDB

### Web Server
- Nginx

### Containerization
- Docker
- Docker Compose

### Authentication & Authorization
- Filament Shield

---

## Database Structure

### portfolios

| Field | Type |
|---------|---------|
| id | bigint |
| name | string |
| title | string |
| bio | text |
| photo | string |
| github | string |
| linkedin | string |
| instagram | string |

---

### projects

| Field | Type |
|---------|---------|
| id | bigint |
| title | string |
| slug | string |
| thumbnail | string |
| tech_stack | string |
| status | string |
| description | text |

---

### contacts

| Field | Type |
|---------|---------|
| id | bigint |
| name | string |
| email | string |
| subject | string |
| message | text |

---

## Instalasi

Clone repository

```bash
git clone <repository-url>
```

Masuk ke folder project

```bash
cd uts
```

Jalankan docker

```bash
dcu
```

Jalankan migration dan seeder

```bash
dca project:init
```

---

## Menjalankan Project

Frontend:

```text
https://uts.test
```

Admin Panel:

```text
https://uts.test/admin
```

---

## Struktur Folder

```text
app/
├── Filament
├── Livewire
├── Models

database/
├── migrations
├── seeders

resources/
├── views
│   ├── livewire
│   └── layouts

routes/
└── web.php
```

---

## Screenshot

### Home Page

Menampilkan profil developer dan project unggulan.

### Projects Page

Menampilkan seluruh project yang pernah dikerjakan.

### Contact Page

Menampilkan form kontak.

### Admin Panel

Digunakan untuk mengelola data portfolio, project, dan contact.

---

## Author

Muhammad Rafi Abdul Khalid

Fullstack Laravel Developer

GitHub:
https://github.com/phymoyy-beep

LinkedIn:
https://www.linkedin.com/in/muhammad-rafi-abdul-khalid-034380413/

Instagram:
https://www.instagram.com/imphyy4