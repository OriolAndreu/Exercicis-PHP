<?php
$permesos = ["Lectura", "Esport", "Música", "Programació"];
$rebuts = $_POST["aficions"] ?? [];
$valids = is_array($rebuts) ? array_intersect($rebuts, $permesos) : [];
?>
<!DOCTYPE html>
<html lang="ca">
<head><meta charset="UTF-8"><link rel="stylesheet" href="estils.css"></head>
<body>
    <form method="post">
        <p>Tria aficions:</p>
        <?php foreach ($permesos as $a): ?>
            <label><input type="checkbox" name="aficions[]" value="<?= $a ?>"> <?= $a ?></label><br>
        <?php endforeach; ?><br>
        <button>Enviar</button>
    </form>
    <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
        <div class="ok">
            <?= $valids ? "<ul><li>" . implode("</li><li>", array_map(fn($x) => htmlspecialchars($x, ENT_QUOTES, "UTF-8"), $valids)) . "</li></ul>" : "Cap afició seleccionada." ?>
        </div>
    <?php endif; ?>
</body>
</html>
