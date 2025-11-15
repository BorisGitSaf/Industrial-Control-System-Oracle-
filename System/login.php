<?php
session_start();
include "includes/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login = $_POST["login"];
    $pass = $_POST["pass"];
    
    // Подготовка запроса для проверки пользователя
    $stmt = OCIParse($conn, "SELECT * FROM EMPLOYEES WHERE EMP_LOGIN = :login AND EMP_PASS = :pass");
    oci_bind_by_name($stmt, ":login", $login);
    oci_bind_by_name($stmt, ":pass", $pass);
    OCIExecute($stmt);

    if ($user = oci_fetch_array($stmt, OCI_ASSOC)) {
        $_SESSION["user_id"] = $user["EMP_ID"];
        $_SESSION["user_name"] = $user["EMP_FIRSTNAME"] . " " . $user["EMP_SURNAME"];

        // Получение роли пользователя
        $role_query = OCIParse($conn, "SELECT ROL_NAME FROM ROLES WHERE ROL_ID = :role_id");
        oci_bind_by_name($role_query, ":role_id", $user["EMP_ROLE_ID"]);
        OCIExecute($role_query);
        
        if ($role = oci_fetch_array($role_query, OCI_ASSOC)) {
            $_SESSION["user_role"] = $role["ROL_NAME"];
        }
        
        $_SESSION["user_department"] = $user["EMP_DEP_ID"];
        header("Location: index.php");
        exit;
    } else {
        $error = "Неверный логин или пароль.";
    }
    
    // Освобождаем ресурсы
    OCIFreeStatement($stmt);
    if (isset($role_query)) {
        OCIFreeStatement($role_query);
    }
}
?>

<?php include "includes/header.php"; 
include "includes/nav.php";?>
<article>
    <h2>Вход</h2><br>
    <?php if ($error): ?>
        <p style="color:red"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="POST">
        <label>Логин: <input type="text" name="login" required></label><br>
        <label>Пароль: <input type="password" name="pass" required></label><br>
        <input type="submit" value="Войти">
    </form>
</article>
<?php include "includes/footer.php"; ?>