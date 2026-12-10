<?php
$ciutats = ["Móra d'Ebre", "Tarragona", "Barcelona", "Girona", "Lleida"];
$triada = $_POST["ciutat"] ?? "";
?>
<!DOCTYPE html>
<html lang="ca">
<head><meta charset="UTF-8"><link rel="stylesheet" href="estils.css"></head>
<body>
    <form method="post">
        <label>Ciutat:
            <select name="ciutat" required>
                <option value="">-- Tria --</option>
                <?php foreach ($ciutats as $c): ?><option value="<?= $c ?>"><?= $c ?></option><?php endforeach; ?>
            </select>
        </label>
        <button>Enviar</button>
    </form>
    <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
        <?= in_array($triada, $ciutats, true) ? "<p class='ok'>Ciutat: " . htmlspecialchars($triada, ENT_QUOTES, "UTF-8") . "</p>" : "<p class='err'>Ciutat no vàlida.</p>" ?>
    <?php endif; ?>
</body>
</html>
