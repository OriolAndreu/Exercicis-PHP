<?php
$dada = $_POST["correu"] ?? "";
$correu = is_string($dada) ? trim($dada) : "";
$valid = filter_var($correu, FILTER_VALIDATE_EMAIL) !== false;
?>
<!DOCTYPE html>
<html lang="ca">
<head><meta charset="UTF-8"><link rel="stylesheet" href="estils.css"></head>
<body>
    <form method="post" novalidate>
        <label>Correu: <input type="email" name="correu" required></label>
        <button>Validar</button>
    </form>
    <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
        <?= $valid ? "<p class='ok'>Correu vàlid: " . htmlspecialchars($correu, ENT_QUOTES, "UTF-8") . "</p>" : "<p class='err'>Format de correu incorrecte.</p>" ?>
    <?php endif; ?>
</body>
</html>
