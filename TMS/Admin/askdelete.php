<?php
include 'controls/config.php';
?>

<?php
    $i = $_REQUEST['id'];
    $n = "delete FROM ask WHERE id='$i'";
    mysqli_query($link,$n);
    header('location:Ask.php');
?>