<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="src/css/style.css">
</head>

<header>
    <div style="float: left;">
        <?php if ($_SERVER['PHP_SELF'] !== '/index.php'): ?>
            <a href="index.php" class="home_btn" title="Домой">⌂</a>
        <?php endif; ?>
    </div>

    <b>АСУ Завода номер 83-Б</b>

    <div class="header-buttons">
        <?php if (!isset($_SESSION['user_name'])): ?>
            <a href="login.php" class="btn">Войти</a>
        <?php else: ?>
            <a href="profile.php" class="btn"><?php echo htmlspecialchars($_SESSION['user_name']); ?></a>
        <?php endif; ?>
    </div>
</header>
