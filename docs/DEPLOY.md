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
CI memakainya untuk menjalankan migration baru. Bila secret kosong, job `migrasi` sengaja **gagal (merah)**,
bukan dilewati diam-diam.

## 6. CI/CD: tes gagal menahan deploy

Alur setelah pengaturan di bawah:

1. Pull Request ke `staging` atau `main` menjalankan job `tes`. PR tidak bisa di-merge sebelum `tes` hijau.
2. Setelah merge, Vercel membangun deployment, sementara GitHub Actions menjalankan `tes` lalu `migrasi`.
3. **Production**: deployment baru tidak dipasang ke alamat production sampai `tes` dan `migrasi` hijau.
   Bila salah satu gagal, web tetap memakai versi lama.
4. **Staging**: Vercel tidak bisa menahan deployment preview, jadi staging dijaga oleh aturan PR di langkah 1.

Nama job `tes` dan `migrasi` di `.github/workflows/ci.yml` dipakai oleh pengaturan ini.
Bila namanya diganti, pengaturan di GitHub dan Vercel juga harus diganti.

### Pengaturan oleh pemilik repo

**A. GitHub (aturan branch)**: repo, **Settings → Rules → Rulesets → New ruleset → New branch ruleset**.

| Pengaturan | Isi |
|---|---|
| Ruleset name | `lindungi staging dan main` |
| Enforcement status | **Active** |
| Target branches | **Add target → Include by pattern**: `staging`, lalu sekali lagi `main` |
| Restrict deletions | centang |
| Require a pull request before merging | centang, *Required approvals* = `1` |
| Require status checks to pass | centang, centang *Require branches to be up to date before merging*, lalu **Add checks** → `tes` (sumber GitHub Actions) |
| Block force pushes | centang |

Jangan masukkan `migrasi` ke daftar check di sini: job itu hanya berjalan setelah merge, sehingga PR akan menunggu selamanya.
Klik **Create**.

**B. Vercel (menahan production)**: proyek di Vercel.

1. **Settings → Environments → Production**: pastikan penempelan domain otomatis ke production
   (*auto-assign custom production domains*) **aktif**.
2. **Settings → Build and Deployment → Deployment Checks → Add Checks**, pilih **GitHub**,
   lalu pilih check `tes` dan `migrasi`. Simpan.
3. Pada deploy production berikutnya, halaman deployment menampilkan status Deployment Checks.
   Deployment baru dipasang ke https://kaba-website.vercel.app setelah semua check hijau.

Dalam keadaan darurat (mis. GitHub Actions sedang gangguan), pemilik bisa menekan **Force Promote**
di halaman deployment. Pakai hanya bila yakin kodenya aman.

**C. Secret**: pastikan `STAGING_DB_URL` dan `PRODUCTION_DB_URL` terisi (langkah 5).
Setelah merge ke `staging`, buka tab **Actions** dan pastikan job `migrasi` hijau.

## Batasan yang perlu dicek di staging

- Unggah foto admin: ukuran maksimal sekitar 4 MB di Vercel. Karena file sementara disimpan di server,
  unggahan bisa sesekali gagal; coba lagi, dan laporkan bila sering terjadi.
- Cron pesanan langganan hanya jalan di **production**, sekitar pukul 00.00–01.00 WIB.
