<?php 

namespace App\Models;

use CodeIgniter\Model;



class datakeputusan_model extends Model

{

    protected $table = 'konversi_penilaian';



    function __construct()

    {

        $this->db = db_connect();

    }



    function tampilkeputusan()

    {

        // Mengambil nilai maksimum atau minimum untuk kriteria

        $dataquery1 = $this->db->query("

            SELECT 

                MIN(C1) AS maxminK1, 

                MAX(C2) AS maxminK2, 

                MAX(C3) AS maxminK3,

                MAX(C4) AS maxminK4,

                MAX(C5) AS maxminK5

            FROM konversi_penilaian

        ");

        $rdataquery1 = $dataquery1->getResult();



        // Mengambil semua data dari tabel konversi_penilaian

        $dataquery2 = $this->db->query("SELECT * FROM konversi_penilaian");

        $rdataquery2 = $dataquery2->getResult();



        // Mengambil bobot untuk setiap kriteria

        $dataquery3 = $this->db->query("SELECT nilai_kriteria FROM data_kriteria WHERE kode_kriteria='C1'");

        $rdataquery3 = $dataquery3->getResult();

        $dataquery4 = $this->db->query("SELECT nilai_kriteria FROM data_kriteria WHERE kode_kriteria='C2'");

        $rdataquery4 = $dataquery4->getResult();

        $dataquery5 = $this->db->query("SELECT nilai_kriteria FROM data_kriteria WHERE kode_kriteria='C3'");

        $rdataquery5 = $dataquery5->getResult();

        $dataquery6 = $this->db->query("SELECT nilai_kriteria FROM data_kriteria WHERE kode_kriteria='C4'");

        $rdataquery6 = $dataquery6->getResult();

        $dataquery7 = $this->db->query("SELECT nilai_kriteria FROM data_kriteria WHERE kode_kriteria='C5'");

        $rdataquery7 = $dataquery7->getResult();

        

        return array(

            'maxmin' => $rdataquery1,

            'all' => $rdataquery2,

            'B1' => $rdataquery3,

            'B2' => $rdataquery4,

            'B3' => $rdataquery5,

            'B4' => $rdataquery6,

            'B5' => $rdataquery7

);

}

}