<?php
// index.php — Contoh web PHP dengan manipulasi DOM menggunakan JavaScript.
// Setiap fungsi DOM diberi komentar agar mudah dipahami.
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dynamic Buttons Playground (Komentar DOM)</title>
  <style>
    body {font-family: Arial, sans-serif; background: #f9f9f9; padding: 20px;}
    #canvas {display: grid; grid-template-columns: repeat(auto-fill, minmax(100px, 1fr)); gap: 8px; background: #fff; padding: 12px; border-radius: 8px; border: 1px solid #ccc;}
    .btn {padding: 10px; border-radius: 6px; border: 1px solid #999; background: #eee; text-align: center; cursor: pointer; user-select: none;}
    button {margin: 4px;}
    #log {background: #fff; border: 1px solid #ccc; border-radius: 6px; padding: 8px; margin-top: 12px; white-space: pre-wrap; font-family: monospace; height: 150px; overflow-y: auto;}
  </style>
</head>
<body>
  <h1>Contoh DOM JavaScript dengan Banyak Tombol</h1>
  <div>
    <label>Jumlah tombol: <input id="count" type="number" min="1" value="10"></label>
    <button id="create">Buat Tombol</button>
    <button id="clear">Bersihkan</button>
    <button id="randomize">Acak Warna</button>
    <button id="press-all">Klik Semua</button>
  </div>

  <div id="canvas"></div>
  <div id="log"></div>

  <script>
    // ===== Helper function untuk mengambil elemen dengan cepat =====
    const $ = id => document.getElementById(id);

    // Ambil referensi elemen utama
    const canvas = $('canvas');
    const logEl = $('log');

    // ===== Fungsi log() untuk menampilkan pesan ke area log =====
    function log(msg) {
      const time = new Date().toLocaleTimeString();
      logEl.textContent = `[${time}] ${msg}\n` + logEl.textContent;
    }

    // ===== Fungsi makeButton() =====
    // Membuat satu elemen tombol (div) secara dinamis
    function makeButton(label, id) {
      const btn = document.createElement('div'); // buat elemen div
      btn.className = 'btn';                    // beri kelas CSS
      btn.textContent = label;                  // isi teks tombol
      btn.dataset.id = id;                      // simpan ID unik di atribut data-id
      btn.addEventListener('click', () => {     // tambahkan event klik
        log(`Tombol ${label} diklik!`);
      });
      return btn;
    }

    // ===== Fungsi createMany() =====
    // Membuat banyak tombol sekaligus dan menambahkannya ke canvas
    function createMany(n) {
      const frag = document.createDocumentFragment(); // gunakan fragment agar efisien
      for (let i = 1; i <= n; i++) {
        const btn = makeButton('Btn-' + i, i);
        frag.appendChild(btn); // tambahkan tombol ke fragment
      }
      canvas.appendChild(frag); // tambahkan fragment ke DOM sekaligus
      log(`${n} tombol dibuat.`);
    }

    // ===== Fungsi clearCanvas() =====
    // Menghapus semua tombol dari canvas
    function clearCanvas() {
      canvas.innerHTML = ''; // hapus semua anak elemen di dalam canvas
      log('Semua tombol dihapus.');
    }

    // ===== Fungsi randomizeColors() =====
    // Mengacak warna setiap tombol
    function randomizeColors() {
      const buttons = canvas.querySelectorAll('.btn'); // ambil semua tombol
      buttons.forEach(btn => {
        const r = Math.floor(Math.random() * 200);
        const g = Math.floor(Math.random() * 200);
        const b = Math.floor(Math.random() * 200);
        btn.style.backgroundColor = `rgb(${r},${g},${b})`; // ubah warna background
        btn.style.color = (r+g+b)/3 > 128 ? '#000' : '#fff'; // kontras warna teks
      });
      log('Warna tombol diacak.');
    }

    // ===== Fungsi pressAll() =====
    // Men-simulasikan klik ke semua tombol
    function pressAll() {
      const buttons = canvas.querySelectorAll('.btn'); // ambil semua tombol
      buttons.forEach(btn => btn.click());             // panggil event click tiap tombol
      log('Semua tombol diklik otomatis.');
    }

    // ===== Event listener untuk tombol kontrol =====
    $('create').addEventListener('click', () => {
      const n = Number($('count').value);
      createMany(n);
    });

    $('clear').addEventListener('click', clearCanvas);
    $('randomize').addEventListener('click', randomizeColors);
    $('press-all').addEventListener('click', pressAll);

    // ===== Inisialisasi awal =====
    log('Siap digunakan. Gunakan tombol di atas untuk mencoba fungsi DOM.');
  </script>
</body>
</html>