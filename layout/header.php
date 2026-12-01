<?php
$pageTitle = $pageTitle ?? 'Sistem Operasional PT Nofo';
$baseUrl = '/nofo_project'; // Ubah jika nama folder project di htdocs berbeda.
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="stylesheet" href="<?= $baseUrl ?>/assets/css/style.css">
</head>
<body>
<?php include __DIR__ . '/navbar.php'; ?>
