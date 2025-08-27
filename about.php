<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>About - Cluster of Differentiation Database</title>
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
      flex-wrap: wrap;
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
      font-size: 1.25rem;
      margin: 0;
      font-weight: bold;
    }
    .header-text p {
      font-size: 0.9rem;
      margin: 0;
    }
    /* Justify text since Bootstrap 5 dropped .text-justify */
    .text-justify {
      text-align: justify;
    }
  </style>
</head>
<body>

<!-- Gradient Banner with Logos -->
<header class="header-banner">
  <img src="images/Emblem_of_India.svg" alt="Emblem of India">
  <div class="header-text">
    <h1>Department of Pharmacoinformatics</h1>
    <p>National Institute of Pharmaceutical Education and Research, Mohali, S.A.S. Nagar, Punjab</p>
  </div>
  <img src="images/niper-logo.svg" alt="NIPER Logo">
</header>

<?php include 'navbar.php'; ?>

<main>
  <section class="container mt-5">
    <h2 class="text-center mb-4 fw-bold">About the Cluster of Differentiation Database</h2>
    
    <p class="lead text-justify">
      Cluster of Differentiation (CD) proteins constitute a heterogeneous group of membrane-associated molecules that find broad application as immunological markers and function as key regulators of immune cell signaling, development, and function. Because CD proteins exhibit differential expression patterns in health and disease, they have emerged as key targets for therapeutic interventions, particularly in immuno-oncology, autoimmune diseases, and infectious illnesses.
For the rational development of CD-targeted therapeutics, it is essential to gather, annotate, and structure information related to their molecular characteristics, binding sites, and targeting agents. With the continuous expansion of research and drug discovery data surrounding CD proteins, managing and extracting meaningful insights from this growing body of information can be challenging. A curated and centralized data platform can help streamline research and guide therapeutic decision-making.
CD-DB is a user-friendly, web-accessible database intended to present detailed information about all characterized Cluster of Differentiation proteins from CD1 to CD371. It integrates:
    Structural data, including PDB entries available, resolution, and domain-specific architecture.
    Binding site annotations, with indication of known or predicted ligand interaction interfaces.
    Therapeutic drugs, e.g., monoclonal antibodies, small molecules, peptides, and protein degraders binding to CD proteins.
    Disease associations, expression profiles, and biological roles.
    </p>

    <p class="text-justify">
      This platform was developed and maintained by the Department of Pharmacoinformatics at the National 
      Institute of Pharmaceutical Education and Research (NIPER), Mohali. It integrates literature-based 
      data, structural information, and computational predictions to facilitate a better understanding 
      of CD molecules and their relevance in biomedical research.
    </p>
    
    <p class="text-justify">
      By combining traditional research with computational resources, this database aims to advance the 
      development of diagnostics, vaccines, and therapeutic antibodies targeting CD molecules.
    </p>
  </section>
</main>

<?php include 'footer.php'; ?>

</body>
</html>
