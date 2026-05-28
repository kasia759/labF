<?php
spl_autoload_register(function ($class_name) {
    include 'lib/' . $class_name . '.php';
});

$inputData = $_COOKIE['input_data'] ?? '';
$formatIn = $_COOKIE['format_in'] ?? 'tsv';
$formatOut = $_COOKIE['format_out'] ?? 'csv';

$converter = new Converter();
$outputData = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inputData = $_POST['input_data'] ?? '';
    $formatIn = $_POST['format_in'] ?? 'tsv';
    $formatOut = $_POST['format_out'] ?? 'csv';

    setcookie('input_data', $inputData, time() + (86400 * 30), "/");
    setcookie('format_in', $formatIn, time() + (86400 * 30), "/");
    setcookie('format_out', $formatOut, time() + (86400 * 30), "/");

    $outputData = $converter->convert($inputData, $formatIn, $formatOut);
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Konwerter Tablicowy</title>
    <style>
        body { font-family: sans-serif; padding: 20px; background: #fafafa; }
        textarea { width: 100%; height: 150px; font-family: monospace; margin: 10px 0; }
        .box { background: #eee; padding: 15px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #ccc; }
        label { font-weight: bold; }
    </style>
</head>
<body>
<h1>Konwerter formatów (CSV, SSV, TSV, JSON, YAML)</h1>
<form method="post">
    <div class="box">
        <label>Wejście:</label>
        <textarea name="input_data"><?= htmlspecialchars($inputData) ?></textarea>
        <br>
        Format wejściowy:
        <select name="format_in">
            <option value="tsv" <?= $formatIn == 'tsv' ? 'selected' : '' ?>>TSV (Tabulator)</option>
            <option value="csv" <?= $formatIn == 'csv' ? 'selected' : '' ?>>CSV (Przecinek)</option>
            <option value="ssv" <?= $formatIn == 'ssv' ? 'selected' : '' ?>>SSV (Średnik)</option>
            <option value="json" <?= $formatIn == 'json' ? 'selected' : '' ?>>JSON</option>
            <option value="yaml" <?= $formatIn == 'yaml' ? 'selected' : '' ?>>YAML</option>
        </select>
    </div>

    <div class="box">
        <label>Format wyjściowy:</label>
        <select name="format_out">
            <option value="tsv" <?= $formatOut == 'tsv' ? 'selected' : '' ?>>TSV (Tabulator)</option>
            <option value="csv" <?= $formatOut == 'csv' ? 'selected' : '' ?>>CSV (Przecinek)</option>
            <option value="ssv" <?= $formatOut == 'ssv' ? 'selected' : '' ?>>SSV (Średnik)</option>
            <option value="json" <?= $formatOut == 'json' ? 'selected' : '' ?>>JSON</option>
            <option value="yaml" <?= $formatOut == 'yaml' ? 'selected' : '' ?>>YAML</option>
        </select>
        <button type="submit">Konwertuj</button>
    </div>

    <div class="box">
        <label>Wynik:</label>
        <textarea readonly><?= htmlspecialchars($outputData) ?></textarea>
    </div>
</form>
</body>
</html>