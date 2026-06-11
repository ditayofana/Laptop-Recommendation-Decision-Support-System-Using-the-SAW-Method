<?php

namespace App\Controllers;
use App\Models\namajenis_model;
use App\Models\dataumkm_model;
use App\Models\datakriteria_model;
use App\Models\databobot_model;
use App\Models\datakonversi_model;
use App\Models\datanormalisasi_model;
use App\Models\dataperankingan_model;
use App\Models\datakeputusan_model;


class Home extends BaseController
{
    public function index()
    {
        echo View('admin_header');
        echo View('admin_nav');
        echo View ('home'); 
        echo View('admin_footer');
     //   return $this->prosesPerankingan();
    }

    public function callviewjenisusaha()
    {
        $mb = new namajenis_model();
        $datamb = $mb->tampiljenis();
        $data = array('dataMb'=> $datamb,);

        echo View('admin_header');
        echo View('admin_nav');
        echo View ('viewjenisusaha',$data); 
        echo View('admin_footer');
    }
    // public function callviewdataumkm()
    // {
    //     $mb = new dataumkm_model();
    //     $datamb = $mb->tampildata();
    //     $data = array('dataMb'=> $datamb,);

    //     echo View('admin_header');
    //     echo View('admin_nav');
    //     echo View ('viewdataumkm',$data); 
    //     echo View('admin_footer');
    // }
    public function callviewdataumkm()
{
    $mb = new dataumkm_model();
    $datamb = $mb->tampildata();  // Mengambil data dari model
    $data = array('dataMb' => $datamb);  // Menyusun data untuk view

    echo View('admin_header');
    echo View('admin_nav');
    echo View('viewdataumkm', $data);  // Mengirim data ke view
    echo View('admin_footer');
}
// Di Controller
public function perhitungan()
{
    $model = new \App\Models\datakeputusan_model();
    $data['dataMb'] = $model->tampilkeputusan()['maxmin']; // Mengambil data maxmin
    return view('perhitungan_view', $data); // Ganti 'perhitungan_view' dengan nama view Anda
}

    public function callviewdatakriteria()
    {
        $mb = new datakriteria_model();
        $datamb = $mb->tampilkriteria();
        $data = array('dataMb'=> $datamb,);

        echo View('admin_header');
        echo View('admin_nav');
        echo View ('viewdatakriteria',$data); 
        echo View('admin_footer');
    }
    public function callviewdatabobot()
    {
        $mb = new databobot_model();
        $datamb = $mb->tampilbobot();
        $data = array('dataMb'=> $datamb,);

        echo View('admin_header');
        echo View('admin_nav');
        echo View ('viewdatabobot',$data); 
        echo View('admin_footer');
    }
// public function callviewhitung()
// {
//     // Memanggil model datakeputusan_model
//     $mb = new datakeputusan_model(); // Pastikan nama model sesuai
//     $datamb = $mb->tampilkeputusan(); // Memanggil fungsi tampilkeputusan di model

//     // Mengatur data untuk dikirim ke view
//     $data = array(
//         'dataMb' => $datamb, // Data hasil dari model
//     );

//     // Memuat view dengan data
//     echo View('admin_header');
//     echo View('admin_nav');
//     echo View('view_hitung', $data); 
//     echo View('admin_footer');
// }
  public function callviewhitung()
    {
        $mb = new datakonversi_model();
        $datamb = $mb->tampilminmax();
        $data = array('dataMb'=> $datamb,);

        echo View('admin_header');
        echo View('admin_nav');
        echo View ('view_hitung',$data); 
        echo View('admin_footer');
    }
    // public function callviewhitung()
    // {
    //     $mb = new datakonversi_model();
    //     $datamb = $mb->tampilminmax();
    //     $data = array('dataMb'=> $datamb,);

    //     echo View('admin_header');
    //     echo View('admin_nav');
    //     echo View ('view_hitung',$data); 
    //     echo View('admin_footer');
    // }
    // public function callviewnormalisasi()
    // {
        
    //     $mb = new datanormalisasi_model();
    //     $datamb = $mb->tampilnormalisasi();
    //     $data = array('dataMb'=> $datamb);

    //     echo View('admin_header');
    //     echo View('admin_nav');
    //     echo View ('viewnormalisasi',$data); 
    //     echo View('admin_footer');
    // }

// public function callviewnormalisasi()
// {
//     $mb = new datanormalisasi_model();
//     $datamb = $mb->tampilnormalisasi();

//     // Mengurutkan data berdasarkan nama laptop secara alfabet
//     usort($datamb['all'], function($a, $b) {
//         return strcmp($a->nama_laptop, $b->nama_laptop); // Urutkan berdasarkan nama laptop
//     });

//     $data = array('dataMb' => $datamb);

//     echo View('admin_header');
//     echo View('admin_nav');
//     echo View('viewnormalisasi', $data);
//     echo View('admin_footer');
// }

// public function callviewnormalisasi()
// {
    
//     $mb = new datanormalisasi_model();
//     $datamb = $mb->tampilnormalisasi();
//    // $data = array('dataMb'=> $datamb);

//      $data = [
//          'dataMb' => $datamb 
//      ];

//     // Memuat view dengan data
//     echo View('admin_header'); // Header view
//     echo View('admin_nav');    // Navigation view
//     echo View('viewnormalisasi', $data); // View untuk menampilkan data normalisasi
//     echo View('admin_footer'); // Footer view
// }


    public function callviewnormalisasi()
    {
        // Membuat objek dari model
        $mb = new datanormalisasi_model();
        
        // Mendapatkan data dari model
        $datamb = $mb->tampilnormalisasi();

        // Menyiapkan data untuk dikirim ke view
        $data = [
            'dataMb' => $datamb
        ];

        // Memanggil tampilan dengan data
        echo view('admin_header'); // Header view
        echo view('admin_nav');    // Navigation view
        echo view('viewnormalisasi', $data); // View untuk menampilkan data normalisasi
        echo view('admin_footer'); // Footer view
    }
// public function callviewranking()
// {
//     // // Initialize the model
//     // $mb = new dataperankingan_model();

//     // // Get the ranking data
//     // $datamb = $mb->tampilranking();

//     // // Prepare the data to pass to the view
//     // $data = [
//     //     'dataMb' => $datamb
//     // ];

//     // Load and render the views with the data
//     echo View('admin_header');
//     echo View('admin_nav');
//     echo View('viewperankingan', $data); 
//     echo View('admin_footer');
// }
    public function callviewranking()
    {
        $model = new dataperankingan_model();

        // Ambil data perankingan
        $data['perankingan'] = $model->perhitunganPerankingan();

        // Load dan render view dengan data
        echo view('admin_header');
        echo view('admin_nav');
        echo view('viewperankingan', $data);
        echo view('admin_footer');
    }
    

    public function callviewkeputusan()
    {
        $mb = new datakeputusan_model();
        $datamb = $mb->tampilkeputusan();
        $data = array('dataMb'=> $datamb);

        echo View('admin_header');
        echo View('admin_nav');
        echo View ('viewkeputusan',$data); 
        echo View('admin_footer');
    }

public function formtambah()
{
    echo view('admin_header');
    echo view('admin_nav');
    echo view('formtambah'); // Memanggil file view formtambah.php
    echo view('admin_footer');
}
public function simpan()
{
    // Pastikan koneksi database telah diinisialisasi
    $db = \Config\Database::connect();

    // Ambil data dari input form
    $data = [
        'nama_laptop' => $this->request->getPost('nama_laptop'),
        'jenis_processor' => $this->request->getPost('jenis_processor'),
        'RAM' => $this->request->getPost('RAM'),
        'tipe_harddisk' => $this->request->getPost('tipe_harddisk'),
        'kapasitas_harddisk' => $this->request->getPost('kapasitas_harddisk'),
    ];

    // Insert data ke tabel data_umkm
    $db->table('data_umkm')->insert($data);

    // Redirect ke halaman callviewdataumkm setelah data disimpan
return redirect()->to('/home/callviewdataumkm')->with('message', 'Data berhasil disimpan!')->send();

}

public function ubahdataumkm($id)
{
    // Load the model
    $mb = new dataumkm_model();
    
    // Fetch the data based on the provided id
    $dataumkm = $mb->find($id);

    // Check if the data exists
    if (!$dataumkm) {
        // Redirect if no data found
        return redirect()->to('/home/callviewdataumkm')->with('error', 'Data tidak ditemukan!');
    }

    // Pass the data to the view
    $data = ['dataUmkm' => $dataumkm];

    echo view('admin_header');
    echo view('admin_nav');
    echo view('ubahdataumkm', $data);  
    echo view('admin_footer');
}


public function update($id)
{
    // Load the dataumkm model
    $mb = new dataumkm_model();

    // Get the form data
    $data = [
        'nama_usaha' => $this->request->getPost('nama_usaha'),
        'nama_pimpinan' => $this->request->getPost('nama_pimpinan'),
        'jalan' => $this->request->getPost('jalan'),
        'desa' => $this->request->getPost('desa'),
        'kecamatan' => $this->request->getPost('kecamatan'),
    ];

    // Validate the form data
    if (!$this->validate([
        'nama_usaha' => 'required',
        'nama_pimpinan' => 'required',
        'jalan' => 'required',
        'desa' => 'required',
        'kecamatan' => 'required',
    ])) {
        // If validation fails, send back to form with errors
        return redirect()->back()->withInput()->with('error', 'Semua kolom harus diisi!');
    }

    // Update the data in the database
    $update = $this->db->table('data_umkm')->where('id_umkm', $id)->update($data);

    if ($update) {
        // Redirect with success message
        return redirect()->to('/home/callviewdataumkm')->with('message', 'Data berhasil diubah!');
    } else {
        // Redirect with failure message
        return redirect()->to('/home/callviewdataumkm')->with('error', 'Gagal mengubah data!');
    }
}
}
// }