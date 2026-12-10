<?php
// ============================================================
// Point 3: Helper Keamanan Output (Anti-XSS) & Format Data
// ============================================================

/**
 * Meng-escape teks dari database/input pengguna agar aman di HTML.
 */
function e(?string $teks): string
{
    return htmlspecialchars($teks ?? "", ENT_QUOTES, "UTF-8");
}

/**
 * Memformat angka desimal menjadi format mata uang Rupiah.
 */
function rupiah(float|string $angka): string
{
    return "Rp " . number_format((float) $angka, 0, ",", ".");
}
