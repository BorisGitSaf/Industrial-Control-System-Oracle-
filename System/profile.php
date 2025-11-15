<?php
include 'includes/db.php';

if (!isset($_SESSION['user_role'])) {
    header('Location: login.php');
    exit;
}
include 'includes/header.php';
include 'includes/nav.php';
?>

<article>
    <h2>Личный кабинет</h2>

    <p><strong>Имя пользователя:</strong> <?php echo htmlspecialchars($_SESSION['user_name']); ?></p>

    <?php if (isset($_SESSION['user_department'])): 
        $user_departments = OCIParse($conn, "SELECT DEP_NAME FROM DEPARTMENTS WHERE DEP_ID = :dep_id");
        oci_bind_by_name($user_departments, ":dep_id", $_SESSION['user_department']);
        OCIExecute($user_departments);
        if($user_department = oci_fetch_array($user_departments, OCI_ASSOC)):?>
        <p><strong>Отдел:</strong> <?php echo $user_department["DEP_NAME"]; ?></p>
        <p><strong>Роль:</strong> <?php echo $_SESSION['user_role']; ?></p>
    <?php 
        OCIFreeStatement($user_departments);
    endif;
    endif; ?>

    <form action="logout.php" method="post">
        <button type="submit">Выйти</button>
    </form>
</article>

<?php include 'includes/footer.php'; ?>