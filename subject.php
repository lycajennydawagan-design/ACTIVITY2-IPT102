<?php
$file = __DIR__ . '/subject.json';

if (!file_exists($file)) {
    http_response_code(500);
    echo 'Error: subject.json was not found.';
    exit;
}

$subjects = json_decode(file_get_contents($file), true);

if (!is_array($subjects)) {
    http_response_code(500);
    echo 'Error: subject.json contains invalid JSON.';
    exit;
}

// If ?units=3 is supplied, return only matching subjects as JSON.
if (isset($_GET['units'])) {
    $units = (int) $_GET['units'];
    $filtered = array_values(array_filter($subjects, function ($subject) use ($units) {
        return isset($subject['units']) && (int) $subject['units'] === $units;
    }));

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($filtered, JSON_PRETTY_PRINT);
    exit;
}

$totalUnits = 0;
foreach ($subjects as $subject) {
    $totalUnits += (int) ($subject['units'] ?? 0);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subject List</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #777; padding: 9px; text-align: left; }
        th { background: #eeeeee; }
    </style>
</head>
<body>
    <h2>Subject List</h2>
    <table>
        <tr>
            <th>Code</th><th>Title</th><th>Units</th><th>Day</th><th>Time</th>
        </tr>
        <?php foreach ($subjects as $subject): ?>
        <tr>
            <td><?= htmlspecialchars($subject['code'] ?? '') ?></td>
            <td><?= htmlspecialchars($subject['title'] ?? '') ?></td>
            <td><?= (int) ($subject['units'] ?? 0) ?></td>
            <td><?= htmlspecialchars($subject['schedule']['day'] ?? '') ?></td>
            <td><?= htmlspecialchars($subject['schedule']['time'] ?? '') ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <h3>Total Units: <?= $totalUnits ?></h3>
    <p>To show only 3-unit subjects, open <code>shbject.php?units=3</code>.</p>
</body>
</html>
