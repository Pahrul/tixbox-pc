<?php
require_once __DIR__ . '/module/dbconnect.php';
$pdo = db();

// Ambil data event dari database
$stmt = $pdo->query("SELECT * FROM event ORDER BY tanggal DESC");
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!--Menampilkan pageignation 8 event-->
<?php

$pdo = db();

$cardsPerPage = 8; // 4 card per baris × 2 baris = 8 per halaman
$totalEventsStmt = $pdo->query("SELECT COUNT(*) FROM event");
$totalEvents = $totalEventsStmt->fetchColumn();

$totalPages = ceil($totalEvents / $cardsPerPage);

// Ambil halaman sekarang dari query parameter, default 1
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;

// Pastikan page valid
if ($page < 1) $page = 1;
if ($page > $totalPages) $page = $totalPages;

// Hitung offset untuk query
$offset = ($page - 1) * $cardsPerPage;

// Ambil data event dengan limit dan offset
$stmt = $pdo->prepare("SELECT * FROM event ORDER BY tanggal DESC LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $cardsPerPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tiket Box</title>
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
    crossorigin="anonymous"></script>
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" />
  <!--<link rel="stylesheet" href="css/style.css" />-->
  <link rel="icon" href="images/favicon-2.png" type="image/png" />
  <style>
    body {
      background-color: #f8f9fa;
    }

    .event-card {
      border-radius: 10px;
      overflow: hidden;
      transition: all 0.3s ease-in-out;
    }

    .event-card:hover {
      transform: scale(1.02);
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }

    .event-img {
      height: 200px;
      object-fit: cover;
      width: 100%;
    }

    .btn-tiket {
      background-color: #007bff;
      color: white;
      font-weight: 500;
    }

    .btn-tiket:hover {
      background-color: #0056b3;
    }

    /* Card style */
    .event-card {
      border: none;
      border-radius: 15px;
      overflow: hidden;
      transition: all 0.3s ease;
      background-color: #fff;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    }

    .event-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
    }

    .event-img {
      height: 220px;
      object-fit: cover;
      width: 100%;
      border-bottom: 3px solid #3d4247ff;
    }

    .card-body {
      padding: 1rem 1.2rem;
    }

    .card-title {
      font-weight: 600;
      font-size: 1.1rem;
      color: #333;
    }

    .card-text {
      font-size: 0.9rem;
      color: #666;
      margin-bottom: 0.5rem;
    }

    .fw-bold.text-success {
      font-size: 1rem;
      color: #28a745 !important;
    }

    .btn-tiket {
      background-color: #007bff;
      color: #fff;
      font-weight: 600;
      border-radius: 30px;
      padding: 8px 20px;
      transition: all 0.3s ease;
    }

    .btn-tiket:hover {
      background-color: #0056b3;
      transform: scale(1.05);
    }

    /* ========== PAGINATION STYLING ========== */
    .pagination .page-item .page-link {
      color: #007bff;
      border-radius: 8px;
      margin: 0 4px;
      border: 1px solid #dee2e6;
      transition: all 0.3s ease;
    }

    .pagination .page-item.active .page-link {
      background-color: #007bff;
      color: white;
      border-color: #007bff;
    }

    .pagination .page-item .page-link:hover {
      background-color: #0056b3;
      color: white;
      border-color: #0056b3;
    }

    /*akhir card style */


    /*Footer Hoover*/
    footer a {
      transition: color 0.3s ease-in-out;
    }

    footer a:hover {
      color: gold !important;
      /* Warna emas saat hover */
    }

    footer i:hover {
      color: gold !important;
    }

    .card-body .text-deskripsi {
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
  </style>
</head>

<body>
  <?php require_once 'component/navbar.php' ?>
  <!--Carrousel-->
  <section>
    <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img src="images/carrousel-1.jpg" class="d-block w-100" alt="Maherzain">
        </div>
        <div class="carousel-item">
          <img src="images/carrousel-2.jpg" class="d-block w-100" alt="Peterpan">
        </div>
        <div class="carousel-item">
          <img src="images/carrousel-3.jpg" class="d-block w-100" alt="Senggigi Jazz">
        </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>
  </section>
  <!--Akhir Carrousel-->

  <!--Tampilan Card Tiket dari database -->
  <div class="container py-5">
    <h2 class="text-center mb-5 fw-bold">Daftar Event Tersedia</h2>

    <div class="row g-4">
      <?php if (count($events) > 0): ?>
        <?php foreach ($events as $event): ?>
          <!--<div class="col-md-4">-->
          <div class="col-lg-3 col-md-4 col-sm-6 d-flex">
            <!--<div class="col-md-3 col-sm-6">-->

            <!--<div class="card event-card h-100">-->
            <div class="card event-card flex-fill">
              <img src="<?php echo htmlspecialchars($event['gambar']); ?>"
                class="event-img"
                alt="<?php echo htmlspecialchars($event['nama_event']); ?>">

              <div class="card-body d-flex flex-column justify-content-between">
                <h5 class="card-title text-center"><?php echo htmlspecialchars($event['nama_event']); ?></h5>
                <p class="card-text text-muted text-center">
                  📅 <?php echo date('d M Y', strtotime($event['tanggal'])); ?> &nbsp;
                  ⏰ <?php echo htmlspecialchars($event['waktu']); ?>
                </p>
                <div class="text-deskripsi">
                  <p class="card-text text-center">
                    <?php echo nl2br(substr(htmlspecialchars($event['deskripsi']), 0, 100)); ?>...
                  </p>
                </div>
                <div class="text-center mt-3">
                  <p class="fw-bold text-success mb-2">
                    Rp <?php echo number_format($event['harga_tiket'], 0, ',', '.'); ?>
                  </p>
                </div>
              </div>

              <!--<div class="card-footer bg-transparent border-0 text-center pb-3">-->
              <?php $url = 'public/pilihTiket.php?id=' . urlencode($event['id_event']); ?>
              <a href="<?php echo $url; ?>" class="btn btn-tiket px-4">
                Pilih Tiket
              </a>
              <!--</div>-->
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-12 text-center text-muted">
          <h5>Belum ada event yang tersedia 😔</h5>
        </div>
      <?php endif; ?>
    </div>
  </div>
  <!--Akhir Tampilan Card Tiket dari database -->

  <!-- Pagination -->
  <?php if ($totalPages > 1): ?>
    <nav aria-label="Page navigation example" class="mt-5">
      <ul class="pagination justify-content-center">
        <!-- Previous button -->
        <li class="page-item <?php if ($page <= 1) echo 'disabled'; ?>">
          <a class="page-link" href="?page=<?php echo $page - 1; ?>" tabindex="-1">Previous</a>
        </li>

        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
          <li class="page-item <?php if ($page == $i) echo 'active'; ?>">
            <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
          </li>
        <?php endfor; ?>

        <!-- Next button -->
        <li class="page-item <?php if ($page >= $totalPages) echo 'disabled'; ?>">
          <a class="page-link" href="?page=<?php echo $page + 1; ?>">Next</a>
        </li>
      </ul>
    </nav>
  <?php endif; ?>

  <!--Footer-->
  <?php require_once 'component/footer.php' ?>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>