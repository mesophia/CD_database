<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Contact Us - Cluster of Differentiation Database</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* Header Banner Styles (same as index.php) */
    .header-banner {
      background: linear-gradient(to right, #a64b00, #000066, #660000);
      color: white;
      padding: 10px 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .header-banner img {
      height: 55px;
    }
    .header-text {
      text-align: center;
      flex: 1;
      margin: 0 20px;
    }
    .header-text h1 {
      font-size: 20px;
      margin: 0;
      font-weight: bold;
    }
    .header-text p {
      font-size: 14px;
      margin: 0;
    }
  </style>
</head>
<body>

<!-- Gradient Banner -->
<div class="header-banner">
  <img src="images/Emblem_of_India.svg" alt="Emblem of India">
  <div class="header-text">
    <h1>Department of Pharmacoinformatics</h1>
    <p>National Institute of Pharmaceuticals Education and Research, Mohali, S.A.S. Nagar, Punjab</p>
  </div>
  <img src="images/niper-logo.svg" alt="NIPER Logo">
</div>

<!-- Navbar -->
<?php include 'navbar.php'; ?>

<!-- Contact Content -->
<div class="container mt-5">
  <h2 class="text-center mb-4">Contact Us</h2>

  <div class="row justify-content-center">
    <!-- Professor Card -->
    <div class="col-md-6 mb-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title"><strong>Professor M. Elizabeth Sobhia</strong></h5>
          <p class="mb-1">M.Sc., M.Phil., Ph.D</p>
          <p class="mb-1">Department of Pharmacoinformatics</p>
          <p class="mb-1">National Institute of Pharmaceutical Education and Research (NIPER)</p>
          <p class="mb-1">Sector-67, S.A.S. Nagar (Mohali)– 160 062, Punjab, India</p>
          <p class="mb-1"><strong>Phone:</strong> +91-0172-2214682 – 86, Ext.:2025</p>
          <p class="mb-1"><strong>Mobile:</strong> +91 98786 11343</p>
          <p class="mb-1"><strong>Email:</strong> e_sophia1@yahoo.co.in, mesophia@niper.ac.in</p>
        </div>
      </div>
    </div>

    <!-- Scholar Card -->
    <div class="col-md-6 mb-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title"><strong>Kapil Sunil Laddha</strong></h5>
          <p class="mb-1">PhD Scholar</p>
          <p class="mb-1">Department of Pharmacoinformatics</p>
          <p class="mb-1">National Institute of Pharmaceutical Education and Research (NIPER)</p>
          <p class="mb-1">Sector-67, S.A.S. Nagar (Mohali)– 160 062, Punjab, India</p>
          <p class="mb-1"><strong>Email:</strong> kapilladdha125@gmail.com</p>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
