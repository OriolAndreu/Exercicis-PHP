<?php
$nom = is_string($_POST["nom"] ?? "") ? trim($_POST["nom"] ?? "") : "";
$correu = is_string($_POST["correu"] ?? "") ? trim($_POST["correu"] ?? "") : "";
$msg = is_string($_POST["missatge"] ?? "") ? trim($_POST["missatge"] ?? "") : "";
?>
<!DOCTYPE html>
<html lang="ca">
<head><meta charset="UTF-8"><link rel="stylesheet" href="estils.css"></head>
<body>
    <form method="post">
        <label>Nom: <input type="text" name="nom" required></label>
        <label>Correu: <input type="email" name="correu" required></label>
        <label>Missatge: <textarea name="missatge" required></textarea></label>
        <button>Enviar</button>
    </form>
    <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
        <?php if ($nom !== "" && $correu !== "" && $msg !== ""): ?>
            <div class="ok">Nom: <?= htmlspecialchars($nom, ENT_QUOTES, "UTF-8") ?><br>Correu: <?= htmlspecialchars($correu, ENT_QUOTES, "UTF-8") ?><br>Missatge: <?= htmlspecialchars($msg, ENT_QUOTES, "UTF-8") ?></div>
        <?php else: ?>
            <p class="err">Tots els camps són obligatoris.</p>
        <?php endif; ?>
    <?php endif; ?>
</body>
</html>
