<?php
include 'includes/header.php';
include 'includes/nav.php';
include 'includes/db.php';

$can_edit = in_array($_SESSION['user_role'], array('admin', 'technologist'));

// Получение списка продуктов
$s = OCIParse($conn, "SELECT * FROM PRODUCTS");
OCIExecute($s);
$products = array();
while ($row = oci_fetch_array($s, OCI_ASSOC)) {
    $products[] = $row;
}

$selected_product_id = isset($_GET['product_id']) ? $_GET['product_id'] : null;
$selected_tp_id = isset($_GET['tp_id']) ? $_GET['tp_id'] : null;

// Добавление нового техпроцесса
if ($can_edit && $_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_tp'])) {
    $tp_product_id = $_POST['tp_product_id'];
    $tp_type = trim($_POST['tp_type']);

    // Проверка на существование техпроцесса
    $check = OCIParse($conn, "SELECT COUNT(*) AS CNT FROM TECH_PROCESS WHERE TP_PRODUCT_ID = :product_id AND TP_TYPE = :tp_type");
    oci_bind_by_name($check, ":product_id", $tp_product_id);
    oci_bind_by_name($check, ":tp_type", $tp_type);
    OCIExecute($check);
    $count = oci_fetch_array($check, OCI_ASSOC);
    
    if ($count['CNT'] == 0) {
        // В Oracle используем последовательность для автоинкремента
        $insert = OCIParse($conn, "INSERT INTO TECH_PROCESS (TP_ID, TP_PRODUCT_ID, TP_TYPE) 
                   VALUES (tech_process_seq.NEXTVAL, :product_id, :tp_type) RETURNING TP_ID INTO :new_id");
        oci_bind_by_name($insert, ":product_id", $tp_product_id);
        oci_bind_by_name($insert, ":tp_type", $tp_type);
        oci_bind_by_name($insert, ":new_id", $new_tp_id, 32);
        OCIExecute($insert);
        
        header("Location: techprocess.php?product_id=$tp_product_id&tp_id=$new_tp_id");
        exit;
    } else {
        echo "<p style='color:red;'>Такой техпроцесс уже существует.</p>";
    }
}

// Добавление операции
if ($can_edit && $_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_operation'])) {
    $oper_id = $_POST['asro_oper_id'];
    $tp_id = $_POST['tp_id'];

    // Получение следующего порядкового номера
    $seq_query = OCIParse($conn, "SELECT NVL(MAX(ASRO_SEQ_NUMBER), 0) + 1 AS NEXT_SEQ 
                 FROM ASSEMBLY_ROUTES WHERE ASRO_TP_ID = :tp_id");
    oci_bind_by_name($seq_query, ":tp_id", $tp_id);
    OCIExecute($seq_query);
    $seq_data = oci_fetch_array($seq_query, OCI_ASSOC);
    $next_seq = $seq_data['NEXT_SEQ'];

    $insert = OCIParse($conn, "INSERT INTO ASSEMBLY_ROUTES (ASRO_ID, ASRO_TP_ID, ASRO_OPER_ID, ASRO_SEQ_NUMBER) 
               VALUES (assembly_routes_seq.NEXTVAL, :tp_id, :oper_id, :seq_num)");
    oci_bind_by_name($insert, ":tp_id", $tp_id);
    oci_bind_by_name($insert, ":oper_id", $oper_id);
    oci_bind_by_name($insert, ":seq_num", $next_seq);
    OCIExecute($insert);
    
    header("Location: techprocess.php?product_id=$selected_product_id&tp_id=$tp_id");
    exit;
}

// Удаление операции
if ($can_edit && isset($_POST['delete_operation'])) {
    $route_id = $_POST['asro_id'];
    $delete = OCIParse($conn, "DELETE FROM ASSEMBLY_ROUTES WHERE ASRO_ID = :route_id");
    oci_bind_by_name($delete, ":route_id", $route_id);
    OCIExecute($delete);
    
    header("Location: techprocess.php?product_id=$selected_product_id&tp_id=$selected_tp_id");
    exit;
}

// Добавление компонента к операции
if ($can_edit && $_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_component'])) {
    $asro_id = intval($_POST['asro_id']);
    $comp_id = intval($_POST['pstr_comp_id']);
    $quantity = intval($_POST['pstr_quantity']);

    // Проверка существования компонента
    $check = OCIParse($conn, "SELECT COUNT(*) AS CNT FROM PRODUCT_STRUCTURE 
              WHERE PSTR_ASRO_ID = :asro_id AND PSTR_COMP_ID = :comp_id");
    oci_bind_by_name($check, ":asro_id", $asro_id);
    oci_bind_by_name($check, ":comp_id", $comp_id);
    OCIExecute($check);
    $exists = oci_fetch_array($check, OCI_ASSOC);

    if ($exists['CNT'] == 0) {
        $insert = OCIParse($conn, "INSERT INTO PRODUCT_STRUCTURE (PSTR_ID, PSTR_ASRO_ID, PSTR_COMP_ID, PSTR_COMP_QUANTITY) 
                   VALUES (product_structure_seq.NEXTVAL, :asro_id, :comp_id, :quantity)");
        oci_bind_by_name($insert, ":asro_id", $asro_id);
        oci_bind_by_name($insert, ":comp_id", $comp_id);
        oci_bind_by_name($insert, ":quantity", $quantity);
        OCIExecute($insert);
    }
    
    header("Location: techprocess.php?product_id=$selected_product_id&tp_id=$selected_tp_id");
    exit;
}

// Удаление компонента
if ($can_edit && isset($_POST['delete_component'])) {
    $pstr_id = intval($_POST['pstr_id']);
    $delete = OCIParse($conn, "DELETE FROM PRODUCT_STRUCTURE WHERE PSTR_ID = :pstr_id");
    oci_bind_by_name($delete, ":pstr_id", $pstr_id);
    OCIExecute($delete);
    
    header("Location: techprocess.php?product_id=$selected_product_id&tp_id=$selected_tp_id");
    exit;
}
?>

<article>
    <h2>Маршрутные карты</h2>

    <form method="get">
        <label>Изделие:</label>
        <select name="product_id" onchange="this.form.submit()">
            <option value="">-- Выберите --</option>
            <?php foreach ($products as $row): ?>
                <option value="<?= $row['PROD_ID'] ?>" <?= $selected_product_id == $row['PROD_ID'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($row['PROD_NAME']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>

    <?php if ($selected_product_id): ?>
        <h3>Техпроцессы изделия</h3>
        <ul>
            <?php
            $tp_query = OCIParse($conn, "SELECT * FROM TECH_PROCESS WHERE TP_PRODUCT_ID = :product_id");
            oci_bind_by_name($tp_query, ":product_id", $selected_product_id);
            OCIExecute($tp_query);
            while ($tp = oci_fetch_array($tp_query, OCI_ASSOC)):
                $tp_active = ($tp['TP_ID'] == $selected_tp_id);
            ?>
                <li>
                    <a href="?product_id=<?= $selected_product_id ?>&tp_id=<?= $tp['TP_ID'] ?>" <?= $tp_active ? 'style="font-weight:bold;"' : '' ?>>
                        <?= htmlspecialchars($tp['TP_TYPE']) ?>
                    </a>
                </li>
            <?php endwhile; ?>
        </ul>

        <?php if ($can_edit): ?>
            <form method="post">
                <input type="hidden" name="tp_product_id" value="<?= $selected_product_id ?>">
                <label>Тип ТП:</label>
                <input type="text" name="tp_type" required>
                <button type="submit" name="add_tp">Добавить техпроцесс</button>
            </form>
        <?php endif; ?>
    <?php endif; ?>

    <?php if ($selected_tp_id): ?>
        <h3>Операции техпроцесса</h3>
        <table id="table" border="1" cellpadding="5">
            <thead>
                <tr>
                    <th>№</th>
                    <th>Название</th>
                    <th>Описание</th>
                    <th>Время, сек</th>
                    <th>Оборудование</th>
                    <?php if ($can_edit): ?><th>Действия</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php
                $routes_query = OCIParse($conn, "
                    SELECT AR.ASRO_ID, AR.ASRO_SEQ_NUMBER, AO.*
                    FROM ASSEMBLY_ROUTES AR
                    JOIN ASSEMBLY_OPERATIONS AO ON AR.ASRO_OPER_ID = AO.ASOP_ID
                    WHERE AR.ASRO_TP_ID = :tp_id
                    ORDER BY AR.ASRO_SEQ_NUMBER ASC
                ");
                oci_bind_by_name($routes_query, ":tp_id", $selected_tp_id);
                OCIExecute($routes_query);
                
                while ($row = oci_fetch_array($routes_query, OCI_ASSOC)):
                ?>
                    <tr>
                        <td><?= $row['ASRO_SEQ_NUMBER'] ?></td>
                        <td><?= htmlspecialchars($row['ASOP_NAME']) ?></td>
                        <td><?= htmlspecialchars($row['ASOP_DESCRIPTION']) ?></td>
                        <td><?= $row['ASOP_TIME_SEC'] ?></td>
                        <td><?= htmlspecialchars($row['ASOP_EQUIPMENT']) ?></td>
                        <?php if ($can_edit): ?>
                            <td>
                                <form method="post" style="display:inline;">
                                    <input type="hidden" name="asro_id" value="<?= $row['ASRO_ID'] ?>">
                                    <button type="submit" name="delete_operation">Удалить</button>
                                </form>
                            </td>
                        <?php endif; ?>
                    </tr>

                    <tr>
                        <td colspan="<?= $can_edit ? '6' : '5' ?>">
                            <strong>Компоненты:</strong><br>
                            <table border="1" cellpadding="3" id="table">
                                <tr style="background: #eee;">
                                    <th>Название</th>
                                    <th>Описание</th>
                                    <th>Кол-во</th>
                                    <?php if ($can_edit): ?><th>Действия</th><?php endif; ?>
                                </tr>
                                <?php
                                $asro_id = $row['ASRO_ID'];
                                $comps_query = OCIParse($conn, "
                                    SELECT PS.PSTR_ID, C.COMP_NAME, C.COMP_DESCRIPTION, PS.PSTR_COMP_QUANTITY
                                    FROM PRODUCT_STRUCTURE PS
                                    JOIN COMPONENTS C ON PS.PSTR_COMP_ID = C.COMP_ID
                                    WHERE PS.PSTR_ASRO_ID = :asro_id
                                ");
                                oci_bind_by_name($comps_query, ":asro_id", $asro_id);
                                OCIExecute($comps_query);
                                
                                while ($comp = oci_fetch_array($comps_query, OCI_ASSOC)):
                                ?>
                                    <tr>
                                        <td><?= htmlspecialchars($comp['COMP_NAME']) ?></td>
                                        <td><?= htmlspecialchars($comp['COMP_DESCRIPTION']) ?></td>
                                        <td><?= $comp['PSTR_COMP_QUANTITY'] ?></td>
                                        <?php if ($can_edit): ?>
                                            <td>
                                                <form method="post" onsubmit="return confirm('Удалить компонент?');" style="display:inline;">
                                                    <input type="hidden" name="pstr_id" value="<?= $comp['PSTR_ID'] ?>">
                                                    <button type="submit" name="delete_component">Удалить</button>
                                                </form>
                                            </td>
                                        <?php endif; ?>
                                    </tr>
                                <?php endwhile; ?>
                            </table>

                            <?php if ($can_edit): ?>
                                <form method="post" style="margin-left: 20px;">
                                    <input type="hidden" name="asro_id" value="<?= $row['ASRO_ID'] ?>">
                                    <label>Компонент:</label>
                                    <select name="pstr_comp_id" required>
                                        <option value="">-- Выберите --</option>
                                        <?php
                                        $all_comps = OCIParse($conn, "SELECT COMP_ID, COMP_NAME FROM COMPONENTS ORDER BY COMP_NAME");
                                        OCIExecute($all_comps);
                                        while ($c = oci_fetch_array($all_comps, OCI_ASSOC)):
                                        ?>
                                            <option value="<?= $c['COMP_ID'] ?>"><?= htmlspecialchars($c['COMP_NAME']) ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                    <label>Кол-во:</label>
                                    <input type="number" name="pstr_quantity" min="1" required>
                                    <button type="submit" name="add_component">Добавить</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <?php if ($can_edit): ?>
            <h3>Добавить операцию</h3>
            <form method="post">
                <input type="hidden" name="tp_id" value="<?= $selected_tp_id ?>">
                <label>Операция:</label>
                <select name="asro_oper_id" required>
                    <option value="">-- Выберите --</option>
                    <?php
                    $ops = OCIParse($conn, "SELECT * FROM ASSEMBLY_OPERATIONS ORDER BY ASOP_NUM");
                    OCIExecute($ops);
                    while ($op = oci_fetch_array($ops, OCI_ASSOC)):
                    ?>
                        <option value="<?= $op['ASOP_ID'] ?>"><?= $op['ASOP_NUM'] ?> — <?= htmlspecialchars($op['ASOP_NAME']) ?></option>
                    <?php endwhile; ?>
                </select>
                <button type="submit" name="add_operation">Добавить</button>
            </form>
        <?php endif; ?>

        <form method="get" action="generate_route_pdf.php" target="_blank">
            <input type="hidden" name="tp_id" value="<?= $selected_tp_id ?>">
            <button type="submit">Скачать PDF</button>
        </form>
    <?php endif; ?>
</article>

<?php include 'includes/footer.php'; ?>