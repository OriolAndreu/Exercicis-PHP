<?php
$opcions = ["Home", "Dona", "Altres"];
$genere = $_POST["genere"] ?? "";
?>
<!DOCTYPE html>
<html lang="ca">
<head><meta charset="UTF-8"><link rel="stylesheet" href="estils.css"></head>
<body>
    <form method="post">
        <p>Gènere:</p>
        <?php foreach ($opcions as $o): ?>
            <label><input type="radio" name="genere" value="<?= $o ?>" required> <?= $o ?></label>
        <?php endforeach; ?><br><br>
        <button>Enviar</button>
    </form>
    <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
        <?= in_array($genere, $opcions, true) ? "<p class='ok'>Gènere: " . htmlspecialchars($genere, ENT_QUOTES, "UTF-8") . "</p>" : "<p class='err'>Tria una opció.</p>" ?>
    <?php endif; ?>
</body>
</html>
