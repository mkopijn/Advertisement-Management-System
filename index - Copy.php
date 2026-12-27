<?php

include("login/master/config.php");

date_default_timezone_set('Asia/Calcutta');

$today2 = date("d/m/Y");
$today9 = date("H:i:s");                         // 17:16:18
echo $today2;
echo $today9;
?>
<style type="text/css">
<!--
.style1 {color: #FFFFFF}
-->
</style>
<body style="background-image:url(1.jpg)">
<table width="100%" height="556" border="0" align="center" >
  <tr>
    <td colspan="2" align="center" height="100"><span class="style1">
      <?php 
	
	
	
	
	$sql = "select * from employee where dr='TOPLEFT' limit 1";
	$result = mysql_query($sql);
	while($row=mysql_fetch_array($result))
	{

//echo $today2;
$a =  $row["mdate"];
$b = $row["dob"];

$new = "select * from employee where '$today2' between '$a' and '$b'";
$re = mysql_query($new);
if($r=mysql_fetch_array($re))
{


echo '<a href="'.$row['phy'].'"><img src="login/master/'.$r['photo'].'" width="100" height="100"></a></a>';
}


}
	
	
	
	?>
    </span></td>
    <td colspan="2" align="center"><span class="style1">
      <?php 
	
	
	
	
	$sql = "select * from employee where dr='TOPRIGHT' limit 1";
	$result = mysql_query($sql);
	while($row=mysql_fetch_array($result))
	{

//echo $today2;
$a =  $row["mdate"];
$b = $row["dob"];

$new = "select * from employee where '$today2' between '$a' and '$b'";
$re = mysql_query($new);
if($r=mysql_fetch_array($re))
{


echo '<a href="'.$row['phy'].'"><img src="login/master/'.$r['photo'].'" width="100" height="100"></a></a>';
}


}
	
	
	
	?>
    </span></td>
  </tr>
  <tr>
    <td colspan="4" align="center" height="21"><h1 class="style1 style1">WELCOME TO NEW WEBSITE</h1></td>
  </tr>
  <tr>
    <td colspan="2" align="center" height="21"><span class="style1"></span></td>
    <td colspan="2" align="center"><span class="style1">If you want to advertise with our website <a href="login/index.php" style="color: rgb(0,255,0)">Click Here</a> </span></td>
  </tr>
  <tr width="100%">
    <td align="center" height="150" width="21%"><span class="style1">
      <?php 
	
	
	
	
	$sql = "select * from employee where dr='LEFTTOP' limit 1";
	$result = mysql_query($sql);
	while($row=mysql_fetch_array($result))
	{

//echo $today2;
$a =  $row["mdate"];
$b = $row["dob"];

$new = "select * from employee where '$today2' between '$a' and '$b'";
$re = mysql_query($new);
if($r=mysql_fetch_array($re))
{


echo '<a href="'.$row['phy'].'"><img src="login/master/'.$r['photo'].'" width="100" height="100"></a></a>';
}


}
	
	
	
	?>
    </span></td>
    <td colspan="2" rowspan="2" align="top"><p align="Justify" class="style1">lkjlklkjlkjkljlkjlkjlkjlkjlkjkljlkjlkjlkjlkjkljkljlkjlkkljkldfdfkdjlfkdjlfkjdkfjdlkfjdlkfjdkljfdkl</p>
      <p align="Justify" class="style1">fdslkfjdslkfjdslkfjdsk;lfjdslkfjdslkjfdskjfldskjflkdsjfkdjflkdjflkdjfkljsdlkfjdlkfjdlkfjdlkjfd</p>
      <p align="Justify" class="style1">flkdjflkdjlfkjdfl;kjsdlkfjsdlkfjsdlkjfdskljflkdsjflkdjflkdjklfjdlkfjdklfjdkljfdkljfdkljfkldjfkd</p>
      <p class="style1">jlkjlkj</p></td>
    <td align="center" height="150" width="21%"><span class="style1">
      <?php 
	
	
	
	
	$sql = "select * from employee where dr='RIGHTTOP' limit 1";
	$result = mysql_query($sql);
	while($row=mysql_fetch_array($result))
	{

//echo $today2;
$a =  $row["mdate"];
$b = $row["dob"];

$new = "select * from employee where '$today2' between '$a' and '$b'";
$re = mysql_query($new);
if($r=mysql_fetch_array($re))
{


echo '<a href="'.$row['phy'].'"><img src="login/master/'.$r['photo'].'" width="100" height="100"></a>';
}


}
	
	
	
	?>
    </span></td>
  </tr>
  
  <tr>
    <td align="center" height="150" width="21%"><span class="style1">
      <?php 
	
	
	
	
	$sql = "select * from employee where dr='LEFTBOTTOM' and reception='1' limit 1";
	$result = mysql_query($sql);
	while($row=mysql_fetch_array($result))
	{

//echo $today2;
$a =  $row["mdate"];
$b = $row["dob"];

$new = "select * from employee where '$today2' between '$a' and '$b'";
$re = mysql_query($new);
if($r=mysql_fetch_array($re))
{


echo '<a href="'.$row['phy'].'"><img src="login/master/'.$r['photo'].'" width="100" height="100"></a></a>';
}


}
	
	
	
	?>
    </span></td>
    <td align="center" height="150" width="21%"><span class="style1">
      <?php 
	
	
	
	
	$sql = "select * from employee where dr='RIGHTBOTTOM' limit 1";
	$result = mysql_query($sql);
	while($row=mysql_fetch_array($result))
	{

//echo $today2;
$a =  $row["mdate"];
$b = $row["dob"];

$new = "select * from employee where '$today2' between '$a' and '$b'";
$re = mysql_query($new);
if($r=mysql_fetch_array($re))
{


echo '<a href="'.$row['phy'].'"><img src="login/master/'.$r['photo'].'" width="100" height="100"></a></a>';
}


}
	
	
	
	?>
    </span></td>
  </tr>
  
  <tr>
    <td colspan="2" align="center" height="100"><span class="style1">
      <?php 
	
	
	
	
	$sql = "select * from employee where dr='BOTTOMLEFT' limit 1";
	$result = mysql_query($sql);
	while($row=mysql_fetch_array($result))
	{

//echo $today2;
$a =  $row["mdate"];
$b = $row["dob"];

$new = "select * from employee where '$today2' between '$a' and '$b'";
$re = mysql_query($new);
if($r=mysql_fetch_array($re))
{


echo '<a href="'.$row['phy'].'"><img src="login/master/'.$r['photo'].'" width="100" height="100"></a></a>';
}


}
	
	
	
	?>
    </span></td>
    <td colspan="2" align="center"><span class="style1">
      <?php 
	
	
	
	
	$sql = "select * from employee where dr='BOTTOMRIGHT' limit 1";
	$result = mysql_query($sql);
	while($row=mysql_fetch_array($result))
	{

//echo $today2;
$a =  $row["mdate"];
$b = $row["dob"];

$new = "select * from employee where '$today2' between '$a' and '$b'";
$re = mysql_query($new);
if($r=mysql_fetch_array($re))
{


echo '<a href="'.$row['phy'].'"><img src="login/master/'.$r['photo'].'" width="100" height="100"></a></a>';
}


}
	
	
	
	?>
    </span></td>
  </tr>
</table>
<?php
@include("config.php");




?>

</body>