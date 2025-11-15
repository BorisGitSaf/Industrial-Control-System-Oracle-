<?php
require('tfpdf/tfpdf.php');
require_once 'includes/db.php';

if (!isset($_SESSION["user_role"])) {
    echo "<article><h2>Доступ запрещён</h2></article>";
    exit;
}

if (!isset($_GET['tp_id'])) {
    die("Не указан техпроцесс.");
}

$tp_id = (int)$_GET['tp_id'];

// Получим информацию о техпроцессе
$stmt = OCIParse($conn, "SELECT TP_TYPE, PROD_NAME 
                        FROM TECH_PROCESS 
                        JOIN PRODUCTS ON TP_PRODUCT_ID = PROD_ID 
                        WHERE TP_ID = :tp_id");
oci_bind_by_name($stmt, ":tp_id", $tp_id);
OCIExecute($stmt);
$tp_info = oci_fetch_array($stmt, OCI_ASSOC);
OCIFreeStatement($stmt);

if (!$tp_info) {
    die("Техпроцесс не найден.");
}

// Получим список операций
$query = OCIParse($conn, "SELECT ASRO_SEQ_NUMBER, ASOP_NAME, ASOP_EQUIPMENT, ASOP_TIME_SEC
                         FROM ASSEMBLY_ROUTES
                         JOIN ASSEMBLY_OPERATIONS ON ASRO_OPER_ID = ASOP_ID
                         WHERE ASRO_TP_ID = :tp_id
                         ORDER BY ASRO_SEQ_NUMBER");
oci_bind_by_name($query, ":tp_id", $tp_id);
OCIExecute($query);

// Создание PDF
$pdf = new tFPDF('L', 'mm', 'A4');
$pdf->AddPage();

// Установим фоновое изображение
$pdf->Image('src/images/tp_blank.png', 0, 0, 297, 210); // A4 гор

// Настройки шрифта
$pdf->AddFont('DejaVu', '', 'DejaVuSansCondensed.ttf', true);
$pdf->SetFont('DejaVu', '', 12);
$pdf->SetTextColor(0);

// Выводим изделие и тип ТП
$pdf->SetXY(20, 30);
$pdf->Cell(0, 5, "Изделие: ".$tp_info['PROD_NAME']);

$pdf->SetXY(20, 38);
$pdf->Cell(0, 5, "Тип ТП: ".$tp_info['TP_TYPE']);

// Начало таблицы
$startY = 50;
while ($row = oci_fetch_array($query, OCI_ASSOC)) {
    $pdf->SetXY(10, $startY);
    $pdf->Cell(10, 6, $row['ASRO_SEQ_NUMBER'], 1);

    $pdf->SetXY(20, $startY);
    $pdf->Cell(80, 6, $row['ASOP_NAME'], 1);

    $pdf->SetXY(100, $startY);
    $pdf->Cell(50, 6, $row['ASOP_EQUIPMENT'], 1);

    $pdf->SetXY(150, $startY);
    $pdf->Cell(30, 6, $row['ASOP_TIME_SEC'] . " сек", 1);

    $startY += 6;
}
OCIFreeStatement($query);

// Вывод PDF
$pdf->Output('I', "Маршрутная_карта_TP_$tp_id.pdf");
?>