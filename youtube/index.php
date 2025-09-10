
<?php
include "conn.php";
$content = 3;

if (isset($_GET['page_no'])){

$page_no = $_GET['page_no'];

$offset = ($page_no-1)*$content;

}else{
    $page_no = 1;
    $offset = ($page_no-1)*$content;

}

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<title>Online video player</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/
font-awesome.min.css"> 
<link rel="stylesheet" href="style2.css">
</head>
<body>
<div class="main">
<div class="item">
<div class ="navbar">

<p><i class="fa fa-video-camera" aria-hidden="true"></i>&nbsp;&nbsp;Video player</p>
<div class ="customize">
    <a href="edit_video.php"><i class="fa fa-pencil-square" aria-hidden="true"></i></a>
    <a href="upload_file.php"><i class="fa fa-cloud-upload" aria-hidden="true"></i></a>
</div>
</div>
</div>
<?php

$sql = "SELECT * FROM videos ORDER BY id DESC LIMIT {$offset},{$content}";
$result = mysqli_query($conn, $sql)or die('query failed');

if(mysqli_num_rows($result)>0) {
while($row = mysqli_fetch_assoc($result)) {
?>
<div class="item">
<div class="video">
<div class="controlls">
<a href="player.php?link=<?php echo $row['link'] ?>" class="button"><i class="fa fa-play" aria-hidden="true"></i></a>
</div>
<video src="<?php echo $row['link'] ?>" id="video_player"></video>
</div>
<div class="detail">
<a href="player.php?link=<?php echo $row['link'] ?>" id="title"><?php echo $row['title']
?></a>
<p id="desc"><?php echo $row['description'] ?></p>
</div>
</div>
<body>
<?php
}
}
else 
{
   echo '<p id="center_text">No Video is Available</p>'; 
}
?>
<div class="item">
<?php
$sql1 = "SELECT * FROM videos";
$result1= mysqli_query($conn, $sql1) or die('fetch failed');
if(mysqli_num_rows($result1) > 0) {
$total_post = mysqli_num_rows($result1);
$total_page = ceil($total_post/ $content);
?>
<div class="info">
<p><?php echo $page_no; ?> / <?php echo $total_post; ?></p>
</div>
<div class="nxt_pre_btn">
<?php
if ($page_no > 1) {
echo '<a onclick="window.history.back()">Previous</a>';
}
$no = $page_no + 1;
if ($page_no != $total_page) {
echo '<a href="index.php?page_no='.$no.'">Next</a>';
}
}
?>
</div>
</div>
</div>
</body>
</html>


