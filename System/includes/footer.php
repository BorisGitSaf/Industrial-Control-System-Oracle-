</body>
<footer>
    <?php
    
    if (isset($conn)) {
        OCICommit($conn);
        OCILogoff($conn);
    }
    ?>
    
    ?>
    <p>&copy; <?php echo date("Y"); ?> ИУ4-83Б. Все права защищены</p>
</footer>
