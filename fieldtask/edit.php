
<?php
require_once "../config/db.php";

$error = "";

// Mengambil Task ID dari URL
$taskid = $_GET["taskid"] ?? "";

if ($taskid === "") {
    die("Task ID tidak ditemukan.");
}

if (!preg_match('/^[A-Za-z0-9]+$/', $taskid)) {
    http_response_code(400);
    die("Format Task ID tidak valid. Task ID hanya boleh berisi huruf dan angka.");
}

// Mengambil data kelompok tani
$stmtGroup = $conn->query("
    SELECT farmergroupid, namakelompok
    FROM public.farmergroup
    ORDER BY farmergroupid
");

$groups = $stmtGroup->fetchAll(PDO::FETCH_ASSOC);

// Mengambil data Field Task
$stmt = $conn->prepare("
    SELECT *
    FROM public.fieldtask
    WHERE taskid = :taskid
");

$stmt->execute([":taskid" => $taskid]);
$task = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$task) {
    die("Data Field Task tidak ditemukan.");
}

// Proses update data
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $farmergroupid = $_POST["farmergroupid"] ?? "";
    $jenistugas = trim($_POST["jenistugas"] ?? "");
    $deskripsi = trim($_POST["deskripsi"] ?? "");
    $lokasi = trim($_POST["lokasi"] ?? "");
    $tglpenugasan = $_POST["tglpenugasan"] ?? "";
    $tglselesai = $_POST["tglselesai"] ?? "";
    $status = $_POST["status"] ?? "";
    $prioritas = $_POST["prioritas"] ?? "";

    if (
        $farmergroupid === "" || $jenistugas === "" ||
        $deskripsi === "" || $lokasi === "" ||
        $tglpenugasan === "" || $tglselesai === "" ||
        $status === "" || $prioritas === ""
    ) {
        $error = "Semua kolom wajib diisi.";
    } elseif ($tglselesai < $tglpenugasan) {
        $error = "Tanggal selesai tidak boleh sebelum tanggal penugasan.";
    } elseif (!in_array($status, ["Assigned", "On Field", "Pending Review", "Completed"], true)) {
        $error = "Status tidak valid.";
    } elseif (!in_array($prioritas, ["Tinggi", "Sedang", "Rendah"], true)) {
        $error = "Prioritas tidak valid.";
    } else {
        try {
            $sql = "UPDATE public.fieldtask
                    SET farmergroupid = :farmergroupid,
                        jenistugas = :jenistugas,
                        deskripsi = :deskripsi,
                        lokasi = :lokasi,
                        tglpenugasan = :tglpenugasan,
                        tglselesai = :tglselesai,
                        status = :status,
                        prioritas = :prioritas
                    WHERE taskid = :taskid";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                ":farmergroupid" => $farmergroupid,
                ":jenistugas" => $jenistugas,
                ":deskripsi" => $deskripsi,
                ":lokasi" => $lokasi,
                ":tglpenugasan" => $tglpenugasan,
                ":tglselesai" => $tglselesai,
                ":status" => $status,
                ":prioritas" => $prioritas,
                ":taskid" => $taskid
            ]);

            header("Location: index.php?updated=1");
            exit;

        } catch (PDOException $e) {
            $error = "Gagal memperbarui data. Periksa kembali input.";
        }
    }

    // Mempertahankan input jika terjadi kesalahan
    $task = array_merge($task, $_POST);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Field Task - PT Nofo</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/nofo_project/assets/css/style.css">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 0;
        }

        .container {
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        h1 {
            color: #263746;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 11px;
            margin-top: 7px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            margin-top: 25px;
            padding: 12px 20px;
            background: #263746;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .error {
            color: #b91c1c;
            background: #fee2e2;
            padding: 12px;
            border-radius: 5px;
        }

        a {
            color: #263746;
        }
    </style>
</head>

<body>
<?php include __DIR__ . '/../layout/navbar.php'; ?>

<div class="container container-sm">

    <h1>Edit Field Task</h1>
    <p>Ubah informasi tugas lapangan PT Nofo.</p>

    <?php if ($error !== ""): ?>
        <p class="error">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <label>Task ID</label>
        <input type="text"
               value="<?= htmlspecialchars($task['taskid']) ?>"
               readonly>

        <label>Kelompok Tani</label>
        <select name="farmergroupid" required>
            <?php foreach ($groups as $group): ?>
                <option
                    value="<?= htmlspecialchars($group['farmergroupid']) ?>"
                    <?= $task['farmergroupid'] === $group['farmergroupid'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($group['namakelompok']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Jenis Tugas</label>
        <input type="text" name="jenistugas"
               value="<?= htmlspecialchars($task['jenistugas']) ?>"
               required>

        <label>Deskripsi</label>
        <textarea name="deskripsi" rows="3" required><?= htmlspecialchars($task['deskripsi']) ?></textarea>

        <label>Lokasi</label>
        <input type="text" name="lokasi"
               value="<?= htmlspecialchars($task['lokasi']) ?>"
               required>

        <label>Tanggal Penugasan</label>
        <input type="date" name="tglpenugasan"
               value="<?= htmlspecialchars($task['tglpenugasan']) ?>"
               required>

        <label>Tanggal Selesai</label>
        <input type="date" name="tglselesai"
               value="<?= htmlspecialchars($task['tglselesai']) ?>"
               required>

        <label>Status</label>
        <select name="status" required>
            <?php
            $statuses = ["Assigned", "On Field", "Pending Review", "Completed"];
            foreach ($statuses as $s):
            ?>
                <option value="<?= $s ?>"
                    <?= $task['status'] === $s ? 'selected' : '' ?>>
                    <?= $s ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Prioritas</label>
        <select name="prioritas" required>
            <?php
            $priorities = ["Tinggi", "Sedang", "Rendah"];
            foreach ($priorities as $p):
            ?>
                <option value="<?= $p ?>"
                    <?= $task['prioritas'] === $p ? 'selected' : '' ?>>
                    <?= $p ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Simpan Perubahan</button>

    </form>

    <br>
    <a href="index.php">Kembali ke Daftar Field Task</a>

</div>

</body>
</html>
