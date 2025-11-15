<?php
include "includes/db.php";
include "includes/header.php";
include "includes/nav.php";

if (!isset($_SESSION["user_role"])) {
    echo "<article><h2>Доступ запрещён</h2></article>";
    exit;
}
$can_edit = in_array($_SESSION['user_role'], array('admin', 'technologist'));

// Добавление
if ($can_edit && $_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_operation'])) {
    $name = $_POST['asop_name'];
    $desc = $_POST['asop_description'];
    $time = $_POST['asop_time_sec'];
    $equip = $_POST['asop_equipment'];
    $num = $_POST['asop_num'];

    // Проверка уникальности номера операции
    $check = OCIParse($conn, "SELECT * FROM ASSEMBLY_OPERATIONS WHERE ASOP_NUM = :num");
    oci_bind_by_name($check, ":num", $num);
    OCIExecute($check);
    if (!oci_fetch_array($check, OCI_ASSOC)) {
        $stmt = OCIParse($conn, "INSERT INTO ASSEMBLY_OPERATIONS (ASOP_NAME, ASOP_DESCRIPTION, ASOP_TIME_SEC, ASOP_EQUIPMENT, ASOP_NUM) 
                 VALUES (:name, :desc, :time, :equip, :num)");
        oci_bind_by_name($stmt, ":name", $name);
        oci_bind_by_name($stmt, ":desc", $desc);
        oci_bind_by_name($stmt, ":time", $time);
        oci_bind_by_name($stmt, ":equip", $equip);
        oci_bind_by_name($stmt, ":num", $num);
        OCIExecute($stmt);
        OCIFreeStatement($stmt);
    } else {
        echo "<p style='color:red;'>Ошибка: Операция с номером $num уже существует.</p>";
    }
    OCIFreeStatement($check);
}

// Редактирование
if ($can_edit && $_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_operation'])) {
    $id = $_POST['asop_id'];
    $name = $_POST['asop_name'];
    $desc = $_POST['asop_description'];
    $time = $_POST['asop_time_sec'];
    $equip = $_POST['asop_equipment'];
    $num = $_POST['asop_num'];

    // Проверка уникальности номера
    $check = OCIParse($conn, "SELECT * FROM ASSEMBLY_OPERATIONS WHERE ASOP_NUM = :num AND ASOP_ID != :id");
    oci_bind_by_name($check, ":num", $num);
    oci_bind_by_name($check, ":id", $id);
    OCIExecute($check);
    if (!oci_fetch_array($check, OCI_ASSOC)) {
        $stmt = OCIParse($conn, "UPDATE ASSEMBLY_OPERATIONS SET 
                 ASOP_NAME = :name, 
                 ASOP_DESCRIPTION = :desc, 
                 ASOP_TIME_SEC = :time, 
                 ASOP_EQUIPMENT = :equip, 
                 ASOP_NUM = :num 
                 WHERE ASOP_ID = :id");
        oci_bind_by_name($stmt, ":name", $name);
        oci_bind_by_name($stmt, ":desc", $desc);
        oci_bind_by_name($stmt, ":time", $time);
        oci_bind_by_name($stmt, ":equip", $equip);
        oci_bind_by_name($stmt, ":num", $num);
        oci_bind_by_name($stmt, ":id", $id);
        OCIExecute($stmt);
        OCIFreeStatement($stmt);
    } else {
        echo "<p style='color:red;'>Ошибка: Операция с номером $num уже существует.</p>";
    }
    OCIFreeStatement($check);
}

// Удаление
if ($can_edit && $_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_operation'])) {
    $id = $_POST['asop_id'];
    $stmt = OCIParse($conn, "DELETE FROM ASSEMBLY_OPERATIONS WHERE ASOP_ID = :id");
    oci_bind_by_name($stmt, ":id", $id);
    OCIExecute($stmt);
    OCIFreeStatement($stmt);
}
?>

<article>
    <h2>Сборочные операции</h2>

    <?php if ($can_edit): ?>
    <form method="POST">
        <label>Название: <input type="text" name="asop_name" required></label>
        <label>Описание: <input type="text" name="asop_description" required></label>
        <label>Время (сек): <input type="number" name="asop_time_sec" min=1 required></label>
        <label>Оборудование: <input type="text" name="asop_equipment" required></label>
        <label>Номер операции: <input type="number" name="asop_num"  min=1 required></label>
        <button type="submit" name="add_operation">Добавить операцию</button>
    </form>
    <br>
    <?php endif; ?>

    <table id="table" border="1" cellpadding="5">
        <thead>
        <tr>
            <th>Название</th>
            <th>Описание</th>
            <th>Время (сек)</th>
            <th>Оборудование</th>
            <th>Номер</th>
            <?php if ($can_edit) echo "<th>Действия</th>"; ?>
        </tr>
        </thead>
        <tbody>
        <?php
        $result = OCIParse($conn, "SELECT * FROM ASSEMBLY_OPERATIONS ORDER BY ASOP_NUM");
        OCIExecute($result);
        while ($row = oci_fetch_array($result, OCI_ASSOC)) {
            echo "<tr>";
            if ($can_edit) {
                echo "<form method='POST'>";
                echo "<input type='hidden' name='asop_id' value='{$row['ASOP_ID']}'>";
                echo "<td><input type='text' name='asop_name' value='{$row['ASOP_NAME']}'></td>";
                echo "<td><input type='text' name='asop_description' value='{$row['ASOP_DESCRIPTION']}'></td>";
                echo "<td><input type='number' name='asop_time_sec' value='{$row['ASOP_TIME_SEC']}' min=1></td>";
                echo "<td><input type='text' name='asop_equipment' value='{$row['ASOP_EQUIPMENT']}'></td>";
                echo "<td><input type='number' name='asop_num' value='{$row['ASOP_NUM']}' required min=1></td>";
                echo "<td>
                        <button type='submit' name='edit_operation'>Сохранить</button>
                      </form>
                      <form method='POST' style='display:inline'>
                        <input type='hidden' name='asop_id' value='{$row['ASOP_ID']}'>
                        <button type='submit' name='delete_operation' onclick='return confirm(\"Удалить операцию?\");'>Удалить</button>
                      </form>
                      </td>";
            } else {
                echo "<td>{$row['ASOP_NAME']}</td>";
                echo "<td>{$row['ASOP_DESCRIPTION']}</td>";
                echo "<td>{$row['ASOP_TIME_SEC']}</td>";
                echo "<td>{$row['ASOP_EQUIPMENT']}</td>";
                echo "<td>{$row['ASOP_NUM']}</td>";
            }
            echo "</tr>";
        }
        OCIFreeStatement($result);
        ?>
        </tbody>
    </table>
</article>

<?php include 'includes/footer.php'; ?>