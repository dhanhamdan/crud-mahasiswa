<?php 
include "koneksi.php";

$query = mysqli_query($koneksi, "SELECT * FROM mahasiswa");
$mahasiswa = mysqli_fetch_all($query,MYSQLI_ASSOC);

// var_dump($mahasiswa);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>crud php mahasiswa</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
</head>
<body>

    <div class="container mt-3">
        <div class="text-center">
            <h1>CRUD DATA MAHASISWA</h1>
        </div>
        <br>

        <a href="" class="btn btn-warning" data-toggle="modal" data-target="#exampleModal">+ add mahasiswa</a>
        <br><br>
        <table class="table table-striped table-boredered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Nim</th>
                    <th>Jurusan</th>
                    <th>Email</th>
                    <th width="17%">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                foreach($mahasiswa as $m) :
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $m['nama']; ?></td>
                    <td><?= $m['nim']; ?></td>
                    <td><?= $m['jurusan']; ?></td>
                    <td><?= $m['email']; ?></td>
                    <td>
                        <a href="" class="btn btn-warning" data-toggle="modal" data-target="#updateModal<?= $no; ?>">update</a>
                        <a href="" class="btn btn-danger" data-toggle="modal" data-target="#deleteModal<?= $no; ?>">delete</a>
                    </td>
                </tr>

<!-- Modal update -->
<div class="modal fade" id="updateModal<?= $no; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form action="update_proses.php" method="post">
            <input type="hidden" name="id" value="<?= $m['id']; ?>">
            <div class="form-group">
                <label for="">Nama</label>
                <input type="text" name="nama" class="form-control" value="<?= $m['nama']; ?>">
            </div>
            <div class="form-group">
                <label for="">Nim</label>
                <input type="text" name="nim" class="form-control" value="<?= $m['nim']; ?>">
            </div>
            <div class="form-group">
                <label for="">Jurusan</label>
                <select name="jurusan" id="" class="form-control" value="<?= $m['jurusan']; ?>">
                    <option value="TI">Teknik Informatika</option>
                    <option value="TL">Teknik Lingkungan</option>
                    <option value="Teknik Industri">Teknik Industri</option>
                    <option value="HUKUM">Hukum</option>
                    <option value="Management">Mangement</option>
                </select>
            </div>
            <div class="form-group">
                <label for="">Email</label>
                <input type="text" name="email" class="form-control" value="<?= $m['email']; ?>">
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
            </div>
        </form>
      </div>
      
    </div>
  </div>
</div>



<!-- Modal add -->
<div class="modal fade" id="deleteModal<?= $no; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">

      <input type="hidden" name="id">

      Apakah anda yakin ingin hapus?

      <div class="modal-footer">
          <a href="delete_proses.php?id=<?= $m['id']; ?>" class="btn btn-danger">delete</a>
          <button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
      </div>
      </div>
      
    </div>
  </div>
</div>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    

<!-- Modal add -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form action="add_proses.php" method="post">
            <div class="form-group">
                <label for="">Nama</label>
                <input type="text" name="nama" class="form-control">
            </div>
            <div class="form-group">
                <label for="">Nim</label>
                <input type="text" name="nim" class="form-control">
            </div>
            <div class="form-group">
                <label for="">Jurusan</label>
                <select name="jurusan" id="" class="form-control">
                    <option value="TI">Teknik Informatika</option>
                    <option value="TL">Teknik Lingkungan</option>
                    <option value="Teknik Industri">Teknik Industri</option>
                    <option value="HUKUM">Hukum</option>
                    <option value="Management">Mangement</option>
                </select>
            </div>
            <div class="form-group">
                <label for="">Email</label>
                <input type="text" name="email" class="form-control">
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
            </div>
        </form>
      </div>
      
    </div>
  </div>
</div>




    
</body>
</html>