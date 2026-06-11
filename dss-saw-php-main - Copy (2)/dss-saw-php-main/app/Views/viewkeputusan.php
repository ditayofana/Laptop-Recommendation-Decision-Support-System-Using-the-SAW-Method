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
            <li class="breadcrumb-item active">Keputusan Hasil</li>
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

            <table id="example1" class="table table-bordered table-striped">
              <thead>
                <tr>
                  <th>No.</th>
                  <th>Nama Usaha</th>
                  <th>Hasil Nilai</th>
                  <th>Status Bantuan</th>
                </tr>
              </thead>
              <tbody>


                <?php
                $no = 0;
                foreach ($dataMb['all'] as $row) :
                  foreach ($dataMb['B1'] as $x) :
                    foreach ($dataMb['B2'] as $y) :
                      foreach ($dataMb['B3'] as $z) :
                        foreach ($dataMb['B4'] as $a) :
                          foreach ($dataMb['B5'] as $b) :
                            $no++;
                            foreach ($dataMb['maxmin'] as $rowx) :

                ?>
                              <tr>
                                <th> <?= $no; ?></th>
                                <td><?= $row->nama_usaha; ?></td>

                                <?php 
                                $jumlah = 
                                  round(($rowx->maxminK1 / $row->C1) * $x->nilai_kriteria, 3) + // C1 (Cost)
                                  round(($row->C2 / $rowx->maxminK2) * $y->nilai_kriteria, 3) + // C2 (Benefit)
                                  round(($row->C3 / $rowx->maxminK3) * $z->nilai_kriteria, 3) + // C3 (Benefit)
                                  round(($row->C4 / $rowx->maxminK4) * $a->nilai_kriteria, 3) + // C4 (Benefit)
                                  round(($row->C5 / $rowx->maxminK5) * $b->nilai_kriteria, 3);  // C5 (Benefit)
                                ?>
                                <td><?= $jumlah ?></td>
                                <td><?php if ($jumlah > 0.5) {
                                      echo "Mendapat Bantuan";
                                    } else {
                                      echo "Tidak Mendapat Bantuan";
                                    } ?></td>
                              </tr>
                <?php
                            endforeach;
                          endforeach;
                        endforeach;
                      endforeach;
                    endforeach;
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
<!-- /.content -->
</div>