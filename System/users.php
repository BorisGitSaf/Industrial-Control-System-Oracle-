<?php
include 'includes/db.php';
include 'includes/header.php';
include 'includes/nav.php';

if (!isset($_SESSION["user_role"]) || !in_array($_SESSION["user_role"], array('admin'))) {
    echo "<article><h2>Доступ запрещён</h2></article>";
    include "includes/footer.php";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["action"]) && $_POST["action"] == "delete" && isset($_POST["user_id"])) {
        $id = intval($_POST["user_id"]);
        if ($id !== $_SESSION["user_id"]) {
            $delete = OCIParse($conn, "DELETE FROM EMPLOYEES WHERE EMP_ID = :id");
            oci_bind_by_name($delete, ":id", $id);
            OCIExecute($delete);
            OCIFreeStatement($delete);
        }
    }

    if (isset($_POST["edit_user"]) && isset($_POST["user_id"])) {
        $id = intval($_POST["user_id"]);
        $firstname = $_POST["emp_firstname"];
        $surname = $_POST["emp_surname"];
        $phone = $_POST["emp_phone"];
        $login = $_POST["emp_login"];
        $dep_id = $_POST["emp_dep_id"] !== "" ? intval($_POST["emp_dep_id"]) : null;
        $role_id = $_POST["emp_role_id"] !== "" ? intval($_POST["emp_role_id"]) : null;

        $update = OCIParse($conn, "UPDATE EMPLOYEES SET 
                 EMP_FIRSTNAME = :firstname, 
                 EMP_SURNAME = :surname, 
                 EMP_PHONE = :phone, 
                 EMP_LOGIN = :login, 
                 EMP_DEP_ID = :dep_id, 
                 EMP_ROLE_ID = :role_id 
                 WHERE EMP_ID = :id");
        oci_bind_by_name($update, ":firstname", $firstname);
        oci_bind_by_name($update, ":surname", $surname);
        oci_bind_by_name($update, ":phone", $phone);
        oci_bind_by_name($update, ":login", $login);
        oci_bind_by_name($update, ":dep_id", $dep_id);
        oci_bind_by_name($update, ":role_id", $role_id);
        oci_bind_by_name($update, ":id", $id);
        OCIExecute($update);
        OCIFreeStatement($update);
    }
}
?>
<head>
    <title>Персонал</title>
</head>
<article>
    <h2>Список сотрудников</h2><br>
    <h2><a href='add_user.php'>Добавить нового сотрудника</a></h2>
    
    <table id="table">
        <thead>
        <tr>
            <th>Имя</th>
            <th>Фамилия</th>
            <th>Отдел</th>
            <th>Телефон</th>
            <th>Роль</th>
            <th>Логин</th>
            <th>Действия</th>
        </tr>
        </thead>
        <tbody>
        <?php
        $result = OCIParse($conn, "SELECT * FROM EMPLOYEES");
        OCIExecute($result);
        while ($emp = oci_fetch_array($result, OCI_ASSOC)) {
            echo "<tr><form method='post'>";
            echo "<input type='hidden' name='user_id' value='{$emp['EMP_ID']}'>";
            echo "<td><input type='text' name='emp_firstname' class='small-input' value='{$emp['EMP_FIRSTNAME']}'></td>";
            echo "<td><input type='text' name='emp_surname' class='small-input' value='{$emp['EMP_SURNAME']}'></td>";

            echo "<td><select name='emp_dep_id'><option value=''>--</option>";
            $deps = OCIParse($conn, "SELECT * FROM DEPARTMENTS");
            OCIExecute($deps);
            while ($dep = oci_fetch_array($deps, OCI_ASSOC)) {
                $selected = ($emp['EMP_DEP_ID'] == $dep['DEP_ID']) ? "selected" : "";
                echo "<option value='{$dep['DEP_ID']}' $selected>{$dep['DEP_NAME']}</option>";
            }
            OCIFreeStatement($deps);
            echo "</select></td>";

            echo "<td><input type='text' name='emp_phone' class='small-input' value='{$emp['EMP_PHONE']}'></td>";

            echo "<td><select name='emp_role_id'><option value=''>--</option>";
            $roles = OCIParse($conn, "SELECT * FROM ROLES");
            OCIExecute($roles);
            while ($role = oci_fetch_array($roles, OCI_ASSOC)) {
                $selected = ($emp['EMP_ROLE_ID'] == $role['ROL_ID']) ? "selected" : "";
                echo "<option value='{$role['ROL_ID']}' $selected>{$role['ROL_NAME']}</option>";
            }
            OCIFreeStatement($roles);
            echo "</select></td>";

            echo "<td><input type='text' name='emp_login' value='{$emp['EMP_LOGIN']}'></td>";
            echo "<td>
                    <button type='submit' name='edit_user'>Сохранить</button>
                    <button type='submit' name='action' value='delete'>Удалить</button>
                </td>";
            echo "</form></tr>";
        }
        OCIFreeStatement($result);
        ?>
        </tbody>
    </table>
</article>

<?php include "includes/footer.php"; ?>