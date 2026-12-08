# Rangkuman Revisi — Bahasa Sederhana

Dokumen ini menjelaskan perubahan terbaru aplikasi HOLIC Barbershop dengan bahasa sehari-hari, tanpa istilah teknis. Cocok dibaca pemilik usaha, petugas loket, atau siapa pun yang ingin tahu "apa yang berubah dan kenapa".

---

## 1. Antrean yang terlewat tidak langsung hangus

Dulu, kalau petugas menekan **Lewati** (atau pelanggan tidak datang dalam 5 menit setelah dipanggil), nomor antreannya langsung mati.

Sekarang nomor itu **masih disimpan selama 60 menit**. Pelanggan bisa datang lagi ke loket dan **scan QR** untuk menghidupkan kembali nomor yang sama. Kalau sampai batas waktu tidak scan, baru nomor tersebut hangus.

Batas 60 menit itu **tidak boleh melewati jam tutup**. Contoh: cabang tutup 21.00 dan layanan yang dipilih 30 menit, maka paling lambat scan ulang sekitar 20.30. Kalau sudah lewat, nomor langsung hangus.

## 2. Setelah scan ulang, pelanggan dipanggil lebih dulu

- Kalau barber sedang **kosong**, pelanggan yang menyelamatkan antrean **langsung dipanggil**.
- Kalau barber sedang **melayani orang lain**, pelanggan itu masuk **paling depan** dan dipanggil begitu pelanggan yang sedang dilayani selesai — bukan menunggu di belakang semua orang.

## 3. Ada pemberitahuan otomatis

- Pelanggan yang nomornya terlewat mendapat notifikasi: **"Segera scan QR sebelum jam …"**.
- Pelanggan lain yang posisinya bergeser karena ada yang diselamatkan juga diberi tahu **posisi dan perkiraan tunggu yang baru**.

## 4. Batas penyelamatan: sekali saja

Satu nomor antrean hanya boleh **dilewati sekali** dan **diselamatkan sekali**. Kalau setelah diselamatkan pelanggan menghilang lagi, nomor itu langsung hangus — tidak bisa diselamatkan dua kali. Aturan ini mencegah antrean "bolak-balik" yang merugikan pelanggan lain.

Khusus **pelanggan walk-in (datang langsung tanpa akun/OTS)**, kalau terlewat langsung hangus, karena mereka tidak punya akun untuk scan ulang.

## 5. Petugas bisa membatalkan antrean

Di halaman **Loket Operasional** sekarang ada tombol **Batalkan**:

- Tombol merah "Batalkan" pada pelanggan yang sedang dilayani.
- Tombol **✕** pada daftar antrean menunggu.

Antrean yang dibatalkan diberi status **Dibatalkan** (beda dengan "Dilewati"), dicatat siapa dan kapan, dan muncul di riwayat serta laporan. Cocok untuk salah input atau pelanggan yang membatalkan sendiri.

## 6. Antrean tidak bisa diambil kalau tidak akan selesai sebelum tutup

Saat pelanggan mengambil antrean, sistem menghitung:

> **sekarang + perkiraan tunggu di barber itu + lama layanan** — kalau hasilnya sudah lewat jam tutup, antrean ditolak.

Perhitungan dilakukan **per barber**, bukan per cabang. Jadi kalau barber A penuh tapi barber B kosong dan waktunya masih cukup, pelanggan tetap bisa mengambil antrean — dan sistem otomatis memilih barber yang paling cepat.

Di halaman Ambil Antrean, barber yang sudah tidak muat diberi keterangan **"Tidak muat sebelum tutup"** dan tidak bisa dipilih.

Batas untuk check-in (datang ke loket) juga mengikuti aturan yang sama: tidak pernah melewati jam tutup dikurangi lama layanan.

## 7. Tombol Scan QR di halaman antrean yang terlewat

Halaman status antrean yang berstatus **Dilewati** sekarang punya tombol **Scan QR Sekarang**, jadi pelanggan tidak perlu mencari menu lain untuk menyelamatkan antreannya.

## 8. Tampilan HP diperbaiki

- Halaman **tidak lagi melebar/terasa nge-zoom** di HP (sebelumnya ada elemen yang membuat halaman lebih lebar dari layar).
- Nama cabang di halaman status **tidak terpotong** lagi — sekarang turun baris dengan rapi.
- Kolom isian tidak lagi membuat iPhone otomatis nge-zoom saat diketik.
- Petunjuk langkah 1‑2‑3 di halaman Ambil Antrean **disembunyikan di HP** supaya layar lebih lega.

## 9. Kamera scan QR tidak menutup sendiri

Sebelumnya jendela kamera bisa tertutup sendiri walau scan belum berhasil. Penyebabnya: halaman diperbarui otomatis setiap 8 detik, dan jendela kamera ikut terhapus.

Sekarang:

- Jendela kamera dipindahkan ke tempat yang tidak ikut diperbarui otomatis.
- Pembaruan otomatis **berhenti sementara** selama kamera terbuka.
- Jendela hanya tertutup kalau pelanggan menekan **X** atau setelah scan **benar-benar berhasil**.
- Kalau QR salah/kedaluwarsa, kamera tetap terbuka dan menampilkan pesan agar scan ulang.

## 10. Perbaikan hasil pemeriksaan menyeluruh

- **Pemilihan barber otomatis** sekarang memakai perkiraan waktu, bukan jumlah antrean. Dulu barber dengan 1 antrean panjang bisa dipilih meski ada barber dengan 2 antrean pendek yang lebih cepat.
- **Perkiraan tunggu** dihitung dari waktu pelanggan dipanggil, bukan dari waktu check-in (dulu bisa terlihat lebih cepat dari kenyataan).
- **Antrean kedaluwarsa** dibersihkan lebih dulu sebelum menghitung, supaya perkiraan tidak membengkak.
- **Ganti email di profil** sekarang otomatis mengirim kode verifikasi baru dan mengarahkan ke halaman verifikasi, jadi pelanggan tidak "tersangkut" tanpa kode.
- **Laporan & riwayat** menampilkan status **Dibatalkan**; dashboard punya kartu "Dibatalkan".

---

## Catatan

Perubahan ini sudah tersimpan di GitHub. Situs production (Railway) belum ikut diperbarui karena langganan Railway sedang tidak aktif — saat aktif dan aplikasi di-deploy ulang, semua perubahan ini otomatis berlaku.
