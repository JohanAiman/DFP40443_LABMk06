<?php
require_once  DIR . '/db.php'; require_once  DIR . '/helpers.php';

// LEFT JOIN mengekalkan kategori tanpa peralatan | keeps categories without equipment
$rows = $pdo->query(
'SELECT c.name, COUNT(e.id) AS types, COALESCE(SUM(e.quantity), 0) AS units FROM categories c
LEFT JOIN equipment e ON e.category_id = c.id GROUP BY c.id, c.name
ORDER BY units DESC'
)->fetchAll();

$title = 'Laporan Mengikut Kategori'; require  DIR . '/header.php';
?>
<table class="table">
<tr><th>Kategori</th><th>Jenis peralatan</th><th>Jumlah unit</th></tr>
<?php foreach ($rows as $row): ?>
<tr>
<td><?= escape($row['name']) ?></td>
<td><?= $row['types'] ?></td>
<td><?= $row['units'] ?></td>
</tr>
<?php endforeach; ?>
</table>
<?php require  DIR  . '/footer.php'; ?>
