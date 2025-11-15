<?php
require('tfpdf/tfpdf.php');
include('includes/db.php');

if (!isset($_SESSION["user_role"])) {
    echo "<article><h2>Доступ запрещён</h2></article>";
    exit;
}

if (!isset($_GET['order_id'])) {
    die("Отсутствует ID заказа.");
}

$order_id = intval($_GET['order_id']);

// Получение основной информации о заказе
$stmt = OCIParse($conn, "
    SELECT o.*, s.OST_NAME
    FROM ORDERS o
    JOIN ORDER_STATUS s ON o.ORD_STATUS_ID = s.OST_ID
    WHERE o.ORD_ID = :order_id
");
oci_bind_by_name($stmt, ":order_id", $order_id);
OCIExecute($stmt);
$order = oci_fetch_array($stmt, OCI_ASSOC);
OCIFreeStatement($stmt);

if (!$order) {
    die("Заказ не найден.");
}

// Получение структуры заказа
$stmt = OCIParse($conn, "
    SELECT p.PROD_NAME, p.PROD_DESCRIPTION, p.PROD_PRICE, os.OSTR_PROD_QUANTITY
    FROM ORDER_STRUCTURE os
    JOIN PRODUCTS p ON os.OSTR_PROD_ID = p.PROD_ID
    WHERE os.OSTR_ORD_ID = :order_id
");
oci_bind_by_name($stmt, ":order_id", $order_id);
OCIExecute($stmt);

$pdf = new tFPDF();
$pdf->AddPage();

// Печать
$pdf->Image('src/images/stamp.png', 150, 10, 40); // по ширине 40 мм

// Заголовок
$pdf->AddFont('DejaVu', '', 'DejaVuSansCondensed.ttf', true);
$pdf->SetFont('DejaVu', '', 16);
$pdf->Cell(0, 10, 'Информация о заказе', 0, 1, 'C');

// Информация о заказе
$pdf->SetFont('DejaVu', '', 12);
$pdf->Ln(5);
$pdf->Cell(60, 10, 'Номер заказа:', 0, 0);
$pdf->Cell(80, 10, $order['ORD_NUMBER'], 0, 1);

$pdf->Cell(60, 10, 'Клиент:', 0, 0);
$pdf->Cell(80, 10, $order['ORD_CLI_NAME'], 0, 1);

$pdf->Cell(60, 10, 'Банковский счёт:', 0, 0);
$pdf->Cell(80, 10, $order['ORD_BANK_NUMBER'], 0, 1);

$pdf->Cell(60, 10, 'Срок исполнения:', 0, 0);
$pdf->Cell(80, 10, $order['ORD_TERM'], 0, 1);

$pdf->Cell(60, 10, 'Статус:', 0, 0);
$pdf->Cell(80, 10, $order['OST_NAME'], 0, 1);

$pdf->Ln(10);

// Таблица с продуктами
$pdf->SetFont('DejaVu', '', 12);
$pdf->Cell(40, 10, 'Изделие', 1);
$pdf->Cell(90, 10, 'Описание', 1);
$pdf->Cell(15, 10, 'Кол-во', 1);
$pdf->Cell(30, 10, 'Цена за ед., $', 1);
$pdf->Cell(20, 10, 'Сумма, $', 1);
$pdf->Ln();

$total = 0;
while ($row = oci_fetch_array($stmt, OCI_ASSOC)) {
    $sum = $row['OSTR_PROD_QUANTITY'] * $row['PROD_PRICE'];
    $total += $sum;

    $pdf->Cell(40, 10, $row['PROD_NAME'], 1);
    $pdf->Cell(90, 10, $row['PROD_DESCRIPTION'], 1);
    $pdf->Cell(15, 10, $row['OSTR_PROD_QUANTITY'], 1, 0, 'C');
    $pdf->Cell(30, 10, number_format($row['PROD_PRICE'], 2), 1, 0, 'R');
    $pdf->Cell(20, 10, number_format($sum, 2), 1, 0, 'R');
    $pdf->Ln();
}
OCIFreeStatement($stmt);

$pdf->Cell(130, 10, 'Итого:', 1);
$pdf->Cell(65, 10, number_format($total, 2), 1, 0, 'R');

$pdf->Output('I', 'order_'.$order_id.'.pdf');
?>