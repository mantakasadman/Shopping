<?php
if(isset($_POST['submit'])){
	$
	$name = $_POST['name']
	$phone = $_POST['phone']
	$location = $_POST['location']
	$address = $_POST['address']
	$zip = $_POST['zip']
	$Item = $_POST['item']
	$Qty = $_POST['Quantity']
	$price = $_POST['price']
 then-$_POSt[''];

	$host = 'localhost';
	$user = 'root';
	$pass = '';
	$dbname = 'websitedb'

	$conn = mysqli_connect($host,$user,$pass,$dbname);

	$sql = "INSERT INTO cart '(name,phone,location,address,zip,item,quantity,price)' values ('$name','$phone','$location','$address','$zip','$item','$Quantity','$price')

	mysqli_query($conn,$sql);
};