<?php
include 'includes/db.php';
include 'includes/header.php';
include 'includes/nav.php';

if (!isset($_SESSION["user_role"])) {
    echo "<article><h2>Доступ запрещён</h2></article>";
    exit;
}

$can_edit = in_array($_SESSION['user_role'], array('admin'));

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_status'])) {
        $order_id = intval($_POST['order_id']);
        $new_status = intval($_POST['ord_status_id']);
        $update = OCIParse($conn, "UPDATE ORDERS SET ORD_STATUS_ID = :status WHERE ORD_ID = :order_id");
        oci_bind_by_name($update, ":status", $new_status);
        oci_bind_by_name($update, ":order_id", $order_id);
        OCIExecute($update);
        OCIFreeStatement($update);
    }

    if (isset($_POST['delete_order'])) {
        $order_id = intval($_POST['order_id']);
        $delete1 = OCIParse($conn, "DELETE FROM ORDER_STRUCTURE WHERE OSTR_ORD_ID = :order_id");
        oci_bind_by_name($delete1, ":order_id", $order_id);
        OCIExecute($delete1);
        OCIFreeStatement($delete1);
        
        $delete2 = OCIParse($conn, "DELETE FROM ORDERS WHERE ORD_ID = :order_id");
        oci_bind_by_name($delete2, ":order_id", $order_id);
        OCIExecute($delete2);
        OCIFreeStatement($delete2);
    }
}
?>
<head>
    <title>Заказы</title>
</head>
<article>
    <h2>Список заказов</h2>
    <?php if ($can_edit): ?>
    <a href="add_order.php">Добавить заказ</a>
    <br>
    <?php endif; ?>
    <br>

    <table id="table" border="1" cellpadding="5">
        <thead>
        <tr>
            <th>Клиент</th>
            <th>Реквизит</th>
            <th>Сумма</th>
            <th>Срок</th>
            <th>Статус</th>
            <th>Отчёт</th>
            <?php if (in_array($_SESSION["user_role"], array('admin', 'technologist'))) : ?>
            <th>Удаление</th>
            <?php endif; ?>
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
            if (in_array($_SESSION["user_role"], array('admin', 'technologist'))) {
                // Статус
                echo "<td>
                        <form method='POST' style='display:inline;'>
                            <input type='hidden' name='order_id' value='{$ord['ORD_ID']}'>
                            <select name='ord_status_id'>";
                $statuses = OCIParse($conn, "SELECT * FROM ORDER_STATUS");
                OCIExecute($statuses);
                while ($status = oci_fetch_array($statuses, OCI_ASSOC)) {
                    $selected = $status['OST_ID'] == $ord['ORD_STATUS_ID'] ? "selected" : "";
                    echo "<option value='{$status['OST_ID']}' $selected>{$status['OST_NAME']}</option>";
                }
                OCIFreeStatement($statuses);
                echo "</select>
                            <button type='submit' name='update_status'>ОК</button>
                        </form>
                    </td>";

                // PDF
                echo "<td>
                        <form method='POST' action='generate_order_pdf.php' target='_blank'>
                            <input type='hidden' name='order_id' value='{$ord['ORD_ID']}'>
                            <button type='submit'>PDF</button>
                        </form>
                    </td>";

                // Удаление
                echo "<td>
                        <form method='POST' onsubmit=\"return confirm('Удалить заказ?');\">
                            <input type='hidden' name='order_id' value='{$ord['ORD_ID']}'>
                            <button type='submit' name='delete_order'>Удалить</button>
                        </form>
                    </td>";
            }
            else {
                echo "<td>".$ord['OST_NAME']."</td>";
                // PDF
                echo "<td>
                        <form method='GET' action='generate_order_pdf.php' target='_blank'>
                            <input type='hidden' name='order_id' value='{$ord['ORD_ID']}'>
                            <button type='submit'>PDF</button>
                        </form>
                    </td>";
            }
            echo "</tr>";
        }
        OCIFreeStatement($orders);
        ?>
        </tbody>
    </table>
</article>

<?php include "includes/footer.php"; ?>