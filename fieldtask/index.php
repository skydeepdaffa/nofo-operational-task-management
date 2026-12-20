
<?php
require_once "../config/db.php";

// Mengambil filter prioritas dari URL
$selectedPriority = $_GET['prioritas'] ?? "";

$validPriorities = ["Tinggi", "Sedang", "Rendah"];

if (!in_array($selectedPriority, $validPriorities, true)) {
    $selectedPriority = "";
}

// Query daftar Field Task
$query = "SELECT
            ft.taskid,
            ft.jenistugas,
            ft.deskripsi,
            ft.lokasi,
            ft.tglpenugasan,
            ft.tglselesai,
            ft.status,
            ft.prioritas,
            fg.namakelompok
          FROM public.fieldtask ft
          LEFT JOIN public.farmergroup fg
          ON ft.farmergroupid = fg.farmergroupid";

// Menambahkan filter jika prioritas dipilih
if ($selectedPriority !== "") {
    $query .= " WHERE ft.prioritas = :prioritas";
}

// Mengurutkan berdasarkan prioritas tertinggi
$query .= " ORDER BY
            CASE ft.prioritas
                WHEN 'Tinggi' THEN 1
                WHEN 'Sedang' THEN 2
                WHEN 'Rendah' THEN 3
                ELSE 4
            END,
            ft.taskid";

$stmt = $conn->prepare($query);

if ($selectedPriority !== "") {
    $stmt->bindValue(":prioritas", $selectedPriority, PDO::PARAM_STR);
}

$stmt->execute();

$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Field Task - PT Nofo</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/nofo_project/assets/css/style.css">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 0;
        }

        h1 {
            color: #263746;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #263746;
            color: white;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }

        .filter-container {
            margin: 18px 0;
            padding: 15px;
            background: white;
            border-radius: 8px;
        }

        .filter-container label {
            font-weight: bold;
            margin-right: 10px;
        }

        .filter-container select {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .filter-container button {
            padding: 8px 14px;
            background: #263746;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .filter-container button:hover {
            background: #40566b;
        }

        .reset-filter {
            margin-left: 8px;
            color: #263746;
        }
    </style>
</head>

<body>
<?php include __DIR__ . '/../layout/navbar.php'; ?>

<div class="fieldtask-page">

    <h1>PT Nofo - Field Task Management</h1>
    <p>Daftar seluruh tugas lapangan PT Nofo.</p>

    <?php if (($_GET['success'] ?? '') === '1'): ?>
        <div class="alert alert-success">Field Task berhasil ditambahkan.</div>
    <?php endif; ?>

    <?php if (($_GET['updated'] ?? '') === '1'): ?>
        <div class="alert alert-success">Field Task berhasil diperbarui.</div>
    <?php endif; ?>

    <?php if (($_GET['deleted'] ?? '') === '1'): ?>
        <div class="alert alert-success">Field Task berhasil dihapus.</div>
    <?php endif; ?>

    <?php if (($_GET['deleted'] ?? '') === '0'): ?>
        <div class="alert alert-error">Data tidak ditemukan atau tidak dapat dihapus.</div>
    <?php endif; ?>

    <a class="btn" href="create.php">+ Tambah Field Task</a>

    <!-- Filter berdasarkan prioritas -->
    <div class="filter-container">
        <form method="GET">
            <label for="prioritas">Filter Prioritas:</label>

            <select name="prioritas" id="prioritas">
                <option value="" <?= $selectedPriority === "" ? "selected" : "" ?>>
                    Semua Prioritas
                </option>

                <option value="Tinggi" <?= $selectedPriority === "Tinggi" ? "selected" : "" ?>>
                    Tinggi
                </option>

                <option value="Sedang" <?= $selectedPriority === "Sedang" ? "selected" : "" ?>>
                    Sedang
                </option>

                <option value="Rendah" <?= $selectedPriority === "Rendah" ? "selected" : "" ?>>
                    Rendah
                </option>
            </select>

            <button type="submit">Tampilkan</button>

            <a class="reset-filter" href="index.php">Reset Filter</a>
        </form>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Task ID</th>
                    <th>Jenis Tugas</th>
                    <th>Kelompok Tani</th>
                    <th>Lokasi</th>
                    <th>Tanggal Penugasan</th>
                    <th>Tanggal Selesai</th>
                    <th>Status</th>
                    <th>Prioritas</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (count($tasks) > 0): ?>

                    <?php foreach ($tasks as $task): ?>
                    <tr>
                        <td><?= htmlspecialchars($task['taskid']) ?></td>
                        <td><?= htmlspecialchars($task['jenistugas']) ?></td>
                        <td><?= htmlspecialchars($task['namakelompok'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($task['lokasi']) ?></td>
                        <td><?= htmlspecialchars($task['tglpenugasan']) ?></td>
                        <td><?= htmlspecialchars($task['tglselesai']) ?></td>
                        <td><?= htmlspecialchars($task['status']) ?></td>
                        <td><?= htmlspecialchars($task['prioritas']) ?></td>

                        <td class="action-cell">
                            <a class="btn" href="edit.php?taskid=<?= urlencode($task['taskid']) ?>">
                                Edit
                            </a>

                            <form action="delete.php" method="POST"
                                  style="display:inline;"
                                  onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">

                                <input type="hidden" name="taskid"
                                       value="<?= htmlspecialchars($task['taskid']) ?>">

                                <button type="submit"
                                        style="background:#dc2626;color:white;
                                               border:none;padding:6px 10px;
                                               border-radius:4px;cursor:pointer;">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="9" style="text-align:center;">
                            Tidak ada Field Task dengan prioritas tersebut.
                        </td>
                    </tr>

                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <p style="margin-top:16px;">
        Total Field Task: <?= count($tasks) ?> data
    </p>

</div>
</body>
</html>
