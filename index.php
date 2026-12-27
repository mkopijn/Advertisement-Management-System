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
	
	
	
	
	$sql = "select * from employee where dr='TOPLEFT' and reception='1' limit 1";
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


echo '<a href="login/master/linkcount.php?'.$row[regno].'&'.$row[phy].'"><img src="login/master/'.$row['photo'].'" width="100" height="100"></a></a>';
}


}
	
	
	
	?>
    </span></td>
    <td colspan="2" align="center"><span class="style1">
      <?php 
	
	
	
	
	$sql = "select * from employee where dr='TOPRIGHT' and reception='1' limit 1";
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


echo '<a href="login/master/linkcount.php?'.$row[regno].'&'.$row[phy].'"><img src="login/master/'.$row['photo'].'" width="100" height="100"></a></a>';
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
	
	
	
	
	$sql = "select * from employee where dr='LEFTTOP' and reception='1' limit 1";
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


echo '<a href="login/master/linkcount.php?'.$row[regno].'&'.$row[phy].'"><img src="login/master/'.$row['photo'].'" width="100" height="100"></a></a>';
}


}
	
	
	
	?>
    </span></td>
    <td colspan="2" rowspan="2" align="justify"><p>&nbsp;</p>
      <p><strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="style1">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></strong><span class="style1">An <strong>advertising agency</strong> or <strong>ad agency</strong> is a &ldquo;service business&rdquo; dedicated to creating, planning and handling Advertising  (and sometimes other forms of promotion for its clients. An ad agency is  independent from the client and provides an outside point of view to the effort  of selling the client's products or services. An agency can also handle overall  marketing and branding strategies and Sales Promotion for its clients.</span></p>
      <p class="style1">&nbsp;</p>
      <p class="style1">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; If an agency  does not communicate or relay its client&rsquo;s goals and creative wishes properly  problems can occur. Most Full-Service  Agencies work on a combination of fee-based and commission based compensation.  The fee is paid by the entity for which the marketing is being done. How ever an agency may have better negotiating powers  than your company and save you more money in the long run anyways. </p>
      <p class="style1">&nbsp;</p>
      <p class="style1">We don&rsquo;t sell a  &lsquo;boxed&rsquo; product. Each system we create for our clients is driven by their exact  speci&#64257;cations and internal processes. Too often, agencies change their creative  &#64258;ow and processes to &#64257;t technology. We believe it should be the other way  around.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </p>
      <p align="Justify" class="style1">&nbsp;</p>    </td>
    <td align="center" height="150" width="21%"><span class="style1">
      <?php 
	
	
	
	
	$sql = "select * from employee where dr='RIGHTTOP' and reception='1' limit 1";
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


echo '<a href="login/master/linkcount.php?'.$row[regno].'&'.$row[phy].'"><img src="login/master/'.$row['photo'].'" width="100" height="100"></a>';
}


}
	
	
	
	?>
    </span></td>
  </tr>
  
  <tr>
    <td align="center" height="150" width="21%"><span class="style1">
      <?php 
	
	
	
	
	$sql = "select * from employee where dr='LEFTBOTTOM' and reception='1' and reception='1' limit 1";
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


echo '<a href="login/master/linkcount.php?'.$row[regno].'&'.$row[phy].'", target="_blank"><img src="login/master/'.$row['photo'].'" width="100" height="100"></a></a>';
}


}
	
	
	
	?>
    </span></td>
    <td align="center" height="150" width="21%"><span class="style1">
      <?php 
	
	
	
	
	$sql = "select * from employee where dr='RIGHTBOTTOM' and reception='1' limit 1";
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


echo '<a href="login/master/linkcount.php?'.$row[regno].'&'.$row[phy].'"><img src="login/master/'.$row['photo'].'" width="100" height="100"></a></a>';
}


}
	
	
	
	?>
    </span></td>
  </tr>
  
  <tr>
    <td colspan="2" align="center" height="100"><span class="style1">
      <?php 
	
	
	
	
	$sql = "select * from employee where dr='BOTTOMLEFT' and reception='1' limit 1";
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


echo '<a href="login/master/linkcount.php?'.$row[regno].'&'.$row[phy].'"><img src="login/master/'.$row['photo'].'" width="100" height="100"></a></a>';
}


}
	
	
	
	?>
    </span></td>
    <td colspan="2" align="center"><span class="style1">
      <?php 
	
	
	
	
	$sql = "select * from employee where dr='BOTTOMRIGHT' and reception='1' limit 1";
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


echo '<a href="login/master/linkcount.php?'.$row[regno].'&'.$row[phy].'"><img src="login/master/'.$row['photo'].'" width="100" height="100"></a></a>';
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