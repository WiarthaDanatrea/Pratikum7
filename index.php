<?php
// ============================================================
// Point 4: Menampilkan Data dari Database ke Tabel HTML
// ============================================================
require_once __DIR__ . "/koneksi.php";
require_once __DIR__ . "/includes/helper.php";

$cari = trim($_GET["cari"] ?? "");

if ($cari !== "") {
    // Pencarian aman menggunakan Prepared Statement (anti SQL Injection)
    $st = $pdo->prepare(
        "SELECT id, kode_produk, nama_produk, kategori, merek, harga, stok
         FROM produk
         WHERE nama_produk LIKE :kata1
            OR merek LIKE :kata2
            OR kode_produk LIKE :kata3
         ORDER BY id DESC"
    );
    $pola = "%" . $cari . "%";
    $st->execute([
        "kata1" => $pola,
        "kata2" => $pola,
        "kata3" => $pola,
    ]);
    $daftarProduk = $st->fetchAll();
} else {
    $st = $pdo->query(
        "SELECT id, kode_produk, nama_produk, kategori, merek, harga, stok
         FROM produk
         ORDER BY id DESC"
    );
    $daftarProduk = $st->fetchAll();
}

// Ringkasan statistik menggunakan fetchColumn()
$totalProduk = (int) $pdo->query("SELECT COUNT(*) FROM produk")->fetchColumn();
$totalStok   = (int) ($pdo->query("SELECT SUM(stok) FROM produk")->fetchColumn() ?? 0);
$stokHabis   = (int) $pdo->query("SELECT COUNT(*) FROM produk WHERE stok = 0")->fetchColumn();
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Executor Computer - Katalog Produk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="topbar">
        <div class="container topbar-inner">
            <div>
                <h1>Executor Computer</h1>
                <p class="subtitle">Sistem Inventaris &amp; Katalog Toko Komputer (PDO + MySQL/SQLyog)</p>
            </div>
            <a class="btn btn-primary" href="tambah.php">+ Tambah Produk</a>
        </div>
    </header>

    <main class="container">
        <?php if (isset($_GET["sukses"]) && $_GET["sukses"] === "1"): ?>
            <div class="alert alert-success">
                Produk baru berhasil ditambahkan ke database <strong>executor_computer</strong>.
            </div>
        <?php endif; ?>

        <section class="stats-grid">
            <div class="stat-card">
                <span class="stat-label">Total Jenis Produk</span>
                <strong class="stat-value"><?= $totalProduk ?></strong>
            </div>
            <div class="stat-card">
                <span class="stat-label">Total Unit Stok</span>
                <strong class="stat-value"><?= $totalStok ?></strong>
            </div>
            <div class="stat-card">
                <span class="stat-label">Stok Habis</span>
                <strong class="stat-value <?= $stokHabis > 0 ? 'text-danger' : '' ?>"><?= $stokHabis ?></strong>
            </div>
        </section>

        <section class="card">
            <div class="card-header">
                <h2>Daftar Produk</h2>
                <form class="search-form" method="get" action="index.php">
                    <input
                        type="text"
                        name="cari"
                        value="<?= e($cari) ?>"
                        placeholder="Cari nama, merek, atau kode..."
                        aria-label="Cari produk"
                    >
                    <button type="submit" class="btn btn-outline">Cari</button>
                    <?php if ($cari !== ""): ?>
                        <a href="index.php" class="btn btn-ghost">Reset</a>
                    <?php endif; ?>
                </form>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Merek</th>
                            <th>Harga</th>
                            <th>Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($daftarProduk) === 0): ?>
                            <tr>
                                <td colspan="7" class="empty">
                                    Tidak ada produk yang cocok dengan pencarian Anda.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($daftarProduk as $i => $produk): ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><code><?= e($produk["kode_produk"]) ?></code></td>
                                    <td><strong><?= e($produk["nama_produk"]) ?></strong></td>
                                    <td><span class="badge"><?= e($produk["kategori"]) ?></span></td>
                                    <td><?= e($produk["merek"]) ?></td>
                                    <td class="num"><?= rupiah($produk["harga"]) ?></td>
                                    <td>
                                        <?php if ((int) $produk["stok"] === 0): ?>
                                            <span class="badge badge-danger">Habis (0)</span>
                                        <?php elseif ((int) $produk["stok"] < 3): ?>
                                            <span class="badge badge-warning">Menipis (<?= (int) $produk["stok"] ?>)</span>
                                        <?php else: ?>
                                            <span class="badge badge-success"><?= (int) $produk["stok"] ?> unit</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
