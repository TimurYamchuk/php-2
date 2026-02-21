<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Білий список типів файлів</title>
    <style>
        body { font-family: sans-serif; margin: 30px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f2f2f2; }
        img { max-width: 100px; height: auto; border-radius: 4px; }
        pre { background: #f8f8f8; padding: 8px; font-size: 0.9em; border: 1px solid #ccc; }
        .error { color: red; font-style: italic; }
    </style>
</head>
<body>

    <h2>Відображення даних за "білим" переліком</h2>

    <?php
    // 1. Білий список дозволених типів
    $white_list = ['.jpg', '.json'];

    // 2. Вхідні дані (імітація бази даних або папки)
    $files = [
        ['type' => '.jpg', 'content' => 'https://via.placeholder.com/150/007bff/ffffff?text=Image'],
        ['type' => '.json', 'content' => '{"status": "success", "code": 200}'],
        ['type' => '.exe', 'content' => 'virus.exe'], // Не входить у білий список
        ['type' => '.jpg', 'content' => 'https://via.placeholder.com/150/ff7b00/ffffff?text=Photo'],
        ['type' => '.txt', 'content' => 'some text']   // Не входить у білий список
    ];
    ?>

    <table>
        <thead>
            <tr>
                <th>Тип</th>
                <th>Приклад (Відображення)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($files as $file): ?>
                <?php if (in_array($file['type'], $white_list)): ?>
                    <tr>
                        <td><strong><?php echo $file['type']; ?></strong></td>
                        <td>
                            <?php if ($file['type'] === '.jpg'): ?>
                                <img src="<?php echo $file['content']; ?>" alt="Зображення">
                            <?php elseif ($file['type'] === '.json'): ?>
                                <pre><?php echo htmlspecialchars($file['content']); ?></pre>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endif; ?>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>