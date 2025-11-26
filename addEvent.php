<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Event</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
    crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
    crossorigin="anonymous"></script>
  <link rel="stylesheet" href="css/style.css">
  <link rel="icon" href="images/favicon-2.png" type="image/png" />
  <style>
    /* Preview Image Styling */
    .upload-area {
      position: relative;
      cursor: pointer;
      border: 2px dashed #ced4da;
      border-radius: 8px;
      padding: 1.5rem;
      text-align: center;
      transition: border-color 0.3s ease;
      background-color: #f8f9fa;
      min-height: 200px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
    }

    .upload-area:hover {
      border-color: #0d6efd;
      background-color: #e9f0ff;
    }

    .upload-area input[type="file"] {
      display: none;
    }

    .preview-img {
      max-width: 100%;
      max-height: 180px;
      border-radius: 8px;
      display: none;
      object-fit: contain;
      margin-bottom: 0.5rem;
    }
  </style>
</head>

<body class="bg-light">
  <?php require_once 'component/navbar.php' ?>


  <div class="container mt-5 mb-5">
    <div class="card shadow p-4">
      <h3 class="text-center mb-4">Tambah Event Baru</h3>

      <form id="formAddEvent" action="module/crud/prosesAddEvent.php" method="POST" enctype="multipart/form-data">
        <!-- Upload Gambar -->
        <div class="upload-area mb-3" onclick="document.getElementById('gambar').click();">
          <img id="preview" class="preview-img" alt="Preview">
          <p id="upload-text" class="text-secondary">UPLOAD GAMBAR<br><span style="font-size:2em;">+</span></p>
          <input type="file" name="gambar" id="gambar" accept="image/*" onchange="previewImage(event)">

        </div>

        <!-- Informasi Event -->
        <div class="mb-3">
          <label class="form-label">Nama Event *</label>
          <input type="text" name="nama_event" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Tempat * </label>
          <input type="text" name="tempat" class="form-control" required>
        </div>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" required>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Waktu</label>
            <input type="time" name="waktu" class="form-control" required>
          </div>
        </div>

        <!-- Kategori dan Deskripsi -->
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Kategori Event *</label>
            <input type="text" name="kategori" class="form-control" placeholder="Contoh: Musik, Seminar, Olahraga" required>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="2"></textarea>
          </div>
        </div>
        <!-- Pilihan Kategori Tiket -->
        <div class="mb-3">
          <label class="form-label">Kategori Tiket *</label>
          <select name="kategori_tiket" id="kategoriTiket" class="form-select" required>
            <option value="">-- Pilih Kategori --</option>
            <option value="gratis">Tiket Gratis</option>
            <option value="berbayar">Tiket Berbayar</option>
          </select>
        </div>

        <!-- Tombol buka modal -->
        <div id="berbayarSection" class="mb-3" style="display:none;">
          <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalTiket">
            Atur Detail Tiket
          </button>
        </div>

        <!-- Modal Tiket Berbayar -->
        <div class="modal fade" id="modalTiket" tabindex="-1" aria-labelledby="modalTiketLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Atur Tiket Berbayar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>

              <!-- Tab Navigasi -->
              <ul class="nav nav-tabs" id="tiketTab" role="tablist">
                <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="detail-tab" data-bs-toggle="tab" data-bs-target="#detail" type="button" role="tab">DETAIL TIKET</button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="tanggal-tab" data-bs-toggle="tab" data-bs-target="#tanggal" type="button" role="tab">TANGGAL PENJUALAN</button>
                </li>
              </ul>

              <div class="tab-content p-3">
                <!-- Tab 1: Detail Tiket -->
                <div class="tab-pane fade show active" id="detail" role="tabpanel">
                  <div class="mb-3">
                    <label class="form-label">Nama Tiket *</label>
                    <input type="text" name="nama_tiket" class="form-control" placeholder="Contoh: VIP, Reguler">
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Jumlah Tiket *</label>
                    <input type="number" name="jumlah_tiket" class="form-control" min="1" max="10000">
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Harga *</label>
                    <!-- <input type="text" name="harga_tiket" class="form-control" placeholder="Contoh: Rp50.000"> -->
                    <input type="text" id="hargaTiketFormat2" class="form-control" name="harga_tiket_otomatis" placeholder="Contoh: 500.000,00">
                    <input type="hidden" id="hiddenHargaTiket2">
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Deskripsi Tiket</label>
                    <textarea name="deskripsi_tiket" class="form-control" rows="2"></textarea>
                  </div>
                </div>

                <!-- Tab 2: Tanggal Penjualan -->
                <div class="tab-pane fade" id="tanggal" role="tabpanel">
                  <div class="row">
                    <div class="col-md-6 mb-3">
                      <label class="form-label">Tanggal Mulai Penjualan *</label>
                      <input type="date" name="tanggal_mulai" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                      <label class="form-label">Tanggal Berakhir Penjualan *</label>
                      <input type="date" name="tanggal_akhir" class="form-control">
                    </div>
                  </div>
                </div>
              </div>

              <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Simpan</button>
              </div>
            </div>
          </div>
        </div>


        <hr>

        <!-- Info Kontak -->
        <div class="mb-3">
          <label class="form-label">Nama Narahubung</label>
          <input type="text" name="narahubung" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">No HP</label>
          <input type="text" name="nohp" class="form-control" required>
        </div>

        <input type="hidden" name="nama_tiket" id="hiddenNamaTiket">
        <input type="hidden" name="jumlah_tiket" id="hiddenJumlahTiket">
        <input type="hidden" name="harga_tiket" id="hiddenHargaFinal">

        <div class="text-center">
          <button type="submit" class="btn btn-primary px-5">Buat Event</button>
        </div>

      </form>
    </div>
  </div>

  <!-- Modal Tiket Berbayar Otomatis -->
  <div class="modal fade" id="modalTiketOtomatis" tabindex="-1" aria-labelledby="modalTiketOtomatisLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header border-0">
          <h5 class="modal-title fw-bold">Detail Tiket Berbayar</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Nama Tiket *</label>
            <input type="text" id="namaTiket" class="form-control" placeholder="Contoh: VIP, Reguler" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Jumlah Tiket *</label>
            <input type="number" id="jumlahTiket" class="form-control" min="1" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Harga Tiket *</label>
            <!-- <input type="number" id="hargaTiket" class="form-control" min="0" required> -->
            <input type="text" id="hargaTiketFormat1" class="form-control" placeholder="Contoh: 500.000,00" required>
            <input type="hidden" id="hiddenHargaTiket1">

          </div>
        </div>
        <div class="modal-footer border-0">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="button" class="btn btn-primary" id="simpanTiketBtn" data-bs-dismiss="modal">Simpan</button>
        </div>
      </div>
    </div>
  </div>

  <!--Image script-->
  <script>
    function previewImage(event) {
      const input = event.target;
      const preview = document.getElementById('preview');
      const uploadText = document.getElementById('upload-text');

      const file = input.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
          preview.src = e.target.result;
          preview.style.display = 'block';
          uploadText.style.display = 'none';
        }
        reader.readAsDataURL(file);
      }
    }
  </script>

  <!--Konvert Format Rupiah-->
  <script>
    // Helpers: format rupiah (display) and convert to decimal string with 2 decimals
    function formatThousandsOnly(value) {
      // input: string containing digits
      value = value.replace(/[^\d]/g, "");
      if (value === "") return "";
      // add thousands separator
      return value.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    function toDecimal2FromFormatted(formatted) {
      if (!formatted) return "";
      const plain = formatted.replace(/\./g, "");
      const num = parseFloat(plain);
      if (isNaN(num)) return "";
      // ensure 2 decimals
      return num.toFixed(2);
    }

    // format listeners for both modal inputs
    const f1 = document.getElementById('hargaTiketFormat1');
    const f2 = document.getElementById('hargaTiketFormat2');
    if (f1) {
      f1.addEventListener('input', function() {
        const formatted = formatThousandsOnly(this.value);
        this.value = formatted;
        document.getElementById('hiddenHargaTiket1').value = formatted.replace(/\./g, "");
      });
    }
    if (f2) {
      f2.addEventListener('input', function() {
        const formatted = formatThousandsOnly(this.value);
        this.value = formatted;
        document.getElementById('hiddenHargaTiket2').value = formatted.replace(/\./g, "");
      });
    }
  </script>

  <script>
    const kategoriTiket = document.getElementById('kategoriTiket');
    const modalTiket = new bootstrap.Modal(document.getElementById('modalTiketOtomatis'));

    // Input modal
    const namaTiketInput = document.getElementById('namaTiket');
    const jumlahTiketInput = document.getElementById('jumlahTiket');
    // const hargaTiketInput = document.getElementById('hargaTiket');

    // Hidden input di form utama
    const hiddenNamaTiket = document.getElementById('hiddenNamaTiket');
    const hiddenJumlahTiket = document.getElementById('hiddenJumlahTiket');
    const hiddenHargaTiket = document.getElementById('hiddenHargaFinal');

    // Tampilkan modal otomatis saat pilih berbayar
    kategoriTiket.addEventListener('change', function() {
      if (this.value === 'berbayar') {
        modalTiket.show();
      } else {
        // Reset data tiket jika user pilih gratis
        namaTiketInput.value = '';
        jumlahTiketInput.value = '';
        hargaTiketInput.value = '';
        hiddenNamaTiket.value = '';
        hiddenJumlahTiket.value = '';
        hiddenHargaTiket.value = '';
      }
    });

    // Saat tombol "Simpan" di modal diklik
    document.getElementById('simpanTiketBtn').addEventListener('click', function() {
      // Ambil nilai harga dari modal 1 (format)
      let hargaFinal = document.getElementById("hiddenHargaTiket1").value;

      document.getElementById('hiddenNamaTiket').value = namaTiketInput.value;
      document.getElementById('hiddenJumlahTiket').value = jumlahTiketInput.value;

      // PENTING → simpan harga ke hidden utama
      document.getElementById('hiddenHargaFinal').value = hargaFinal;

      console.log("Harga disimpan:", hargaFinal);

    });
  </script>


  <!--Gambar-->
  <script>
    document.querySelector('form').addEventListener('submit', function(e) {
      const gambar = document.getElementById('gambar');
      if (!gambar.files.length) {
        e.preventDefault();
        alert('Silakan unggah gambar terlebih dahulu.');
        return false;
      }
    });
  </script>

  <!--Scrip Format Rupiah -->
  <script>
    function formatRupiah(value) {
      value = value.replace(/[^\d]/g, "");
      return value.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    // Modal 1
    document.getElementById('hargaTiketFormat1').addEventListener('input', function() {
      let formatted = formatRupiah(this.value);
      this.value = formatted;
      document.getElementById('hiddenHargaTiket1').value = formatted.replace(/\./g, "");
    });

    // Modal 2
    document.getElementById('hargaTiketFormat2').addEventListener('input', function() {
      let formatted = formatRupiah(this.value);
      this.value = formatted;
      document.getElementById('hiddenHargaTiket2').value = formatted.replace(/\./g, "");
    });
  </script>
  <script>
    document.getElementById("formAddEvent").addEventListener("submit", function() {
      document.getElementById("testHarga").innerText =
        document.getElementById("hiddenHargaFinal").value;
    });
  </script>
</body>

</html>