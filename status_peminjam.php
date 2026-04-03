<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Peminjaman - Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <h1 class="mb-4">Status Peminjaman Anggota Perpustakaan</h1>

        <?php
        // Data Anggota
        $nama_anggota = "Budi Santoso";
        $total_pinjaman = 2;
        $buku_terlambat = 1;
        $hari_keterlambatan = 5;

        // Hitung Denda
        $denda = 1000 * $hari_keterlambatan * $buku_terlambat;

        // Cek Maksimal Denda
        if ($denda > 50000) {
            $denda = 50000;
        }

        // Cek Status Bisa Pinjam
        if ($buku_terlambat > 0 || $total_pinjaman >= 3) {
            $bisa_pinjam = false;
            if ($buku_terlambat > 0) {
                $alasan = "Masih ada buku yang terlambat dikembalikan!";
            } else {
                $alasan = "Pinjaman sudah mencapai maksimal 3 buku!";
            }
        } else {
            $bisa_pinjam = true;
            $sisa_kuota = 3 - $total_pinjaman;
        }

        // Switch Level Member
        switch (true) {
            case ($total_pinjaman <= 5):
                $level_member = "Bronze";
                $badge_level = "bg-warning text-dark";
                break;
            case ($total_pinjaman <= 15):
                $level_member = "Silver";
                $badge_level = "bg-secondary";
                break;
            default:
                $level_member = "Gold";
                $badge_level = "bg-warning";
                break;
        }
        ?>

        <!-- Informasi Anggota -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Informasi Anggota</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="200">Nama Anggota</th>
                        <td>: <?php echo $nama_anggota; ?></td>
                    </tr>
                    <tr>
                        <th>Level Member</th>
                        <td>: <span class="badge <?php echo $badge_level; ?>"><?php echo $level_member; ?></span></td>
                    </tr>
                    <tr>
                        <th>Total Pinjaman</th>
                        <td>: <?php echo $total_pinjaman; ?> buku</td>
                    </tr>
                    <tr>
                        <th>Buku Terlambat</th>
                        <td>: <?php echo $buku_terlambat; ?> buku</td>
                    </tr>
                    <tr>
                        <th>Hari Keterlambatan</th>
                        <td>: <?php echo $hari_keterlambatan; ?> hari</td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Status Peminjaman -->
        <div class="card mb-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">Status Peminjaman</h5>
            </div>
            <div class="card-body">
                <?php if ($bisa_pinjam): ?>
                    <div class="alert alert-success">
                        <strong>Bisa Meminjam!</strong> Sisa kuota: <?php echo $sisa_kuota; ?> buku lagi.
                    </div>
                <?php else: ?>
                    <div class="alert alert-danger">
                        <strong>Tidak Bisa Meminjam!</strong> <?php echo $alasan; ?>
                    </div>
                <?php endif; ?>

                <!-- Peringatan Keterlambatan -->
                <?php if ($buku_terlambat > 0): ?>
                    <div class="alert alert-warning">
                        <strong>Peringatan!</strong> Kamu memiliki <?php echo $buku_terlambat; ?> buku terlambat
                        selama <?php echo $hari_keterlambatan; ?> hari.
                    </div>
                <?php endif; ?>

                <!-- Info Denda -->
                <table class="table table-borderless">
                    <tr>
                        <th width="200">Total Denda</th>
                        <td>: <span class="badge bg-danger">Rp <?php echo number_format($denda, 0, ',', '.'); ?></span></td>
                    </tr>
                    <tr>
                        <th>Status Denda</th>
                        <td>:
                            <?php if ($denda == 50000): ?>
                                <span class="badge bg-danger">Denda Maksimal!</span>
                            <?php elseif ($denda > 0): ?>
                                <span class="badge bg-warning text-dark">Ada Denda</span>
                            <?php else: ?>
                                <span class="badge bg-success">Tidak Ada Denda</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Kuota Pinjam</th>
                        <td>:
                            <?php if ($bisa_pinjam): ?>
                                <span class="badge bg-success">Tersedia (<?php echo $sisa_kuota; ?> buku)</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Tidak Tersedia</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>