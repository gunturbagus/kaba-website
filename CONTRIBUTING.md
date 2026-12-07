# Panduan kerja tim

## Sekali di awal

```bash
git config --global user.name "Nama Kamu"
git config --global user.email "email-yang-terdaftar-di-github"
```

## Setiap tugas

```bash
git switch staging && git pull
git switch -c fitur/nama-tugas
# kerjakan, lalu:
git add -A
git commit -m "feat: penjelasan singkat"
git push -u origin fitur/nama-tugas
gh pr create --base staging      # atau lewat tombol di GitHub
```

## Aturan

- Jangan push langsung ke `main` atau `staging`.
- Satu branch untuk satu tugas. Awali pesan commit dengan `feat:`, `fix:`, `docs:`, atau `test:`.
- Pull Request direview satu anggota lain, dan tes (CI) harus hijau.
- Gabungkan dengan **Create a merge commit**.
- Ubah struktur database hanya lewat migration **baru**. Jangan `migrate:fresh` ke database online.
- Jangan pernah commit `.env` atau kata sandi.
