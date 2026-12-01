<?php
require_once "../config/db.php";
$pageTitle = "Tambah Penugasan Karyawan - PT Nofo";
$error = "";

// Ambil daftar Field Task beserta Kelompok Taninya
$stmtTasks = $conn->query("
    SELECT ft.taskid, ft.jenistugas, ft.status, fg.namakelompok
    FROM public.fieldtask ft
    INNER JOIN public.farmergroup fg ON ft.farmergroupid = fg.farmergroupid
    ORDER BY ft.taskid ASC
");
$tasks = $stmtTasks->fetchAll(PDO::FETCH_ASSOC);

// Ambil daftar Karyawan yang berstatus Aktif
$stmtEmps = $conn->query("
    SELECT employeeid, nama, status
    FROM public.employee
    WHERE status = 'Aktif'
    ORDER BY employeeid ASC
");
$employees = $stmtEmps->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $taskid = trim($_POST["taskid"] ?? "");
    $employeeid = trim($_POST["employeeid"] ?? "");

    if ($taskid === "" || $employeeid === "") {
        $error = "Silakan pilih Field Task dan Karyawan terlebih dahulu.";
    } else {
        try {
            // 1. Cek apakah karyawan sudah ditugaskan pada task yang sama
            $cekDuplikat = $conn->prepare("SELECT COUNT(*) FROM public.mengerjakan WHERE taskid = :taskid AND employeeid = :employeeid");
            $cekDuplikat->execute([":taskid" => $taskid, ":employeeid" => $employeeid]);
            if ($cekDuplikat->fetchColumn() > 0) {
                $error = "Karyawan tersebut sudah ditugaskan pada Field Task ini.";
            }

            // 2. Cek aturan bisnis: Maksimal 3 staf per task
            if ($error === "") {
                $cekMaxStaf = $conn->prepare("SELECT COUNT(*) FROM public.mengerjakan WHERE taskid = :taskid");
                $cekMaxStaf->execute([":taskid" => $taskid]);
                if ($cekMaxStaf->fetchColumn() >= 3) {
                    $error = "Tugas ini sudah mencapai batas maksimal 3 karyawan.";
                }
            }

            // 3. Cek aturan bisnis: Maksimal 4 task aktif per staf
            if ($error === "") {
                $cekMaxTask = $conn->prepare("
                    SELECT COUNT(*) 
                    FROM public.mengerjakan m
                    INNER JOIN public.fieldtask ft ON m.taskid = ft.taskid
                    WHERE m.employeeid = :employeeid AND ft.status <> 'Completed'
                ");
                $cekMaxTask->execute([":employeeid" => $employeeid]);
                if ($cekMaxTask->fetchColumn() >= 4) {
                    $error = "Karyawan ini sudah mencapai batas maksimal 4 tugas aktif.";
                }
            }

            // Jika lolos semua validasi, simpan ke tabel mengerjakan
            if ($error === "") {
                $stmtInsert = $conn->prepare("INSERT INTO public.mengerjakan (employeeid, taskid) VALUES (:employeeid, :taskid)");
                $stmtInsert->execute([
                    ":employeeid" => $employeeid,
                    ":taskid" => $taskid
                ]);

                header("Location: index.php?success=add");
                exit;
            }
        } catch (PDOException $e) {
            $error = "Terjadi kesalahan database: " . $e->getMessage();
        }
    }
}

include __DIR__ . "/../layout/header.php";
?>

<div class="container container-sm">
    <h1>Tugaskan Karyawan ke Field Task</h1>
    <p class="subtitle">Pilih tugas lapangan dan karyawan aktif yang akan ditugaskan.</p>

    <?php if ($error !== ""): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Pilih Field Task</label>
        <select name="taskid" required>
            <option value="">-- Pilih Field Task --</option>
            <?php foreach ($tasks as $t): ?>
                <option value="<?= htmlspecialchars($t['taskid']) ?>" <?= (($_POST['taskid'] ?? '') === $t['taskid']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($t['taskid']) ?> - <?= htmlspecialchars($t['jenistugas']) ?> (Kel. <?= htmlspecialchars($t['namakelompok']) ?> | <?= htmlspecialchars($t['status']) ?>)
                </option>
            <?php endforeach; ?>
        </select>

        <label>Pilih Karyawan (Status Aktif)</label>
        <select name="employeeid" required>
            <option value="">-- Pilih Karyawan --</option>
            <?php foreach ($employees as $emp): ?>
                <option value="<?= htmlspecialchars($emp['employeeid']) ?>" <?= (($_POST['employeeid'] ?? '') === $emp['employeeid']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($emp['employeeid']) ?> - <?= htmlspecialchars($emp['nama']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <div style="margin-top: 25px; display: flex; gap: 10px;">
            <button type="submit" class="btn">Simpan Penugasan</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<?php include __DIR__ . "/../layout/footer.php"; ?>