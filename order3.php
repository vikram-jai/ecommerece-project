<?php
$a = $_POST['name'];
$b = $_POST['address'];
$g = $_POST['product'];
$d = $_POST['price'];
$e = $_POST['discount'];
$f = $_POST['phonenumber'];
$servername = "localhost";
$username = "root";
$password = "";
$database = "form";
$c = new mysqli($servername, $username, $password, $database);
if ($c->connect_error) {
    die("Connection failed: " . $c->connect_error);
}
else {
    $v =$c->prepare("INSERT INTO zoro (name, address, product, price, discount, phonenumber) VALUES (?, ?, ?, ?, ?, ?)");
    $v->bind_param("sssssi", $a, $b, $g, $d, $e, $f);
    $v->execute();
    echo "registration successfully";
    $v->close();
    $c->close();
}

?>
