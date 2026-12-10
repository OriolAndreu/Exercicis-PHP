<?php
$nom = is_string($_POST["nom"] ?? "") ? trim($_POST["nom"] ?? "") : "";
$email = is_string($_POST["email"] ?? "") ? trim($_POST["email"] ?? "") : "";
$assumpte = is_string($_POST["assumpte"] ?? "") ? trim($_POST["assumpte"] ?? "") : "";
$msg = is_string($_POST["missatge"] ?? "") ? trim($_POST["missatge"] ?? "") : "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if ($nom === "" || $email === "" || $assumpte === "" || $msg === "") $errors[] = "Cap camp pot estar buit.";
    if ($email !== "" && filter_var($email, FILTER_VALIDATE_EMAIL) === false) $errors[] = "El format de l'email no és vàlid.";
}
?>
<!DOCTYPE html>
<html lang="ca">
<head><meta charset="UTF-8"><link rel="stylesheet" href="estils.css"></head>
<body>
    <form method="post" novalidate>
        <label>Nom: <input type="text" name="nom" value="<?= htmlspecialchars($nom, ENT_QUOTES, "UTF-8") ?>"></label>
        <label>Email: <input type="email" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES, "UTF-8") ?>"></label>
        <label>Assumpte: <input type="text" name="assumpte" value="<?= htmlspecialchars($assumpte, ENT_QUOTES, "UTF-8") ?>"></label>
        <label>Missatge: <textarea name="missatge"><?= htmlspecialchars($msg, ENT_QUOTES, "UTF-8") ?></textarea></label>
        <button>Enviar</button>
    </form>
    <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
        <?php if ($errors): ?>
            <div class="err"><?= implode("<br>", $errors) ?></div>
        <?php else: ?>
            <p class="ok">Missatge enviat correctament per <strong><?= htmlspecialchars($nom, ENT_QUOTES, "UTF-8") ?></strong>!</p>
        <?php endif; ?>
    <?php endif; ?>
</body>
</html>
