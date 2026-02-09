<?php
$datafilm= [
    ["Avengers:Endgame","avengers.jpg"],
    ["Spider-Man: No Way Home","spiderman.jpg"],
    ["The Batman","batman.jpg"]
];
?>

<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bioskop Modern</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .card-img-top{
            height: 300px;
            object-fit: cover;
        } 
    </style>

</head>
    <body>
        <!--NAVBAR-->
        <nav class="navbar navbar-expand-lg bg-dark navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand h1" href="index.php">Bioskop Modern</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="#film">Lihat Film</a>
            </div>
            </div>
        </div>
        </nav>
        <!--HERO-->
        <div class="container mt-4">
            <div class="p-5 bg-dark text-white text-center">
            <h1 class="fw-bold">Selamat Datang di Bioskop Modern</h1>
                <p class="col-md-8 fs-4 mx-auto">
                 Rasakan sensasi nonton film yang berbeda.
                </p>
              <a href="#film" class="btn btn-primary btn-lg">Lihat Film</a>
            </div>
        </div>
        <!--CARD-->
        <div class="container mt-4" id="film">
            <h2 class="mb-4 text-center">Tayang Sekarang</h2>
            <div class="row">
                <?php foreach($datafilm as $film): ?>
                <div class="col-md-4 mb-3 text-center">
                    <div class="card h-100">
                        <img src="img/<?php echo $film[1]; ?>" class="card-img-top" alt="<?php echo $film[0]; ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $film[0]; ?></h5>
                            <a href="pesan.php?film=<?= urlencode($film[0]) ?>&img=<?= $film[1] ?>" class="btn btn-primary">
                                Pesan Tiket
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>