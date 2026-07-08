<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Cursos</title>
</head>
<body>
    <h1>Lista de Cursos</h1>
    <a href="/MVC/cursos/create">Crear nuevo curso</a>
    <ul>
        <?php foreach ($cursos as $curso): ?>
            <li>
                <a href="/MVC/cursos/<?= $curso['id'] ?>">
                    <?= $curso['nombre'] ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>