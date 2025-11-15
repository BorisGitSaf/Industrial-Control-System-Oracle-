<?php
include "includes/db.php";
include "includes/header.php";
include "includes/nav.php";

if (!isset($_SESSION["user_role"])) {
    echo "<article><h2>Доступ запрещён</h2></article>";
    include "includes/footer.php";
    exit;
}

// Обработка обновления
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["edit_product"])) {
    $id = $_POST["prod_id"];
    $name = $_POST["prod_name"];
    $desc = $_POST["prod_description"];
    $price = $_POST["prod_price"];

    $stmt = OCIParse($conn, "UPDATE PRODUCTS SET 
             PROD_NAME = :name, 
             PROD_DESCRIPTION = :desc, 
             PROD_PRICE = :price 
             WHERE PROD_ID = :id");
    oci_bind_by_name($stmt, ":name", $name);
    oci_bind_by_name($stmt, ":desc", $desc);
    oci_bind_by_name($stmt, ":price", $price);
    oci_bind_by_name($stmt, ":id", $id);
    OCIExecute($stmt);
    OCIFreeStatement($stmt);
}

// Обработка удаления
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["delete_product"])) {
    $id = $_POST["prod_id"];
    $stmt = OCIParse($conn, "DELETE FROM PRODUCTS WHERE PROD_ID = :id");
    oci_bind_by_name($stmt, ":id", $id);
    OCIExecute($stmt);
    OCIFreeStatement($stmt);
}

// Обработка добавления
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add_product"])) {
    $name = $_POST["new_prod_name"];
    $desc = $_POST["new_prod_description"];
    $price = $_POST["new_prod_price"];

    $stmt = OCIParse($conn, "INSERT INTO PRODUCTS (PROD_NAME, PROD_DESCRIPTION, PROD_PRICE) 
             VALUES (:name, :desc, :price)");
    oci_bind_by_name($stmt, ":name", $name);
    oci_bind_by_name($stmt, ":desc", $desc);
    oci_bind_by_name($stmt, ":price", $price);
    OCIExecute($stmt);
    OCIFreeStatement($stmt);
}

$can_edit = in_array($_SESSION['user_role'], array('admin', 'technologist'));
?>

<article>
    <h2>Изделия</h2>

    <?php if ($can_edit): ?>
        <h3>Добавить изделие</h3>
        <form method="post">
            <input type="text" name="new_prod_name" placeholder="Название" required>
            <input type="text" name="new_prod_description" placeholder="Описание">
            <input type="number" name="new_prod_price" placeholder="Цена" min=0 required>
            <button type="submit" name="add_product">Добавить</button>
        </form>
    <?php endif; ?>

    <?php if (!$can_edit) {?>
    <table id="table" border="1" cellpadding="5">
            <tr>
                <th>Название</th>
                <th>Описание</th>
                <th>Цена</th>
            </tr>
            <?php
            $res = OCIParse($conn, "SELECT * FROM PRODUCTS");
            OCIExecute($res);
            while ($row = oci_fetch_array($res, OCI_ASSOC)) {
                echo "<tr>";
                echo "<td>".$row['PROD_NAME']."</td>";
                echo "<td>".$row['PROD_DESCRIPTION']."</td>";
                echo "<td>".$row['PROD_PRICE']." </td>";
                echo "</tr>";
            }
            OCIFreeStatement($res);
            ?>
        </table>
    
    <?php } else { ?>
        <table id="table" border="1" cellpadding="5">
            <tr>
                <th>Название</th>
                <th>Описание</th>
                <th>Цена</th>
                <th>Действия</th>
            </tr>
            <?php
            $res = OCIParse($conn, "SELECT * FROM PRODUCTS");
            OCIExecute($res);
            while ($row = oci_fetch_array($res, OCI_ASSOC)) {
                echo "<tr><form method='post'>";
                echo "<td><input type='text' name='prod_name' value='" . htmlspecialchars($row["PROD_NAME"]) . "'></td>";
                echo "<td><input type='text' name='prod_description' value='" . htmlspecialchars($row["PROD_DESCRIPTION"]) . "'></td>";
                echo "<td><input type='number' name='prod_price' value='" . $row["PROD_PRICE"] . "'></td>";
                echo "<td>
                        <input type='hidden' name='prod_id' value='" . $row["PROD_ID"] . "'>
                        <button type='submit' name='edit_product'>Сохранить</button>
                        <button type='submit' name='delete_product' onclick=\"return confirm('Удалить изделие?');\">Удалить</button>
                    </td>";
                echo "</form></tr>";
            }
            OCIFreeStatement($res);
            ?>
        </table>
    <?php } ?>
</article>

<?php include "includes/footer.php"; ?>