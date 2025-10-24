<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <title>Support en ligne</title>
  <style>
    body {
      background-color: #f5f5f5;
    }
    .hero {
      padding: 100px 15px;
      text-align: center;
      background-color: #ffffff;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
      border-radius: 10px;
      margin-bottom: 50px;
    }
    .hero h1 {
      font-size: 3rem;
      margin-bottom: 20px;
    }
    .hero p {
      font-size: 1.25rem;
      color: #555;
    }
  </style>
</head>
<body>
  <?php include 'navdeveloppeur.php'; ?>

  <div class="container">
    <div class="hero">
      <h1 class="fw-bold">Bienvenue sur le support en ligne !</h1>
      <p class="lead">
        Vous vous trouvez sur notre plateforme de tickets en ligne. 
        Créez vos tickets, suivez leur progression et attribuez-les à vos développeurs.
      </p>
    </div>

    <div class="row text-center">
      <!-- Carte : Créer un projet -->
      <div class="col-md-4 mb-4">
        <div class="card p-4 h-100">
          <h5 class="card-title">Créer un projet</h5>
          <p class="card-text">
            Ajoutez facilement un nouveau projet pour organiser vos tickets.
          </p>
        </div>
      </div>

      <!-- Carte : Créer un ticket -->
      <div class="col-md-4 mb-4">
        <div class="card p-4 h-100">
          <h5 class="card-title">Créer un ticket</h5>
          <p class="card-text">
            Créez un ticket, sélectionnez un projet et assignez-le à un développeur.
          </p>
        </div>
      </div>

      <!-- Carte : Suivi des tickets -->
      <div class="col-md-4 mb-4">
        <div class="card p-4 h-100">
          <h5 class="card-title">Suivi des tickets</h5>
          <p class="card-text">
            Suivez l’état des tickets et consultez leur progression en temps réel.
          </p>
        </div>
      </div>
    </div>
  </div>

  <!-- Script Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
