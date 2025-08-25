<?php
ob_start();
session_start();
include_once('config/dbconnection.php');
if($_POST['email']&& $_POST['password'])
{
	$vsql=$db->query('select * from users where office_mail="'.$_POST['email'].'" and password="'.md5($_POST['password']).'"');
	if(mysqli_num_rows($vsql)>0)
	{
		$result=mysqli_fetch_array($vsql);
		if($result['status']==0)		{
		$_SESSION['USERNAME']=$result['first_name'].$result['last_name'];
		$_SESSION['USERID']=$result['id'];
		$_SESSION['USEREMAIL']=$result['office_mail'];
		$_SESSION['USERTYPE']=$result['user_type'];
		header('Location:dashboard.php');exit;		}		else		{			$_SESSION['LOGIN_MSG']='Your account is not active.';			header('location:index.php');		exit;		}
	}
	else
	{
	
	
		$_SESSION['LOGIN_MSG']='User Doesn\'t exist';
		//$_SESSION['STATUS']='False';
		header('location:index.php');
		exit;
	
	}
}
?>