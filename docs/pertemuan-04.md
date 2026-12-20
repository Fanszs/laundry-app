# Pertemuan 4 — Produksi, Status Item, QC, dan Siap Diambil

## Yang Sudah Selesai

- Membuat tabel `item_status_histories` untuk mencatat perubahan status item.
- Menambahkan kolom `production_stages` pada `service_categories`.
- Membuat `ItemStatusService` sebagai pusat pengelolaan transisi status item.
- Membuat papan produksi (kanban).
- Membuat halaman detail produksi berdasarkan pesanan.
- Menambahkan fitur memajukan dan mengembalikan status item.
- Menambahkan histori perubahan status item.
- Menambahkan pembaruan otomatis status pesanan.
- Menambahkan fitur serah terima pesanan.
- Menampilkan status produksi pada halaman detail pesanan.

## Aturan Utama

- Status item hanya dapat bergerak maju atau mundur satu tahap.
- Pengembalian status wajib disertai catatan.
- Pesanan berubah menjadi `in_process` ketika proses produksi dimulai.
- Pesanan berubah menjadi `ready` ketika seluruh item siap diambil.
- Pesanan yang sudah selesai atau dibatalkan tidak ditimpa oleh pembaruan status otomatis.
- Serah terima hanya dapat dilakukan ketika pesanan berstatus `ready`.

## Pengujian

- Pengujian manual sesuai skenario modul berhasil.
- ProductionWorkflowTest: 7 pengujian berhasil.

## Catatan Pertemuan Berikutnya

- Pembayaran DP dan pelunasan.
- Status pembayaran partial dan paid.
- Sesi kas (buka dan tutup).