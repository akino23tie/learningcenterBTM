<?php
defined('BASEPATH') OR exit('No direct script access allowed');
header('Access-Control-Allow-Origin: *');
class Materi extends CI_Controller {

    public function __construct() {
		parent::__construct();
		$this->load->model('Materi_model');
header('Access-Control-Allow-Origin: *');
    header("Access-Control-Allow-Headers: X-API-KEY, Origin, X-Requested-With, Content-Type, Accept, Access-Control-Request-Method");
    header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");	}
	
    public function materi(){
        $idPegawai = $this->session->userdata('user_id');
        $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
        $data['pegawai'] = $query->row_array();
		$materi = $this->input->get('kategori_kelas');
		$data['videos'] = $this->Materi_model->getVideos($materi);
        $data['pdfs'] = $this->Materi_model->getPdf($materi);
        $data['materi'] = $this->Materi_model->getPostTest($materi);
		// Query untuk mengambil data notifikasi
		$notifikasi = $this->db->query('SELECT * FROM notifikasi WHERE id_pegawai = ? AND status = ?', array($idPegawai, "0"))->result_array();
    	$data['notifikasi'] = $notifikasi;
		$data['jumlah_notifikasi'] = count($notifikasi);
        $this->load->view('layout/karyawan_header', $data);
		$this->load->view('karyawan/materi_karyawan', $data);
		
	}
    public function materi_disiplin()
	{
		$data['videos'] = $this->Materi_model->getVideos('kedisiplinan');
        $data['pdfs'] = $this->Materi_model->getPdf('kedisiplinan');
        $this->load->view('layout/karyawan_header');
		$this->load->view('materi/materi_disiplin', $data);
	}

	public function getMateri_disiplin()
    {
       // Load data from 'Materi_model'
	   $data['videos'] = $this->Materi_model->getVideos('kedisiplinan');
        $data['pdfs'] = $this->Materi_model->getPdf('kedisiplinan');

	   // Load view
	//    $this->load->view('materi/materi_disiplin', $data);
    }
	

	public function materi_kepemimpinan()
	{
        $this->load->view('layout/karyawan_header');
		$this->load->view('materi/materi_kepemimpinan');
	}

    public function materi_keahlian()
	{
        $this->load->view('layout/karyawan_header');
		$this->load->view('materi/materi_keahlian');
	}

    public function materi_akhlak()
	{
        $this->load->view('layout/karyawan_header');
		$this->load->view('materi/materi_akhlak');
	}

	public function nilai()
	{
		$idPegawai = $this->session->userdata('user_id');
        $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
        $data['pegawai'] = $query->row_array();
        $notifikasi = $this->db->query('SELECT * FROM notifikasi WHERE id_pegawai = ? AND status = ?', array($idPegawai, "0"))->result_array();
    	$data['notifikasi'] = $notifikasi;
		$data['jumlah_notifikasi'] = count($notifikasi);
        $this->load->view('layout/karyawan_header', $data);
		$this->load->view('karyawan/vw_nilai');
	}
public function postNilai() {
    // Ambil data dari AJAX
    $percentage = $this->input->post('percentage');
    $id_materi = $this->input->post('id_materi');

    // // Dapatkan data lain seperti id_pegawai, tgl_input sesuai dengan kebutuhan aplikasi Anda
    $id_pegawai = $this->session->userdata('user_id'); // Contoh mengambil dari sesi
    $tgl_input = date('Y-m-d H:i:s'); // Contoh mengambil tanggal saat ini

    // Mengambil data materi dari database
    $this->db->where('id_materi',  $id_materi);
    $query = $this->db->get('materi');

    if ($query->num_rows() > 0) {
        $dataPertama = $query->row();
        $nama_materi = $dataPertama->judul;
        // // Buat deskripsi notifikasi
        $deskripsi = "Anda telah menyelesaikan materi " . $nama_materi . " dengan nilai " . $percentage;
        $kkm = $this->db->query('SELECT kkm FROM materi WHERE id_materi = ?', $id_posttest);
		$result = $kkm->row_array();  // Pastikan menambahkan tanda kurung untuk memanggil metode row_array()
		$kkm_value = $result['kkm'];  // Mengakses nilai 'kkm' dari hasil query
		$status;
        // Hitung nilai berdasarkan jawaban
		if($kkm_value == null){
			$kkm_value = 0;
		}
		if($kkm_value <= $percentage){
			$status = "Lulus";
		}
		if($kkm_value >= $percentage){
			$status = "Tidak Lulus";
		}
        // // Panggil model untuk menyimpan data
        $this->load->model('Materi_model');
        $this->Materi_model->simpan_notif($id_pegawai, $deskripsi);
        $this->Materi_model->tambahNilai($id_pegawai, $id_materi, $tgl_input, $percentage,$status);

        // Berikan respon sukses
        echo json_encode(['status' => 'success']);
    } else {
        // Jika materi tidak ditemukan
        echo json_encode(['status' => 'error', 'message' => 'Materi tidak ditemukan.']);
    }
}

	
}
