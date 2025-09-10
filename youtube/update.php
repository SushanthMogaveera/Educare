<?php
include "conn.php";
if (isset($_GET['id'])){
$id = $_GET['id'];
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"> 
<title>Update Video</title>

<style>
*{
    margin:0;
    padding:0;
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
height: 85vh;
width: 60%;
display: flex;
align-items: center;
flex-direction: column;
padding: 10px;
overflow: hidden;
background: rgba(255,255,255,0.1);
box-shadow: 0.1px 8px 8px 2px rgba(0,0,0,0.1);
}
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
    color:#fff;
    font-size:1.7em;
    cursor:pointer;
}
.top_bar p{
    color:#ccc;
    font-size:1.5em;

}
.main form{
    width:80%;
    display:flex;
    justify-content: center;
    flex-direction: column;
    margin-top:4em;
}
form input{
width:100%;
height: 50px;
outline: none;
padding: 5px 10px;
font-size: 1.2em;
color: #ccc;
}
form input[type=text]{
border: 1px solid #fff;
background: none;
border: none;
outline: none;
box-shadow: 0.1px 8px 8px 2px rgba(0,0,0,0.15);
}
form input:not(:first-child){
margin-top: 25px;
}
form input[type=submit]{
background: #28B463;
border: none;
font-size: 1.3em;
cursor: pointer;
margin-top: 50px;
color: #fff;
}
</style>

</head>
<div class="main">
<div class="top_bar">
<a onclick="window.history.back()"><i class="fa fa-chevron-left" aria-hidden="true"></i></a>
<p><i class="fa fa-video-camera" aria-hidden="true"></i>&nbsp;&nbsp;Edit Video</p>
</div>
<form action="<?php $_SERVER['PHP_SELF'] ?>" method="POST" enctype="multipart/form-data">
<input type="text" placeholder="Title" name="title">
<input type="text" placeholder="Description" name="desc">
<input type="submit" value="Update Video" name="submit">

</form>
</div>
</body>
</html>

<?php

if(isset($_POST['submit'])){

$title_val = $_POST['title'];

$description_val = $_POST['desc'];

    $sql = "UPDATE videos SET title='$title_val',description='$description_val' WHERE id='{$id}' ";
    
    $result = mysqli_query($conn, $sql) or die('query failed');
    ?>
    
    <script>
    
    alert('video updated sucessfully');
    
    </script>
    
    <?php
    
   
}
    ?>


