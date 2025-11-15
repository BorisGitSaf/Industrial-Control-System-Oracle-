<?php
include "includes/db.php";
include "includes/header.php";
include "includes/nav.php";
if (!isset($_SESSION["user_role"]) || !in_array($_SESSION["user_role"], array('admin'))) {
    echo "<article><h2>Доступ запрещён</h2></article>";
    include "includes/footer.php";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add_user"])) {
    $firstname = $_POST["firstname"];
    $surname = $_POST["surname"];
    $dep_id = $_POST["dep_id"] ?: null;
    $role_id = $_POST["role_id"] ?: null;
    $phone = $_POST["phone"];
    $login = $_POST["login"];
    $pass = $_POST["pass"];

    $stmt = OCIParse($conn, "INSERT INTO EMPLOYEES (EMP_FIRSTNAME, EMP_SURNAME, EMP_DEP_ID, EMP_PHONE, EMP_ROLE_ID, EMP_LOGIN, EMP_PASS) 
             VALUES (:firstname, :surname, :dep_id, :phone, :role_id, :login, :pass)");
    oci_bind_by_name($stmt, ":firstname", $firstname);
    oci_bind_by_name($stmt, ":surname", $surname);
    oci_bind_by_name($stmt, ":dep_id", $dep_id);
    oci_bind_by_name($stmt, ":phone", $phone);
    oci_bind_by_name($stmt, ":role_id", $role_id);
    oci_bind_by_name($stmt, ":login", $login);
    oci_bind_by_name($stmt, ":pass", $pass);
    OCIExecute($stmt);
    OCIFreeStatement($stmt);
}
?>
<head>
    <title>Добавить сотрудника</title>
</head>
<article>
    <h2>Добавить нового сотрудника</h2>
    <form method="post">
        <input type="hidden" name="add_user" value="1">
        <label>Имя: <br><input type="text" name="firstname" required></label>
        <label>Фамилия: <br><input type="text" name="surname" required></label>
        <label>Отдел: <br>
            <select name="dep_id">
                <option value="">-- Не выбран --</option>
                <?php
                $deps = OCIParse($conn, "SELECT DEP_ID, DEP_NAME FROM DEPARTMENTS");
                OCIExecute($deps);
                while ($d = oci_fetch_array($deps, OCI_ASSOC)) {
                    echo "<option value='{$d['DEP_ID']}'>".htmlspecialchars($d['DEP_NAME'])."</option>";
                }
                OCIFreeStatement($deps);
                ?>
            </select>
        </label>
        <label>Роль: <br>
            <select name="role_id">
                <option value="">-- Не выбрана --</option>
                <?php
                $roles = OCIParse($conn, "SELECT ROL_ID, ROL_NAME FROM ROLES");
                OCIExecute($roles);
                while ($r = oci_fetch_array($roles, OCI_ASSOC)) {
                    echo "<option value='{$r['ROL_ID']}'>".htmlspecialchars($r['ROL_NAME'])."</option>";
                }
                OCIFreeStatement($roles);
                ?>
            </select>
        </label>
        <label>Телефон: <br><input type="text" name="phone"></label>
        <label>Логин: <br><input type="text" name="login" required></label>
        <label>Пароль: <br><input type="text" name="pass" required></label>
        <button type="submit" width: 500px>Добавить сотрудника</button>
    </form>

    <hr><br>
</article>

<?php include "includes/footer.php"; ?>