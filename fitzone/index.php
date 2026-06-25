<?php
include('db.php');
include('header.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitZone Fitness Center</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>

<!-- Home -->
<section class="home-section">
    <div class="slider-container">
        <div class="slider">
            <img src="images/gym2.jpg" class="slide active" alt="Gym Image">
            <img src="images/gym1.jpg" class="slide" alt="Gym Equipment">
            <img src="images/gym3.jpg" class="slide" alt="Yoga Class">

            <a class="prev">&#10094;</a>
            <a class="next">&#10095;</a>
        </div>
        <div class="dots">
            <span class="dot active"></span>
            <span class="dot"></span>
            <span class="dot"></span>
        </div>

        <div class="welcome-message">
            <h1>Welcome to FitZone Fitness Center</h1>
            <p>Where fitness meets excellence. Join us for a healthier, stronger you!</p>
        </div>
    </div>
</section>

<!-- Services -->
<section class="services-section">
  <div class="services-container">
    <h2>Our Services at FitZone Fitness Center</h2>
    <p>At FitZone Fitness Center, we’re dedicated to helping you reach your peak performance—whether you’re just starting out or you’re a seasoned athlete. Explore our specialized services designed to challenge, empower, and transform you:</p>
    
    <div class="services-list">
      <div class="service-item">
        <h3>Cardio</h3>
        <p>High‑intensity cardio workouts engineered to boost your endurance and torch calories. From treadmill sprints to rowing circuits, our cardio sessions are perfect for elevating heart rate and maximizing fat burn.</p>
      </div>
      
      <div class="service-item">
        <h3>Strength Training</h3>
        <p>Harness the power of weights and resistance to build lean muscle, increase strength, and improve overall athletic performance. Our expert trainers will guide you through customized routines to ensure proper form and steady progress.</p>
      </div>
      
      <div class="service-item">
        <h3>Yoga</h3>
        <p>Balance mind and body in our yoga classes, led by certified instructors. Enhance your flexibility, balance, and mental focus through a series of poses and breathing techniques suitable for all levels.</p>
      </div>
      
      <div class="service-item">
        <h3>Pilates</h3>
        <p>Strengthen your core, stabilize your posture, and improve alignment with controlled, precise movements. Pilates at FitZone targets deep muscles that support everyday movement and prevent injury.</p>
      </div>
      
      <div class="service-item">
        <h3>Zumba</h3>
        <p>Turn up the energy and dance your way to fitness with Latin‑inspired routines. Zumba at FitZone combines fun choreography and pulsing rhythms to lift your mood while giving you an effective cardio workout.</p>
      </div>
      
      <div class="service-item">
        <h3>HIIT</h3>
        <p>Push your limits with alternating bursts of all‑out effort and active recovery. HIIT sessions are scientifically proven to burn more calories in less time and keep your metabolism elevated long after you leave the gym.</p>
      </div>
    </div>
  </div>
</section>

<!-- About Us-->
<section id="about-us" class="about-us">
    <div class="about-overlay"></div>
    <div class="about-text">
        <h2>About Us</h2>
        <br>
        <br>
        <p>Welcome to FitZone — Where Fitness Meets Community and Commitment. <br>
        <br>

FitZone is a state-of-the-art fitness center dedicated to helping you become the healthiest, strongest, and most confident version of yourself. Whether you're just starting your fitness journey or you're a seasoned athlete, FitZone provides the perfect space to grow, challenge yourself, and thrive.
<br><br>
Our mission is to create an inclusive, supportive, and motivating environment for individuals of all fitness levels. We believe that fitness is for everyone, and we’re here to guide and empower you every step of the way.
<br><br>
With a wide range of services including personal training, group fitness classes, strength and cardio equipment, wellness coaching, and nutrition guidance, we tailor our offerings to meet your unique goals and lifestyle. Our highly qualified trainers and friendly staff are committed to helping you succeed, both physically and mentally.
<br><br>
At FitZone, it’s not just about working out — it’s about building a community where members encourage one another, celebrate progress, and embrace a healthier way of living together.
<br><br>
Join FitZone today and experience a fitness journey that goes beyond the gym floor.
    </div>
</section>

<!-- Contact Us-->
<section id="contact-us" class="contact-us">
    <h2>Contact Us</h2>
    <p>Have questions? Reach out to us today!</p>
    <ul>
        <li><strong>Email:</strong> info@fitzone.com</li>
        <li><strong>Phone:</strong> +94 123 456 789</li>
        <li><strong>Location:</strong> Kurunegala, Sri Lanka</li>
    </ul>


</section>


<?php include('footer.php'); ?>

<script>
let slideIndex = 0;
const slides = document.querySelectorAll(".slide");
const dots = document.querySelectorAll(".dot");
const prev = document.querySelector(".prev");
const next = document.querySelector(".next");

function showSlide(index) {
    slides.forEach((slide, i) => {
        slide.classList.remove("active");
        dots[i].classList.remove("active");
        if (i === index) {
            slide.classList.add("active");
            dots[i].classList.add("active");
        }
    });
}

function nextSlide() {
    slideIndex = (slideIndex + 1) % slides.length;
    showSlide(slideIndex);
}

function prevSlide() {
    slideIndex = (slideIndex - 1 + slides.length) % slides.length;
    showSlide(slideIndex);
}

dots.forEach((dot, i) => {
    dot.addEventListener("click", () => {
        slideIndex = i;
        showSlide(i);
    });
});

next.addEventListener("click", nextSlide);
prev.addEventListener("click", prevSlide);

showSlide(slideIndex);
setInterval(nextSlide, 5000);
</script>
</body>
</html>
