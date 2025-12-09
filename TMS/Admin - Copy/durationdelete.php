<?php
include 'controls/config.php';
?>

<?php
    $i = $_REQUEST['id'];
    $n = "delete FROM duration WHERE id='$i'";
    mysql_query($n);
    header('location:Duration.php');
?>