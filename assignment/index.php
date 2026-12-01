<?php
require_once "../config/db.php";
$pageTitle = "Penugasan Karyawan - PT Nofo";

// Query JOIN 4 tabel: mengerjakan, fieldtask, employee, farmergroup
$sql = "
    SELECT 
        m.taskid,
        m.employeeid,
        e.nama AS nama_karyawan,
        e.status AS status_karyawan,
        ft.jenistugas,
        ft.lokasi AS lokasi_tugas,
        ft.tglpenugasan,
        ft.tglselesai,
        ft.status AS status_tugas,
        fg.farmergroupid,
        fg.namakelompok,
        fg.komoditas
    FROM public.mengerjakan m
    INNER JOIN public.employee e ON m.employeeid = e.employeeid
    INNER JOIN public.fieldtask ft ON m.taskid = ft.taskid
    INNER JOIN public.farmergroup fg ON ft.farmergroupid = fg.farmergroupid
    ORDER BY ft.taskid ASC, e.employeeid ASC
";

$stmt = $conn->query($sql);
$assignments = $stmt->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . "/../layout/header.php";
?>

<div class="container">
    <h1>Daftar Penugasan Karyawan</h1>
    <p class="subtitle">Pengelolaan penugasan karyawan pada setiap Field Task dan kelompok tani mitra PT Nofo.</p>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">
            <?php
            if ($_GET['success'] === 'add') echo "Karyawan berhasil ditugaskan ke Field Task!";
            elseif ($_GET['success'] === 'delete') echo "Penugasan karyawan berhasil dibatalkan!";
            ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-error">
            <?= htmlspecialchars($_GET['error']) ?>
        </div>
    <?php endif; ?>

    <a href="create.php" class="btn">+ Tugaskan Karyawan</a>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Task ID</th>
                    <th>Jenis Tugas & Lokasi</th>
                    <th>Kelompok Tani</th>
                    <th>Karyawan Ditugaskan</th>
                    <th>Jadwal</th>
                    <th>Status Tugas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($assignments) === 0): ?>
                    <tr>
                        <td colspan="7" style="text-align:center;">Belum ada data penugasan karyawan.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($assignments as $row): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($row['taskid']) ?></strong></td>
                            <td>
                                <?= htmlspecialchars($row['jenistugas']) ?><br>
                                <small style="color:#64748b;">Lokasi: <?= htmlspecialchars($row['lokasi_tugas']) ?></small>
                            </td>
                            <td>
                                <?= htmlspecialchars($row['namakelompok']) ?> (<?= htmlspecialchars($row['farmergroupid']) ?>)<br>
                                <small style="color:#64748b;">Komoditas: <?= htmlspecialchars($row['komoditas']) ?></small>
                            </td>
                            <td>
                                <strong><?= htmlspecialchars($row['nama_karyawan']) ?></strong><br>
                                <small style="color:#64748b;">ID: <?= htmlspecialchars($row['employeeid']) ?> (<?= htmlspecialchars($row['status_karyawan']) ?>)</small>
                            </td>
                            <td>
                                <?= htmlspecialchars($row['tglpenugasan']) ?> s/d<br>
                                <?= htmlspecialchars($row['tglselesai']) ?>
                            </td>
                            <td><span class="badge"><?= htmlspecialchars($row['status_tugas']) ?></span></td>
                            <td>
                                <form action="delete.php" method="POST" onsubmit="return confirmDelete('Batalkan penugasan <?= htmlspecialchars($row['nama_karyawan'], ENT_QUOTES) ?> pada tugas <?= htmlspecialchars($row['taskid'], ENT_QUOTES) ?>?')">
                                    <input type="hidden" name="taskid" value="<?= htmlspecialchars($row['taskid']) ?>">
                                    <input type="hidden" name="employeeid" value="<?= htmlspecialchars($row['employeeid']) ?>">
                                    <button type="submit" class="btn btn-danger">Batalkan</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . "/../layout/footer.php"; ?>