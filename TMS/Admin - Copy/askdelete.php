<?php
include 'controls/config.php';
?>

<?php
    $i = $_REQUEST['id'];
    $n = "delete FROM ask WHERE id='$i'";
    mysql_query($n);
    header('location:Ask.php');
?>