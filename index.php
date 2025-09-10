<?php

@include 'config.php';

session_start();

if(!isset($_SESSION['user_name'])){
   header('location:login_form.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Responsive Multipage Education Website Using HTML, CSS & JavaScript</title>
<link rel="stylesheet" href="style1.css">
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css">
  </head>
<body>
<nav>
<div class="container nav__container">
    <a href="index.php"><h4>EDUCARE</h4></a>
    <ul class="nav__menu">
    <li><a href="index.php">Home</a></li>
    <li><a href="courses.html">Courses</a></li>
    <li><a href="contact.html">Contact</a></li>
    <li><a href="notes.html">Notes</a></li>
    </ul>
</div>
<div class="box tutor">
         <h3 class="title">become a tutor</h3>
         <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Ipsa, laudantium.</p>
         <a href="admin/register.php" class="inline-btn">get started</a>
      </div>

</nav>
<header>
    <div class="container header__container">
        <div class="header__left">
            <h1>Discover the Joy of Learning</h1>
            <p>Education is the foundation of our life. If we lack education, we cannot live life meaningfully in harmony with all that surrounds us.
            </p>
            <a href="courses.html" class="btn btn-primary">Get Started</a>
        </div>
        <div class="header__right-image">
             <img src="header.svg">
        </div>
    </div>
</header>

<section class="categories">
    <div class="container categories__container">
        <div class="container__left">
            <h1>Categories</h1>
            <p>These are the availabel courses</p>
         <a href="courses.html" class="btn">Learn More</a>
        </div>
        <div class="container__right">
        <article class="category">
            <span class="category__icon"><i class='bx bxl-java'></i></span>
            <h5>JAVA</h5>
            <p>Java is a high-level, class-based, object-oriented programming language that is designed to have as few implementation dependencies as possible</p>
        </article>

        <article class="category">
            <span class="category__icon"><i class='bx bxl-python' ></i></span>
            <h5>PYTHON</h5>
            <p>Python is a high-level, general-purpose programming language</p>
        </article>

        <article class="category">
            <span class="category__icon"><i class='bx bxl-php' ></i></span>
            <h5>PHP</h5>
            <p>PHP is a general-purpose scripting language geared towards web development.</p>
        </article>

        <article class="category">
            <span class="category__icon"><i class='bx bxl-javascript' ></i></span>
            <h5>JAVA SCRIPT</h5>
            <p>JavaScript often abbreviated as JS, is a programming language</p>
        </article>

        <article class="category">
            <span class="category__icon"><i class='bx bxl-html5' ></i></span>
            <h5>HTML 5</h5>
            <p>HyperText Markup Language is the standard markup language for documents designed to be displayed in a web browser</p>
        </article>

        <article class="category">
            <span class="category__icon"><i class='bx bxl-c-plus-plus' ></i></span>
            <h5>C Language</h5>
            <p>C is a general-purpose programming language</p>
        </article>

        </div>      
    </div>
</section>


<section class="courses">
    <h2>Our Popular Courses</h2>
    <div class="container courses__container">
        <article class="course">
            <div class="course__image">
                <img src="course1.jpg">
            </div>
            <div class="course__info">
            <h4>Java Full course</h4>
            <p>Java video for student </p>
            <a href="courses.html" class="btn btn-primary">Learn More</a>
            </div>
        </article>

        <article class="course">
            <div class="course_image">
                <img src="course1.jpg">
            </div>
            <div class="course__info">
                <h4>Java Full course</h4>
                <p>Java video for student </p>
                <a href="courses.html" class="btn btn-primary">Learn More</a>
                </div>
        </article>

        <article class="course">
            <div class="course_image">
                <img src="course1.jpg">
            </div>
            <div class="course__info">
                <h4>Java Full course</h4>
                <p>Java video for student </p>
                <a href="courses.html" class="btn btn-primary">Learn More</a>
                </div>
        </article>
        
    </div>
</section>


<section class="faqs">
    <h2>Frequently Asked Questions</h2>
    <div class="container faqs__container">
        <article class="faq">
            <div class="faq__icon"><i class='bx bx-plus'></i></div>
            <div class="question__answer">
                <h4>What are the requirements to start</h4>
                <p>here comes the content</p>
            </div>
        </article>

        <article class="faq">
            <div class="faq__icon"><i class='bx bx-plus'></i></div>
            <div class="question__answer">
                <h4>What are the requirements to start</h4>
                <p>here comes the content</p>
            </div>
        </article>

        <article class="faq">
            <div class="faq__icon"><i class='bx bx-plus'></i></div>
            <div class="question__answer">
                <h4>What are the requirements to start</h4>
                <p>here comes the content</p>
            </div>
        </article>

        <article class="faq">
            <div class="faq__icon"><i class='bx bx-plus'></i></div>
            <div class="question__answer">
                <h4>What are the requirements to start</h4>
                <p>here comes the content</p>
            </div>
        </article>

    </div>
</section>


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
                <li><a href="notes.html">About</a></li>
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
