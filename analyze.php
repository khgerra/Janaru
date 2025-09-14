<?php
$clientCode = $_GET['client_code'] ?? null;

if (!$clientCode) {
    die("Ошибка: не выбран клиент.");
}

// словарь категорий -> тема пуша
$categoryToTopic = [
    "Такси" => "Транспорт",
    "Смотрим дома" => "Развлечения",
    "Играем дома" => "Развлечения",
    "Путешествия" => "Travel",
    "Рестораны" => "Еда",
    "Кафе" => "Еда",
    "Одежда" => "Шопинг",
    "Магазины" => "Шопинг",
    "Продукты" => "Еда",
    "Кино" => "Развлечения",
];

// периоды времени
function getPeriod($time) {
    $hour = (int)date("H", strtotime($time));
    if ($hour >= 6 && $hour <= 11) return "Утро (06:00–11:59)";
    if ($hour >= 12 && $hour <= 17) return "День (12:00–17:59)";
    if ($hour >= 18 && $hour <= 22) return "Вечер (18:00–22:59)";
    return "Ночь (23:00–05:59)";
}

// читаем файл транзакций клиента
$transactionsFile = "data/client_{$clientCode}_transactions_3m.csv";
$recommendations = [];

if (file_exists($transactionsFile)) {
    if (($handle = fopen($transactionsFile, "r")) !== false) {
        $header = fgetcsv($handle, 1000, ","); // заголовки
        while (($row = fgetcsv($handle, 1000, ",")) !== false) {
            $date = $row[5];       // поле date
            $category = $row[6];   // поле category
            $period = getPeriod($date);

            $topic = $categoryToTopic[$category] ?? "Другое";

            if (!isset($recommendations[$period][$topic])) {
                $recommendations[$period][$topic] = 0;
            }
            $recommendations[$period][$topic]++;
        }
        fclose($handle);
    }
}

// выбираем по каждому периоду самую частую категорию
$finalRecs = [];
foreach ($recommendations as $period => $topics) {
    arsort($topics); // сортировка по частоте
    $topTopic = array_key_first($topics);
    $finalRecs[$period] = $topTopic;
}

// сохраняем в results/push_recommendations.csv
$outputFile = "results/push_recommendations.csv";
$fp = fopen($outputFile, "a"); // append, чтобы не затирать
foreach ($finalRecs as $period => $topic) {
    fputcsv($fp, [$clientCode, $period, $topic]);
}
fclose($fp);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Рекомендации для клиента</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h2>Рекомендации для клиента <?= htmlspecialchars($clientCode) ?></h2>
    <?php foreach ($finalRecs as $period => $topic): ?>
        <p><b><?= $period ?>:</b> <?= $topic ?></p>
    <?php endforeach; ?>

    <a href="index.php">Назад к выбору клиента</a>
</body>
</html>
