<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Cluster of Differentiation Database</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* Header Banner Styles */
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

<!-- Gradient Banner with Logos -->
<div class="header-banner">
  <img src="images/Emblem_of_India.svg" alt="Emblem of India">
  <div class="header-text">
    <h1>Department of Pharmacoinformatics</h1>
    <p>National Institute of Pharmaceuticals Education and Research, Mohali, S.A.S. Nagar, Punjab</p>
    </div>
  <img src="images/niper-logo.svg" alt="NIPER Logo">
</div>

<?php include 'navbar.php'; ?>

<div class="container mt-5">
  <h2 class="text-center mb-4">Welcome to <strong>Cluster of Differentiation Database</strong></h2>

  <!-- Search Bar -->
  <form class="d-flex justify-content-center mb-4" method="GET" action="search.php">
    <input class="form-control me-2 w-50" type="search" name="query" placeholder="Search CD Name or Target" required>
    <button class="btn btn-primary" type="submit">Search</button>
  </form>

  <!-- Structural Details Button -->
  <div class="text-center mt-4">
    <a href="structural_information.php" class="btn btn-info btn-lg">
      View Structural Information of CDs
    </a>
  </div>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
