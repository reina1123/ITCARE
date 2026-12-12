# ITCARE - Progres Tahap 2 dari 5

**Status pengujian: BELUM dijalankan** (tidak ada PHP, Composer, MySQL di lingkungan pembuatan). `itcare.sql` juga tidak pernah diterima; skema mengikuti migration.

## Selesai (kode ditulis)
- Admin: CRUD produk (spesifikasi, stok per toko, filter), upload/hapus/pilih gambar utama, CRUD kategori + subkategori.
- Toko: katalog (cari, kategori, harga, urut, pagination), detail + galeri, keranjang session, checkout transaksional dengan lockForUpdate, notifikasi.
- Customer: riwayat dan detail pesanan (403 untuk pesanan orang lain).
- Produk dengan riwayat transaksi tidak dihapus, hanya dinonaktifkan.

## Belum / catatan
- **Gambar 5 produk masih placeholder** di `storage/app/public/products/`. Timpa dengan foto asli (nama sama, rasio 4:3).
- Verifikasi pembayaran, ubah status/batalkan pesanan (termasuk pengembalian stok), dan halaman pesanan admin belum ada.
- Ongkir tidak dihitung, termasuk teks "gratis ongkir" lama di header toko.
- `orders` tidak punya `store_id`; nama toko disimpan di `notes`. Pertimbangkan kolom baru di tahap 3.
- Checkout belum membuat product_units/garansi.
- `public/js/shop.js` (keranjang lama) tidak dipakai lagi; file dibiarkan.
- Batas upload juga mengikuti `upload_max_filesize` / `post_max_size` PHP.

## Konvensi
- Route: `admin.products.*`, `admin.categories.*`, `cart.*`, `checkout.*`, `customer.orders.*`, `{role}.dashboard`.
- Menu yang sudah punya halaman dipetakan di `config/itcare.php` (`routes`).

## Akun demo (kata sandi `password`, hanya lokal)
admin@itcare.test, staff@itcare.test, teknisi@itcare.test, rina@itcare.test.

## Menjalankan
1. `composer install`, salin `.env.example` ke `.env`, isi DB, `php artisan key:generate`
2. Database lama: impor `itcare.sql`, `itcare_tahap1_update.sql`, `itcare_tahap2_update.sql`. Database kosong: `php artisan migrate --seed`
3. `php artisan storage:link` (wajib agar gambar tampil)
4. `php artisan serve`

## Uji manual
- [ ] CRUD produk/kategori; upload JPG/PNG/WEBP; file >2 MB ditolak
- [ ] Gambar tampil di katalog dan detail
- [ ] Checkout mengurangi stok toko terpilih; jumlah melebihi stok ditolak
- [ ] Customer lain membuka URL pesanan mendapat 403

## Catatan tahap 3
Pembayaran dan status pesanan, product_units + garansi otomatis, klaim garansi.
