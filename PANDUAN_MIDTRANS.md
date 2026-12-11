# Panduan Integrasi Midtrans Sandbox - TimeFood

Integrasi menggunakan Midtrans Snap REST API melalui Laravel HTTP Client. Tidak perlu memasang SDK tambahan.

## 1. Isi kredensial pada `.env`

Salin nama variabel berikut ke `.env` (jangan masukkan kredensial ke Git atau membagikannya):

```env
MIDTRANS_SERVER_KEY=SB-Mid-server-ISI_SERVER_KEY_SANDBOX
MIDTRANS_CLIENT_KEY=SB-Mid-client-ISI_CLIENT_KEY_SANDBOX
MIDTRANS_IS_PRODUCTION=false
```

Gunakan **Server Key Sandbox** dan **Client Key Sandbox** dari dashboard Midtrans. Jangan gunakan key Production saat pengujian.

## 2. Jalankan migration dan bersihkan cache konfigurasi

Dari terminal di folder proyek:

```bash
php artisan migrate
php artisan optimize:clear
```

## 3. Atur Payment Notification URL di dashboard Midtrans

Pada pengaturan konfigurasi pembayaran/notification URL Sandbox, isi URL publik yang mengarah ke:

```text
https://DOMAIN-PUBLIK-KAMU/midtrans/notification
```

Jika pengembangan berjalan di komputer lokal, gunakan tunnel HTTPS seperti ngrok dan masukkan URL tunnel tersebut. `localhost` tidak dapat diakses server Midtrans.

## 4. Alur pembayaran

1. Customer membuat pesanan dan stok dikurangi dalam transaksi database.
2. Customer menekan tombol pembayaran dan Laravel membuat transaksi Snap.
3. Customer menyelesaikan pembayaran di halaman Midtrans Sandbox.
4. Midtrans mengirim HTTP notification ke `/midtrans/notification`.
5. Laravel memverifikasi signature dan nominal pembayaran.
6. Hanya notifikasi pembayaran valid yang mengubah status pesanan menjadi `paid`.
7. Restoran mengubah `paid` menjadi `ready`, lalu `ready` menjadi `completed`.

Redirect browser dari Midtrans **tidak** dianggap sebagai bukti pembayaran. Status dibuktikan melalui notification server-to-server.

## 5. Catatan keamanan dan pengujian

- Endpoint notification dikecualikan dari CSRF karena dipanggil server Midtrans; signature SHA-512 tetap diverifikasi.
- Jangan pernah menaruh Server Key di JavaScript/frontend.
- Jangan commit file `.env`.
- Pastikan `APP_URL` menggunakan URL publik yang benar saat pengujian webhook.
- Gunakan kredensial dan metode pembayaran uji Sandbox dari dokumentasi/dashboard Midtrans.
- Setelah pengujian selesai, Production hanya boleh diaktifkan dengan kredensial Production dan URL notification Production yang benar.
