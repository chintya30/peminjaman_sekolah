<style>
    /* Styling khusus untuk tabel Customer */
    .container-customer {
        background: #fff;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }

    .table-custom {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin-top: 15px;
        overflow: hidden;
        border-radius: 8px;
        border: 1px solid #eee;
    }

    .table-custom th {
        background-color: #4A90E2;
        color: white;
        text-transform: uppercase;
        font-size: 13px;
        letter-spacing: 1px;
        padding: 15px;
    }

    .table-custom td {
        padding: 12px 15px;
        border-bottom: 1px solid #eee;
        color: #555;
    }

    .table-custom tr:hover {
        background-color: #f9f9fb;
    }

    /* Badge Status */
    .badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
        text-transform: capitalize;
    }

    .ready {
        background-color: #e6f9ed;
        color: #1eb955;
    }

    .dipinjam {
        background-color: #fff4e5;
        color: #ff9800;
    }

    .rusak {
        background-color: #ffe9e9;
        color: #f44336;
    }
</style>

<div class="container-customer">
    <h3 style="color: #333; border-left: 5px solid #4A90E2; padding-left: 10px;">
        Daftar Inventaris Alat Sekolah
    </h3>
    <p style="color: #888; font-size: 14px;">Cek ketersediaan alat sebelum meminjam ke ruang Sarpras.</p>

    <table class="table-custom">
        <thead>
            <tr>
                <th>Nama Alat</th>
                <th style="text-align: center;">Status Ketersediaan</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $res = mysqli_query($conn, "SELECT * FROM alat");
            if (mysqli_num_rows($res) > 0) {
                while($r = mysqli_fetch_assoc($res)) {
                    // Logika penentuan warna badge
                    $status_class = '';
                    if($r['status'] == 'ready') $status_class = 'ready';
                    elseif($r['status'] == 'dipinjam') $status_class = 'dipinjam';
                    else $status_class = 'rusak';

                    echo "<tr>
                            <td><strong>{$r['nama_alat']}</strong></td>
                            <td style='text-align: center;'>
                                <span class='badge {$status_class}'>{$r['status']}</span>
                            </td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='2' style='text-align:center;'>Belum ada alat terdaftar.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>