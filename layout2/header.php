 <?php

 include 'data base.php';

 include 'config/app.php';
 
 ?>
 
 <!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJm7oYzFQp3b6xD5Vh0p0u0mLJ4C" crossorigin="anonymous">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.boostrap5.min.css">

    <style>
.dataTables_wrapper .dataTables_filter {
    float: right !important;
    text-align: right !important;
    margin-bottom: 15px;
}

.dataTables_wrapper .dataTables_filter label {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
}

.dataTables_wrapper .dataTables_filter input {
    width: 220px;
    padding: 8px;
    border-radius: 6px;
    border: 1px solid #ced4da;
    margin-left: 0 !important;
}
```
</style>

    <title><?= $title; ?></title>
  </head>
  <body>
    <div>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">CRUD</a><img src="image/rpl.png" height="50" width="80">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="index2.php">Barang</a>
        <li class="">
        <li class="nav-item">
          <a class="nav-link" href="siswa.php">Siswa</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="crud-modal.php">Modal</a>
        </li>
        </ul>
    </div>
  </div>
</nav>
