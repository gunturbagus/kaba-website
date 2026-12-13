# Panduan kerja tim

## Alamat web

| Lingkungan | Branch | Alamat | Admin |
|---|---|---|---|
| Staging (uji coba) | `staging` | https://staging-kaba-website.vercel.app | tambahkan `/admin` |
| Production (web utama) | `main` | https://kaba-website.vercel.app | tambahkan `/admin` |

Untuk membuka web **tidak perlu akun Vercel**. Kata sandi admin diminta ke pemilik repo lewat chat pribadi.

Anggota **tidak perlu masuk ke dashboard Vercel**. Deploy berjalan otomatis dari GitHub.

## Sekali di awal

1. Buat akun GitHub, lalu kirim username ke pemilik repo.
2. Terima undangan kolaborator (cek email atau https://github.com/gunturbagus/kaba-website/invitations).
3. Ambil kode dan atur identitas:

```bash
git clone https://github.com/gunturbagus/kaba-website.git
cd kaba-website
git config user.name "Nama Kamu"
git config user.email "email-yang-terdaftar-di-github"
```

Cara menjalankan di komputer sendiri ada di [README](README.md).

## Setiap tugas (deploy ke staging)

```bash
git switch staging && git pull
git switch -c fitur/nama-tugas
# kerjakan, lalu:
git add -A
git commit -m "feat: penjelasan singkat"
git push -u origin fitur/nama-tugas
```

Lalu di GitHub:

1. Buka **Pull requests → New pull request**, pilih **base: `staging`**, compare: branch kamu.
2. Tunggu tes (CI) hijau dan minta satu anggota lain mereview.
3. Klik **Merge pull request** (pilih **Create a merge commit**).
4. Vercel otomatis men-deploy staging. Tunggu beberapa menit, lalu cek di alamat staging.

## Menaikkan ke web utama (production)

Lakukan hanya setelah hasil di staging sudah dicek.

1. Buat Pull Request dengan **base: `main`**, compare: **`staging`**.
2. Setelah CI hijau dan disetujui, **Create a merge commit**.
3. Vercel otomatis men-deploy production.

## Kalau deploy gagal

- Lihat tanda centang atau silang di samping commit pada GitHub.
- Tes gagal: klik **Details**, perbaiki di branch kamu, lalu push lagi. PR tidak bisa di-merge selama tes merah.
- Job `migrasi` merah: migration gagal atau secret database kosong. Production tidak diperbarui sampai ini hijau.
- Vercel gagal atau meminta otorisasi: kirim tautan Pull Request ke pemilik repo.
- Fitur yang sudah tayang ternyata rusak: lihat [panduan rollback](docs/ROLLBACK.md).

## Aturan

- Jangan push langsung ke `main` atau `staging`.
- Satu branch untuk satu tugas. Awali pesan commit dengan `feat:`, `fix:`, `docs:`, atau `test:`.
- Ubah struktur database hanya lewat migration **baru**. Jangan `migrate:fresh` ke database online.
- Jangan pernah commit `.env` atau kata sandi. Repo ini publik.
- CSS/JS baru di `public/` dipanggil dengan `\App\Support\Aset::url('css/nama.css')`, bukan `asset(...)`. File itu disimpan browser selama setahun, dan versinya (`?v=`) yang membuat perubahan langsung tampil.

## Khusus pemilik repo

- Undang anggota: repo di GitHub, **Settings → Collaborators → Add people**.
- Aturan branch dan penahan deploy (tes gagal menahan deploy): ikuti [DEPLOY.md bagian 6](docs/DEPLOY.md#6-cicd-tes-gagal-menahan-deploy).
- Agar staging bisa dibuka tanpa login: proyek di Vercel, **Settings → Deployment Protection → Vercel Authentication**, matikan, lalu **Save**. Setelah itu semua deployment bisa dibuka siapa saja yang tahu alamatnya.
