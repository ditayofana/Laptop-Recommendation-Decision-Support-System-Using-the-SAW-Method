<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Data Laptop UMKM</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Data Laptop</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Daftar Laptop UMKM</h3>
                        </div>
                        <!-- /.card-header -->

                        <div class="card-body">
                            <p>
                                <button type="button" class="btn btn-success" onclick="window.location='<?php echo site_url('home/formtambah'); ?>'">Tambah Data Laptop</button>
                            </p>
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Nama Laptop</th>
                                        <th>Jenis Processor</th>
                                        <th>RAM</th>
                                        <th>Tipe Harddisk</th>
                                        <th>Kapasitas Harddisk</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 0;
                                    foreach ($dataMb as $row):
                                        $no++;
                                    ?>
                                    <tr>
                                        <td><?= $no; ?></td>
                                        <td><?= $row->nama_laptop; ?></td>
                                        <td><?= $row->jenis_processor; ?></td>
                                        <td><?= $row->RAM; ?></td>
                                        <td><?= $row->tipe_harddisk; ?></td>
                                        <td><?= $row->kapasitas_harddisk; ?></td>
                                        <td>
                                            <a href="/home/ubahdatalaptop/<?= $row->id_laptop; ?>" class="badge badge-primary">Edit</a>
                                            <a href="/home/deletelaptop/<?= $row->id_laptop; ?>" class="badge badge-danger">Hapus</a>
                                            <form action="/home/deletelaptop/<?= $row->id_laptop; ?>" method="post">
                                                <?= csrf_field(); ?>
                                                <input type="hidden" name="_method" value="DELETE">
                                            </form>
                                        </td>
                                    </tr>
                                    <?php
                                    endforeach;
                                    ?>
                                </tbody>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
                <!-- /.col -->
            </div>
            <!-- /.row -->
        </div>
        <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
</div>
