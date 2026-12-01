
<?php
require_once "../config/db.php";

$error = "";

// Mengambil data farmer group dari database
$stmtGroup = $conn->query("
    SELECT farmergroupid, namakelompok
    FROM public.farmergroup
    ORDER BY farmergroupid
");

$groups = $stmtGroup->fetchAll(PDO::FETCH_ASSOC);

// Proses menyimpan data
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $taskid = trim($_POST["taskid"] ?? "");
    $farmergroupid = $_POST["farmergroupid"] ?? "";
    $jenistugas = trim($_POST["jenistugas"] ?? "");
    $deskripsi = trim($_POST["deskripsi"] ?? "");
    $lokasi = trim($_POST["lokasi"] ?? "");
    $tglpenugasan = $_POST["tglpenugasan"] ?? "";
    $tglselesai = $_POST["tglselesai"] ?? "";
    $status = $_POST["status"] ?? "";
    $prioritas = $_POST["prioritas"] ?? "";

    if (
        $taskid === "" || $farmergroupid === "" ||
        $jenistugas === "" || $deskripsi === "" ||
        $lokasi === "" || $tglpenugasan === "" ||
        $tglselesai === "" || $status === "" ||
        $prioritas === ""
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
            $sql = "INSERT INTO public.fieldtask
                    (taskid, farmergroupid, jenistugas, deskripsi,
                     lokasi, tglpenugasan, tglselesai, status, prioritas)
                    VALUES
                    (:taskid, :farmergroupid, :jenistugas, :deskripsi,
                     :lokasi, :tglpenugasan, :tglselesai, :status, :prioritas)";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                ":taskid" => $taskid,
                ":farmergroupid" => $farmergroupid,
                ":jenistugas" => $jenistugas,
                ":deskripsi" => $deskripsi,
                ":lokasi" => $lokasi,
                ":tglpenugasan" => $tglpenugasan,
                ":tglselesai" => $tglselesai,
                ":status" => $status,
                ":prioritas" => $prioritas
            ]);

            header("Location: index.php?success=1");
            exit;

        } catch (PDOException $e) {
            $error = "Gagal menyimpan data. Pastikan Task ID belum digunakan.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Field Task - PT Nofo</title>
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

        button:hover {
            background: #40566b;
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

    <h1>Tambah Field Task</h1>
    <p>Masukkan informasi tugas lapangan PT Nofo.</p>

    <?php if ($error !== ""): ?>
        <p class="error">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <label>Task ID</label>
        <input type="text" name="taskid"
               placeholder="Contoh: TS006" required
               value="<?= htmlspecialchars($_POST['taskid'] ?? '') ?>">

        <label>Kelompok Tani</label>
        <select name="farmergroupid" required>
            <option value="">-- Pilih Kelompok Tani --</option>

            <?php foreach ($groups as $group): ?>
                <option
                    value="<?= htmlspecialchars($group['farmergroupid']) ?>"
                    <?= (($_POST['farmergroupid'] ?? '') === $group['farmergroupid']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($group['namakelompok']) ?>
                    (<?= htmlspecialchars($group['farmergroupid']) ?>)
                </option>
            <?php endforeach; ?>

        </select>

        <label>Jenis Tugas</label>
        <input type="text" name="jenistugas"
               placeholder="Contoh: Monitoring Tanaman" required
               value="<?= htmlspecialchars($_POST['jenistugas'] ?? '') ?>">

        <label>Deskripsi</label>
        <textarea name="deskripsi" rows="3" required><?= htmlspecialchars($_POST['deskripsi'] ?? '') ?></textarea>

        <label>Lokasi</label>
        <input type="text" name="lokasi"
               placeholder="Contoh: Bogor" required
               value="<?= htmlspecialchars($_POST['lokasi'] ?? '') ?>">

        <label>Tanggal Penugasan</label>
        <input type="date" name="tglpenugasan"
               value="<?= htmlspecialchars($_POST['tglpenugasan'] ?? '') ?>" required>

        <label>Tanggal Selesai</label>
        <input type="date" name="tglselesai"
               value="<?= htmlspecialchars($_POST['tglselesai'] ?? '') ?>" required>

        <label>Status</label>
        <select name="status" required>
            <option value="">-- Pilih Status --</option>
            <option value="Assigned">Assigned</option>
            <option value="On Field">On Field</option>
            <option value="Pending Review">Pending Review</option>
            <option value="Completed">Completed</option>
        </select>

        <label>Prioritas</label>
        <select name="prioritas" required>
            <option value="">-- Pilih Prioritas --</option>
            <option value="Tinggi">Tinggi</option>
            <option value="Sedang">Sedang</option>
            <option value="Rendah">Rendah</option>
        </select>

        <button type="submit">Simpan Field Task</button>

    </form>

    <br>
    <a href="index.php">Kembali ke Daftar Field Task</a>

</div>

</body>
</html>
