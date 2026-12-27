<?php

include("config.php");

?>

<table width="1006" height="195" border="1" align="center">
  <tr>
    <td colspan="2"><?php 
	
	$sql = "select * from advertisement_master where id='5'";
	$result = mysql_query($sql);
	while($row=mysql_fetch_array($result))
	{
echo "<img src='banner/";
	echo $row["banner_image"];
	echo "'/>";
	echo $row["description"];
	}
	
	
	
	?></td>
    <td colspan="2">&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td colspan="2" rowspan="2"><p>lkjlklkjlkjkljlkjlkjlkjlkjlkjkljlkjlkjlkjlkjkljkljlkjlkkljkl</p>
    <p>jlkjlkj</p></td>
    <td>&nbsp;</td>
  </tr>
  
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  
  <tr>
    <td colspan="2">&nbsp;</td>
    <td colspan="2">&nbsp;</td>
  </tr>
</table>
<?php
@include("config.php");




?>