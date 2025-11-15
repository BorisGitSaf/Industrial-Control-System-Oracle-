<nav>
  <ul>

    <?php
    if (!isset($_SESSION["user_role"])) {
    } else {
        $role = $_SESSION["user_role"];


        if (in_array($role, array("admin"))) {
            echo "<li><a href='users.php'>Персонал</a></li>";
        }

        if (in_array($role, array("worker", "technologist", "admin"))) {
            echo "<li><a href='orders.php'>Заказы</a></li>";
            echo "<li><a href='products.php'>Изделия</a></li>";
            echo "<li><a href='operations.php'>Операции</a></li>";
            echo "<li><a href='components.php'>Компоненты</a></li>";
            echo "<li><a href='techprocess.php'>Тех. процесс</a></li>";
        }

        else {
            echo "<li><a href='login.php'>Авторизация</a></li>";
        }
    }
    ?>
  </ul>
</nav>
