<?php
$dada = $_POST["nom"] ?? "";
$nom = is_string($dada) ? trim($dada) : "";
?>
<!DOCTYPE html>
<html lang="ca">
<head><meta charset="UTF-8"><link rel="stylesheet" href="estils.css"></head>
<body>
    <form method="post">
        <label>Nom: <input type="text" name="nom" required></label>
        <button>Enviar</button>
    </form>
    <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
        <?= $nom !== "" ? "<p class='ok'>Benvingut/da, " . htmlspecialchars($nom, ENT_QUOTES, "UTF-8") . "!</p>" : "<p class='err'>Indica un nom.</p>" ?>
    <?php endif; ?>
</body>
</html>
