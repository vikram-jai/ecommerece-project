<?php
$a=$_POST['name'];
$b=$_POST['address'];
$g=$_POST['product'];
$d=$_POST['price'];
$e=$_POST['discount'];
$f=$_POST['Phonenumber'];
$servername="localhost";
$username='root';
$password='';
$database="project";
$c=mysqli_connect($servername,$username,$password,$database);
if($c==TRUE)
echo "connected successfully...","<br>";
else
echo "could not connect";

$sql='INSERT INTO details(name,address,product,price,discount,phonenumber)values('.  ' " '  .$a.  ' ",  " '  .$b.  ' ", " '  .$g.  ' ", " '  .$d.  ' ", " '  .$e.  ' ", " '  .$f.  ' ")';
$result=mysqli_query($c,$sql);
if($result)
	echo"values inserted successfully";
else
	echo"values not inserted ";

?>