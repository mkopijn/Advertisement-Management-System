<?php 
	include('login/conn.php');
	session_start();
	if(!isset($_SESSION['email']))
	{
		header('location:login/index.php');
	}
?>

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
		<h3>Add New Addvertisement</h3>
		<?php $Advertisement->DisplayMessage();?>
		<form method="post" enctype="multipart/form-data" action="admin.php">
			<div class="row">
				<div>Title : </div>	
				<input type="text" name="title" value="<?php echo @$_POST['title'];?>" placeholder="Enter Advertisement Title" maxlength="50" size="50">
			</div>

			<div class="row">
				<div>Description : </div>	
				<textarea name="description" maxlength="150" placehoder="Enter Advertisement Description Here" cols="39"><?php echo @$_POST['description'];?></textarea>
			</div>

			<div class="row">
				<div>Banner Size : </div>	
				<select name="banner_size">
					<option value="120x60">120x60</option>
					<option value="120x90">120x90</option>
					<option value="125x125">125x125</option>
					<option value="180x150">180x150</option>
					<option value="120x400">120x400</option>
					<option value="250x250">250x250</option>
					<option value="468x60">468x60</option>
					<option value="728x90">728x90</option>
				</select>
			</div>
			<div class="row">
				<div>Banner Image : </div>	
				<input type="file" name="banner_image" accepty="image/*">
			</div>
			<div class="row">
				<div>Destination URL : </div>	
				<input type="text" name="destination_url" value="<?php echo @$_POST['destination_url'];?>" placeholder="Enter Destination URL. Example :http://www.google.com" size="50">
			</div>
			<div class="row">
				<div>Advertisement Impression : </div>	
				<input type="text" name="impression" value="<?php echo @$_POST['impression'];?>" placeholder="Enter Advertisement Impression in Numeric Value. Example : 100" size="50">
			</div>
			<div class="row">
				<input type="submit" name="submit_add" value="Add Advertisement">
			</div>	
		</form>
		<hr>
		<?php $Advertisement->DisplayBanner("120x60","1");?>
		<?php $Advertisement->DisplayBanner("125x125","2");?>
		<?php $Advertisement->DisplayBanner("468x60","1");?>
		
	</body>
</html>

