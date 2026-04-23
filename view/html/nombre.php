
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= SITE_URL ?>view/img/styles.css">
    <title>Document</title>
</head>
<body>
    <h1>Bienvenido, <?= $_SESSION['usuario']['nombre'] ?>!</h1>
    <a href="<?= SITE_URL ?>index.php?action=logoutUser" class="btn-reserve">
  Cerrar sesión
</a>
</body>
</html>