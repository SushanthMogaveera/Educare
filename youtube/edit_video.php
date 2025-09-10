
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
<title>Edit Video</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"> 
<style>
    *{
margin: 0;
padding: 0;
box-sizing: border-box;
font-family: 'poppins', sans-serif;
}
body{
min-height: 100vh;
display: flex;
align-items: center;
justify-content: center;
background: rgba(0,0,0,1);
}
.main{
position: relative;
height: 90vh;/*change*/
width: 60%;
display: flex;
align-items: center;
flex-direction: column;
padding: 10px;
background: rgba(255,255,255,0.1);
box-shadow: 0.1px 8px 8px 2px rgba(0,0,0,0.1);
}
.item{
display: flex;
align-items: center;
width: 100%;
height: 100px; /*change*/
box-shadow: 0.1px 8px 8px 2px rgba(0,0,0,0.1);
}
.item:not(:last-child):hover{
box-shadow: 0.1px 8px 8px 2px rgba(0,0,0,0.1);
}
.main .item:not(:first-child){
margin-top: 20px;
}
.main .item:nth-child(2){
margin-top: 40px;
}
.main .item:first-child, main .item:last-child{
width: 100%;
height: 50px;
}
.item .video{
width: 22%;/*change*/
height: 100%;
cursor: pointer;
position: relative;
display: flex;
align-items: center;
justify-content: center;
}
.item video:hover ~ .detail{
opacity: 0.6;
}
.item .video video{
width: 100%;
}

.item.detail{
margin-left: 10px;
padding: 0 15px 15px 15px;
height: 100%;
display: flex;
flex-direction: column;
}
.item.detail p{
color: #fff;
}
.item.detail #title{
text-decoration: none;
margin-bottom: 10px;
font-size: 22px; /*change*/
color: rgba(255,255,255,0.9);
}
/*last item*/
. main .item:last-child{
justify-content: space-between;
padding: 0 10px;
margin-top: 20px;
box-shadow: none;
}
.main .item:last-child a{
display: inline-block;
padding: 8px 16px;
cursor: pointer;
text-decoration: none;
color: #000;
background: #ccc;
}
.main .item:last-child a:nth-child(1){
margin-right: 10px;
}
/*into*/
.info p{
}
color: #fff;
/*topbar*/
.top_bar{
position: relative;
width: 100%;
height: 50px;
display: flex;
align-items: center;
justify-content: space-between;
padding: 0 10px;
overflow: hidden;
margin-bottom: 20px;
}
.top_bar a{
color: #fff;
font-size: 1.7em;
cursor: pointer;
}
.top_bar p{
color: #ccc;
font-size: 1.5em;
}
/*edit_btn*/ .edit_btn a{
font-size: 1.2em;
color: #ccc;
margin-top: 10px;
}
.edit_btn a:first-child{
margin-right: 10px;
}
/*center text*/
#center_text{
position: absolute;
top: 50%;
Left: 50%;
transform: translateX(-50%);
font-size: 1.5em;
color: #fff;
}
.fa{
    color: white;
}
.navbar{
    color:white;
    display: flex;
    margin-left: 5px;
  
}
.customize{
    margin-left: 200px;
}
.top_bar{
    margin-left: 0px;
}
</style>
</head>
<body>
<div class="main">

<div class="top_bar">
<a onclick="window.history.back()"><i class="fa fa-chevron-left" aria-hidden="true"></i></a>
<p><i class="fa fa-video-camera" aria-hidden="true"></i>&nbsp;&nbsp;Edit Video</p>
</div>

<?php

$sql = "SELECT * FROM videos ORDER BY id DESC LIMIT {$offset},{$content}";
$result = mysqli_query($conn, $sql)or die('query failed');

if(mysqli_num_rows($result)>0) {
while($row = mysqli_fetch_assoc($result)) {
?>
<div class="item">
<div class="video">

<video src="<?php echo $row['link'] ?>" id="video_player"></video>
</div>
<div class="detail">
<a href="player.php?link=<?php echo $row['link'] ?>" id="title"><?php echo $row['title'] ?>
</a>
<div class="edit_btn">
<a href="update.php?id=<?php echo $row['id'] ?>"><i class="fa fa-pencil" aria-hidden="true">
</i></a>
<a href="delete.php?id=<?php echo $row['id'] ?>&link=<?php echo $row['link'] ?>"><i class="fa fa-trash" aria-hidden="true"></i></a>
</div>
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


