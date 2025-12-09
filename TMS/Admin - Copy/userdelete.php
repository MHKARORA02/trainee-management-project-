<?php
include 'controls/config.php';
?>

<?php
    $i = $_REQUEST['id'];
     $n = "delete FROM login WHERE id='$i'";
    mysql_query($n);
    header('location:userdetail.php');
?>