<html>
	<head>
	</head>
<body>
<?php
		include_once('../config/dbconnection.php');
		 $id=$_GET['id'];
		 $select="select uploaded_resume from applied_user where id='$id'";
		 $result=$db->query($select);
		 $row=$result->fetch_assoc();
?>
	<div align="center">
		<iframe src='http://docs.google.com/gview?url=http://vbrsit.com/test/vbrs/Resume/<?php echo $row['uploaded_resume']; ?> &embedded=true' style='width:1200px; height:1000px;' frameborder='0'></iframe>
	</div>
</body>
</html>