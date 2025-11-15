<?php
include "includes/db.php";
include "includes/header.php";
include "includes/nav.php";

if (!isset($_SESSION["user_role"])) {
    echo "<article><h2>Доступ запрещён</h2></article>";
    include "includes/footer.php";
    exit;
}

$editable_roles = array('technologist', 'admin');
$can_edit = in_array($_SESSION['user_role'], $editable_roles);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_component'])) {
    $name = trim($_POST['comp_name']);
    $desc = trim($_POST['comp_description']);
    $stock = (int)$_POST['comp_current_stock'];
    $min = (int)$_POST['comp_min_stock'];
    $supplier = trim($_POST['comp_supplier_info']);

    // Проверка на дублирующее имя
    $check = OCIParse($conn, "SELECT COUNT(*) AS CNT FROM COMPONENTS WHERE COMP_NAME = :name");
    oci_bind_by_name($check, ":name", $name);
    OCIExecute($check);
    $count = oci_fetch_array($check, OCI_ASSOC);
    OCIFreeStatement($check);

    if ($count['CNT'] > 0) {
        echo "<p style='color: red;'>Компонент с таким названием уже существует.</p>";
    } else {
        $insert = OCIParse($conn, "INSERT INTO COMPONENTS (COMP_NAME, COMP_DESCRIPTION, COMP_CURRENT_STOCK, COMP_MIN_STOCK, COMP_SUPPLIER_INFO) 
                  VALUES (:name, :desc, :stock, :min, :supplier)");
        oci_bind_by_name($insert, ":name", $name);
        oci_bind_by_name($insert, ":desc", $desc);
        oci_bind_by_name($insert, ":stock", $stock);
        oci_bind_by_name($insert, ":min", $min);
        oci_bind_by_name($insert, ":supplier", $supplier);
        OCIExecute($insert);
        OCIFreeStatement($insert);
    }
}

// Обработка удаления
if ($can_edit && isset($_POST['delete_component'])) {
    $id = $_POST['comp_id'];
    $delete = OCIParse($conn, "DELETE FROM COMPONENTS WHERE COMP_ID = :id");
    oci_bind_by_name($delete, ":id", $id);
    OCIExecute($delete);
    OCIFreeStatement($delete);
}

// Обработка редактирования
if ($can_edit && isset($_POST['edit_component'])) {
    $id = $_POST['comp_id'];
    $name = $_POST['comp_name'];
    $desc = $_POST['comp_description'];
    $stock = $_POST['comp_current_stock'];
    $min = $_POST['comp_min_stock'];
    $supp = $_POST['comp_supplier_info'];

    $update = OCIParse($conn, "UPDATE COMPONENTS SET 
              COMP_NAME = :name, 
              COMP_DESCRIPTION = :desc, 
              COMP_CURRENT_STOCK = :stock, 
              COMP_MIN_STOCK = :min, 
              COMP_SUPPLIER_INFO = :supp 
              WHERE COMP_ID = :id");
    oci_bind_by_name($update, ":name", $name);
    oci_bind_by_name($update, ":desc", $desc);
    oci_bind_by_name($update, ":stock", $stock);
    oci_bind_by_name($update, ":min", $min);
    oci_bind_by_name($update, ":supp", $supp);
    oci_bind_by_name($update, ":id", $id);
    OCIExecute($update);
    OCIFreeStatement($update);
}
?>
<head>
    <title>Компоненты</title>
</head>
<article>
<h2>Компоненты</h2>

<?php if ($can_edit): ?>
<!-- Форма добавления -->
<form method="post" style="margin-bottom: 20px;">
    <div>
        <label>Название:<br>
            <input type="text" name="comp_name" required>
        </label>
    </div>
    <div>
        <label>Описание:<br>
            <input type="text" name="comp_description">
        </label>
    </div>
    <div>
        <label>Остаток:<br>
            <input type="number" name="comp_current_stock" value="0">
        </label>
    </div>
    <div>
        <label>Мин. остаток:<br>
            <input type="number" name="comp_min_stock" value="0">
        </label>
    </div>
    <div>
        <label>Поставщик:<br>
            <input type="text" name="comp_supplier_info">
        </label>
    </div>
    <div style="margin-top:10px;">
        <button type="submit" name="add_component">Добавить</button>
    </div>
</form>
<?php endif; ?>

<!-- Таблица -->
<table id="table" border="1" cellpadding="5">
    <thead>
        <tr>
            <th>Название</th>
            <th>Описание</th>
            <th>Остаток</th>
            <th>Мин. остаток</th>
            <th>Поставщик</th>
            <?php if ($can_edit): ?><th>Действия</th><?php endif; ?>
        </tr>
    </thead>
    <tbody>
    <?php
    $res = OCIParse($conn, "SELECT * FROM COMPONENTS");
    OCIExecute($res);
    while ($row = oci_fetch_array($res, OCI_ASSOC)) {
        if (intval($row['COMP_CURRENT_STOCK']) < intval($row['COMP_MIN_STOCK'])) {
            echo "<tr style='background-color:#df6666;'>";
        }
        else {
            echo "<tr>";
        }
        
        if ($can_edit) {
            echo "<form method='post'>";
            echo "<input type='hidden' name='comp_id' value='{$row['COMP_ID']}'>";
            echo "<td><input type='text' name='comp_name' value='{$row['COMP_NAME']}'></td>";
            echo "<td><input type='text' name='comp_description' value='{$row['COMP_DESCRIPTION']}'></td>";
            echo "<td><input type='number' name='comp_current_stock' value='{$row['COMP_CURRENT_STOCK']}'></td>";
            echo "<td><input type='number' name='comp_min_stock' value='{$row['COMP_MIN_STOCK']}'></td>";
            echo "<td><input type='text' name='comp_supplier_info' value='{$row['COMP_SUPPLIER_INFO']}'></td>";
            echo "<td>
                    <button type='submit' name='edit_component'>Сохранить</button>
                  </form>
                  <form method='post' style='display:inline'>
                    <input type='hidden' name='comp_id' value='{$row['COMP_ID']}'>
                    <button type='submit' name='delete_component'>Удалить</button>
                  </form>
                  </td>";
        } else {
            echo "<td>{$row['COMP_NAME']}</td>";
            echo "<td>{$row['COMP_DESCRIPTION']}</td>";
            echo "<td>{$row['COMP_CURRENT_STOCK']}</td>";
            echo "<td>{$row['COMP_MIN_STOCK']}</td>";
            echo "<td>{$row['COMP_SUPPLIER_INFO']}</td>";
        }
        echo "</tr>";
    }
    OCIFreeStatement($res);
    ?>
    </tbody>
</table>
</article>

<?php include "includes/footer.php"; ?>