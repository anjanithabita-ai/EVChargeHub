# Catatan Revisi EVChargeHub

Perubahan pada paket ini:
- Dompet pengguna memiliki form top up, pilihan nominal, saldo, dan riwayat transaksi.
- Top up menambah saldo dan mencatat transaksi `credit` secara atomik.
- Sebelum memulai charging, saldo minimum Rp100.000 diperiksa di halaman pemilihan charger dan kembali divalidasi di server saat memulai sesi.
- Rating/ulasan hanya dapat dikirim jika pengguna memiliki sesi charging berstatus selesai dan pembayaran berstatus berhasil pada station terkait.
- Monitoring status charger operator mendukung pencarian kode/lokasi dan filter status.
- Laporan operator mendukung periode harian, mingguan, bulanan, serta rentang tanggal.

## Menjalankan perubahan database

Jalankan migrasi yang sudah disertakan dari folder proyek:

```bash
docker compose exec app php artisan migrate
```

Migrasi `2026_11_13_000001_add_saldo_to_users_table.php` dan `2026_11_13_000002_create_wallet_transactions_table.php` menambahkan kolom saldo dan tabel riwayat dompet.

## Catatan pembayaran top up

Top up pada versi ini masih **simulasi untuk demonstrasi/proyek**: ketika pengguna menekan tombol Top Up Sekarang, saldo langsung bertambah dan transaksi tercatat. Ini bukan pembayaran uang sungguhan dan belum terhubung ke payment gateway. Untuk penggunaan produksi, hubungkan proses ini ke gateway dan kreditkan saldo hanya setelah callback pembayaran tervalidasi.
