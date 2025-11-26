<?php
require_once __DIR__ . '/../module/dbconnect.php';


try {
  $pdo = db();

  // --- PAGINATION ---
  $limit = 10; // 10 data per halaman
  $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
  if ($page < 1) $page = 1;

  $offset = ($page - 1) * $limit;

  // Hitung total data
  $totalStmt = $pdo->query("SELECT COUNT(*) FROM Event");
  $totalData = $totalStmt->fetchColumn();

  // Total halaman
  $totalPages = ceil($totalData / $limit);

  // Ambil data event sesuai halaman
  $stmt = $pdo->prepare("SELECT * FROM Event ORDER BY id_event ASC LIMIT :limit OFFSET :offset");
  $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
  $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
  $stmt->execute();
  $event = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
  die("Database error: " . $e->getMessage());
}
?>

<!--Modal-->
<?php if (isset($_GET['status']) && $_GET['status'] === 'updated'): ?>
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    Event berhasil di Update
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>

<?php if (isset($_GET['status']) && $_GET['status'] === 'deleted'): ?>
  <div class="modal fade show" id="deletedModal" tabindex="-1" aria-labelledby="deletedModalLabel" aria-modal="true" style="display:block;">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title" id="deletedModalLabel">Berhasil</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" onclick="window.location.href='dashboardEvent.php'"></button>
        </div>
        <div class="modal-body">
          Data Event berhasil di hapus
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" data-bs-dismiss="modal" onclick="window.location.href='dashboardEvent.php'">Tutup</button>
        </div>
      </div>
    </div>
  </div>
<?php endif; ?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Event</title>
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
    crossorigin="anonymous"></script>
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" />
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!--<link rel="stylesheet" href="css/style.css" />-->
  <link rel="icon" href="/../images/favicon-2.png" type="image/png" />
  <style>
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
  <?php require_once '../../tixbox/component/navbar.php' ?>


  <div class="container mt-5">
    <div>
      <h2>Dashbord Event</h2>
    </div>
    <div>
      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th>ID Event</th>
            <th>Nama Event</th>
            <th>Tempat</th>
            <th>Tanggal</th>
            <th>Waktu</th>
            <th>Kategori Event</th>
            <th>Deskripsi</th>
            <th>Jumlah Tiket</th>
            <th>Harga Tiket</th>
            <th>Nama Narahubung</th>
            <th>Email</th>
            <th>no HP</th>
            <th>Gambar</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($event) > 0): ?>
            <?php foreach ($event as $row): ?>
              <tr>
                <td><?= htmlspecialchars($row['id_event']) ?></td>
                <td><?= htmlspecialchars($row['nama_event']) ?></td>
                <td><?= htmlspecialchars($row['tempat']) ?></td>
                <td><?= htmlspecialchars($row['tanggal']) ?></td>
                <td><?= htmlspecialchars($row['waktu']) ?></td>
                <td><?= htmlspecialchars($row['kategori']) ?></td>
                <td class="deskripsi-col"><?= nl2br(htmlspecialchars($row['deskripsi'])) ?></td>
                <td> <?= htmlspecialchars($row['jumlah_tiket']) ?></td>
                <td><?= htmlspecialchars($row['harga_tiket']) ?></td>
                <td><?= htmlspecialchars($row['narahubung']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['nohp']) ?></td>
                <td><img src="../<?= htmlspecialchars($row['gambar']) ?>" alt="Gamabar Event" width="80"></td>
                <td>
                  <a href="editEvent.php?id_event=<?= $row['id_event'] ?>" class="btn btn-sm btn-warning">Edit</a>
                  <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal"
                    data-id="<?= $row['id_event'] ?>">Hapus</button>
                  <a href="print.php?id_event=<?= $row['id_event'] ?>" class="btn btn-sm btn-primary">Print</a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else : ?>
            <tr>
              <td colspan="13" class="text-center">Tidak ada data event</td>
            </tr>
          <?php endif; ?>
        </tbody>

        </tabe>
    </div>


  </div>

  <!--Modal Edit -->
  <?php if (isset($_GET['status']) && $_GET['status'] === 'updated'): ?>
    <div class="modal fade show" id="updatedModal" tabindex="-1" aria-labelledby="updatedModalLabel" aria-modal="true" style="display:block;">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header bg-success text-white">
            <h5 class="modal-title" id="updatedModalLabel">Berhasil</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"
              onclick="window.location.href='dashboardEvent.php'"></button>
          </div>
          <div class="modal-body">
            Data Event berhasil diupdate
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-primary" data-bs-dismiss="modal"
              onclick="window.location.href='dashboardEvent.php'">Tutup</button>
          </div>
        </div>
      </div>
    </div>
  <?php endif; ?>


  <!-- Modal Konfirmasi Delete -->
  <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <form id="deleteForm" method="POST" action="deleteEvent.php">
        <input type="hidden" name="id_event" id="deleteEvent" value="" />
        <div class="modal-content">
          <div class="modal-header bg-danger text-white">
            <h5 class="modal-title" id="confirmDeleteModalLabel">Konfirmasi Hapus Data</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            Apakah Anda yakin ingin menghapus data Event ini?
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-danger">Hapus</button>
          </div>
        </div>
      </form>
    </div>
  </div>







  <!--js hapus-->
  <script>
    var confirmDeleteModal = document.getElementById('confirmDeleteModal');
    confirmDeleteModal.addEventListener('show.bs.modal', function(event) {
      var button = event.relatedTarget;
      var idEvent = button.getAttribute('data-id');
      var input = confirmDeleteModal.querySelector('#deleteEvent');
      input.value = idEvent;
    });
  </script>

  <!--JS Load 2 detik ketika berhasil di edit-->
  <script>
    document.addEventListener("DOMContentLoaded", function() {
      const urlParams = new URLSearchParams(window.location.search);
      if (urlParams.get("status") === "updated") {
        setTimeout(() => {
          window.location.href = "dashboardEvent.php";
        }, 2000); // reload otomatis setelah 2 detik
      }
    });
  </script>

  <!-- Pagination -->
  <!-- Pagination -->
  <?php if ($totalPages > 1): ?>
    <nav aria-label="Page navigation example" class="mt-4 mb-5">
      <ul class="pagination justify-content-center">

        <!-- Previous -->
        <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
          <a class="page-link" href="?page=<?= $page - 1 ?>">Previous</a>
        </li>

        <!-- Nomor Halaman -->
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
          <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
            <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
          </li>
        <?php endfor; ?>

        <!-- Next -->
        <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
          <a class="page-link" href="?page=<?= $page + 1 ?>">Next</a>
        </li>

      </ul>
    </nav>
  <?php endif; ?>


  <!--Footer-->

</body>

</html>