<?php
$bikes = [
  [
    "name" => "Bajaj Chetak",
    "brand" => "Bajaj",
    "image" => "chetak.jpeg",
    "range" => 90,
    "speed" => 63,
    "price" => 120,
    "desc" => "Retro-styled electric scooter with smooth ride and premium build."
  ],
  [
    "name" => "Ola S1",
    "brand" => "Ola",
    "image" => "ola.jpg",
    "range" => 75,
    "speed" => 90,
    "price" => 150,
    "desc" => "Smart connected EV scooter with powerful acceleration."
  ],
  [
    "name" => "TVS iQube",
    "brand" => "TVS",
    "image" => "tvs iqube.jpg",
    "range" => 120,
    "speed" => 82,
    "price" => 160,
    "desc" => "Reliable family scooter with strong build and long range."
  ],
  [
    "name" => "Ather 450X",
    "brand" => "Ather",
    "image" => "ather5.jpg",
    "range" => 100,
    "speed" => 90,
    "price" => 170,
    "desc" => "Sporty electric scooter with fast charging & smart dashboard."
  ],
  [
    "name" => "Hero Vida V1",
    "brand" => "Hero",
    "image" => "vida.jpeg",
    "range" => 110,
    "speed" => 80,
    "price" => 140,
    "desc" => "Stylish EV scooter with removable battery and smart features."
  ],
  [
    "name" => "Ampere Magnus EX",
    "brand" => "Ampere",
    "image" => "scooty.jpeg",
    "range" => 121,
    "speed" => 53,
    "price" => 110,
    "desc" => "Affordable electric scooter for daily city commuting."
  ],
  [
    "name" => "Simple One",
    "brand" => "Simple",
    "image" => "simple.jpeg",
    "range" => 212,
    "speed" => 105,
    "price" => 200,
    "desc" => "Long-range premium electric scooter with sporty performance."
  ],
  [
    "name" => "Revolt RV400",
    "brand" => "Revolt",
    "image" => "revolt.jpeg",
    "range" => 150,
    "speed" => 85,
    "price" => 180,
    "desc" => "Electric motorcycle with AI features and aggressive styling."
  ],
  [
    "name" => "Oben Rorr",
    "brand" => "Oben",
    "image" => "oben.jpeg",
    "range" => 187,
    "speed" => 100,
    "price" => 190,
    "desc" => "High-performance electric bike with fast charging tech."
  ],
  [
    "name" => "Tork Kratos R",
    "brand" => "Tork",
    "image" => "bike.jpeg",
    "range" => 180,
    "speed" => 105,
    "price" => 195,
    "desc" => "Powerful electric motorcycle made in India."
  ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Explore Electric Bikes</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

<style>
body {
  font-family: 'Segoe UI', sans-serif;
  background:#f9fafc;
}

/* Header */
.page-header {
  background:linear-gradient(135deg,#1b5e20,#43a047);
  color:#fff;
  padding:70px 0;
  text-align:center;
}

/* Filter */
.filter-box {
  background:#fff;
  padding:20px;
  border-radius:16px;
  box-shadow:0 15px 35px rgba(0,0,0,0.1);
  margin-top:-40px;
  position:relative;
  z-index:10;
}

/* Bike Card */
.bike-card {
  background:#fff;
  border-radius:22px;
  box-shadow:0 20px 45px rgba(0,0,0,0.08);
  overflow:hidden;
  transition:0.4s;
}
.bike-card:hover {
  transform:translateY(-10px);
  box-shadow:0 30px 60px rgba(46,125,50,0.35);
}
.bike-card img {
  height:220px;
  object-fit:cover;
}

/* Specs Bar */
.spec-bar {
  height:8px;
  border-radius:10px;
  background:#e0e0e0;
  overflow:hidden;
}
.spec-fill {
  height:100%;
  background:linear-gradient(90deg,#2e7d32,#66bb6a);
}

/* Price Calculator */
.price-box {
  background:#f1f8f4;
  padding:12px;
  border-radius:12px;
  font-weight:600;
}

/* Sticky Booking */
.sticky-book {
  position:fixed;
  bottom:20px;
  right:20px;
  background:linear-gradient(135deg,#2e7d32,#66bb6a);
  color:#fff;
  padding:16px 30px;
  border-radius:50px;
  box-shadow:0 20px 45px rgba(46,125,50,0.5);
  cursor:pointer;
  z-index:999;
}
:root{
  --bg-main:#f9fafc;
  --card-bg:#ffffff;
  --soft-bg:#f1f8f4;
  --text-main:#0f172a;
  --text-muted:#64748b;
  --border:#e2e8f0;
}

/* DARK MODE */
body.dark-mode{
  --bg-main:#000000;
  --card-bg:#0b0b0b;
  --soft-bg:#111111;
  --text-main:#ffffff;
  --text-muted:#9ca3af;
  --border:#1f1f1f;
}

body{
  font-family:'Segoe UI',sans-serif;
  background:var(--bg-main);
  color:var(--text-main);
  transition:.3s;
}

/* Header */
.page-header{
  background:linear-gradient(135deg,#1b5e20,#43a047);
  color:#fff;
  padding:70px 0;
  text-align:center;
}

/* Filter */
.filter-box{
  background:var(--card-bg);
  padding:20px;
  border-radius:16px;
  box-shadow:0 15px 35px rgba(0,0,0,0.1);
  margin-top:-40px;
  position:relative;
  z-index:10;
}

/* Bike Card */
.bike-card{
  background:var(--card-bg);
  border-radius:22px;
  box-shadow:0 20px 45px rgba(0,0,0,0.08);
  overflow:hidden;
  transition:0.4s;
}
.bike-card:hover{
  transform:translateY(-10px);
  box-shadow:0 30px 60px rgba(46,125,50,0.35);
}

.bike-card img{
  height:220px;
  object-fit:cover;
}

/* Specs Bar */
.spec-bar{
  height:8px;
  border-radius:10px;
  background:var(--border);
  overflow:hidden;
}
.spec-fill{
  height:100%;
  background:linear-gradient(90deg,#2e7d32,#66bb6a);
}

/* Price Box */
.price-box{
  background:var(--soft-bg);
  padding:12px;
  border-radius:12px;
  font-weight:600;
}

/* Text muted fix */
.text-muted{
  color:var(--text-muted)!important;
}

/* Sticky Booking */
.sticky-book{
  position:fixed;
  bottom:20px;
  right:20px;
  background:linear-gradient(135deg,#2e7d32,#66bb6a);
  color:#fff;
  padding:16px 30px;
  border-radius:50px;
  box-shadow:0 20px 45px rgba(46,125,50,0.5);
  cursor:pointer;
  z-index:999;
}
/* Dashboard Style Green Gradient */
.calculate-btn,
.book-btn{
  background:linear-gradient(135deg,#2e7d32,#66bb6a);
  border:none;
  color:#fff;
  border-radius:12px;
  padding:10px 22px;
  font-weight:600;
  transition:.3s;
}

/* Hover Glow */
.calculate-btn:hover,
.book-btn:hover{
  transform:translateY(-3px);
  box-shadow:0 15px 30px rgba(46,125,50,0.4);
}

</style>
</head>

<body>

<!-- HEADER -->
<section class="page-header">
  <h1 class="fw-bold">Explore Our Electric Two Wheelers</h1>
  <p>Compare • Calculate • Book Instantly</p>
</section>

<!-- FILTER -->
<div class="container">
  <div class="filter-box row g-3">
    <div class="col-md-6">
      <select id="brandFilter" class="form-select">
        <option value="all">All Brands</option>
        <option value="Bajaj">Bajaj</option>
        <option value="Ola">Ola</option>
        <option value="TVS">TVS</option>
        <option value="Ather">Ather</option>
      </select>
    </div>
    <div class="col-md-6">
      <input type="range" class="form-range" min="50" max="150" value="50" id="rangeFilter">
      <small>Minimum Range: <span id="rangeVal">50</span> km</small>
    </div>
  </div>
</div>

<!-- BIKE LIST -->
<div class="container my-5">
  <div class="row g-4" id="bikeContainer">

<?php foreach($bikes as $bike): ?>
<div class="col-md-6 col-lg-4 bike-item"
     data-brand="<?= $bike['brand'] ?>"
     data-range="<?= $bike['range'] ?>">

  <div class="bike-card">
    <img src="<?= $bike['image'] ?>" class="w-100">
    <div class="p-4">
      <h5 class="fw-bold"><?= $bike['name'] ?></h5>
      <p class="text-muted"><?= $bike['desc'] ?></p>

      <div class="mb-2">
        <small>Range: <?= $bike['range'] ?> km</small>
        <div class="spec-bar">
          <div class="spec-fill" style="width:<?= $bike['range'] ?>%"></div>
        </div>
      </div>

      <div class="mb-2">
        <small>Top Speed: <?= $bike['speed'] ?> km/h</small>
        <div class="spec-bar">
          <div class="spec-fill" style="width:<?= $bike['speed'] ?>%"></div>
        </div>
      </div>

      <div class="price-box my-3">
        ₹<?= $bike['price'] ?>/hour
      </div>

      <div class="d-flex gap-2">
        <button class="btn btn-success w-100" onclick="calculatePrice(<?= $bike['price'] ?>)">
          Calculate
        </button>
       <a href="payment.php?
name=<?= urlencode($bike['name']) ?>
&brand=<?= urlencode($bike['brand']) ?>
&price=<?= $bike['price'] ?>
&range=<?= $bike['range'] ?>
&speed=<?= $bike['speed'] ?>
&image=<?= urlencode($bike['image']) ?>"
class="btn btn-outline-success w-100">
  Book
</a>
      </div>
    </div>
  </div>
</div>
<?php endforeach; ?>

  </div>
</div>

<!-- STICKY BUTTON -->
<div class="sticky-book" onclick="bookNow()">

  <i class="fa-solid fa-motorcycle me-2"></i> Book Now
</div>

<script>
// FILTER
const brandFilter = document.getElementById("brandFilter");
const rangeFilter = document.getElementById("rangeFilter");
const rangeVal = document.getElementById("rangeVal");
const bikes = document.querySelectorAll(".bike-item");

rangeFilter.oninput = () => {
  rangeVal.innerText = rangeFilter.value;
  filterBikes();
};

brandFilter.onchange = filterBikes;

function filterBikes() {
  bikes.forEach(bike => {
    const brand = bike.dataset.brand;
    const range = bike.dataset.range;
    if (
      (brandFilter.value === "all" || brand === brandFilter.value) &&
      range >= rangeFilter.value
    ) {
      bike.style.display = "block";
    } else {
      bike.style.display = "none";
    }
  });
}
</script>

<!-- SweetAlert CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// PRICE CALCULATOR (UPDATED – NO FUNCTIONALITY CHANGE)
function calculatePrice(rate) {
  Swal.fire({
    title: 'Enter number of hours',
    input: 'number',
    inputPlaceholder: 'e.g. 3',
    showCancelButton: true,
    confirmButtonText: 'Calculate',
    inputAttributes: {
      min: 1
    }
  }).then((result) => {
    if (result.isConfirmed && result.value) {
      const total = rate * result.value;

      Swal.fire({
        icon: 'success',
        title: 'Total Cost',
        text: `₹${total}`,
        confirmButtonColor: '#2e7d32'
      });
    }
  });
}
</script>

<script>
function bookNow() {
  Swal.fire({
    icon: 'info',
    title: 'Booking',
    text: 'Redirect to booking page',
    confirmButtonColor: '#2e7d32'
  });
}
</script>
<script>
if(localStorage.getItem("theme")==="dark"){
  document.body.classList.add("dark-mode");
}

window.addEventListener("storage", function(e){
  if(e.key==="theme"){
    if(e.newValue==="dark"){
      document.body.classList.add("dark-mode");
    } else {
      document.body.classList.remove("dark-mode");
    }
  }
});
</script>

</body>
</html>