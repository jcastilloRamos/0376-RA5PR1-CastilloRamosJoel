<?php
$numero = isset($_GET['numero']) ? (int)$_GET['numero'] : 7;
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Taula de Multiplicar</title>
    <style>
        body { font-family: Arial, sans-serif; display: flex; flex-direction: column; align-items: center; padding: 30px; }
        table { border-collapse: collapse; width: 300px; }
        td { padding: 10px 20px; border: 1px solid #ccc; }
        .parell { background-color: #e0e0e0; }
        .senar { background-color: #ffffff; }
        .error { color: red; font-size: 1.2em; }
        input { padding: 8px; font-size: 1em; width: 80px; }
        button { padding: 8px 16px; font-size: 1em; cursor: pointer; }
        form { margin-bottom: 20px; display: flex; gap: 10px; align-items: center; }
    </style>
</head>
<body>
    <h1>Taula de Multiplicar</h1>
    <form method="GET" action="index.php">
        <input type="number" name="numero" value="<?= htmlspecialchars($numero) ?>" placeholder="Número">
        <button type="submit">Enviar</button>
    </form>
    <?php if ($numero < 1 || $numero > 12): ?>
        <p class="error">Error: El número ha de ser entre 1 i 12.</p>
    <?php else: ?>
        <h2>Taula del <?= $numero ?></h2>
        <table>
            <?php for ($i = 1; $i <= 10; $i++): ?>
                <tr>
                    <td class="<?= ($i % 2 === 0) ? 'parell' : 'senar' ?>"><?= $numero ?> × <?= $i ?> = <?= $numero * $i ?></td>
                </tr>
            <?php endfor; ?>
        </table>
    <?php endif; ?>
</body>
</html>