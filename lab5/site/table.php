<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cols = abs((int) ($_POST['cols'] ?? 0));
    $rows = abs((int) ($_POST['rows'] ?? 0));
    $color = trim(strip_tags($_POST['color'] ?? ''));
}
$cols = (!empty($cols)) ? $cols : 10;
$rows = (!empty($rows)) ? $rows : 10;
$color = (!empty($color)) ? $color : '#ffff00';
?>
<!-- Область основного контента -->
<h3>Таблица умножения</h3>
<form action="<?= $_SERVER['REQUEST_URI'] ?>" method="POST">
    <label for="cols">Количество колонок:</label><br>
    <input id="cols" name="cols" type="number" min="1" value="<?= $cols ?>" required><br>

    <label for="rows">Количество строк:</label><br>
    <input id="rows" name="rows" type="number" min="1" value="<?= $rows ?>" required><br>

    <label for="color">Цвет:</label><br>
    <input id="color" name="color" type="color" value="<?= htmlspecialchars($color, ENT_QUOTES, 'UTF-8') ?>" list="listColors">
    <datalist id="listColors">
        <option>#ff0000</option>
        <option>#00ff00</option>
        <option>#0000ff</option>
    </datalist>
    <br><br>
    <input type="submit" value="Создать">
</form>
<br>

<!-- Таблица -->
<?php
getTable($cols, $rows, $color);
?>
<!-- Таблица -->
<!-- Область основного контента -->
