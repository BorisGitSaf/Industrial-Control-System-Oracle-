<?php
include 'includes/db.php';
include 'includes/header.php';
include 'includes/nav.php';

if (!in_array($_SESSION["user_role"], array('admin'))) {
    echo "<article><h2>Доступ запрещён</h2></article>";
    include "includes/footer.php";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_order'])) {
    $client = $_POST['cli_name'];
    $bank = $_POST['bank_number'];
    $term = $_POST['term'];
    $status_id = 1;

    // Вставка заказа
    $stmt = OCIParse($conn, "INSERT INTO ORDERS (ORD_CLI_NAME, ORD_BANK_NUMBER, ORD_TERM, ORD_STATUS_ID) 
             VALUES (:client, :bank, :term, :status_id) RETURNING ORD_ID INTO :order_id");
    oci_bind_by_name($stmt, ":client", $client);
    oci_bind_by_name($stmt, ":bank", $bank);
    oci_bind_by_name($stmt, ":term", $term);
    oci_bind_by_name($stmt, ":status_id", $status_id);
    oci_bind_by_name($stmt, ":order_id", $order_id, 32);
    OCIExecute($stmt);

    // Вставка продуктов заказа
    foreach ($_POST['products'] as $prod_id => $quantity) {
        if ($quantity > 0) {
            $stmt2 = OCIParse($conn, "INSERT INTO ORDER_STRUCTURE (OSTR_ORD_ID, OSTR_PROD_ID, OSTR_PROD_QUANTITY) 
                     VALUES (:order_id, :prod_id, :quantity)");
            oci_bind_by_name($stmt2, ":order_id", $order_id);
            oci_bind_by_name($stmt2, ":prod_id", $prod_id);
            oci_bind_by_name($stmt2, ":quantity", $quantity);
            OCIExecute($stmt2);
            OCIFreeStatement($stmt2);
        }
    }

    echo "<p style='color:green'>Заказ добавлен успешно</p>";
    OCIFreeStatement($stmt);
}
?>
<head>
    <title>Добавить заказ</title>
</head>
<article>
    <h2>Добавить заказ</h2>
    <form method="post">
        <label>Клиент: <input type="text" name="cli_name" required></label><br><br>
        <label>Банковский номер: <input type="text" name="bank_number" required></label><br><br>
        <label>Срок выполнения: <input type="date" name="term" required></label><br><br>

        <h3>Продукты:</h3>
        <?php
        $result = OCIParse($conn, "SELECT * FROM PRODUCTS");
        OCIExecute($result);
        while ($row = oci_fetch_array($result, OCI_ASSOC)) {
            echo "<label>{$row['PROD_NAME']} ({$row['PROD_PRICE']}$): 
                  <input type='number' name='products[{$row['PROD_ID']}]' value='0' min='0' style='width: 60px'></label><br>";
        }
        OCIFreeStatement($result);
        ?>
        <br>
        <button type="submit" name="add_order">Добавить заказ</button>
    </form>
</article>

<?php include "includes/footer.php"; ?>