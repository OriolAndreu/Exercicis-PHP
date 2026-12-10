<?php
$dadaNom = $_GET["nom"] ?? "";
$nom = is_string($dadaNom) ? trim($dadaNom) : "";
$edat = filter_var($_GET["edat"] ?? "", FILTER_VALIDATE_INT);
?>
<!DOCTYPE html>
<html lang="ca">
<head><meta charset="UTF-8"><link rel="stylesheet" href="estils.css"></head>
<body>
    <form method="get">
        <label>Nom: <input type="text" name="nom" required></label>
        <label>Edat: <input type="number" name="edat" min="0" max="120" required></label>
        <button>Enviar</button>
    </form>
    <?php if (isset($_GET["nom"])): ?>
        <?php if ($nom !== "" && $edat !== false && $edat >= 0): ?>
            <p class="ok">Nom: <?= htmlspecialchars($nom, ENT_QUOTES, "UTF-8") ?> | Edat: <?= $edat ?></p>
        <?php else: ?>
            <p class="err">Dades no vàlides.</p>
        <?php endif; ?>
    <?php endif; ?>
</body>
</html>
