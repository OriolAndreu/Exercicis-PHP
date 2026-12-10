<?php
$dada = $_POST["comentari"] ?? "";
$comentari = is_string($dada) ? trim($dada) : "";
?>
<!DOCTYPE html>
<html lang="ca">
<head><meta charset="UTF-8"><link rel="stylesheet" href="estils.css"></head>
<body>
    <form method="post">
        <label>Comentari: <textarea name="comentari" required></textarea></label>
        <button>Publicar</button>
    </form>
    <?php if ($_SERVER["REQUEST_METHOD"] === "POST" && $comentari !== ""): ?>
        <p class="ok"><?= htmlspecialchars($comentari, ENT_QUOTES, "UTF-8") ?></p>
    <?php endif; ?>
</body>
</html>
