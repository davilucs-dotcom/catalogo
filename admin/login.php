<?php
require_once __DIR__ . '/../includes/bootstrap.php';

if (is_admin()) {
    redirect('index.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $statement = database()->prepare('SELECT id, username, password_hash FROM admins WHERE username = :username LIMIT 1');
    $statement->execute(['username' => $username]);
    $admin = $statement->fetch();

    if ($admin && password_verify($password, $admin['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        redirect('index.php');
    }

    $error = 'Usuário ou senha incorretos.';
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Entrar no painel | Alma Joias</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-body">
<main class="admin-login">
    <a class="brand" href="../index.php"><span class="brand-mark">A</span><span>alma<span class="brand-light"> joias</span><small>PAINEL DO ATELIÊ</small></span></a>
    <section class="admin-login-card">
        <span class="eyebrow">BEM-VINDA DE VOLTA</span>
        <h1>Acesse seu painel</h1>
        <p>Entre para atualizar as peças do catálogo.</p>
        <?php if ($error): ?><div class="form-error" role="alert"><?= e($error) ?></div><?php endif; ?>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <label>Usuário<input name="username" autocomplete="username" required autofocus></label>
            <label>Senha<input type="password" name="password" autocomplete="current-password" required></label>
            <button class="button button-dark" type="submit">Entrar no painel <span aria-hidden="true">→</span></button>
        </form>
        <a class="admin-back-link" href="../index.php">← Voltar para a vitrine</a>
    </section>
</main>
</body>
</html>
