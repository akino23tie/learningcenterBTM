<?php
defined('BASEPATH') OR exit('No direct script access allowed');
header('Access-Control-Allow-Origin: *');
class Karyawan extends CI_Controller {

    public function __construct() {
		parent::__construct();
		$this->load->model('Karyawan_model');
	header('Access-Control-Allow-Origin: *');
    header("Access-Control-Allow-Headers: X-API-KEY, Origin, X-Requested-With, Content-Type, Accept, Access-Control-Request-Method");
    header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");	}

	public function dashboard_k()
	{
		$idPegawai = $this->session->userdata('user_id');
		$notifikasi = $this->db->query('SELECT * FROM notifikasi WHERE id_pegawai = ? AND status = ?', array($idPegawai, "0"))->result_array();
    	$data['notifikasi'] = $notifikasi;
		$data['jumlah_notifikasi'] = count($notifikasi);
        $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
        $data['pegawai'] = $query->row_array();
        $this->load->view('layout/karyawan_header', $data);
		$this->load->view('karyawan/dashboard_karyawan');
	}

    public function kelas_k()
	{
		$idPegawai = $this->session->userdata('user_id');
        $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
        $data['pegawai'] = $query->row_array();
        $this->load->view('layout/karyawan_header', $data);
		$this->load->view('karyawan/kelas_karyawan');
	}

	public function kelas_materi()
	{
		$idPegawai = $this->session->userdata('user_id');
		$notifikasi = $this->db->query('SELECT * FROM notifikasi WHERE id_pegawai = ? AND status = ?', array($idPegawai, "0"))->result_array();
        $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
        $data['pegawai'] = $query->row_array();
    	$data['notifikasi'] = $notifikasi;
		$data['jumlah_notifikasi'] = count($notifikasi);
        $data['kelas_materi'] = $this->Karyawan_model->get_all_kelas();
        $this->load->view('layout/karyawan_header', $data);
		$this->load->view('karyawan/kelas_karyawan', $data);
	}

	public function notif_k()
	{
		$idPegawai = $this->session->userdata('user_id');
		
		// Query untuk mengambil data pegawai
		$query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
		$data['pegawai'] = $query->row_array();
		
		// Query untuk mengambil data notifikasi
		$notifikasi = $this->db->query('SELECT * FROM notifikasi WHERE id_pegawai = ? AND status = ?', array($idPegawai, "0"))->result_array();
    	$data['notifikasi'] = $notifikasi;
		$data['jumlah_notifikasi'] = count($notifikasi);
		$this->load->view('layout/karyawan_header', $data);
		$this->load->view('karyawan/notif_karyawan');
	}

    public function artikel_k()
	{
        $this->load->view('layout/karyawan_header', $data);
		$this->load->view('karyawan/artikel_karyawan');
	}

    public function pencapaian_k()
	{
		$idPegawai = $this->session->userdata('user_id');
        $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
        $data['pegawai'] = $query->row_array();
        $this->load->view('layout/karyawan_header', $data);
		$this->load->view('karyawan/pencapaian_karyawan');
	}

	// public function nilai_k()
	// {
	// 	$idPegawai = $this->session->userdata('user_id');
    //     $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
    //     $data['pegawai'] = $query->row_array();
    //     $this->load->view('layout/karyawan_header', $data);
	// 	$this->load->view('karyawan/nilai_karyawan');
	// }

	public function nilai_k()
	{
		$idPegawai = $this->session->userdata('user_id');
        $notifikasi = $this->db->query('SELECT * FROM notifikasi WHERE id_pegawai = ? AND status = ?', array($idPegawai, "0"))->result_array();
    	$data['notifikasi'] = $notifikasi;
		$data['jumlah_notifikasi'] = count($notifikasi);
		
		$idPegawai = $this->session->userdata('user_id');
		
		// Mengambil data pegawai
		// $data['pegawai'] = $this->db->get_where('pegawai', ['id_pegawai' => $idPegawai])->row_array();
		
		// Mengambil data nilai
		$data['nilai'] = $this->db->select('nilai.*, materi.*')
		->from('nilai')
		->join('materi', 'nilai.id_materi = materi.id_materi')
		->where('nilai.id_pegawai', $idPegawai)
		->get()
		->result_array();
		$queryNamaKelas = $this->db->query('SELECT * FROM kelas');
		$dataNamaKelas = $queryNamaKelas->result_array();
		
		$queryNilaiRataRataKelas = $this->db->query('SELECT m.kategori_kelas, AVG(n.nilai) AS rata_rata_nilai FROM materi m JOIN nilai n ON m.id_materi = n.id_materi WHERE n.id_pegawai = ? GROUP BY m.kategori_kelas' , array($idPegawai));
		$dataNilaiRataRataKelas = $queryNilaiRataRataKelas->result_array();
		$data['dataNilaiRataRataKelas'] = $dataNilaiRataRataKelas;
		$data['dataKelas'] = $dataNamaKelas;
		// var_dump($data);
		// Memuat tampilan dengan data yang diambil
        $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
        $data['pegawai'] = $query->row_array();
		$this->load->view('layout/karyawan_header', $data);
		$this->load->view('karyawan/nilai_karyawan', $data);
	}

	public function berita_k()
	{
		$idPegawai = $this->session->userdata('user_id');
        $notifikasi = $this->db->query('SELECT * FROM notifikasi WHERE id_pegawai = ? AND status = ?', array($idPegawai, "0"))->result_array();
    	$data['notifikasi'] = $notifikasi;
		$data['jumlah_notifikasi'] = count($notifikasi);

		$data['berita'] = $this->Karyawan_model->get_all_berita();
		$idPegawai = $this->session->userdata('user_id');
        $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
        $data['pegawai'] = $query->row_array();
        $this->load->view('layout/karyawan_header', $data);
		$this->load->view('karyawan/berita_karyawan', $data);
	}

	// public function posttest_k()
	// {
	// 	$idPegawai = $this->session->userdata('user_id');
    //     $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
    //     $data['pegawai'] = $query->row_array();
    //     $this->load->view('layout/karyawan_header', $data);
	// 	$this->load->view('karyawan/posttest_karyawan');
	// }

	public function sertif_k()
	{
		$idPegawai = $this->session->userdata('user_id');
        $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
        $data['pegawai'] = $query->row_array();
        $this->load->view('layout/karyawan_header', $data);
		$this->load->view('karyawan/sertifikat_karyawan');
	}

	public function posttest_k() {
		$idPegawai = $this->session->userdata('user_id');
        $notifikasi = $this->db->query('SELECT * FROM notifikasi WHERE id_pegawai = ? AND status = ?', array($idPegawai, "0"))->result_array();
    	$data['notifikasi'] = $notifikasi;
		$data['jumlah_notifikasi'] = count($notifikasi);
		$idPegawai = $this->session->userdata('user_id');
		$id_postTest = $this->input->get('id_postTest');

		$checkSudahMengerjakanSoal = $this->db->query('SELECT * FROM nilai WHERE id_pegawai = ? AND id_materi= ?' , array($idPegawai,$id_postTest));
		$data['checkSudahMengerjakanSoal'] = $checkSudahMengerjakanSoal->result();

			$data['materi_id'] = $id_postTest;
			$query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
			$data['pegawai'] = $query->row_array();
			$data['user_name'] = $data['pegawai']['nama'];
			
			$soal_query = $this->db->query('SELECT * FROM post_test WHERE materi_id = ?  ORDER BY id_posttest',$id_postTest);
			$data['soal'] = $soal_query->result_array();
			
			// Ambil opsi A jawaban dari database
			$opsi_query = $this->db->query('SELECT * FROM post_test WHERE materi_id = ?  ORDER BY id_posttest, option_a',$id_postTest);
			$data['opsi'] = $opsi_query->result_array();
	
			// Ambil opsi B jawaban dari database
			$opsi_query = $this->db->query('SELECT * FROM post_test WHERE materi_id = ? ORDER BY id_posttest, option_b',$id_postTest);
			$data['opsi'] = $opsi_query->result_array();
	
			// Ambil opsi C jawaban dari database
			$opsi_query = $this->db->query('SELECT * FROM post_test WHERE materi_id = ? ORDER BY id_posttest, option_c',$id_postTest);
			$data['opsi'] = $opsi_query->result_array();
			
			$this->load->view('layout/karyawan_header', $data);
			$this->load->view('karyawan/posttest_karyawan', $data);
		
	}

	// public function posttest_k() {

	// 	$idPegawai = $this->session->userdata('user_id');
	// 	$id_postTest = $this->input->get('id_postTest');
		
	// 	// Ambil data pegawai berdasarkan id
	// 	$query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
	// 	$data['pegawai'] = $query->row_array();
		
	// 	// Ambil soal post-test berdasarkan materi_id
	// 	$soal_query = $this->db->query('SELECT * FROM post_test WHERE materi_id = ? ORDER BY id_posttest', array($id_postTest));
	// 	$data['soal'] = $soal_query->result_array();
		
	// 	// Ambil opsi jawaban dari database
	// 	$opsi_query = $this->db->query('SELECT * FROM post_test_options WHERE materi_id = ? ORDER BY id_posttest', array($id_postTest));
	// 	$data['opsi'] = $opsi_query->result_array();
	
	// 	// Mengambil nama pegawai
	// 	$data['user_name'] = $data['pegawai']['nama']; // Pastikan 'nama' adalah nama kolom di tabel 'pegawai'
		
	// 	// Load view
	// 	$this->load->view('layout/karyawan_header', $data);
	// 	$this->load->view('karyawan/posttest_karyawan', $data);
	// }
	

	public function simpan_soal() {
        $post_data = $this->input->post();

        $jawaban_data = [];
		$id_posttest;
        foreach ($post_data as $key => $value) {
            if (strpos($key, 'jawaban_') === 0) {
                $id_posttest = str_replace('jawaban_', '', $key);
                $jawaban_data[] = [
                    'id_posttest' => $id_posttest,
                    'jawaban' => $value,
                    'id_user' => $this->session->userdata('id_pegawai') // Asumsikan session user id tersimpan di 'id_pegawai'
                ];
            }
        }

        $this->Posttest_model->save_jawaban($jawaban_data);

        // Hitung nilai berdasarkan jawaban
        $nilai = $this->hitung_nilai($jawaban_data);
		
        // Simpan nilai ke database
        $this->Posttest_model->save_nilai($this->session->userdata('id_pegawai'), $nilai);

        // Redirect ke halaman sukses atau halaman lain yang diinginkan
        redirect('karyawan/posttest_karyawan');
    }

    private function hitung_nilai($jawaban_data) {
        $nilai = 0;
        foreach ($jawaban_data as $jawaban) {
            // Misal ada logika untuk menghitung nilai
            // Kita asumsikan jawaban benar tersimpan di $jawaban['jawaban'] untuk kemudahan
            if ($this->Posttest_model->cek_jawaban_benar($jawaban['id_posttest'], $jawaban['jawaban'])) {
                $nilai += 10; // Skor per jawaban benar misalnya 10
            }
        }
        return $nilai;
    }
	public function sudahLihatNotif(){
		$id_notif = $this->input->get('id_notif');
		$data = [
			"status" => 1
		];
		$query = $this->db->update('notifikasi',$data);
		redirect('/karyawan/notif_k');

	}

 
}
