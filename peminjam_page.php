<?php
// --- 1. LOGIKA PEMROSESAN (PHP) ---

// A. Proses Kirim Permintaan Pinjam
if (isset($_GET['proses_pinjam'])) {
    $id_alat = $_GET['proses_pinjam'];
    $id_user = $_SESSION['user_id'];
    
    // Simpan ke tabel transaksi dengan status 'pending'
    $query_pinjam = mysqli_query($conn, "INSERT INTO transaksi (user_id, alat_id, tgl_pinjam, status_transaksi) 
                                         VALUES ('$id_user', '$id_alat', NOW(), 'pending')");
    
    if($query_pinjam) {
        echo "<script>alert('Permintaan terkirim! Tunggu persetujuan Admin.'); window.location='index.php';</script>";
    }
}

// B. Proses Kembalikan Barang (Oleh Siswa)
if (isset($_GET['kembalikan_barang'])) {
    $id_transaksi = $_GET['kembalikan_barang'];
    // Ubah status jadi 'dikembalikan' agar divalidasi admin dulu
    mysqli_query($conn, "UPDATE transaksi SET status_transaksi='dikembalikan' WHERE id=$id_transaksi");
    echo "<script>alert('Laporan terkirim! Silakan serahkan alat ke Admin untuk dicek.'); window.location='index.php';</script>";
}
?>

<style>
    .peminjam-box { background: #ffffff; padding: 25px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); margin-bottom: 30px; font-family: sans-serif; }
    .header-title { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
    .loan-table { width: 100%; border-collapse: separate; border-spacing: 0 10px; }
    .loan-table th { padding: 15px; color: #636e72; font-weight: 600; font-size: 13px; border-bottom: 2px solid #f1f2f6; text-align: left; }
    .loan-table td { padding: 15px; background: #fdfdfd; border-top: 1px solid #f1f2f6; border-bottom: 1px solid #f1f2f6; }
    
    /* Status & Buttons */
    .status-badge { padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: bold; display: inline-block; }
    .status-ready { background: #e3fcef; color: #00b894; }
    .status-dipinjam { background: #fff5f5; color: #ff7675; }
    .status-pending { background: #fff9db; color: #f08c00; }
    .status-aktif { background: #e0e7ff; color: #4338ca; }

    .btn-action { display: inline-block; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: bold; transition: 0.3s; border: none; cursor: pointer; }
    .btn-pinjam { background: linear-gradient(135deg, #6c5ce7, #a29bfe); color: white !important; }
    .btn-kembali { background: #00b894; color: white !important; }
    .btn-disabled { background: #dfe6e9; color: #b2bec3 !important; cursor: not-allowed; }
</style>

<?php
$my_id = $_SESSION['user_id'];
$q_my_loan = mysqli_query($conn, "SELECT t.id AS id_t, a.nama_alat, a.id AS id_a, t.tgl_pinjam 
                                  FROM transaksi t JOIN alat a ON t.alat_id = a.id 
                                  WHERE t.user_id = $my_id AND t.status_transaksi = 'aktif'");

if(mysqli_num_rows($q_my_loan) > 0) {
?>
<div class="peminjam-box" style="border: 2px solid #6c5ce7;">
    <div class="header-title">
        <h3 style="margin: 0; color: #6c5ce7;">🎒 Barang yang Sedang Kamu Bawa</h3>
    </div>
    <table class="loan-table">
        <thead>
            <tr>
                <th width="50">No</th>
                <th>Nama Alat</th>
                <th>Waktu Pinjam</th>
                <th style="text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no_bawa = 1;
            while($my = mysqli_fetch_assoc($q_my_loan)) { 
            ?>
            <tr>
                <td><?= $no_bawa++; ?></td>
                <td><strong><?= $my['nama_alat']; ?></strong></td>
                <td><small><?= date('d M, H:i', strtotime($my['tgl_pinjam'])); ?> WIB</small></td>
                <td style="text-align: center;">
                    <a href="?kembalikan_barang=<?= $my['id_t']; ?>" 
                       class="btn-action btn-kembali" 
                       onclick="return confirm('Apakah kamu sudah selesai menggunakan alat ini?')">
                       Kembalikan Sekarang
                    </a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
<?php } ?>

<div class="peminjam-box">
    <div class="header-title">
        <h3 style="margin: 0; color: #2d3436;">🛠️ Daftar Inventaris Alat Sekolah</h3>
    </div>
    
    <p style="color: #636e72; font-size: 14px;">Pilih alat yang ingin kamu gunakan. Klik <b>Pinjam</b> untuk meminta persetujuan Admin.</p>

    <table class="loan-table">
        <thead>
            <tr>
                <th width="50">No</th> <th width="100">Gambar</th> <th>Nama Alat</th>
                <th>Ketersediaan</th>
                <th style="text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = mysqli_query($conn, "SELECT * FROM alat WHERE status != 'dijual' ORDER BY nama_alat ASC");
            $no_inv = 1; // 1. Mulai nomor dari 1
            
            while($d = mysqli_fetch_assoc($sql)){
                $id_a = $d['id'];
                $q_cek = mysqli_query($conn, "SELECT id FROM transaksi WHERE alat_id = $id_a AND status_transaksi = 'pending'");
                $is_pending = mysqli_num_rows($q_cek) > 0;
                $is_ready = ($d['status'] == 'ready' && !$is_pending);
            ?>
            <tr>
                <td><?= $no_inv++; ?></td> 

                <td>
                    <?php if (!empty($d['gambar_alat'])) { ?>
                        <img src="<?= $d['gambar_alat']; ?>" alt="<?= $d['nama_alat']; ?>" 
                             style="width: 70px; height: 70px; object-fit: cover; border-radius: 8px;">
                    <?php } else { ?>
                        <span style="color:#ccc; font-size:11px;">No Image</span>
                    <?php } ?>
                </td>

                <td>
                    <span style="font-weight: bold; color: #2d3436; font-size: 15px;"><?= $d['nama_alat']; ?></span>
                </td>
                <td>
                    <?php if($is_pending) { ?>
                        <span class="status-badge status-pending">⏳ Menunggu Persetujuan</span>
                    <?php } else { ?>
                        <span class="status-badge <?= $is_ready ? 'status-ready' : 'status-dipinjam'; ?>">
                            <?= $is_ready ? '✅ Tersedia' : '❌ Sedang Dipakai'; ?>
                        </span>
                    <?php } ?>
                </td>
                <td style="text-align: center;">
                    <?php if($is_ready) { ?>
                        <a href="?proses_pinjam=<?= $d['id']; ?>" 
                           class="btn-action btn-pinjam"
                           onclick="return confirm('Kirim permintaan pinjam untuk alat ini?')">
                           Pinjam
                        </a>
                    <?php } else { ?>
                        <a href="#" class="btn-action btn-disabled">
                             <?= $is_pending ? 'Dalam Antrean' : 'Tidak Tersedia'; ?>
                        </a>
                    <?php } ?>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>