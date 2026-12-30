# Passly

> Website pemesanan tiket event (olahraga, pameran, bazar, musik, seminar) yang merekomendasikan hotel terdekat dari lokasi acara.

**repositori:** https://github.com/Raflykusumaaa/Passly-kelompok-4

**Figma:** https://www.figma.com/design/EWriRj7Z0LOxr65hIh8kSV/Passly-kelompok-6?t=QrhpwCZxVtEk7Snz-1 

**Pitching** https://youtube.com/shorts/AQdQrW4Fwis?si=52DNTLXfzPWpa9UV 

**Drive** https://drive.google.com/drive/folders/1sn0l_2hBZQinY8_9hejHOlyWNnSjZEls?usp=sharing

**Mata kuliah:** Technopreneurship, Pertemuan 12 (Implementasi MVP)


## 1. Anggota Tim dan Kartu Sprint

| Anggota | Akun GitHub | Kartu Sprint | Branch | Pull Request |
|---|---|---|---|---|
| Rafly Kusuma Adisetiawan | Raflykusumaaa | Setup proyek, daftar dan detail event, checkout, Smart Journey dan Tiket Saya, pencarian hotel terdekat lewat API, tampilan (banner dan tata letak), data dan poster event | `setup-laravel`, `fitur-beranda-event`, `fitur-api-hotel`, `tampilan-lebar` | https://github.com/Raflykusumaaa/Passly-kelompok-4/pull/2 |
| Bintang Permana putra | bintangpermana1140-netizen | Uji pengguna, dokumentasi, dan papan kerja | `docs-uji-pengguna` | https://github.com/Raflykusumaaa/Passly-kelompok-6/compare/main...bintang-pembayaran-qris |
| Moh Aziz Firdiyansyah | firdiyansyahmohaziz-blip | Link hotel: tombol ke OTA dan pencatat klik (commit `e155dcc`) | `fitur-link-hotel` | https://github.com/Raflykusumaaa/Passly-kelompok-4/pull/3 |

**Sprint Goal:** Pengguna dapat memilih event, membeli tiket (simulasi), lalu melihat hotel terdekat dari lokasi event dan menyimpannya ke Tiket Saya.

---

## 2. Bentuk MVP

**Asumsi paling berisiko:** Pembeli tiket event mau melihat dan mempertimbangkan hotel terdekat lewat Passly, bukan mencarinya sendiri di tempat lain.

**Bentuk MVP yang dipilih:** MVP fungsional satu alur utama (dibangun dengan Laravel)

**Alasan:** Nilai Passly baru terlihat ketika pengguna menjalani alur sungguhan dari memilih tiket sampai melihat hotel terdekat, sehingga MVP fungsional satu alur utama paling tepat. Pemesanan hotel tidak dibuat sendiri, melainkan diarahkan ke situs reservasi (OTA), karena itu jauh lebih murah dan tetap cukup untuk menguji asumsi. Yang diukur: pengguna menyelesaikan tugas tanpa bantuan dan jumlah klik pada tombol hotel.

---

## 3. Cara Menjalankan atau Membuka MVP

**Syarat menjalankan lokal:** PHP 8.3 atau lebih baru, Composer, Git, dan koneksi internet (untuk `composer install` dan pencarian hotel).

**Atau jalankan secara lokal:**

```bash
git clone https://github.com/Raflykusumaaa/Passly-kelompok-4.git
cd Passly-kelompok-4
cd passly
composer install
cp .env.example .env   # Windows CMD: copy .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan hotels:sync
php artisan serve
# buka http://127.0.0.1:8000
```

**Prototipe Figma:** https://www.figma.com/design/EWriRj7Z0LOxr65hIh8kSV/Passly-kelompok-6?t=QrhpwCZxVtEk7Snz-1 

---

## 4. Definition of Done

Sebuah kartu dianggap Done jika:

- [v ] Kode (atau berkas desain) sudah digabung ke branch `main` lewat Pull Request
- [ v] Pull Request sudah direview oleh satu teman satu tim
- [ v] Sudah dicoba di browser dan di ponsel
- [v ] Sesuai prototipe / rancangan
- [v ] Sudah dilihat Product Owner
- [v ] Tidak ada API key atau kata sandi di kode

---

## 5. Catatan Uji Pengguna

Diuji pada 5 orang di luar tim. Tugas yang diberikan: 
Pesan tiket
Cetak tiket event
coba rekoemendasi hotel terdekat

Peneliti tidak membantu selama pengujian.

| Pengguna | Tugas | Berhasil? | Hambatan yang terlihat | Perbaikan yang direncanakan |
|---|---|---|---|---|
| P1 | Pesan tiket | Ya | tidak ada | harga awal harus mulai dari 0|
| P2 | cetak tiket event | Ya |tidak ada | tidak ada |
| P3 | coba rekoendasi hotel | Ya | tidak ada | tidak ada|

**Ringkasan:** ke 5 responden tidak ada kesulitan dalam mengoperasikan web 


## 6. Hal yang Sengaja Belum Dibuat

| Fitur | Alasan |
|---|---|
| Login akun dan riwayat pesanan lintas perangkat | Tidak diperlukan untuk menguji asumsi utama. Tiket Saya memakai session browser |
| Pembayaran sungguhan dan pemesanan hotel langsung | Butuh kerja sama penyelenggara dan hotel. Hotel diarahkan ke OTA, pembayaran tiket hanya simulasi |
| Harga per malam dan foto hotel | API pencarian hotel tidak menyediakannya. Pengguna diarahkan ke Agoda, Traveloka, dan Tiket.com lewat tombol di kartu hotel |
| Notifikasi dan panel admin | Masuk Product Backlog Sprint berikutnya |

---

## 7. Sumber Data dan Gambar

| Data | Sumber |
|---|---|
| Hotel terdekat (radius 3 km dari titik lokasi event) | OpenStreetMap lewat Overpass API, data © OpenStreetMap contributors (lisensi ODbL). Jarak dihitung dari koordinat event |
| Nama, tanggal, harga, dan poster event |  HK Fun Run 2026 https://www.instagram.com/p/Dbk-uhozF9s/?utm_source=ig_web_button_share_sheet, Malang Bersepeda 2025 https://www.instagram.com/p/DPxv8CFEir6/?utm_source=ig_web_button_share_sheet
| Foto banner Beranda (`konser.jpg`, `lari.jpg`, `pameran.jpg`) |

Poster dan foto dipakai untuk keperluan tugas kuliah non-komersial dengan mencantumkan sumbernya.

## 8. Papan kerja

Pelacakan pekerjaan tim dilakukan melalui pembagian kartu sprint, *branch*, dan *Pull Request* pada repositori [Passly-kelompok-4](https://github.com/Raflykusumaaa/Passly-kelompok-4), serta dokumentasi pendukung di [Google Drive](https://drive.google.com/drive/folders/1sn0l_2hBZQinY8_9hejHOlyWNnSjZEls?usp=sharing) dan desain di [Figma](https://www.figma.com/design/EWriRj7Z0LOxr65hIh8kSV/Passly-kelompok-6?t=QrhpwCZxVtEk7Snz-1).

### Ringkasan Status 

| Backlog (Sprint Berikutnya) | To Do | In Progress / Review | Done |
|---|---|---|---|
| • `B-01` Login akun & riwayat lintas perangkat<br>• `B-02` Pembayaran sungguhan & booking hotel langsung<br>• `B-03` Harga per malam & foto hotel<br>• `B-04` Notifikasi & panel admin | • `P-09` Perbaikan harga awal mulai dari 0 (temuan P1) | • `P-08` Finalisasi dokumentasi README, sumber gambar banner, & kelengkapan tabel uji pengguna | • `P-01` Setup proyek Laravel<br>• `P-02` Daftar & detail event<br>• `P-03` API hotel terdekat (Overpass API)<br>• `P-04` Checkout simulasi, Smart Journey & Tiket Saya<br>• `P-05` Tampilan (banner, tata letak), data & poster event<br>• `P-06` Link hotel ke OTA & pencatat klik<br>• `P-07` Uji pengguna (5 responden) |

### Daftar Kartu Sprint dan Status

| ID | Kartu / Tugas | PIC | Branch / Bukti | Status |
|---|---|---|---|---|
| `P-01` | Setup proyek Laravel | Rafly Kusuma Adisetiawan | `setup-laravel` · [PR #2](https://github.com/Raflykusumaaa/Passly-kelompok-4/pull/2) | Done |
| `P-02` | Daftar dan detail event | Rafly Kusuma Adisetiawan | `fitur-beranda-event` | Done |
| `P-03` | Pencarian hotel terdekat lewat API (Overpass API, radius 3 km) | Rafly Kusuma Adisetiawan | `fitur-api-hotel` | Done |
| `P-04` | Checkout (simulasi), Smart Journey, dan Tiket Saya | Rafly Kusuma Adisetiawan | `fitur-beranda-event` | Done |
| `P-05` | Tampilan (banner dan tata letak), data, dan poster event | Rafly Kusuma Adisetiawan | `tampilan-lebar` | Done |
| `P-06` | Link hotel: tombol arahkan ke OTA & pencatat klik | Moh Aziz Firdiyansyah | `fitur-link-hotel` (`e155dcc`) · [PR #3](https://github.com/Raflykusumaaa/Passly-kelompok-4/pull/3) | Done |
| `P-07` | Uji pengguna (5 responden di luar tim) | Bintang Permana Putra | `docs-uji-pengguna` | Done |
| `P-08` | Dokumentasi README dan papan kerja | Bintang Permana Putra | `docs-uji-pengguna` | In Progress |
| `P-09` | Perbaikan pasca uji pengguna: harga awal mulai dari 0 | Tim (area checkout) | Masukan responden P1 | To Do |
| `B-01` | Login akun dan riwayat pesanan lintas perangkat | Tim (Sprint berikutnya) | Tiket Saya saat ini pakai session browser | Backlog |
| `B-02` | Pembayaran sungguhan dan pemesanan hotel langsung | Tim (Sprint berikutnya) | Saat ini simulasi & redirect ke OTA | Backlog |
| `B-03` | Harga per malam dan foto hotel | Tim (Sprint berikutnya) | Belum tersedia dari Overpass API | Backlog |
| `B-04` | Notifikasi dan panel admin | Tim (Sprint berikutnya) | Product Backlog Sprint berikutnya | Backlog |

## 9. Bukti video pitching
Pitching berdurasi 1:40 pengambilan video dilakukan di kuliah bersama UNIMMA lt 10
https://youtube.com/shorts/AQdQrW4Fwis?si=52DNTLXfzPWpa9UV 

## 10. Akses Dosen

Akun `sugacode` sudah diundang sebagai collaborator pada repositori ini.
