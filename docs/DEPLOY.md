# Deploy: Vercel + Supabase

Branch `main` = production, branch `staging` = staging. Buat **dua** proyek Supabase (region Singapura).

## 1. Supabase (ulangi untuk staging dan production)

1. **Matikan Data API** (Project Settings, bagian Data API). Tabel Laravel tidak memakai RLS,
   jadi bila API ini aktif, data bisa dibaca dari luar.
2. Storage: buat bucket `kaba` dan tandai **Public**.
3. Storage, pengaturan S3: aktifkan koneksi S3, buat access key.
4. Tombol Connect: salin connection string **Session pooler**.

## 2. Environment variables

| Nama | Isi |
|---|---|
| `APP_KEY` | hasil `php artisan key:generate --show` (beda untuk tiap lingkungan) |
| `APP_URL` | alamat web, diawali `https://` |
| `APP_ENV` | `production` |
| `APP_LOCALE` | `id` |
| `DB_CONNECTION` | `pgsql` |
| `DB_URL` | connection string Session pooler |
| `DB_SSLMODE` | `require` |
| `PUBLIC_DISK_DRIVER` | `s3` |
| `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` | access key S3 Supabase |
| `AWS_DEFAULT_REGION` | region proyek, mis. `ap-southeast-1` |
| `AWS_BUCKET` | `kaba` |
| `AWS_ENDPOINT` | `https://<ref>.storage.supabase.co/storage/v1/s3` (salin dari halaman S3) |
| `AWS_URL` | `https://<ref>.supabase.co/storage/v1/object/public/kaba` |
| `CRON_SECRET` | teks acak, minimal 16 karakter |

Di Vercel, nilai staging dimasukkan sebagai **Preview** untuk branch `staging`,
nilai production sebagai **Production**.

## 3. Isi database pertama kali (dari komputer sendiri)

Simpan variabel di atas ke file `.env.staging` (tanpa tanda kutip; file ini tidak ikut Git),
tambahkan `ADMIN_PASSWORD` dan `DEMO_PASSWORD`, lalu:

```bash
docker run --rm --network host --env-file .env.staging -v "$PWD":/app -w /app kaba-php php artisan migrate --seed --force
```

Jalankan **sekali saja**. Ulangi dengan `.env.production` untuk production.

## 4. Vercel

Add New Project, pilih repo, pastikan Production Branch = `main`, isi environment variables, Deploy.

## 5. GitHub secrets

Settings, Secrets and variables, Actions: `STAGING_DB_URL` dan `PRODUCTION_DB_URL`.
CI memakainya untuk menjalankan migration baru.

## Batasan yang perlu dicek di staging

- Unggah foto admin: ukuran maksimal sekitar 4 MB di Vercel. Karena file sementara disimpan di server,
  unggahan bisa sesekali gagal; coba lagi, dan laporkan bila sering terjadi.
- Cron pesanan langganan hanya jalan di **production**, sekitar pukul 00.00–01.00 WIB.
