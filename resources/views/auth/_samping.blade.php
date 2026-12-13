<aside class="au-samping">
    <h2>Dengan akun KABA, kamu bisa:</h2>
    <ul>
        <li>Pesan dulu, lalu ambil di stand atau minta dikirim</li>
        <li>Melihat lagi pesanan yang pernah kamu buat</li>
        <li>Mengatur pesanan langganan mingguan</li>
        <li>Memberi feedback untuk menu kami</li>
    </ul>
</aside>
<script>
    document.querySelectorAll('[data-lihat]').forEach(function (b) {
        b.addEventListener('click', function () {
            var i = document.getElementById(b.dataset.lihat), tampil = i.type === 'password';
            i.type = tampil ? 'text' : 'password';
            b.textContent = tampil ? 'Tutup' : 'Lihat';
            b.setAttribute('aria-pressed', tampil);
        });
    });
</script>
