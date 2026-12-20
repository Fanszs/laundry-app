
# Pertemuan 2 — Catatan

## Yang sudah selesai

- Tabel: service_categories, services, branch_service_prices, payment_methods, customers.
- Model dan relasi untuk seluruh master data.
- Seeder: 4 kategori, 9 layanan, 2 harga khusus cabang Samarinda, 5 metode pembayaran, dan 5 pelanggan.
- PricingService dengan prioritas harga khusus cabang dibandingkan harga dasar layanan.
- CRUD kategori layanan.
- CRUD layanan.
- CRUD harga layanan per cabang.
- CRUD metode pembayaran.
- CRUD pelanggan.
- Pengaturan akses master data berdasarkan role.
- Menu navigasi pada sidebar.
- Feature test PricingService dengan 4 skenario pengujian.

## Catatan teknis

- Harga disimpan menggunakan tipe BIGINT dalam satuan rupiah.
- Harga khusus cabang diprioritaskan apabila berlaku pada tanggal transaksi.
- Jika tidak ditemukan harga khusus cabang yang aktif, sistem menggunakan harga dasar layanan.
- Pengujian PricingService dijalankan menggunakan database testing terpisah agar database utama tetap aman.

## Hasil Pengujian

Feature test PricingService berhasil dijalankan tanpa error.

## Status

Pertemuan 2 telah selesai.