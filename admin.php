<?php
@include("config.php");
@include("class/Advertisement.Class.php");
$Advertisement = new Advertisement();
?>
<html>
	<meta charset="UTF-8">
	<head>
		<title>Example Script : Manage Advertisement</title>
	</head>
	<body>
		<h3>Advertisement</h3>
	    <p>
		  <?php $Advertisement->DisplayMessage();?>
	</p>
	<p>&nbsp;</p>
		<p>
          <?php $Advertisement->DisplayBanner("120x60","1");?>
		    <?php $Advertisement->DisplayBanner("125x125","2");?>
		    <?php $Advertisement->DisplayBanner("468x60","1");?>
	          </p>
		<h3>&nbsp;</h3>
</body>
</html>

<?php

echo "<script>window.location.href='user.php'</script>";

?>