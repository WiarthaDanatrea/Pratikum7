<?php
// ============================================================
// Point 5: Menambah Data dari Form (Prepared Statement + PRG)
// ============================================================
require_once __DIR__ . "/koneksi.php";
require_once __DIR__ . "/includes/helper.php";

$kategoriValid = ["Laptop", "Komponen PC", "Monitor", "Aksesoris", "Networking"];
$errors = [];

$input = [
    "kode_produk" => "",
    "nama_produk" => "",
    "kategori"    => "Komponen PC",
    "merek"       => "",
    "harga"       => "",
    "stok"        => "0",
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 1. Ambil & rapikan data
    $input["kode_produk"] = strtoupper(trim($_POST["kode_produk"] ?? ""));
    $input["nama_produk"] = trim($_POST["nama_produk"] ?? "");
    $input["kategori"]    = trim($_POST["kategori"] ?? "");
    $input["merek"]       = trim($_POST["merek"] ?? "");
    $input["harga"]       = trim($_POST["harga"] ?? "");
    $input["stok"]        = trim($_POST["stok"] ?? "0");

    // 2. Validasi
    if ($input["kode_produk"] === "") {
        $errors["kode_produk"] = "Kode produk wajib diisi.";
    } elseif (strlen($input["kode_produk"]) > 20) {
        $errors["kode_produk"] = "Kode produk maksimal 20 karakter.";
    }

    if ($input["nama_produk"] === "") {
        $errors["nama_produk"] = "Nama produk wajib diisi.";
    } elseif (strlen($input["nama_produk"]) > 150) {
        $errors["nama_produk"] = "Nama produk maksimal 150 karakter.";
    }

    if (!in_array($input["kategori"], $kategoriValid, true)) {
        $errors["kategori"] = "Kategori tidak valid.";
    }

    if ($input["merek"] === "") {
        $errors["merek"] = "Merek wajib diisi.";
    } elseif (strlen($input["merek"]) > 60) {
        $errors["merek"] = "Merek maksimal 60 karakter.";
    }

    if ($input["harga"] === "" || !is_numeric($input["harga"]) || (float) $input["harga"] <= 0) {
        $errors["harga"] = "Harga harus berupa angka lebih dari 0.";
    }

    if ($input["stok"] === "" || !ctype_digit($input["stok"])) {
        $errors["stok"] = "Stok harus berupa bilangan bulat 0 atau lebih.";
    }

    // 3. Proses INSERT dengan Prepared Statement jika tidak ada error
    if (count($errors) === 0) {
        try {
            $sql = "INSERT INTO produk (kode_produk, nama_produk, kategori, merek, harga, stok)
                    VALUES (:kode_produk, :nama_produk, :kategori, :merek, :harga, :stok)";
            $st = $pdo->prepare($sql);
            $st->execute([
                "kode_produk" => $input["kode_produk"],
                "nama_produk" => $input["nama_produk"],
                "kategori"    => $input["kategori"],
                "merek"       => $input["merek"],
                "harga"       => number_format((float) $input["harga"], 2, ".", ""),
                "stok"        => (int) $input["stok"],
            ]);

            // Pola PRG (Post-Redirect-Get) mencegah duplikasi saat Refresh
            header("Location: index.php?sukses=1");
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === "23000") {
                $errors["kode_produk"] = "Kode produk sudah terdaftar. Gunakan kode lain.";
            } else {
                error_log("Gagal INSERT produk: " . $e->getMessage());
                $errors["umum"] = "Terjadi kesalahan saat menyimpan data produk.";
            }
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Produk - Executor Computer</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="topbar">
        <div class="container topbar-inner">
            <div>
                <h1>Executor Computer</h1>
                <p class="subtitle">Tambah Produk Baru ke Database</p>
            </div>
            <a class="btn btn-outline" href="index.php">&larr; Kembali ke Katalog</a>
        </div>
    </header>

    <main class="container">
        <section class="card form-card">
            <h2>Form Tambah Produk</h2>

            <?php if (isset($errors["umum"])): ?>
                <div class="alert alert-danger"><?= e($errors["umum"]) ?></div>
            <?php endif; ?>

            <form method="post" action="tambah.php" novalidate>
                <div class="form-grid">
                    <div class="field">
                        <label for="kode_produk">Kode Produk</label>
                        <input id="kode_produk" name="kode_produk" type="text" placeholder="Contoh: EXC-008" value="<?= e($input["kode_produk"]) ?>" required>
                        <?php if (isset($errors["kode_produk"])): ?>
                            <span class="err"><?= e($errors["kode_produk"]) ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="field">
                        <label for="kategori">Kategori</label>
                        <select id="kategori" name="kategori">
                            <?php foreach ($kategoriValid as $kat): ?>
                                <option value="<?= e($kat) ?>" <?= $input["kategori"] === $kat ? "selected" : "" ?>>
                                    <?= e($kat) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors["kategori"])): ?>
                            <span class="err"><?= e($errors["kategori"]) ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="field full">
                        <label for="nama_produk">Nama Produk</label>
                        <input id="nama_produk" name="nama_produk" type="text" placeholder="Contoh: Kingston Fury Beast 32GB DDR5" value="<?= e($input["nama_produk"]) ?>" required>
                        <?php if (isset($errors["nama_produk"])): ?>
                            <span class="err"><?= e($errors["nama_produk"]) ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="field">
                        <label for="merek">Merek</label>
                        <input id="merek" name="merek" type="text" placeholder="Contoh: Kingston" value="<?= e($input["merek"]) ?>" required>
                        <?php if (isset($errors["merek"])): ?>
                            <span class="err"><?= e($errors["merek"]) ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="field">
                        <label for="harga">Harga (Rp)</label>
                        <input id="harga" name="harga" type="number" step="1000" min="1" placeholder="Contoh: 1750000" value="<?= e($input["harga"]) ?>" required>
                        <?php if (isset($errors["harga"])): ?>
                            <span class="err"><?= e($errors["harga"]) ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="field">
                        <label for="stok">Stok Awal</label>
                        <input id="stok" name="stok" type="number" min="0" value="<?= e($input["stok"]) ?>" required>
                        <?php if (isset($errors["stok"])): ?>
                            <span class="err"><?= e($errors["stok"]) ?></span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Simpan Produk</button>
                    <a href="index.php" class="btn btn-ghost">Batal</a>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
