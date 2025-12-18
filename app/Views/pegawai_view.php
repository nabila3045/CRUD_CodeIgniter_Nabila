<?php
$katakunci = $katakunci ?? '';
$nomor     = $nomor ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Pegawai</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
  <style>
    .container { max-width: 800px; margin-top: 20px; }
  </style>
</head>

<body>
  <div class="container">
    <div class="card">
      <div class="card-header bg-secondary text-white">
        Data Pegawai
      </div>

      <div class="card-body">

        <!-- FORM PENCARIAN -->
        <form action="" method="get">
          <div class="input-group mb-3">
            <input type="text"
                   class="form-control"
                   name="katakunci"
                   value="<?= esc($katakunci) ?>"
                   placeholder="Masukkan Kata Kunci">
            <button class="btn btn-outline-secondary" type="submit">Cari</button>
          </div>
        </form>

        <!-- Button trigger modal -->
        <button type="button"
                class="btn btn-primary btn-sm mb-3"
                data-bs-toggle="modal"
                data-bs-target="#exampleModal"
                onclick="tambah()">
          + Tambah Data Pegawai
        </button>

        <!-- Modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">

              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Form Pegawai</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>

              <div class="modal-body">

                <!-- KALAU ERROR -->
                <div class="alert alert-danger error" role="alert" style="display:none;"></div>
                <!-- KALAU SUKSES -->
                <div class="alert alert-primary sukses" role="alert" style="display:none;"></div>

                <!-- FORM INPUT DATA -->
                <input type="hidden" id="inputId" value="">

                <div class="mb-3 row">
                  <label for="inputNama" class="col-sm-2 col-form-label">Nama</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" id="inputNama">
                  </div>
                </div>

                <div class="mb-3 row">
                  <label for="inputEmail" class="col-sm-2 col-form-label">Email</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" id="inputEmail">
                  </div>
                </div>

                <div class="mb-3 row">
                  <label for="inputBidang" class="col-sm-2 col-form-label">Bidang</label>
                  <div class="col-sm-10">
                    <select id="inputBidang" class="form-select">
                      <option value="finance">Finance</option>
                      <option value="marketing">Marketing</option>
                      <option value="hr">HR</option>
                    </select>
                  </div>
                </div>

                <div class="mb-3 row">
                  <label for="inputAlamat" class="col-sm-2 col-form-label">Alamat</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" id="inputAlamat">
                  </div>
                </div>

              </div>

              <div class="modal-footer">
                <button type="button" class="btn btn-secondary tombol-tutup" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary" id="tombolSimpan">Simpan</button>
              </div>

            </div>
          </div>
        </div>
        <!-- /Modal -->

        <!-- TABEL -->
        <table class="table">
          <thead>
            <tr>
              <th>No</th>
              <th>Nama</th>
              <th>Email</th>
              <th>Bidang</th>
              <th>Alamat</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($dataPegawai as $v): ?>
              <?php $nomor++; ?>
              <tr>
                <td><?= $nomor ?></td>
                <td><?= esc($v['nama']) ?></td>
                <td><?= esc($v['email']) ?></td>
                <td><?= esc($v['bidang']) ?></td>
                <td><?= esc($v['alamat']) ?></td>
                <td>
                  <button type="button"
                          class="btn btn-warning btn-sm"
                          data-bs-toggle="modal"
                          data-bs-target="#exampleModal"
                          onclick="edit(<?= (int)$v['id'] ?>)">
                    Edit
                  </button>

                  <button type="button"
                          class="btn btn-danger btn-sm"
                          onclick="hapus(<?= (int)$v['id'] ?>)">
                    Delete
                  </button>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>

        <?php
          // pagination jadi bootstrap style
          $linkPagination = $pager->links();
          $linkPagination = str_replace('<li class="active">', '<li class="page-item active">', $linkPagination);
          $linkPagination = str_replace('<li>', '<li class="page-item">', $linkPagination);
          $linkPagination = str_replace('<a', '<a class="page-link"', $linkPagination);
          echo $linkPagination;
        ?>

      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"
          integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p"
          crossorigin="anonymous"></script>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"
          integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
          crossorigin="anonymous"></script>

<script>
  function bersihkan() {
    $('#inputId').val('');
    $('#inputNama').val('');
    $('#inputEmail').val('');
    $('#inputAlamat').val('');
    $('#inputBidang').val('finance');
  }

  function tambah() {
    $('.alert').hide();
    bersihkan();
  }

  // ✅ FIX DELETE: gabung url + id dengan benar
  function hapus(id) {
    if (confirm("Yakin akan melakukan proses delete?")) {
      window.location.href = "<?= site_url('pegawai/hapus') ?>/" + id;
    }
  }

  function edit(id) {
    $('.alert').hide();
    bersihkan();

    $.ajax({
      url: "<?= site_url('pegawai/edit') ?>/" + id,
      type: "GET",
      dataType: "json",
      success: function (obj) {
        if (obj && obj.id) {
          $('#inputId').val(obj.id);
          $('#inputNama').val(obj.nama);
          $('#inputEmail').val(obj.email);
          $('#inputBidang').val(obj.bidang);
          $('#inputAlamat').val(obj.alamat);
        }
      }
    });
  }

  $('.tombol-tutup').on('click', function () {
    if ($('.sukses').is(':visible')) {
      window.location.href = "<?= site_url('pegawai') ?>";
      return;
    }
    $('.alert').hide();
    bersihkan();
  });

  $('#tombolSimpan').on('click', function () {
    var id     = $('#inputId').val();
    var nama   = $('#inputNama').val();
    var email  = $('#inputEmail').val();
    var bidang = $('#inputBidang').val();
    var alamat = $('#inputAlamat').val();

    $.ajax({
      url: "<?= site_url('pegawai/simpan') ?>",
      type: "POST",
      dataType: "json",
      data: {
        id: id,
        nama: nama,
        email: email,
        bidang: bidang,
        alamat: alamat
      },
      success: function (obj) {
        if (obj.sukses === false) {
          $('.sukses').hide();
          $('.error').show().html(obj.error);
        } else {
          $('.error').hide();
          $('.sukses').show().html(obj.sukses);
        }
      }
    });
  });
</script>

</body>
</html>
