<?php
// --- 1. LOGIKA PEMROSESAN (PHP) ---

// A. Proses Persetujuan (ACC) Pinjaman
if (isset($_GET['acc_pinjam'])) {
    $id_t = $_GET['acc_pinjam'];
    $id_a = $_GET['id_alat'];
    mysqli_query($conn, "UPDATE transaksi SET status_transaksi='aktif' WHERE id=$id_t");
    mysqli_query($conn, "UPDATE alat SET status='dipinjam' WHERE id=$id_a");
    echo "<script>alert('Peminjaman Disetujui!'); window.location='index.php';</script>";
}

// B. Logika ACC Pengembalian
if (isset($_GET['acc_kembali'])) {
    $id_t = $_GET['acc_kembali'];
    $id_a = $_GET['id_alat'];
    mysqli_query($conn, "UPDATE alat SET status='ready' WHERE id=$id_a");
    mysqli_query($conn, "UPDATE transaksi SET tgl_kembali=NOW(), status_transaksi='selesai' WHERE id=$id_t");
    echo "<script>alert('Pengembalian Alat Disetujui!'); window.location='index.php';</script>";
}

// C. Proses Tolak Pinjaman
if (isset($_GET['tolak_pinjam'])) {
    $id_t = $_GET['tolak_pinjam'];
    mysqli_query($conn, "DELETE FROM transaksi WHERE id=$id_t");
    echo "<script>alert('Permintaan Pinjam Ditolak.'); window.location='index.php';</script>";
}

// D. Proses Konfirmasi Kembali
if (isset($_GET['konfirmasi_kembali'])) {
    $id_transaksi = $_GET['konfirmasi_kembali'];
    $id_alat = $_GET['id_alat'];
    mysqli_query($conn, "UPDATE alat SET status='ready' WHERE id=$id_alat");
    mysqli_query($conn, "UPDATE transaksi SET tgl_kembali=NOW(), status_transaksi='selesai' WHERE id=$id_transaksi");
    echo "<script>alert('Alat telah dikembalikan!'); window.location='index.php';</script>";
}

// E. Proses Tambah Alat Baru
if (isset($_POST['tambah_alat'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_alat']);
    $gambar = null;
    if (isset($_FILES['gambar_alat']) && $_FILES['gambar_alat']['error'] == 0) {
        $target_dir = "uploads/";
        $nama_file = basename($_FILES["gambar_alat"]["name"]);
        $target_file = $target_dir . uniqid() . "_" . $nama_file;
        $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
        if (in_array($imageFileType, array('jpg', 'jpeg', 'png', 'gif'))) {
            if (move_uploaded_file($_FILES["gambar_alat"]["tmp_name"], $target_file)) {
                $gambar = $target_file;
            }
        }
    }
    mysqli_query($conn, "INSERT INTO alat (nama_alat, gambar_alat, status) VALUES ('$nama', '$gambar', 'ready')");
    echo "<script>alert('Alat Berhasil Ditambahkan!'); window.location='index.php';</script>";
}
?>

<style>
    .admin-section { margin-bottom: 35px; }
    .section-title { font-size: 18px; color: #2d3436; margin-bottom: 15px; display: flex; align-items: center; gap: 10px; font-weight: bold; border-left: 4px solid #6c5ce7; padding-left: 10px; }
    .card-acc { background: #f0f3ff; border: 1px solid #dbe2ff; border-radius: 12px; padding: 20px; }
    .card-kembali { background: #e6f9ed; border: 1px solid #c3e6cb; border-radius: 12px; padding: 20px; margin-bottom: 20px; }
    .card-monitoring { background: #fffdf2; border: 1px solid #ffeaa7; border-radius: 12px; padding: 20px; }
    .admin-table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; }
    .admin-table th { background: #f8f9fa; padding: 12px; font-size: 13px; text-align: left; border-bottom: 2px solid #eee; }
    .admin-table td { padding: 12px; border-bottom: 1px solid #eee; font-size: 14px; }
    .badge-status { padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: bold; text-transform: uppercase; }
    .bg-ready { background: #e6f9ed; color: #1eb955; }
    .bg-booked { background: #fff4e5; color: #ff9800; }
    .btn-small { padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: bold; color: white !important; display: inline-block; }
    .btn-green { background: #27ae60; }
    .btn-red { background: #e74c3c; }
    .btn-blue { background: #0984e3; }
</style>

<div class="admin-section card-acc">
    <div class="section-title" style="border-color: #0984e3;">🔔 Butuh Persetujuan (ACC)</div>
    <table class="admin-table">
        <thead>
            <tr>
                <th width="50">No</th>
                <th>Nama Siswa</th>
                <th>Alat</th>
                <th style="text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $q_acc = mysqli_query($conn, "SELECT t.id AS id_t, u.username, a.nama_alat, a.id AS id_a FROM transaksi t JOIN users u ON t.user_id = u.id JOIN alat a ON t.alat_id = a.id WHERE t.status_transaksi = 'pending'");
            $no_acc = 1;
            if(mysqli_num_rows($q_acc) == 0) { echo "<tr><td colspan='4' style='text-align:center; color:#888; padding: 20px;'>Tidak ada permintaan baru.</td></tr>"; }
            while($r = mysqli_fetch_assoc($q_acc)){
            ?>
            <tr>
                <td><?php echo $no_acc++; ?></td>
                <td><strong><?= strtoupper($r['username']); ?></strong></td>
                <td><?= $r['nama_alat']; ?></td>
                <td style="text-align: center;">
                    <a href="?acc_pinjam=<?= $r['id_t']; ?>&id_alat=<?= $r['id_a']; ?>" class="btn-small btn-green">SETUJUI</a>
                    <a href="?tolak_pinjam=<?= $r['id_t']; ?>" class="btn-small btn-red" onclick="return confirm('Tolak?')">TOLAK</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<div class="admin-section card-kembali">
    <div class="section-title" style="border-color: #27ae60;">🔄 Butuh Konfirmasi Kembali</div>
    <table class="admin-table">
        <thead>
            <tr>
                <th width="50">No</th>
                <th>Nama Siswa</th>
                <th>Alat</th>
                <th style="text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $q_kembali = mysqli_query($conn, "SELECT t.id AS id_t, u.username, a.nama_alat, a.id AS id_a FROM transaksi t JOIN users u ON t.user_id = u.id JOIN alat a ON t.alat_id = a.id WHERE t.status_transaksi = 'dikembalikan'");
            $no_k = 1;
            if(mysqli_num_rows($q_kembali) == 0) { echo "<tr><td colspan='4' style='text-align:center; color:#888; padding: 20px;'>Kosong.</td></tr>"; }
            while($k = mysqli_fetch_assoc($q_kembali)){
            ?>
            <tr>
                <td><?php echo $no_k++; ?></td>
                <td><strong><?= strtoupper($k['username']); ?></strong></td>
                <td><?= $k['nama_alat']; ?></td>
                <td style="text-align: center;">
                    <a href="?acc_kembali=<?= $k['id_t']; ?>&id_alat=<?= $k['id_a']; ?>" class="btn-small btn-green">SETUJUI KEMBALI</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<div class="admin-section card-monitoring">
    <div class="section-title" style="border-color: #f1c40f;">🔍 Monitoring Peminjaman Aktif</div>
    <table class="admin-table">
        <thead>
            <tr>
                <th width="50">No</th>
                <th>Siswa</th>
                <th>Alat</th>
                <th>Waktu Pinjam</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $q_monitor = mysqli_query($conn, "SELECT t.id AS id_t, u.username, a.nama_alat, a.id AS id_a, t.tgl_pinjam FROM transaksi t JOIN users u ON t.user_id = u.id JOIN alat a ON t.alat_id = a.id WHERE t.status_transaksi = 'aktif'");
            $no_m = 1;
            if(mysqli_num_rows($q_monitor) == 0) { echo "<tr><td colspan='5' style='text-align:center; color:#888; padding: 20px;'>Kosong.</td></tr>"; }
            while($m = mysqli_fetch_assoc($q_monitor)){
            ?>
            <tr>
                <td><?php echo $no_m++; ?></td>
                <td><strong><?= strtoupper($m['username']); ?></strong></td>
                <td><?= $m['nama_alat']; ?></td>
                <td><small><?= date('H:i', strtotime($m['tgl_pinjam'])); ?> WIB</small></td>
                <td><a href="?konfirmasi_kembali=<?= $m['id_t']; ?>&id_alat=<?= $m['id_a']; ?>" class="btn-small btn-blue">Konfirmasi Kembali</a></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<div class="admin-section">
    <div class="section-title">➕ Tambah Inventaris Alat</div>
    <form method="POST" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 10px; background: #f8f9fa; padding: 15px; border-radius: 10px;">
        <input type="text" name="nama_alat" placeholder="Nama alat baru..." required style="padding: 10px; border-radius: 6px; border: 1px solid #ddd;">
        <input type="file" name="gambar_alat" accept="image/*" style="padding: 10px; border-radius: 6px; border: 1px solid #ddd; background: white;">
        <button type="submit" name="tambah_alat" style="background: #6c5ce7; color:white; padding: 10px; border:none; border-radius: 6px; font-weight:bold; cursor:pointer;">Simpan Alat</button>
    </form>
</div>

<div class="admin-section">
    <div class="section-title">📦 Semua Inventaris</div>
    <table class="admin-table">
        <thead>
            <tr>
                <th width="60">No</th>
                <th width="100">Gambar</th> 
                <th>Nama Alat</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $q_alat = mysqli_query($conn, "SELECT * FROM alat ORDER BY id DESC"); 
            $no_i = 1;
            while($row = mysqli_fetch_assoc($q_alat)){
            ?>
            <tr>
                <td><?php echo $no_i++; ?></td>
                <td>
                    <?php if (!empty($row['gambar_alat'])) { ?>
                        <img src="<?= $row['gambar_alat']; ?>" style="width: 70px; height: 70px; object-fit: cover; border-radius: 8px;">
                    <?php } else { echo "No Image"; } ?>
                </td>
                <td><strong><?= $row['nama_alat']; ?></strong></td>
                <td><span class="badge-status <?= ($row['status'] == 'ready') ? 'bg-ready' : 'bg-booked'; ?>"><?= $row['status']; ?></span></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>