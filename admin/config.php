<?php
$conn = mysqli_connect('localhost', 'root', '', 'onlineshop2');

if ($conn) {
    
} else {
    echo "Error: " . mysqli_connect_error();
}
?>
