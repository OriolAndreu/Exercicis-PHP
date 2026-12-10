<?php
$nom = is_string($_POST["nom"] ?? "") ? trim($_POST["nom"] ?? "") : "";
$ciutat = is_string($_POST["ciutat"] ?? "") ? trim($_POST["ciutat"] ?? "") : "";
$telf = is_string($_POST["telf"] ?? "") ? trim($_POST["telf"] ?? "") : "";
$ok = ($_SERVER["REQUEST_METHOD"] === "POST" && $nom !== "" && $ciutat !== "" && $telf !== "");
?>
<!DOCTYPE html>
<html lang="ca">
<head><meta charset="UTF-8"><link rel="stylesheet" href="estils.css"></head>
<body>
    <form method="post" novalidate>
        <label>Nom: <input type="text" name="nom" value="<?= htmlspecialchars($nom, ENT_QUOTES, "UTF-8") ?>"></label>
        <label>Ciutat: <input type="text" name="ciutat" value="<?= htmlspecialchars($ciutat, ENT_QUOTES, "UTF-8") ?>"></label>
        <label>Telèfon: <input type="text" name="telf" value="<?= htmlspecialchars($telf, ENT_QUOTES, "UTF-8") ?>"></label>
        <button>Enviar</button>
    </form>
    <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
        <?= $ok ? "<p class='ok'>Dades desades correctament!</p>" : "<p class='err'>Hi ha camps buits. Revisa el formulari.</p>" ?>
    <?php endif; ?>
</body>
</html>
