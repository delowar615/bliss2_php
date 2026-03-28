<?php
session_start();

// Настройки входа
$admin_user = 'admin';
$admin_pass = 'root'; // Смени на свой, если хочешь

// Логика выхода
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

// Проверка отправки формы логина
if (isset($_POST['do_login'])) {
    if ($_POST['user'] == $admin_user && $_POST['pass'] == $admin_pass) {
        $_SESSION['auth'] = true;
    } else {
        $error = "Неверный логин или пароль!";
    }
}

// Если не авторизован — показываем только форму входа
if (!isset($_SESSION['auth'])) {
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title>Login - Bliss Admin</title>
        <style>
            body { font-family: sans-serif; display: flex; align-items: center; justify-content: center; height: 100vh; background: #f0f2f5; margin: 0; }
            .login-box { background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 300px; text-align: center; }
            input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
            button { background: #1a1a1a; color: #fff; border: none; padding: 12px; width: 100%; border-radius: 8px; cursor: pointer; }
            .err { color: red; font-size: 14px; margin-bottom: 10px; }
        </style>
    </head>
    <body>
        <div class="login-box">
            <h2>Admin Login</h2>
            <?php if(isset($error)) echo "<p class='err'>$error</p>"; ?>
            <form method="POST">
                <input type="text" name="user" placeholder="Login" required>
                <input type="password" name="pass" placeholder="Password" required>
                <button name="do_login">Войти</button>
            </form>
        </div>
    </body>
    </html>
    <?php
    exit; // Остановка выполнения остального кода админки
}

// Дальше идет твой обычный код админки (чтение JSON, удаление и т.д.)
?>


<?php

$file = 'data.json';
$uploadDir = 'assets/img/';
$data = json_decode(file_get_contents($file), true);



// ЛОГИКА ДОБАВЛЕНИЯ НОВОГО ТУРА
if (isset($_POST['add_new'])) {
    $newTour = [
        "title" => "Новый тур",
        "month" => "Укажите месяц",
        "price" => 0,
        "image" => "assets/img/placeholder.png", // Заглушка, пока не загрузишь фото
        "text" => "Описание тура..."
    ];
    $data['events'][] = $newTour;
    file_put_contents($file, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    header("Location: admin.php"); // Перезагружаем, чтобы увидеть новую форму
    exit;
}

// ЛОГИКА УДАЛЕНИЯ
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    if (isset($data['events'][$id])) {
        // Опционально: удаляем файл картинки с диска, чтобы не мусорить
        if (file_exists($data['events'][$id]['image']) && $data['events'][$id]['image'] !== 'assets/img/placeholder.png') {
            unlink($data['events'][$id]['image']);
        }

        array_splice($data['events'], $id, 1); // Удаляем элемент и пересчитываем индексы
        file_put_contents($file, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    }
    header("Location: admin.php");
    exit;
}

// ЛОГИКА СОХРАНЕНИЯ (изменено: теперь сохраняем и описание 'text', и месяц 'month')
if (isset($_POST['save'])) {
    foreach ($_POST['items'] as $id => $item) {
        $data['events'][$id]['title'] = $item['title'];
        $data['events'][$id]['month'] = $item['month'];
        $data['events'][$id]['price'] = (int) $item['price'];
        $data['events'][$id]['text'] = $item['text'];

        if (!empty($_FILES['items']['name'][$id]['image'])) {
            $fileName = time() . '_' . basename($_FILES['items']['name'][$id]['image']); // Добавили time(), чтоб имена не дублились
            $targetPath = $uploadDir . $fileName;
            if (move_uploaded_file($_FILES['items']['tmp_name'][$id]['image'], $targetPath)) {
                $data['events'][$id]['image'] = $targetPath;
            }
        }
    }
    file_put_contents($file, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    $status = "✅ Данные обновлены!";
}
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>Admin Bliss - Media</title>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f0f2f5;
            padding: 20px;
        }

        .admin-card {
            background: #fff;
            max-width: 700px;
            margin: 0 auto;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        }

        .item-edit {
            border-bottom: 2px solid #f0f0f0;
            margin-bottom: 25px;
            padding-bottom: 20px;
        }

        .item-edit:last-child {
            border: none;
        }

        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .img-preview {
            width: 100px;
            height: 60px;
            object-fit: cover;
            border-radius: 5px;
            margin-bottom: 10px;
            display: block;
        }

        button {
            background: #1a1a1a;
            color: #fff;
            padding: 15px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
            font-weight: 600;
        }

        .status {
            background: #e6fffa;
            color: #2c7a7b;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <div class="admin-card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2>Управление турами</h2>
            <form method="post"><button name="add_new" style="width: auto; background: #27ae60;">+ Добавить тур</button>
            <a href="?logout=1" style="color: #666; text-decoration: none; font-size: 14px;">Выйти из системы →</a>

            </form>
        </div>

        <?php if (isset($status))
            echo "<div class='status'>$status</div>"; ?>

        <form method="post" enctype="multipart/form-data">
            <?php foreach ($data['events'] as $id => $event): ?>
                <div class="item-edit"
                    style="position: relative; background: #fdfdfd; padding: 15px; border: 1px solid #eee; border-radius: 10px; margin-bottom: 20px;">
                    <!-- Кнопка удаления теперь прилипнет к углу ЭТОГО блока -->
                    <a href="?delete=<?= $id ?>"
                        onclick="return confirm('Удалить тур «<?= addslashes($event['title']) ?>»?')"
                        style="position: absolute; top: 10px; right: 10px; background: #ff4d4d; color: #fff; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; text-decoration: none; font-weight: bold;">
                        ✕
                    </a>

                    <label>Тур #<?= $id + 1 ?></label>

                    <input type="text" name="items[<?= $id ?>][title]" value="<?= $event['title'] ?>"
                        placeholder="Название">
                    <input type="text" name="items[<?= $id ?>][month]" value="<?= $event['month'] ?>"
                        placeholder="Месяц (например, September)">
                    <input type="number" name="items[<?= $id ?>][price]" value="<?= $event['price'] ?>" placeholder="Цена">
                    <textarea name="items[<?= $id ?>][text]"
                        style="width:100%; height:60px; border-radius:8px; border:1px solid #ddd; padding:10px; margin: 10px 0;"><?= $event['text'] ?></textarea>

                    <div style="margin-top: 10px; display: flex; align-items: center; gap: 15px;">
                        <img src="<?= $event['image'] ?>" class="img-preview" style="width: 80px; height: 50px;">
                        <input type="file" name="items[<?= $id ?>][image]" accept="image/*">
                    </div>
                </div>
            <?php endforeach; ?>

            <button name="save" style="background: #1a1a1a; margin-top: 20px;">Сохранить все изменения</button>
        </form>
    </div>

</body>

</html>