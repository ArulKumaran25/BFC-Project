<?php
include("db.php");

$id = intval($_GET['id']);
$result = mysqli_query($conn,"SELECT * FROM offers WHERE id=$id");
$data = mysqli_fetch_assoc($result);

if(isset($_POST['update_offer'])){

    $title = mysqli_real_escape_string($conn,$_POST['title']);
    $description = mysqli_real_escape_string($conn,$_POST['description']);
    $discount = mysqli_real_escape_string($conn,$_POST['discount']);
    $location = mysqli_real_escape_string($conn,$_POST['location']);
    $status = mysqli_real_escape_string($conn,$_POST['status']);
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    mysqli_query($conn,"
    UPDATE offers SET
    title='$title',
    description='$description',
    discount='$discount',
    location='$location',
    status='$status',
    start_date='$start_date',
    end_date='$end_date'
    WHERE id=$id
    ");

    header("Location: admin-offers.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Edit Offer</title>
<style>
body{font-family:Arial;background:#f4f6f9;}
.container{width:500px;margin:50px auto;background:#fff;padding:30px;border-radius:10px;}
input,textarea,select{
width:100%;padding:10px;margin-bottom:15px;border:1px solid #ccc;border-radius:5px;}
button{
width:100%;padding:12px;background:#ff5722;color:white;border:none;border-radius:5px;}
</style>
</head>
<body>

<div class="container">

<h2>Edit Offer</h2>

<form method="POST">

<input type="text" name="title" value="<?php echo $data['title']; ?>" required>
<textarea name="description" required><?php echo $data['description']; ?></textarea>
<input type="text" name="discount" value="<?php echo $data['discount']; ?>" required>

<select name="location">
<option value="tenkasi" <?php if($data['location']=="tenkasi") echo "selected"; ?>>Tenkasi</option>
<option value="madurai" <?php if($data['location']=="madurai") echo "selected"; ?>>Madurai</option>
<option value="all" <?php if($data['location']=="all") echo "selected"; ?>>All</option>
</select>

<select name="status">
<option value="active" <?php if($data['status']=="active") echo "selected"; ?>>Active</option>
<option value="inactive" <?php if($data['status']=="inactive") echo "selected"; ?>>Inactive</option>
</select>

<input type="date" name="start_date" value="<?php echo $data['start_date']; ?>">
<input type="date" name="end_date" value="<?php echo $data['end_date']; ?>">

<button type="submit" name="update_offer">Update Offer</button>

</form>

</div>

</body>
</html>