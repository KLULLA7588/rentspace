<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>E-Bike Rental Website</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
    }

    /* Navbar */
    .navbar {
      padding: 18px 0;
      backdrop-filter: blur(12px);
      background: linear-gradient(90deg, rgba(255,255,255,0.95), rgba(245,255,245,0.95));
      box-shadow: 0 6px 20px rgba(0,0,0,0.06);
    }
    .navbar-brand {
      font-weight: 800;
      font-size: 1.55rem;
      color: #2e7d32 !important;
      letter-spacing: 0.6px;
    }
    .navbar-brand i {
      margin-right: 6px;
    }
    .nav-link {
      font-weight: 600;
      margin-left: 22px;
      position: relative;
      color: #333 !important;
      padding: 6px 4px;
      transition: color 0.3s ease;
    }

    /* Nav hover underline effect */
    .nav-link::after {
      content: "";
      position: absolute;
      width: 0;
      height: 2px;
      bottom: -6px;
      left: 0;
      background: linear-gradient(90deg, #2e7d32, #66bb6a);
      transition: width 0.3s ease;
    }

    .nav-link:hover::after {
      width: 100%;
    }

    .nav-link:hover {
      color: #2e7d32 !important;
    }

    /* Hero Section */
    .hero {
      position: relative;
      height: 100vh;
      background-image: url('home img.PNG');
      background-size: cover;
      background-position: center;
      overflow: hidden;
    }

    .hero::after {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.6);
    }

    .hero-content {
      position: relative;
      z-index: 1;
      height: 100%;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: flex-start;
      color: #fff;
      text-align: left;
      padding: 20px 60px;
      max-width: 700px;
    }

    /* Animations */
    .animate-title {
      font-size: 3.2rem;
      font-weight: 700;
      opacity: 0;
      transform: translateY(40px);
      animation: slideFade 1.2s ease-out forwards;
    }

    .animate-text {
      font-size: 1.2rem;
      max-width: 700px;
      margin: 20px auto;
      opacity: 0;
      transform: translateY(40px);
      animation: slideFade 1.2s ease-out forwards;
      animation-delay: 0.6s;
    }

    .animate-btn {
      opacity: 0;
      transform: scale(0.8);
      animation: popIn 0.8s ease-out forwards;
      animation-delay: 1.2s;
    }

    @keyframes slideFade {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes popIn {
      to {
        opacity: 1;
        transform: scale(1);
      }
    }

    .btn-hero {
      background-color: #2e7d32;
      color: #fff;
      padding: 10px 30px;
      border-radius: 30px;
      font-size: 1.1rem;
    }

    .btn-hero:hover {
      background-color: #256628;
    }
   .view-more-btn {
  display: inline-flex;
  align-items: center;
  gap: 12px;
  padding: 16px 50px;
  font-size: 1.25rem;
  font-weight: 700;
  color: #fff;
  border-radius: 60px;
  background: linear-gradient(135deg, #1b5e20, #43a047);
  text-decoration: none;
  box-shadow: 0 18px 40px rgba(46, 125, 50, 0.45);
  transition: all 0.4s ease;
  position: relative;
  overflow: hidden;
}

.view-more-btn i {
  transition: transform 0.4s ease;
}

/* Shine Effect */
.view-more-btn::before {
  content: "";
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(
    120deg,
    transparent,
    rgba(255, 255, 255, 0.35),
    transparent
  );
  transition: all 0.6s ease;
}

.view-more-btn:hover::before {
  left: 100%;
}

.view-more-btn:hover {
  transform: translateY(-6px) scale(1.03);
  box-shadow: 0 28px 55px rgba(46, 125, 50, 0.6);
  color: #fff;
}

.view-more-btn:hover i {
  transform: translateX(6px);
}

.image-break {
  width: 100%;
  height: 80vh;
  margin:  0;
  background-image: url('Gemini_Generated_Image_rcqyn2rcqyn2rcqy.png');
  background-size: cover;
  background-position: center;
  border-radius: 0px;
  box-shadow: 0 30px 60px rgba(0, 0, 0, 0.12);
}

.subscription-section {
  padding: 60px 0 100px;
  background: #f9fafc;
  margin-top: 0;
}

.section-title {
  text-align: center;
  font-size: 2.6rem;
  font-weight: 700;
  margin-bottom: 60px;
}

.section-title span {
  color: #2e7d32;
}

.plan-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
  gap: 40px;
}

.plan-card {
  background: #ffffff;
  border-radius: 24px;
  padding: 40px 30px;
  text-align: center;
  box-shadow: 0 25px 50px rgba(0, 0, 0, 0.08);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.plan-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 35px 70px rgba(0, 0, 0, 0.12);
}

.plan-card img {
  width: 220px;
  margin: 25px auto;
}

.plan-type {
  font-size: 1.4rem;
  font-weight: 700;
  margin-bottom: 15px;
}

.plan-name {
  font-size: 1.5rem;
  font-weight: 700;
  margin: 20px 0;
}

.plan-specs {
  display: flex;
  justify-content: space-between;
  margin-top: 30px;
}

.plan-specs div {
  flex: 1;
}

.plan-specs small {
  display: block;
  font-size: 0.85rem;
  color: #777;
}

.plan-specs strong {
  display: block;
  margin-top: 5px;
  font-size: 1rem;
  color: #f57c00;
}

/* Highlighted Card */
.plan-card.highlight {
  background: linear-gradient(180deg, white, #ffffff);
}
.subscribe-btn {
  margin-top: 30px;
  display: inline-block;
  padding: 12px 36px;
  font-size: 1rem;
  font-weight: 600;
  color: #fff;
  background: linear-gradient(135deg, #2e7d32, #66bb6a);
  border-radius: 40px;
  text-decoration: none;
  box-shadow: 0 10px 25px rgba(46, 125, 50, 0.35);
  transition: all 0.35s ease;
}

.subscribe-btn:hover {
  transform: translateY(-4px);
  box-shadow: 0 18px 40px rgba(46, 125, 50, 0.5);
  color: #fff;
}


.review-section {
  padding: 5px 0;
  background: #f9fafc;
}

.review-title {
  text-align: center;
  font-size: 2.5rem;
  font-weight: 700;
  margin-bottom: 50px;
}

/* Viewport shows only 3 cards */
.review-viewport {
  overflow: hidden;
}

.review-track {
  display: flex;
  gap: 30px;
  transition: transform 0.6s ease;
}

.review-card {
  min-width: calc(100% / 3 - 20px);
  background: #ffffff;
  padding: 40px;
  border-radius: 24px;
  text-align: center;
  box-shadow: 0 25px 55px rgba(0,0,0,0.08);
}
.review-card h5 {
  font-size: 1.15rem;
}

.review-card p {
  font-size: 1.05rem;
  line-height: 1.6;
}

.review-card img {
  width: 80px;
  height: 80px;
  border-radius: 50%;
  margin-bottom: 15px;
}

.review-card h5 {
  font-weight: 700;
  margin-bottom: 10px;
}

.review-card p {
  font-size: 0.95rem;
  color: #555;
}

/* Buttons below cards */
.review-controls {
  display: flex;
  justify-content: center;
  gap: 20px;
  margin-top: 40px;
}

.review-controls button {
  width: 50px;
  height: 50px;
  border-radius: 50%;
  border: none;
  background: #2e7d32;
  color: #fff;
  font-size: 1.1rem;
  cursor: pointer;
  transition: all 0.3s ease;
}

.review-controls button:hover {
  background: #256628;
  transform: scale(1.1);
}


.footer {
  background: linear-gradient(135deg, #1b5e20, #2e7d32);
  color: #ffffff;
  padding: 70px 0 30px;
}

.footer h5 {
  font-weight: 700;
  margin-bottom: 20px;
}

.footer p,
.footer a {
  font-size: 0.95rem;
  color: rgba(255, 255, 255, 0.85);
  text-decoration: none;
}

.footer a:hover {
  color: #ffffff;
}

.footer-links li {
  margin-bottom: 10px;
}

.footer-social a {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 40px;
  height: 40px;
  background: rgba(255, 255, 255, 0.15);
  border-radius: 50%;
  margin-right: 10px;
  transition: all 0.3s ease;
}

.footer-social a:hover {
  background: #ffffff;
  color: #2e7d32;
}

.footer-bottom {
  border-top: 1px solid rgba(255,255,255,0.25);
  margin-top: 40px;
  padding-top: 20px;
  text-align: center;
  font-size: 0.9rem;
}

.fade-left,
.fade-right {
  opacity: 0;
  transition: all 1s ease-out;
}

.fade-left {
  transform: translateX(-80px);
}

.fade-right {
  transform: translateX(80px);
}

.fade-show {
  opacity: 1;
  transform: translateX(0);
}
/* Bike card scroll animation */
.bike-animate {
  opacity: 0;
  transform: translateY(60px);
  transition: all 0.8s ease-out;
}

.bike-animate.show {
  opacity: 1;
  transform: translateY(0);
}
/* Subscription card animations */
.sub-animate-left,
.sub-animate-right {
  opacity: 0;
  transition: all 0.9s ease-out;
}

.sub-animate-left {
  transform: translateX(-80px);
}

.sub-animate-right {
  transform: translateX(80px);
}

.sub-animate-left.show,
.sub-animate-right.show {
  opacity: 1;
  transform: translateX(0);
}



/* Porter Service Section */
.porter-section {
  padding: 100px 0;
  background: linear-gradient(135deg, #f9fafc, #ffffff);
}

.porter-image img {
  border-radius: 24px;
  box-shadow: 0 25px 60px rgba(0, 0, 0, 0.15);
}

.porter-content h2 span {
  color: #2e7d32;
}

.porter-form .form-control {
  border-radius: 14px;
  padding: 12px 15px;
  border: 1px solid #ddd;
}

.porter-form .form-control:focus {
  box-shadow: 0 0 0 0.2rem rgba(46,125,50,0.25);
  border-color: #2e7d32;
}

.porter-btn {
  background: linear-gradient(135deg, #2e7d32, #66bb6a);
  color: #fff;
  border: none;
  padding: 14px 40px;
  border-radius: 40px;
  font-size: 1.05rem;
  font-weight: 600;
  transition: all 0.35s ease;
  box-shadow: 0 15px 35px rgba(46,125,50,0.4);
}

.porter-btn:hover {
  transform: translateY(-4px);
  box-shadow: 0 22px 45px rgba(46,125,50,0.55);
}

/*  info card  */ 
.modal-bike-img {
  width: 100%;
  max-width: 520px;      /* increased */
  height: 320px;         /* fixed height for better look */
  object-fit: cover;     /* fills space nicely */
  border-radius: 18px;
}
/* Modal info text fix */
#rentBikeModal ul li span {
  color: #333;
  font-weight: 600;
  font-size: 1rem;
}

#rentBikeModal ul li i {
  color: #2e7d32;
  font-size: 1.1rem;
}

/* Modal layout improvement */
#rentBikeModal .modal-body .row {
  align-items: center;
}

#rentBikeModal ul li span {
  color: #333;
  font-weight: 600;
  font-size: 1rem;
}

#rentBikeModal ul li i {
  color: #2e7d32;
  font-size: 1.1rem;
}

@media (min-width: 768px) {
  #rentBikeModal .col-md-7 {
    flex: 0 0 60%;
  }

  #rentBikeModal .col-md-5 {
    flex: 0 0 40%;
  }
}


  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
    <div class="container">
      <a class="navbar-brand" href="#"><i class="fa-solid fa-bicycle"></i> E-Bike Rentals</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
         
          <li class="nav-item">
            <a class="nav-link" href="#">Portor</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="emergency.php">Emergence</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="help.php">Help</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-content">
      <h1 class="animate-title">Ride Smart. Ride Electric.</h1>
      <p class="animate-text">
        Discover eco-friendly e-bike rentals designed for modern city travel.
        Affordable, powerful, and always ready when you are.
      </p>
      <a href="view-more.php" class="btn btn-hero animate-btn">Start Your Ride</a>
    </div>
  </section>

  <!-- About Section -->
  <section class="container my-5 py-5">
    <div class="row align-items-center g-5">
      <!-- Image -->
      <div class="col-md-6 fade-left">
        <img src="bike img.jpg" class="img-fluid rounded-4 shadow" alt="Electric Bike">
      </div>

      <!-- Content -->
      <div class="col-md-6 fade-left">
        <small class="text-uppercase fw-semibold text-success">Learn About Us</small>
        <h2 class="fw-bold mt-2 mb-3" style=" ;">
          Have Fun With an Electric <br> Bike Rental
        </h2>
        <p class="text-muted">
          With our electric bike rental service, you can enjoy guilt-free travel while cruising comfortably through the city.
          Our bikes run solely on electricity, making them eco-friendly, cost-efficient, and easy to recharge anywhere.
        </p>

        <div class="row mt-4">
          <div class="col-6 mb-2">
            <i class="fa-solid fa-check text-success me-2"></i> No License Required
          </div>
          <div class="col-6 mb-2">
            <i class="fa-solid fa-check text-success me-2"></i> 100% Electric
          </div>
          <div class="col-6 mb-2">
            <i class="fa-solid fa-check text-success me-2"></i> ₹0 Fuel Cost
          </div>
          <div class="col-6 mb-2">
            <i class="fa-solid fa-check text-success me-2"></i> 100% Satisfaction Guarantee
          </div>
        </div>
      </div>
    </div>
  </section>

    <!-- EV Bikes for Rent Section -->
  <section class="container my-2 py-1">
    <div class="text-center mb-5">
      <small class="text-uppercase fw-semibold text-success">Our Fleet</small>
      <h2 class="fw-bold mt-2">Electric Bikes Available for Rent</h2>
      <p class="text-muted">Choose from our range of stylish, powerful, and eco-friendly electric bikes.</p>
    </div>

    <div class="row g-4">
      <!-- Bike Card 1 -->
      <div class="col-md-4 bike-animate">
        <div class="card h-100 shadow-sm border-0 rounded-4">
          <img src="chetak.jpeg" class="card-img-top rounded-top-4" alt="EV Bike">
          <div class="card-body">
            <h5 class="card-title fw-bold">Bajaj chetak</h5>
            <p class="card-text text-muted">Perfect for daily commuting with long battery life.</p>
            <ul class="list-unstyled mb-3">
              <li><i class="fa-solid fa-battery-full text-success me-2"></i> 90 km Range</li>
              <li><i class="fa-solid fa-bolt text-success me-2"></i> Fast Charging</li>
            </ul>
           <button
  class="btn btn-hero w-100 rent-btn"
  data-bs-toggle="modal"
  data-bs-target="#rentBikeModal"
  data-title="Bajaj Chetak"
  data-image="chetak.jpeg"
  data-desc="Perfect for daily commuting with long battery life. The Bajaj Chetak represents Bajaj Auto’s entry into the electric two-wheeler segment, offering a distinctive retro-modern design and a reliable electric powertrain."
  data-range="90 km Range"
  data-feature="Fast Charging"
>
  Rent Now
</button>

          </div>
        </div>
      </div>

      <!-- Bike Card 2 -->
      <div class="col-md-4 bike-animate">
        <div class="card h-100 shadow-sm border-0 rounded-4">
          <img src="ola.jpg" class="card-img-top rounded-top-4" alt="Electric Scooter">
          <div class="card-body">
            <h5 class="card-title fw-bold">Ola </h5>
            <p class="card-text text-muted">Smooth, silent ride ideal for city exploration.</p>
            <ul class="list-unstyled mb-3">
              <li><i class="fa-solid fa-battery-full text-success me-2"></i> 75 km Range</li>
              <li><i class="fa-solid fa-leaf text-success me-2"></i> Eco Friendly</li>
            </ul>
            <button
  class="btn btn-hero w-100 rent-btn"
  data-bs-toggle="modal"
  data-bs-target="#rentBikeModal"
  data-title="Ola S1"
  data-image="ola.jpg"
  data-desc="Smooth, silent ride ideal for city exploration. Ola Consumer, formerly Ola Cabs, is an Indian transportation company that provides ride-hailing services and operates other business verticals such as financial services and cloud kitchens"
  data-range="75 km Range"
  data-feature="Eco Friendly"
>
  Rent Now
</button>

          </div>
        </div>
      </div>

      <!-- Bike Card 3 -->
      <div class="col-md-4 bike-animate">
        <div class="card h-100 shadow-sm border-0 rounded-4">
          <img src="tvs4.jpg" class="card-img-top rounded-top-4" alt="Electric Bike">
          <div class="card-body">
            <br>
          
            <h5 class="card-title fw-bold">Tvs iQube</h5>
            <p class="card-text text-muted">High performance electric bike for long rides.</p>
            <ul class="list-unstyled mb-3">
              <li><i class="fa-solid fa-road text-success me-2"></i> Highway Ready</li>
              <li><i class="fa-solid fa-battery-full text-success me-2"></i> 120 km Range</li>
            </ul>
            <button
  class="btn btn-hero w-100 rent-btn"
  data-bs-toggle="modal"
  data-bs-target="#rentBikeModal"
  data-title="TVS iQube"
  data-image="tvs4.jpg"
  data-desc="High performance electric scooter for long rides. Has a safe design that’s easy on the eye. It’s something everyone in the family will like
Motor is very usable even in the Eco mode. Even if your battery drops down under 10 percent, it doesn’t compromise much on acceleration"
  data-range="120 km Range"
  data-feature="Highway Ready"
>
  Rent Now
</button>

          </div>
        </div>
      </div>
  
      <!-- Bike Card 4 -->
<div class="col-md-4 bike-animate">
  <div class="card h-100 shadow-sm border-0 rounded-4">
    <img src="n-first-.avif"
         class="card-img-top rounded-top-4" alt="EV Scooter">
    <div class="card-body">
      <h5 class="card-title fw-bold">N-first</h5>
      <p class="card-text text-muted">Lightweight EV scooter for short city rides.</p>
      <ul class="list-unstyled mb-3">
        <li><i class="fa-solid fa-leaf text-success me-2"></i> Ultra Eco</li>
        <li><i class="fa-solid fa-battery-half text-success me-2"></i> 60 km Range</li>
      </ul>
     <button
  class="btn btn-hero w-100 rent-btn"
  data-bs-toggle="modal"
  data-bs-target="#rentBikeModal"
  data-title="N-first"
  data-image="n-first-.avif"
  data-desc="Lightweight EV scooter for short city rides. The Numeros n-First is a city-focused electric scooter built for everyday Indian riders. It offers a practical riding range, smooth performance, connected features, and affordable ownership"
  data-range="120 km Range"
  data-feature="Highway Ready"
>
  Rent Now
</button>

    </div>
  </div>
</div>

<!-- Bike Card 5 -->
<div class="col-md-4 bike-animate">
  <div class="card h-100 shadow-sm border-0 rounded-4">
    <img src="ather5.jpg"
         class="card-img-top rounded-top-4" alt="Electric Bike">
    <div class="card-body">
      <h5 class="card-title fw-bold">Ather</h5>
      <p class="card-text text-muted">Designed for smooth rides and daily commuting.</p>
      <ul class="list-unstyled mb-3">
        <li><i class="fa-solid fa-battery-full text-success me-2"></i> 100 km Range</li>
        <li><i class="fa-solid fa-bolt text-success me-2"></i> Fast Charge</li>
      </ul>
     <button
  class="btn btn-hero w-100 rent-btn"
  data-bs-toggle="modal"
  data-bs-target="#rentBikeModal"
  data-title="Ather"
  data-image="ather5.jpg"
  data-desc="Designed for smooth rides and daily commuting.  It manufactures electric scooters including the Ather 450 series and Ather Rizta. It has EV manufacturing facilities in Whitefield, Bangalore and Hosur, Tamil Nadu."
  data-range="120 km Range"
  data-feature="Highway Ready"
>
  Rent Now
</button>
    </div>
  </div>
</div>

<!-- Bike Card 6 -->
<div class="col-md-4 bike-animate">
  <div class="card h-100 shadow-sm border-0 rounded-4">
    <img src="river.avif"
         class="card-img-top rounded-top-4" alt="Electric Scooter">
    <div class="card-body">
      <h5 class="card-title fw-bold"><b>River </b></h5>
      <p class="card-text text-muted">Smart EV scooter with comfort and power.</p>
      <ul class="list-unstyled mb-3">
        <li><i class="fa-solid fa-road text-success me-2"></i> City Optimized</li>
        <li><i class="fa-solid fa-battery-full text-success me-2"></i> 85 km Range</li>
      </ul>
<button
  class="btn btn-hero w-100 rent-btn"
  data-bs-toggle="modal"
  data-bs-target="#rentBikeModal"
  data-title="River"
  data-image="river.avif"
  data-desc="Smart EV scooter with comfort and power. The River Indie has offered an efficient and practical electric riding experience since its launch on Feb. 22, 2023."
  data-range="120 km Range"
  data-feature="Highway Ready"
>
  Rent Now
</button>
    </div>
  </div>
</div>

<!-- View More Button -->
<div class="text-center mt-5">
  <a href="view-more.php" class="btn btn-view-more">
    View More Bikes
    <i class="fa-solid fa-arrow-right ms-2"></i>
  </a>
</div>

    </div>
  </section>

<!-- Image Break Section -->
<section class="image-break"></section>


<section class="subscription-section">
  <div class="container">
    <h2 class="section-title">
      Subscription <span>Plans</span>
    </h2>

    <div class="plan-grid">
      <!-- Low Speed Plan -->
      <div class="plan-card sub-animate-left">
        <h3 class="plan-type"><b>Weekly Plan</b> </h3>
        <img src="logo 1.avif" alt="Low Speed EV">
        <h4 class="plan-name">E-Pluto</h4>

        <div class="plan-specs">
          <div>
            <small>Speed</small>
            <strong>47 kmph</strong>
          </div>
          <div>
            <small>Range</small>
            <strong>101 km</strong>
          </div>
          <div>
            <small>Capacity</small>
            <strong>150 kg</strong>

            <a href="sub.form.php" class="subscribe-btn">Subscribe Now</a>

          </div>
        </div>
      </div>

      <!-- High Speed Plan -->
      <div class="plan-card highlight sub-animate-right">
      
        <h3 class="plan-type"><b>Monthly Plan </b></h3>
        <br>
        <img src="logo2 new.avif" alt="High Speed EV">
        <br>
        <br>
        <br>
        <h4 class="plan-name">E.1 Electric</h4>

        <div class="plan-specs">
          <div>
            <small>Speed</small>
            <strong>65 kmph</strong>
          </div>
          <div>
            <small>Range</small>
            <strong>100 km</strong>
          </div>
          <div>
            <small>Capacity</small>
            <strong>150 kg</strong>

            <a href="sub.form.php" class="subscribe-btn">Subscribe Now</a>

          </div>
        </div>
      </div>
    </div>
  </div>
</section>


<section class="review-section">
  <div class="container">
    <h2 class="review-title">What Our Customers Say</h2>

    <!-- Review Cards -->
    <div class="review-viewport">
      <div class="review-track" id="reviewTrack">

        <!-- Review Card -->
        <div class="review-card">
          <img src="https://randomuser.me/api/portraits/men/32.jpg">
          <h5>Rahul Sharma</h5>
          <p>Amazing service! The bike was smooth and battery life was excellent.</p>
        </div>

        <div class="review-card">
          <img src="https://randomuser.me/api/portraits/women/44.jpg">
          <h5>Ananya Verma</h5>
          <p>Subscription plans are affordable and customer support is great.</p>
        </div>

        <div class="review-card">
          <img src="https://randomuser.me/api/portraits/men/21.jpg">
          <h5>Amit Kumar</h5>
          <p>Very convenient and affordable. Bike was in excellent condition.</p>
        </div>

        <div class="review-card">
          <img src="https://randomuser.me/api/portraits/women/18.jpg">
          <h5>Sneha Joshi</h5>
          <p>Loved the smooth ride and quick subscription process.</p>
        </div>

        <div class="review-card">
          <img src="https://randomuser.me/api/portraits/men/67.jpg">
          <h5>Rohit Mehta</h5>
          <p>Perfect solution for daily commuting. Battery backup is impressive.</p>
        </div>

        <div class="review-card">
          <img src="https://randomuser.me/api/portraits/women/29.jpg">
          <h5>Kavya Nair</h5>
          <p>Clean bikes, friendly staff, and transparent pricing.</p>
        </div>

      </div>
    </div>

    <!-- Buttons BELOW -->
    <div class="review-controls">
      <button onclick="moveReviews(-1)">
        <i class="fa-solid fa-chevron-left"></i>
      </button>
      <button onclick="moveReviews(1)">
        <i class="fa-solid fa-chevron-right"></i>
      </button>
    </div>

  </div>
</section>




 <!-- Porter Service Section -->
<section class="porter-section">
  <div class="container">
    <div class="row align-items-center g-5">

      <!-- Image -->
      <div class="col-md-6 porter-image">
        <img src="Gemini_Generated_Image_lw446ylw446ylw44.png" alt="Porter Service" class="img-fluid">
      </div>

      <!-- Content + Form -->
      <div class="col-md-6 porter-content">
        <small class="text-uppercase fw-semibold text-success">
          Beyond Rentals
        </small>

        <h2 class="fw-bold mt-2 mb-3">
          Smart <span>Porter Services</span> for City Deliveries
        </h2>

        <p class="text-muted mb-4">
          Need to move goods quickly within the city?  
          Our electric porter service ensures fast, affordable, and eco-friendly deliveries —
          perfect for businesses and individuals.
        </p>

        <!-- Porter Form -->
        <form class="porter-form">
          <div class="row g-3">
            <div class="col-md-6">
              <input type="text" class="form-control" placeholder="Pickup Location" required>
            </div>
            <div class="col-md-6">
              <input type="text" class="form-control" placeholder="Drop Location" required>
            </div>
            <div class="col-md-6">
              <input type="text" class="form-control" placeholder="Goods Type">
            </div>
            <div class="col-md-6">
              <input type="tel" class="form-control" placeholder="Phone Number" required>
            </div>
          </div>

          <button type="submit" class="porter-btn mt-4">
            Book Porter Now
            <i class="fa-solid fa-arrow-right ms-2"></i>
          </button>
        </form>
      </div>

    </div>
  </div>
</section>



<footer class="footer">
  <div class="container">
    <div class="row gy-4">

      <!-- Brand -->
      <div class="col-md-4">
        <h5><i class="fa-solid fa-bicycle me-2"></i>E-Bike Rentals</h5>
        <p>
          Eco-friendly electric bike rentals for smart and sustainable city travel.
          Ride clean. Ride electric.
        </p>

        <div class="footer-social mt-3">
          <a href="#"><i class="fab fa-facebook-f"></i></a>
          <a href="#"><i class="fab fa-instagram"></i></a>
          <a href="#"><i class="fab fa-twitter"></i></a>
          <a href="#"><i class="fab fa-linkedin-in"></i></a>
        </div>
      </div>

      <!-- Quick Links -->
      <div class="col-md-2">
        <h5>Quick Links</h5>
        <ul class="list-unstyled footer-links">
          <li><a href="#">Home</a></li>
          <li><a href="view-more.php">Bikes</a></li>
          <li><a href="#">Subscriptions</a></li>
          <li><a href="#">Reviews</a></li>
        </ul>
      </div>

      <!-- Support -->
      <div class="col-md-3">
        <h5>Support</h5>
        <ul class="list-unstyled footer-links">
          <li><a href="help.php">Help Center</a></li>
          <li><a href="t&c.php">Terms & Conditions</a></li>
          <li><a href="#">Privacy Policy</a></li>
          <li><a href="#">FAQs</a></li>
        </ul>
      </div>

      <!-- Contact -->
      <div class="col-md-3">
        <h5>Contact Us</h5>
        <p>
          <i class="fa-solid fa-location-dot me-2"></i> Mumbai, India<br>
          <i class="fa-solid fa-phone me-2"></i> +91 98765 43210<br>
          <i class="fa-solid fa-envelope me-2"></i> support@ebikerentals.com
        </p>
      </div>

    </div>
   <!-- cards popup  -->
<!-- Rent Bike Modal -->
<div class="modal fade" id="rentBikeModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content rounded-4">

      <div class="modal-header border-0">
        <h5 class="modal-title fw-bold" id="bikeTitle">Bike Name</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <div class="row align-items-center g-4 text-center text-md-start">

          <div class="col-md-7 text-center">
           <img 
  id="bikeImage"
  class="img-fluid rounded-4 shadow modal-bike-img"
  src=""
  alt="Bike Image"
/>

          </div>

          <div class="col-md-5">
            <p id="bikeDesc" class="text-muted"></p>

           <ul class="list-unstyled">
  <li>
    <i class="fa-solid fa-battery-full text-success me-2"></i>
    <span id="bikeRange"></span>
  </li>
  <li class="mt-2">
    <i class="fa-solid fa-bolt text-success me-2"></i>
    <span id="bikeFeature"></span>
  </li>
</ul>


            <button class="btn btn-hero w-100 mt-4">
              Confirm Booking
            </button>
          </div>

        </div>
      </div>

    </div>
  </div>
</div>



    <div class="footer-bottom mt-4">
      © 2026 E-Bike Rentals. All Rights Reserved.
    </div>
  </div>
</footer>

 <!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- review section logic -->
<script>
  let reviewIndex = 0;
  function moveReviews(direction) {
    const track = document.getElementById("reviewTrack");
    const totalCards = track.children.length;
    const cardsPerView = 3;

    reviewIndex += direction;
    const maxIndex = Math.ceil(totalCards / cardsPerView) - 1;

    if (reviewIndex < 0) reviewIndex = 0;
    if (reviewIndex > maxIndex) reviewIndex = maxIndex;

    track.style.transform = `translateX(-${reviewIndex * 100}%)`;
  }
</script>

<!-- image and info transition -->
<script>
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add("fade-show");
      }
    });
  }, { threshold: 0.3 });

  document.querySelectorAll(".fade-left, .fade-right")
    .forEach(el => observer.observe(el));
</script>

<!-- bike card animation -->
<script>
  const bikeObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry, index) => {
      if (entry.isIntersecting) {
        setTimeout(() => {
          entry.target.classList.add("show");
        }, index * 150);
      }
    });
  }, { threshold: 0.2 });

  document.querySelectorAll(".bike-animate")
    .forEach(card => bikeObserver.observe(card));
</script>

<!-- subscription cards animation -->
<script>
  const subObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add("show");
      }
    });
  }, { threshold: 0.3 });

  document.querySelectorAll(".sub-animate-left, .sub-animate-right")
    .forEach(card => subObserver.observe(card));
</script>

<!-- ⭐ RENT NOW MODAL DATA SCRIPT (PASTE HERE) ⭐ -->
<script>
  document.querySelectorAll(".rent-btn").forEach(button => {
    button.addEventListener("click", function () {

      document.getElementById("bikeTitle").innerText =
        this.dataset.title;

      document.getElementById("bikeImage").src =
        this.dataset.image;

      document.getElementById("bikeDesc").innerText =
        this.dataset.desc;

      document.getElementById("bikeRange").innerText =
        this.dataset.range;

      document.getElementById("bikeFeature").innerText =
        this.dataset.feature;
    });
  });
</script>

</body>
</html>


</body>
</html>
