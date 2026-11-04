<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método não permitido.');
}
verify_csrf();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(400);
    exit('Identificador de peça inválido.');
}

$statement = database()->prepare('SELECT image_path, gallery FROM products WHERE id = :id');
$statement->execute(['id' => $id]);
$product = $statement->fetch();
$delete = database()->prepare('DELETE FROM products WHERE id = :id');
$delete->execute(['id' => $id]);
if ($delete->rowCount() && $product) {
    $gallery = json_decode($product['gallery'] ?: '[]', true);
    delete_uploaded_images(array_merge(
        [$product['image_path']],
        is_array($gallery) ? $gallery : []
    ));
}

$_SESSION['flash'] = $delete->rowCount() ? 'Peça removida do catálogo.' : 'A peça já não estava no catálogo.';
redirect('index.php');
