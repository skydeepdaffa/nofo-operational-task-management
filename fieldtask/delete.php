
<?php
require_once "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$taskid = $_POST["taskid"] ?? "";

if ($taskid === "") {
    header("Location: index.php");
    exit;
}

try {
    $sql = "DELETE FROM public.fieldtask
            WHERE taskid = :taskid";

    $stmt = $conn->prepare($sql);
    $stmt->execute([":taskid" => $taskid]);

    if ($stmt->rowCount() > 0) {
        header("Location: index.php?deleted=1");
    } else {
        header("Location: index.php?deleted=0");
    }

    exit;

} catch (PDOException $e) {
    die("Gagal menghapus data. Data mungkin masih digunakan oleh tabel lain.");
}
?>
