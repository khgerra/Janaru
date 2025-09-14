<?php
// читаем список клиентов
$clients = [];
if (($handle = fopen("data/clients.csv", "r")) !== false) {
    $header = fgetcsv($handle, 1000, ","); // пропускаем заголовки
    while (($row = fgetcsv($handle, 1000, ",")) !== false) {
        $clients[] = $row;
    }
    fclose($handle);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Janaru - Анализ клиентов</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h2>Выберите клиента для анализа</h2>
    <form action="analyze.php" method="get">
        <select name="client_code">
            <?php foreach ($clients as $client): ?>
                <option value="<?= $client[0] ?>">
                    <?= $client[1] ?> (<?= $client[2] ?>, <?= $client[3] ?> лет)
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Анализировать</button>
    </form>
</body>
</html>
