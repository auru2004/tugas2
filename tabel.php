<?php
// Koneksi ke database (ganti sesuai konfigurasi kamu)
$host = "localhost";
$user = "root";
$pass = "";
$db   = "anime_db";

$conn = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil data dari tabel anime
$sql = "SELECT * FROM anime ORDER BY rating DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Anime Terbaik</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font & Icon -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #4f46e5, #9333ea);
            color: #fff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card {
            background-color: #ffffff10;
            backdrop-filter: blur(10px);
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            overflow: hidden;
        }

        table {
            color: #fff;
            border-collapse: separate;
            border-spacing: 0 10px;
        }

        thead tr {
            background: rgba(255,255,255,0.2);
        }

        tbody tr {
            background: rgba(255,255,255,0.1);
            transition: all 0.3s ease;
        }

        tbody tr:hover {
            transform: scale(1.02);
            background: rgba(255,255,255,0.2);
        }

        th, td {
            padding: 15px;
            text-align: center;
            vertical-align: middle;
        }

        .rating {
            font-weight: 600;
            color: #ffd700;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="card p-4">
            <h2 class="text-center mb-4"><i class="fas fa-star text-warning"></i> Daftar Anime Terbaik <i class="fas fa-star text-warning"></i></h2>

            <div class="table-responsive">
                <table class="table table-borderless align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Judul Anime</th>
                            <th>Genre</th>
                            <th>Tahun Rilis</th>
                            <th>Rating</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php $no = 1; while($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><strong><?= htmlspecialchars($row['title']); ?></strong></td>
                                    <td><?= htmlspecialchars($row['genre']); ?></td>
                                    <td><?= htmlspecialchars($row['release_year']); ?></td>
                                    <td class="rating"><?= htmlspecialchars($row['rating']); ?> ⭐</td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-light">Belum ada data anime</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>

<?php $conn->close(); ?>
