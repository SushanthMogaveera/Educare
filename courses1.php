<?php
require_once 'con.php';

$sql="SELECT * FROM videos";

$all_content=$conn->query($sql);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style2.css">
</head>
<body>

    <nav>
        <div class="container nav__container">
            <a href="index.html"><h4>EDUCARE</h4></a>
            <ul class="nav__menu">
            <li><a href="index.html">Home</a></li>
            <li><a href="about.html">About</a></li>
            <li><a href="courses.html">Courses</a></li>
            <li><a href="contact.html">Contact</a></li>
            <li><a href="notes.html">Notes</a></li>
            </ul>
        </div>
        </nav>



        <div class="search">
            <div class="search-bar"> 
                <input type="text" id="find" placeholder="Search here" onkeyup="search()">
                <button type="submit"><img src="search.png"></button>
            </div> 
        </div>



<?php
while($row=mysqli_fetch_assoc($all_content)){

?>
    <section class="courses">
        <div class="container courses__container">
            <article class="course">
                <div class="course__image">
                    <!-- <iframe width="400px" height="208px" src="https://www.youtube.com/embed/DInMru2Eq6E?si=ODfkwIh6Rz-nrtXh" 
                    title="YouTube video player" frameborder="0"
                     allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                     referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe> -->
                     <iframe width="400px" height="208" src="<?php echo $row["code"]; ?>"></iframe>
                </div>
                <div class="course__info">
                <h4><?php echo $row["title"]; ?></h4>
                <p>database first video </p>
                <a class="btn btn-primary" onclick="playVideo('video2.mp4')">Watch Now</a>
                </div>
            </article>
    
            <!-- <article class="course">
                <div class="course_image">
                    <img src="course2.jpg">
                </div>
                <div class="course__info">
                    <h4>Python</h4>
                    <p><?php echo $row["title"]; ?></p>
                    <a class="btn btn-primary" onclick="playVideo('video1.mp4')">Watch Now</a>
                    </div>
            </article>
    
            <article class="course">
                <div class="course_image">
                    <img src="course1.jpg">
                </div>
                <div class="course__info">
                    <h4>Java Full course</h4>
                    <p>Java video for student </p>
                    <a class="btn btn-primary"  onclick="playVideo('video4.mp4')">Watch Now</a>
                    </div>
            </article>


            <article class="course">
                <div class="course_image">
                    <img src="course2.jpg">
                </div>
                <div class="course__info">
                    <h4>Python</h4>
                    <p>Java video for student </p>
                    <a class="btn btn-primary" onclick="playVideo('video3.mp4')">Watch Now</a>
                    </div>
            </article>


            <article class="course">
                <div class="course_image">
                    <img src="course2.jpg">
                </div>
                <div class="course__info">
                    <h4>Python</h4>
                    <p>Java video for student </p>
                    <a class="btn btn-primary" onclick="playVideo('video1.mp4')">Watch Now</a>
                    </div>
            </article>


            <article class="course">
                <div class="course_image">
                    <img src="course2.jpg">
                </div>
                <div class="course__info">
                    <h4>Python</h4>
                    <p>Java video for student </p>
                    <a class="btn btn-primary" onclick="playVideo('video1.mp4')">Watch Now</a>
                    </div>
            </article>


            <article class="course">
                <div class="course_image">
                    <img src="course2.jpg">
                </div>
                <div class="course__info">
                    <h4>Python</h4>
                    <p>Java video for student </p>
                    <a class="btn btn-primary" onclick="playVideo('video1.mp4')">Watch Now</a>
                    </div>
            </article>


            <article class="course">
                <div class="course_image">
                    <img src="course2.jpg">
                </div>
                <div class="course__info">
                    <h4>Python</h4>
                    <p>Java video for student </p>
                    <a class="btn btn-primary" onclick="playVideo('video1.mp4')">Watch Now</a>
                    </div>
            </article>
            

            <article class="course">
                <div class="course_image">
                    <img src="course2.jpg">
                </div>
                <div class="course__info">
                    <h4>Python</h4>
                    <p>Java video for student </p>
                    <a class="btn btn-primary" onclick="playVideo('video1.mp4')">Watch Now</a>
                    </div>
            </article>
            


            <article class="course">
                <div class="course_image">
                    <img src="course2.jpg">
                </div>
                <div class="course__info">
                    <h4>Python</h4>
                    <p>Java video for student </p>
                    <a class="btn btn-primary" onclick="playVideo('video1.mp4')">Watch Now</a>
                    </div>
            </article>
            

            <article class="course">
                <div class="course_image">
                    <img src="course2.jpg">
                </div>
                <div class="course__info">
                    <h4>Python</h4>
                    <p>Java video for student </p>
                    <a class="btn btn-primary" onclick="playVideo('video1.mp4')">Watch Now</a>
                    </div>
            </article> -->
            
        </div>
    </section>

    <?php
}
?>


<div class="video-player" id="videoPlayer">
    <video width="100%" controls autoplay id="myVideo">
        <source src="video1.mp4" type="video/mp4">
    </video>
    <img src="close.png" class="close-btn" onclick="stopVideo()">
</div>



<div class="video-player" id="videoPlayer">
    <video width="100%" controls autoplay id="myVideo">
        <source src="video2.mp4" type="video/mp4">
    </video>
    <img src="close.png" class="close-btn" onclick="stopVideo()">
</div>



<div class="video-player" id="videoPlayer">
    <video width="100%" controls autoplay id="myVideo">
        <source src="video3.mp4" type="video/mp4">
    </video>
    <img src="close.png" class="close-btn" onclick="stopVideo()">
</div>


<div class="video-player" id="videoPlayer">
    <video width="100%" controls autoplay id="myVideo">
        <source src="video4.mp4" type="video/mp4">
    </video>
    <img src="close.png" class="close-btn" onclick="stopVideo()">
</div>


    <footer>
        <div class="container footer__container">
            <div class="footer__1">
                <a href="index.html" class="footer__logo"><h4>EDUCARE</h4></a>
                <p>This is educational website which helps students to score well marks in exam</p>
            </div>
    
            <div class="footer__2">
                <h4>Permalinks</h4>
                <ul class="permalinks">
                    <li><a href="index.html">Home</a></li>
                    <li><a href="about.html">About</a></li>
                    <li><a href="courses.html">Courses</a></li>
                    <li><a href="contact.html">Contact</a></li>
                </ul>
            </div>
    
            <div class="footer__3">
                <h4>Contact Us</h4>
                <div>
                    <p>6363101381</p>
                    <p>Educare@gmail.com</p>
                </div>
                <ul class="footer__socials">
                    <li>
                        <a href="#"><i class='bx bxl-meta' ></i></a>
                    </li>
                    <li>
                        <a href="#">
                            <i class='bx bxl-instagram-alt' ></i></a>
                    </li>
                    <li>
                        <a href="#"><i class='bx bxl-twitter' ></i>
                        </a>
                    </li>
                    <li>
                        <a href="#"><i class='bx bxl-linkedin-square' ></i></a>
                    </li>
                </ul>
            </div>
        </div>
    </footer>
    <br>
    <br>
    
    <script src="main.js"></script>
</body>
</html>