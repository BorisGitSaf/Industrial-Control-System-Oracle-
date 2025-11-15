<?php
include 'includes/db.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Главная</title>
    <link rel="stylesheet" href="src/css/style.css">
</head>

<?php include 'includes/header.php'; ?>
<?php include 'includes/nav.php'; ?>

<article>
    <?php if (!isset($_SESSION['user_name'])): 
            header('Location: login.php');
            exit;
        
        else: ?>
<section>
    <article>
        <h2>Заказы</h2>

        <table id="table" border="1" cellpadding="5">
        <thead>
        <tr>
            <th>Клиент</th>
            <th>Реквизит</th>
            <th>Сумма</th>
            <th>Срок</th>
            <th>Статус</th>
        </tr>
        </thead>
        <tbody>
        <?php
        $orders = OCIParse($conn, "
            SELECT o.*, s.OST_NAME
            FROM ORDERS o
            LEFT JOIN ORDER_STATUS s ON o.ORD_STATUS_ID = s.OST_ID
        ");
        OCIExecute($orders);
        
        while ($ord = oci_fetch_array($orders, OCI_ASSOC)) {
            // Сумма заказа
            $sum_res = OCIParse($conn, "
                SELECT SUM(p.PROD_PRICE * os.OSTR_PROD_QUANTITY) AS TOTAL
                FROM ORDER_STRUCTURE os
                JOIN PRODUCTS p ON os.OSTR_PROD_ID = p.PROD_ID
                WHERE os.OSTR_ORD_ID = :ord_id
            ");
            oci_bind_by_name($sum_res, ":ord_id", $ord['ORD_ID']);
            OCIExecute($sum_res);
            $total_data = oci_fetch_array($sum_res, OCI_ASSOC);
            $total = $total_data['TOTAL'] ?? 0;
            OCIFreeStatement($sum_res);

            echo "<tr>";
            echo "<td>{$ord['ORD_CLI_NAME']}</td>";
            echo "<td>{$ord['ORD_BANK_NUMBER']}</td>";
            echo "<td>{$total} $</td>";
            echo "<td>{$ord['ORD_TERM']}</td>";
            echo "<td>{$ord['OST_NAME']}</td>";
            echo "</tr>";
        }
        OCIFreeStatement($orders);
        ?>
        </tbody>
    </table>
    </article>
</section>
    <?php endif; ?>
</article>
<?php include 'includes/footer.php'; ?>
</html>