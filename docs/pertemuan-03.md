# Pertemuan 3 — Order/POS, Snapshot Harga, Nomor Nota, dan Cetak Nota

## Yang sudah dikerjakan

- Membuat tabel `order_sequences`, `orders`, dan `order_items`.
- Membuat model Order, OrderItem, dan OrderSequence.
- Menambahkan relasi order pada Customer dan Branch.
- Membuat service OrderNumberGenerator untuk menghasilkan nomor nota berurutan.
- Membuat StoreOrderRequest untuk validasi data order.
- Membuat OrderController untuk daftar, pembuatan, detail, dan cetak order.
- Membuat halaman daftar order.
- Membuat formulir order dengan beberapa item layanan.
- Menghitung harga layanan berdasarkan cabang menggunakan PricingService.
- Menyimpan snapshot nama layanan, satuan, dan harga pada detail order.
- Membuat halaman detail order.
- Membuat tampilan cetak nota dengan ukuran kertas 58 mm.
- Menyimpan order dan item dalam satu transaksi database.
- Membatasi akses order berdasarkan cabang.

## Aturan penting

- Harga order dihitung di server, bukan mengandalkan harga dari browser.
- Harga dan nama layanan disimpan sebagai snapshot agar riwayat order tidak berubah ketika data layanan diperbarui.
- Nomor nota dibuat secara berurutan berdasarkan cabang dan tanggal.
- Order baru memiliki status pembayaran `unpaid`.
- Jumlah layanan divalidasi berdasarkan minimum quantity dan quantity step.
- Layanan yang tidak aktif tidak dapat digunakan untuk membuat order.

## Pengujian

- Pembuatan order.
- Nomor nota berurutan.
- Snapshot harga.
- Validasi minimum quantity.
- Validasi quantity step.
- Penolakan layanan tidak aktif.
- Pembatasan akses order antar cabang.

## Status

Pertemuan 3 selesai.