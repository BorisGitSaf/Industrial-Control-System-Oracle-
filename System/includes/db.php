<?php
if (!isset($_SESSION)) {
    session_start();
}

$conn = OCILogon('saf_webserver','11','orcl');
if (!$conn) {
    echo "Невозможно подключиься к базе " . var_dump( OCIError () );
}

?>

