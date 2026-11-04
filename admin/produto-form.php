<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$product = null;
if ($id) {
    $statement = database()->prepare('SELECT * FROM products WHERE id = :id LIMIT 1');
    $statement->execute(['id' => $id]);
    $product = $statement->fetch();
    if (!$product) {
        http_response_code(404);
        exit('Peça não encontrada.');
    }
}

$form = $product ?: [
    'title' => '', 'category' => '', 'material' => 'Ouro 18k', 'description' => '',
    'average_weight' => '', 'stone' => '', 'price_from' => '', 'image_path' => '',
    'gallery' => '[]', 'featured' => 0, 'is_active' => 1,
];
$gallery = json_decode($form['gallery'] ?: '[]', true);
$gallery = is_array($gallery) ? $gallery : [];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $oldGallery = $gallery;
    $removeGallery = $_POST['remove_gallery'] ?? [];
    if (is_array($removeGallery)) {
        $gallery = array_values(array_diff($gallery, array_intersect($oldGallery, array_map('strval', $removeGallery))));
    }
    $form = array_merge($form, [
        'title' => trim((string) ($_POST['title'] ?? '')),
        'category' => (string) ($_POST['category'] ?? ''),
        'material' => (string) ($_POST['material'] ?? ''),
        'description' => trim((string) ($_POST['description'] ?? '')),
        'average_weight' => trim((string) ($_POST['average_weight'] ?? '')),
        'stone' => trim((string) ($_POST['stone'] ?? '')),
        'price_from' => trim((string) ($_POST['price_from'] ?? '')),
        'featured' => isset($_POST['featured']) ? 1 : 0,
        'is_active' => isset($_POST['is_active']) ? 1 : 0,
    ]);
    $form['price_from'] = str_replace(',', '.', $form['price_from']);
    $form['average_weight'] = str_replace(',', '.', $form['average_weight']);

    if ($form['title'] === '' || $form['description'] === '' || !isset(categories()[$form['category']]) || !isset(materials()[$form['material']])) {
        $error = 'Preencha o nome, a descrição, a categoria e o material.';
    } elseif (($form['price_from'] !== '' && (!is_numeric($form['price_from']) || (float) $form['price_from'] < 0))
        || ($form['average_weight'] !== '' && (!is_numeric($form['average_weight']) || (float) $form['average_weight'] < 0))) {
        $error = 'Informe valores válidos para preço e gramatura.';
    } else {
        $newUploads = [];
        try {
            $currentImage = $product['image_path'] ?? null;
            $imagePath = upload_product_image($_FILES['image'] ?? [], $currentImage);
            if ($imagePath && $imagePath !== $currentImage) {
                $newUploads[] = $imagePath;
            }
            $addedGallery = upload_product_gallery($_FILES['gallery_images'] ?? []);
            $newUploads = array_merge($newUploads, $addedGallery);
            $gallery = array_values(array_merge($gallery, $addedGallery));

            $slugBase = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $form['title']) ?: $form['title'];
            $slugBase = strtolower(trim((string) preg_replace('/[^a-zA-Z0-9]+/', '-', $slugBase), '-'));
            $slug = $product['slug'] ?? substr($slugBase, 0, 160) . '-' . bin2hex(random_bytes(3));
            $values = [
                'title' => $form['title'], 'slug' => $slug, 'category' => $form['category'],
                'material' => $form['material'], 'description' => $form['description'],
                'average_weight' => $form['average_weight'] !== '' ? $form['average_weight'] : null,
                'stone' => $form['stone'] !== '' ? $form['stone'] : null,
                'price_from' => $form['price_from'] !== '' ? $form['price_from'] : null,
                'image_path' => $imagePath, 'gallery' => json_encode($gallery, JSON_THROW_ON_ERROR),
                'featured' => $form['featured'], 'is_active' => $form['is_active'],
            ];

            if ($product) {
                $values['id'] = $id;
                $sql = 'UPDATE products SET title=:title, category=:category, material=:material, description=:description, average_weight=:average_weight, stone=:stone, price_from=:price_from, image_path=:image_path, gallery=:gallery, featured=:featured, is_active=:is_active WHERE id=:id';
            } else {
                $sql = 'INSERT INTO products (title, slug, category, material, description, average_weight, stone, price_from, image_path, gallery, featured, is_active) VALUES (:title, :slug, :category, :material, :description, :average_weight, :stone, :price_from, :image_path, :gallery, :featured, :is_active)';
            }
            $statement = database()->prepare($sql);
            if ($product) {
                unset($values['slug']);
            }
            $statement->execute($values);
            if ($product) {
                $remainingImages = array_merge([$imagePath], $gallery);
                $removedImages = array_diff(array_merge([$currentImage], $oldGallery), $remainingImages);
                delete_uploaded_images($removedImages);
            }
            $_SESSION['flash'] = $product ? 'Peça atualizada com sucesso.' : 'Peça adicionada ao catálogo.';
            redirect('index.php');
        } catch (PDOException $exception) {
            delete_uploaded_images($newUploads);
            error_log($exception->getMessage());
            $error = 'Não foi possível salvar a peça no banco de dados. Verifique os dados e tente novamente.';
        } catch (RuntimeException $exception) {
            delete_uploaded_images($newUploads);
            $error = $exception->getMessage();
        }
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $product ? 'Editar peça' : 'Nova peça' ?> | Alma Joias</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-body">
<header class="admin-header"><a class="brand" href="../index.php"><span class="brand-mark">A</span><span>alma<span class="brand-light"> joias</span><small>PAINEL DO ATELIÊ</small></span></a><a href="index.php">← Voltar ao catálogo</a></header>
<main class="admin-main admin-form-main">
    <div class="admin-title-row"><div><span class="eyebrow">CATÁLOGO DA VITRINE</span><h1><?= $product ? 'Editar peça' : 'Adicionar uma peça' ?></h1><p>Conte os detalhes que tornam essa criação especial.</p></div></div>
    <?php if ($error): ?><div class="form-error" role="alert"><?= e($error) ?></div><?php endif; ?>
    <form class="product-admin-form" method="post" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <?php if ($product): ?><input type="hidden" name="id" value="<?= (int) $product['id'] ?>"><?php endif; ?>
        <label>Nome da peça<input name="title" maxlength="160" value="<?= e($form['title']) ?>" required></label>
        <div class="admin-form-row">
            <label>Categoria<select name="category" required><option value="">Selecione</option><?php foreach (categories() as $key => $label): ?><option value="<?= e($key) ?>" <?= $form['category'] === $key ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?></select></label>
            <label>Material<select name="material" required><?php foreach (materials() as $key => $label): ?><option value="<?= e($key) ?>" <?= $form['material'] === $key ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?></select></label>
        </div>
        <label>Descrição<textarea name="description" rows="5" required><?= e($form['description']) ?></textarea></label>
        <div class="admin-form-row">
            <label>Preço estimado (R$)<input type="text" name="price_from" inputmode="decimal" value="<?= e((string) $form['price_from']) ?>" placeholder="Ex.: 1890,00"></label>
            <label>Gramatura média (g)<input type="text" name="average_weight" inputmode="decimal" value="<?= e((string) $form['average_weight']) ?>" placeholder="Ex.: 4,50"></label>
        </div>
        <label>Pedra<input name="stone" maxlength="120" value="<?= e($form['stone']) ?>" placeholder="Ex.: Diamante, zircônia ou sem pedra"></label>
        <label>Foto principal<input type="file" name="image" accept="image/jpeg,image/png,image/webp"><small>JPEG, PNG ou WebP. Até 5 MB. Se não enviar, a foto atual será mantida.</small></label>
        <?php if ($form['image_path']): ?><img class="admin-image-preview" src="<?= e(strpos($form['image_path'], 'http') === 0 ? $form['image_path'] : '../' . $form['image_path']) ?>" alt="Foto atual da peça"><?php endif; ?>
        <label>Fotos da galeria<input type="file" name="gallery_images[]" accept="image/jpeg,image/png,image/webp" multiple><small>Você pode selecionar várias fotos. Cada arquivo pode ter até 5 MB.</small></label>
        <?php if ($gallery): ?>
            <div class="admin-gallery">
                <?php foreach ($gallery as $galleryImage): ?>
                    <label class="admin-gallery-item"><img src="<?= e(strpos($galleryImage, 'http') === 0 ? $galleryImage : '../' . $galleryImage) ?>" alt="Foto adicional da peça"><span><input type="checkbox" name="remove_gallery[]" value="<?= e($galleryImage) ?>"> Remover</span></label>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <div class="admin-checkboxes">
            <label><input type="checkbox" name="featured" value="1" <?= $form['featured'] ? 'checked' : '' ?>> Destacar na página inicial</label>
            <label><input type="checkbox" name="is_active" value="1" <?= $form['is_active'] ? 'checked' : '' ?>> Publicar no catálogo</label>
        </div>
        <div class="admin-form-actions"><button class="button button-dark" type="submit">Salvar peça <span aria-hidden="true">→</span></button><a class="text-link" href="index.php">Cancelar</a></div>
    </form>
</main>
</body>
</html>
