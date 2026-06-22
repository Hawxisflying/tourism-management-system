 <?php

$con=mysqli_connect('localhost:3306','root','','travel');



if(isset($_POST['de-submit-c']))
{
	$id=$_POST['id'];
	$firstname=$_POST['fname'];

	$sql="DELETE FROM `customer` WHERE id=$id and fname='$firstname'";
	$result = mysqli_query($con,$sql);
	header('location:admin.php');
}

if(isset($_POST['in-submit-a']))
{
	$id=$_POST['id'];
	$ffirst=$_POST['ffirst'];
	$flast=$_POST['flast'];
	$femail=$_POST['femail'];
	$city=$_POST['city'];
	$fphone=$_POST['fphone'];
	$fdesti=$_POST['fdesti'];

	$sql1="INSERT INTO `booking(`id`,`ffirst`,`flast`,`femail`,`city`,`fphone`,`fdesti`) VALUES ($id,'$ffirst','$flast','$femail','$city','$fphone','$fdesti')";
	$result = mysqli_query($con,$sql1);
	header('location:admin.php');
}

if(isset($_POST['de-submit-a']))
{
	$id=$_POST['id'];
	$ffirst=$_POST['ffirst'];
	$flast=$_POST['flast'];

	$sql2="DELETE FROM `booking` WHERE id=$id and ffirst='$ffirst' and flast='$flast'";
	$result = mysqli_query($con,$sql2);
	header('location:admin.php');
}

if(isset($_POST['ins-submit-p']))
{
	$pid=$_POST['pid'];
	$pname=$_POST['pname'];
	$pcity=$_POST['pcity'];

	$sql3="INSERT INTO `places`(`pid`,`pname`,`pcity`) VALUES ($pid,'$pname','$pcity')";
	$result = mysqli_query($con,$sql3);
	header('location:admin.php');
}

if(isset($_POST['de-submit-p']))
{
	$pid=$_POST['pid'];
	$pname=$_POST['pname'];

	$sql4="DELETE FROM `places` WHERE pid=$pid and pname='$pname'";
	$result = mysqli_query($con,$sql4);
	header('location:admin.php');
}

if(isset($_POST['add_pd']))
{
	$pname=$_POST['pname'];
	$pdescription=$_POST['pdescription'];
	$pi_main=$_POST['pi_main'];
	$pi1=$_POST['pi1'];
	$pi2=$_POST['pi2'];
	$pi3=$_POST['pi3'];

	$sql6="INSERT INTO `information`(`pname`,`pdescription`,`pi_main`,`pi1`,`pi2`,`pi3`) VALUES ('$pname','$pdescription','$pi_main','$pi1','$pi2','$pi3')";
	$result = mysqli_query($con,$sql6);
	if ($result) {
		header('location:admin.php');
	}
}
?>