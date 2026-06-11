<?php 
namespace App\Models;
use CodeIgniter\Model;

class datanormalisasi_model extends Model
{
    
    protected $table = 'konversi_penilaian';
 
    function __construct()
    {
        $this->db = db_connect();
    }

       
    
    public function getDataNormalisasi()
    {
        // Ambil data dari tabel normalisasi
        return $this->findAll(); // Sesuaikan query dengan kebutuhan
    }

    function tampilnormalisasi()
    {
        // Mengambil nilai MIN dan MAX per kriteria berdasarkan kode_kriteria dan nilai_bobot
        $dataquery1 = $this->db->query("
            SELECT 
                MIN(CASE WHEN kode_kriteria = 'C1' THEN nilai_bobot END) AS minC1,
                MAX(CASE WHEN kode_kriteria = 'C2' THEN nilai_bobot END) AS maxC2,
                MAX(CASE WHEN kode_kriteria = 'C3' THEN nilai_bobot END) AS maxC3,
                MAX(CASE WHEN kode_kriteria = 'C4' THEN nilai_bobot END) AS maxC4,
                MAX(CASE WHEN kode_kriteria = 'C5' THEN nilai_bobot END) AS maxC5
            FROM konversi_penilaian
        ");
        $rdataquery1 = $dataquery1->getRow(); // Ambil satu baris hasil query untuk min/max

        // Mengambil data unik nama laptop dan nilai bobotnya untuk setiap kriteria
        // Tambahkan ORDER BY untuk mengurutkan berdasarkan nama_laptop
        $dataquery2 = $this->db->query("
    SELECT 
    nama_laptop,
    MAX(CASE WHEN kode_kriteria = 'C1' THEN nilai_bobot END) AS C1,
    MAX(CASE WHEN kode_kriteria = 'C2' THEN nilai_bobot END) AS C2,
    MAX(CASE WHEN kode_kriteria = 'C3' THEN nilai_bobot END) AS C3,
    MAX(CASE WHEN kode_kriteria = 'C4' THEN nilai_bobot END) AS C4,
    MAX(CASE WHEN kode_kriteria = 'C5' THEN nilai_bobot END) AS C5
FROM konversi_penilaian
GROUP BY nama_laptop;


        ");
        $rdataquery2 = $dataquery2->getResult();

        return [
            'maxmin' => $rdataquery1, // Data MIN/MAX per kriteria
            'all' => $rdataquery2     // Data unik nama laptop dan nilai bobotnya
        ];
   
    }
}
