# Rollback dan cadangan database

Ada tiga alat, dipakai sesuai masalahnya:

| Masalah | Alat | Siapa |
|---|---|---|
| Production rusak setelah rilis dan harus segera pulih | [A. Instant Rollback Vercel](#a-instant-rollback-vercel-production) | pemilik repo |
| Perubahan yang sudah di-merge harus dibatalkan di kode | [B. git revert lewat PR](#b-git-revert-lewat-pr) | siapa saja |
| Data di database hilang atau rusak | [C. Cadangan database](#c-cadangan-dan-pemulihan-database) | pemilik repo (production) |

Instant Rollback dan git revert **hanya mengembalikan kode**. Isi database tidak ikut kembali.

## A. Instant Rollback Vercel (production)

Mengarahkan https://kaba-website.vercel.app kembali ke deployment production sebelumnya dalam hitungan detik,
tanpa build ulang. Tidak berlaku untuk staging, karena staging adalah deployment *preview*. Untuk staging, pakai bagian B.

1. Buka proyek di Vercel. Pada kotak **Production Deployment**, klik **Instant Rollback**.
   (Bisa juga dari tab **Deployments**: filter branch `main`, klik ⋮ pada deployment yang dituju, lalu **Instant Rollback**.)
2. Pilih deployment tujuan, lalu **Continue**. Paket Hobby hanya bisa kembali ke deployment production tepat sebelumnya.
   Paket Pro bisa memilih deployment production yang lebih lama lewat **Choose another deployment**.
3. Periksa daftar domain, lalu **Confirm Rollback**.

Yang perlu diingat:

- Environment variables **tidak** ikut kembali. Deployment lama memakai nilai yang tersimpan saat deployment itu dibuat.
- Definisi cron ikut deployment lama.
- **Setelah rollback, Vercel mematikan pemasangan otomatis ke production.** Merge berikutnya ke `main` tetap dibangun,
  tetapi tidak tayang sampai rollback dibatalkan:
  1. Perbaiki kode lewat bagian B sampai rilis perbaikan masuk `main` dan check `tes` serta `migrasi` hijau.
  2. Di Vercel, kotak **Production Deployment**, klik **Manage**, pilih deployment perbaikan itu, lalu **Confirm**.
     Pemasangan otomatis aktif lagi.
- Deployment lama hanya bisa dipakai selama belum dihapus oleh aturan retensi deployment Vercel.

## B. git revert lewat PR

Membuat commit baru yang membatalkan perubahan. Riwayat tidak dihapus, sehingga aman untuk branch yang dilindungi.
Jangan memakai `git reset` atau force push ke `staging`/`main`, karena ruleset menolaknya.

### Membatalkan perubahan yang sudah masuk staging

```bash
git switch staging && git pull
git log --oneline --merges -10          # cari merge commit PR yang mau dibatalkan
git switch -c fix/batalkan-nama-fitur
git revert -m 1 <sha-merge-commit>      # -m 1: pertahankan sisi staging
git push -u origin fix/batalkan-nama-fitur
```

Buka PR ke `staging` dengan judul `fix: batalkan ...`, tunggu `tes` hijau dan 1 persetujuan, lalu merge.
Untuk commit biasa (bukan merge commit), cukup `git revert <sha>` tanpa `-m 1`.
Kalau ada konflik, selesaikan, lalu `git add` dan `git revert --continue`.

### Membatalkan di production

1. Kalau production rusak parah, pemilik repo melakukan **Instant Rollback** (bagian A) lebih dulu.
2. Revert di staging seperti di atas, lalu cek hasilnya di https://staging-kaba-website.vercel.app.
3. Buat PR rilis **base `main`, compare `staging`**. Pemilik repo menyetujui dan me-merge.
4. Kalau langkah 1 dilakukan, pemilik repo membatalkan rollback (**Manage**, lihat bagian A).

### Memasang lagi fitur yang pernah di-revert

Merge ulang branch lama tidak akan memasukkan perubahan yang sudah di-revert. Revert commit revert-nya:
`git revert <sha-commit-revert>` di branch baru, lalu PR seperti biasa.

### Kalau perubahan yang dibatalkan berisi migration

Revert hanya menghapus file migration dari kode. **Tabel atau kolom di database tetap ada**, dan job `migrasi` tidak menghapusnya.

- Jangan jalankan `migrate:rollback`, `migrate:fresh`, atau seed ke database online.
- Bila struktur lama harus kembali, buat **migration baru** yang membatalkannya.
- Supaya rollback kode selalu aman, buat migration yang hanya menambah (tabel baru, kolom *nullable*).
  Hapus atau ganti nama kolom di rilis terpisah, setelah kode yang memakainya sudah tidak ada.

## C. Cadangan dan pemulihan database

### Aturan

- Cadangan berisi data pribadi pelanggan (nama, nomor WA, alamat, hash kata sandi).
  **Jangan** taruh di repo, artifact atau log GitHub Actions, chat, atau folder yang dibagikan publik.
- Simpan di luar folder repo, misalnya `~/kaba-cadangan`. Sebagai pengaman tambahan, `.gitignore` menolak `*.dump` dan `/cadangan/`.
- Cadangan production hanya dibuat dan dipulihkan oleh pemilik repo, atau orang yang ia beri akses.
- Hapus cadangan lama yang tidak diperlukan.

### Kapan mencadangkan

- Sebelum merge rilis ke `main` yang berisi migration yang mengubah atau menghapus data.
- Sebelum mengubah data secara manual.
- Rutin, misalnya seminggu sekali.

Foto di Supabase Storage (bucket `kaba`) **tidak** termasuk dalam cadangan ini.
Cek juga **Database → Backups** di Supabase. Ketersediaannya bergantung pada paket Supabase.

### Persiapan

Siapkan `.env.staging` atau `.env.production` di folder repo seperti [DEPLOY.md bagian 3](DEPLOY.md#3-isi-database-pertama-kali-dari-komputer-sendiri).
Yang dipakai hanya `DB_URL` (connection string Session pooler) dan `DB_SSLMODE`. File `.env.*` tidak ikut Git.
Perintah di bawah membaca file itu, sehingga connection string tidak tampil di layar atau riwayat terminal.

```bash
mkdir -p ~/kaba-cadangan
```

### Mencadangkan

Hanya skema `public` (tabel Laravel) yang dicadangkan. Skema bawaan Supabase seperti `auth` dan `storage` tidak ikut.

```bash
docker run --rm --env-file .env.staging -e TZ=Asia/Jakarta -u "$(id -u):$(id -g)" \
  -v ~/kaba-cadangan:/cadangan postgres:17-alpine sh -c '
  PGSSLMODE="${DB_SSLMODE:-require}" pg_dump "$DB_URL" --format=custom --schema=public \
    --no-owner --no-privileges --file="/cadangan/kaba-staging-$(date +%Y%m%d-%H%M).dump"'
ls -l ~/kaba-cadangan
```

Untuk production, ganti `.env.staging` menjadi `.env.production` dan `kaba-staging` menjadi `kaba-production`.

Kalau muncul `server version mismatch`, ganti `postgres:17-alpine` dengan versi yang sama dengan server
(lihat Supabase, **Project Settings → Infrastructure**), misalnya `postgres:18-alpine`.
Kalau host Supabase tidak bisa dihubungi dari Docker, tambahkan `--network host` seperti di README.

Melihat isi cadangan tanpa memulihkannya:

```bash
docker run --rm -v ~/kaba-cadangan:/cadangan:ro postgres:17-alpine \
  pg_restore --list /cadangan/NAMA-FILE.dump | grep "TABLE DATA"
```

### Memulihkan

**Pemulihan mengganti semua tabel di skema `public` dengan isi cadangan.** Data yang masuk setelah cadangan dibuat akan hilang.

1. Uji dulu file cadangan di PostgreSQL lokal (lihat [Uji di komputer sendiri](#uji-di-komputer-sendiri)).
2. Untuk database online: minta persetujuan pemilik repo, pulihkan ke staging dulu, lalu cek web staging.
3. Buat cadangan baru dari database tujuan sebelum memulihkan, supaya pemulihannya bisa dibatalkan.
4. Jalankan (ganti `NAMA-FILE.dump` dan file env-nya):

```bash
docker run --rm --env-file .env.staging -v ~/kaba-cadangan:/cadangan:ro postgres:17-alpine sh -c '
  F=/cadangan/NAMA-FILE.dump
  pg_restore --list "$F" | grep -v "SCHEMA - public" > /tmp/daftar
  PGSSLMODE="${DB_SSLMODE:-require}" pg_restore --dbname="$DB_URL" --use-list=/tmp/daftar \
    --clean --if-exists --no-owner --no-privileges --single-transaction --exit-on-error "$F"'
```

- `grep -v "SCHEMA - public"` mencegah `DROP SCHEMA public`. Tanpa itu, hak akses bawaan Supabase pada skema `public` ikut terhapus.
- `--single-transaction --exit-on-error`: bila ada satu kesalahan, seluruh pemulihan dibatalkan dan database tetap seperti sebelumnya.

Bila cadangan lebih tua dari migration terakhir, struktur database tertinggal dari kode. Jalankan migration lewat CI,
bukan dari laptop: di GitHub, tab **Actions**, buka run CI terakhir pada branch itu, lalu **Re-run all jobs**.

### Uji di komputer sendiri

Langkah ini memakai database PostgreSQL sementara di Docker, bukan database online.

```bash
mkdir -p ~/kaba-cadangan
docker network create kaba-uji
docker run -d --rm --name kaba-db-uji --network kaba-uji -e POSTGRES_PASSWORD=uji postgres:17-alpine
printf 'DB_CONNECTION=pgsql\nDB_URL=postgresql://postgres:uji@kaba-db-uji:5432/postgres\nDB_SSLMODE=disable\n' > .env.uji

# isi data contoh
docker run --rm --network kaba-uji --env-file .env.uji -u "$(id -u):$(id -g)" -e HOME=/tmp \
  -v "$PWD":/app -w /app kaba-php php artisan migrate --seed --force
```

Lalu jalankan perintah **Mencadangkan** dan **Memulihkan** di atas dengan dua perubahan:
`--env-file .env.uji` dan tambahan `--network kaba-uji`. Di antara keduanya, rusak datanya dan cek hasilnya:

```bash
docker exec kaba-db-uji psql -U postgres -c "delete from order_items" -c "delete from orders"
docker exec kaba-db-uji psql -U postgres -c "select count(*) from orders"   # sebelum pulih 0, sesudah pulih kembali
```

Untuk menguji file cadangan online, lewati langkah "isi data contoh" dan langsung pulihkan file itu ke `kaba-db-uji`.

Bersihkan setelah selesai:

```bash
docker stop kaba-db-uji && docker network rm kaba-uji && rm .env.uji
```
