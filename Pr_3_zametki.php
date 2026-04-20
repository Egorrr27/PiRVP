<?php

session_start();

$pdo = new PDO('sqlite:' . __DIR__ . '/database.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$pdo->exec("CREATE TABLE IF NOT EXISTS notes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    body TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

function generateCsrfToken() {
    $token = bin2hex(random_bytes(32));
    $_SESSION['csrf_token'] = $token;
    return $token;
}

function validateCsrfToken($inputToken) {
    if (!isset($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $inputToken);
}

function csrfField() {
    $token = generateCsrfToken();
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token) . '">';
}

$editNote = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM notes WHERE id = ?');
    $stmt->execute([$_GET['edit']]);
    $editNote = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_id'])) {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        die('Ошибка CSRF: недействительный токен. Запрос отклонён.');
    }
    $stmt = $pdo->prepare('UPDATE notes SET title = ?, body = ? WHERE id = ?');
    $stmt->execute([$_POST['title'], $_POST['body'], $_POST['update_id']]);
    header('Location: Pr_3_zametki.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['title']) && !isset($_POST['update_id'])) {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        die('Ошибка CSRF: недействительный токен. Запрос отклонён.');
    }
    $stmt = $pdo->prepare('INSERT INTO notes (title, body) VALUES (?, ?)');
    $stmt->execute([$_POST['title'], $_POST['body'] ?? '']);
    header('Location: Pr_3_zametki.php');
    exit;
}

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare('DELETE FROM notes WHERE id = ?');
    $stmt->execute([$_GET['delete']]);
    header('Location: Pr_3_zametki.php');
    exit;
}

$notes = $pdo->query('SELECT * FROM notes ORDER BY created_at DESC')->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Мои заметки</title>
    <style>
        body { 
            font-family: monospace; 
            max-width: 600px; 
            margin: 30px auto; 
            padding: 0 20px; 
            background: #e8f4f8;
        }
        input, textarea { 
            width: 100%; 
            margin: 5px 0 15px; 
            padding: 5px; 
            box-sizing: border-box; 
            font-family: monospace;
        }
        button, .cancel, .edit, .delete { 
            font-family: monospace; 
            font-size: 14px; 
        }
        .note { 
            border: 1px solid #ccc; 
            padding: 10px; 
            margin: 15px 0; 
            background: white;
        }
        .note small { 
            color: #666; 
        }
        pre { 
            background: #f9f9f9; 
            padding: 10px; 
            overflow-x: auto; 
            font-size: 12px;
            border: 1px solid #eee;
        }
        hr { margin: 20px 0; }
        .csrf-info {
            background: #d4edda;
            padding: 10px;
            margin: 20px 0;
            font-size: 14px;
        }
    </style>
</head>
<body>

<h1>Мои заметки</h1>

<div class="csrf-info">
    CSRF-защита активна. Каждая форма содержит скрытое поле csrf_token.
</div>

<form method="POST">
    <?= csrfField() ?>
    
    <?php if ($editNote): ?>
        <input type="hidden" name="update_id" value="<?= $editNote['id'] ?>">
        <h3>Редактирование</h3>
        <label>Заголовок:</label>
        <input type="text" name="title" value="<?= htmlspecialchars($editNote['title']) ?>" required>
        <label>Текст:</label>
        <textarea name="body" rows="4"><?= htmlspecialchars($editNote['body']) ?></textarea>
        <button type="submit">Сохранить</button>
        <a href="Pr_3_zametki.php" class="cancel">Отмена</a>
    <?php else: ?>
        <h3>Новая заметка</h3>
        <label>Заголовок:</label>
        <input type="text" name="title" placeholder="Заголовок" required>
        <label>Текст:</label>
        <textarea name="body" rows="4" placeholder="Текст заметки"></textarea>
        <button type="submit">Создать</button>
    <?php endif; ?>
</form>

<hr>

<h3>Все заметки (<?= count($notes) ?>)</h3>

<?php if (empty($notes)): ?>
    <p>Нет заметок. Создайте первую.</p>
<?php else: ?>
    <?php foreach ($notes as $note): ?>
        <div class="note">
            <div style="float: right">
                <a href="Pr_3_zametki.php?edit=<?= $note['id'] ?>">[редактировать]</a>
                <a href="Pr_3_zametki.php?delete=<?= $note['id'] ?>" onclick="return confirm('Удалить заметку?')">[удалить]</a>
            </div>
            <h3><?= htmlspecialchars($note['title']) ?></h3>
            <p><?= nl2br(htmlspecialchars($note['body'])) ?></p>
            <small>Создано: <?= $note['created_at'] ?></small>
            <div style="clear: both"></div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<hr>

<h3>Проверка CSRF-защиты:</h3>
<pre>
1. Нажмите F12
2. Найдите скрытое поле name="csrf_token"
3. Измените значение токена
4. Отправьте форму - получите ошибку
</pre>

<h3>Примеры PDO запросов:</h3>
<pre>
$notes = $pdo->query('SELECT * FROM notes ORDER BY created_at DESC')->fetchAll();

$stmt = $pdo->prepare('SELECT * FROM notes WHERE id = ?');
$stmt->execute([$id]);
$note = $stmt->fetch();
$stmt = $pdo->prepare('INSERT INTO notes (title, body) VALUES (?, ?)');
$stmt->execute([$title, $body]);
$newId = $pdo->lastInsertId();
$stmt = $pdo->prepare('UPDATE notes SET title = ?, body = ? WHERE id = ?');
$stmt->execute([$title, $body, $id]);
$updated = $stmt->rowCount();
$stmt = $pdo->prepare('DELETE FROM notes WHERE id = ?');
$stmt->execute([$id]);
$deleted = $stmt->rowCount();
</pre>

</body>
</html>