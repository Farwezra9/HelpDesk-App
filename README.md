npm run dev
    Santai, bos, nggak usah ngegas. Ini teks lengkap isi file `README.md` yang tinggal kamu *copy-paste* langsung tanpa ribet:
```markdown
# Helpdesk & Ticketing System Application

Aplikasi Helpdesk dan Ticketing System berbasis web yang dirancang untuk mengelola, melacak, dan menyelesaikan laporan kendala secara efisien. Aplikasi ini dibangun menggunakan **Laravel** sebagai backend robust dan **Vue.js 3** sebagai frontend reaktif, yang dihubungkan secara *seamless* menggunakan **Inertia.js** untuk menciptakan pengalaman Full-Stack SPA (Single Page Application) tanpa perlu membangun API terpisah.

---

## 🚀 Fitur Utama

*   **Modern SPA Experience:** Navigasi antar halaman yang super cepat dan mulus tanpa *full-page reload* berkat integrasi **Inertia.js**.
*   **Manajemen Tiket (Ticketing System):** Pembuatan, pembaruan, dan pelacakan status tiket (Open, In Progress, Resolved, Closed) secara *real-time*.
*   **Multi-Role Authentication:** Pemisahan hak akses yang jelas antara **Admin**, **Agent/Staff**, dan **User/Client** menggunakan Laravel Breeze (Vue/Inertia stack).
*   **Shared State & Flash Messages:** Memanfaatkan *Inertia Shared Props* untuk menangani autentikasi global dan pesan sukses/gagal secara efisien.
*   **Dashboard Informatif:** Statistik ringkas mengenai jumlah tiket berdasarkan status dan tingkat prioritas (Low, Medium, High).
*   **UI/UX Modern:** Desain antarmuka yang bersih, responsif, dan intuitif menggunakan **Tailwind CSS**.

---

## 🛠️ Tech Stack & Arsitektur

Aplikasi ini menggunakan pendekatan **Monolith Modern**:
*   **Backend (Core & Routing):** Laravel (v11.x)
*   **Frontend (UI Components):** Vue.js 3 (Composition API)
*   **The Bridge (Data Adapter):** Inertia.js
*   **Styling:** Tailwind CSS
*   **Database:** MySQL

---

## 💻 Prasyarat (Prerequisites)

Sebelum menjalankan project ini di komputer lokal, pastikan kamu sudah menginstal:
*   PHP (>= 8.2)
*   Composer
*   Node.js & NPM
*   MySQL

---

## ⚙️ Langkah Instalasi

Ikuti langkah-langkah berikut untuk menjalankan project ini secara lokal:

### 1. Clone Repositori
```bash
git clone https://github.com/username-kamu/nama-repo-helpdesk.git
cd nama-repo-helpdesk
