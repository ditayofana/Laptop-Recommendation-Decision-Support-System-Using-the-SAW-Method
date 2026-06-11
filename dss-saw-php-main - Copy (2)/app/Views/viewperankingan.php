<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Hasil Perankingan</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Perhitungan Perankingan</li>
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
                    <div class="card-body">
                        <p>[Note: B = Benefit, C = Cost]</p>
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nama Laptop</th>
                                    <th>C1 - Jenis Usaha [C]</th>
                                    <th>C2 - Jumlah Pekerja [B]</th>
                                    <th>C3 - Modal Usaha [B]</th>
                                    <th>C4 - Kriteria 4 [B]</th>
                                    <th>C5 - Kriteria 5 [B]</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                foreach ($perankingan as $row):
                                ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><?= $row['nama_laptop']; ?></td>
                                        <td><?= $row['C1']; ?></td>
                                        <td><?= $row['C2']; ?></td>
                                        <td><?= $row['C3']; ?></td>
                                        <td><?= $row['C4']; ?></td>
                                        <td><?= $row['C5']; ?></td>
                                        <td><?= $row['total']; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
