<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

$id = (int) filter_input(INPUT_GET, 'id');
$category = ['name' => ''];
$error = '';

if ($id > 0) {
    $query = $pdo->prepare('SELECT * FROM categories WHERE id = ?');
    $query->execute([$id]);
    $category = $query->fetch();
    if (!$category) {
        redirectTo('categories.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category['name'] = trim((string) filter_input(INPUT_POST, 'name'));

    if ($category['name'] === '') {
        $error = 'Sila masukkan nama kategori.';
    } else {
        $sql = $id > 0
            ? 'UPDATE categories SET name = ? WHERE id = ?'
            : 'INSERT INTO categories (name) VALUES (?)';
        try {
            $pdo->prepare($sql)->execute($id > 0 ? [$category['name'], $id] : [$category['name']]);
            redirectTo('categories.php?status=saved');
        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            $error = $exception->errorInfo[1] === 1062
                ? 'Nama kategori ini telah wujud.'
                : 'Rekod tidak dapat disimpan.';
        }
    }
}

$title = $id > 0 ? 'Kemas Kini Kategori' : 'Tambah Kategori';
require __DIR__ . '/header.php';
?>

<?= $error !== '' ? '<p class="alert alert-danger">' . escape($error) . '</p>' : '' ?>

<form method="post" class="col-md-6">
    <label class="form-label" for="name">Nama Kategori</label>
    <input class="form-control mb-3" id="name" name="name" maxlength="100" value="<?= escape($category['name']) ?>">

    <button class="btn btn-primary">Simpan</button>
    <a href="categories.php" class="btn btn-secondary">Batal</a>
</form>

<?php require __DIR__ . '/footer.php'; ?>