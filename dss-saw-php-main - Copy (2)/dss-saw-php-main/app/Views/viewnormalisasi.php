<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Hasil Matriks Normalisasi</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Perhitungan Normalisasi</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
       
            <!-- Hitung NORMALISASI -->
            <div class="card-body">   
           <p>[Note:  B = Benefit
                    C = Cost]</p>
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                  <th>No.</th>
                  <th>Nama Usaha</th>
                    <th>N1 - Jenis Usaha [C]</th>
                    <th>N2 - Jumlah Pekerja [B]</th>
                    <th>N3 - Modal Usaha [B]</th>
                    <th>N4 - Kriteria 4 [B]</th>
                    <th>N5 - Kriteria 5 [B]</th>
                  </tr>
                  </thead>
                  <tbody>
                 
                   <?php
                  $no = 0;
                  foreach ($dataMb['all'] as $row):
                    $no++;
                    foreach ($dataMb['maxmin'] as $rowx):
                    ?>
                    <tr>
                      <th><?= $no; ?></th>
                      <td><?= $row->nama_usaha; ?></td>
                      <!-- C1 dihitung sebagai Cost (min) -->
                      <td><?= $rowx->maxminK1 ?>/<?= $row->C1 ?> = <?= round($rowx->maxminK1 / $row->C1, 2) ?></td>
                      <!-- C2 dihitung sebagai Benefit (max) -->
                      <td><?= $row->C2 ?>/<?= $rowx->maxminK2 ?> = <?= round($row->C2 / $rowx->maxminK2, 2) ?></td>
                      <!-- C3 dihitung sebagai Benefit (max) -->
                      <td><?= $row->C3 ?>/<?= $rowx->maxminK3 ?> = <?= round($row->C3 / $rowx->maxminK3, 2) ?></td>
                      <!-- C4 dihitung sebagai Benefit (max) -->
                      <td><?= $row->C4 ?>/<?= $rowx->maxminK4 ?> = <?= round($row->C4 / $rowx->maxminK4, 2) ?></td>
                      <!-- C5 dihitung sebagai Benefit (max) -->
                      <td><?= $row->C5 ?>/<?= $rowx->maxminK5 ?> = <?= round($row->C5 / $rowx->maxminK5, 2) ?></td>
                    </tr>
                    <?php
                    endforeach;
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
