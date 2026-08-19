<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Direksi extends CI_Controller {

    public function __construct() {
		parent::__construct();
		$this->load->model('Direksi_model');
	}

    public function berita_d()
	{   $idPegawai = $this->session->userdata('user_id');
        $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
        $queryJumlahKelas = $this->db->query('SELECT COUNT(id_kelas) AS jumlah_kelas FROM  kelas');
        $queryJumlahMateri = $this->db->query('SELECT COUNT(id_materi) AS jumlah_materi FROM  materi');
        $queryJumlahKaryawan = $this->db->query('SELECT COUNT(id_pegawai) AS jumlah_pegawai FROM  pegawai');
        $queryJumlahLulus = $this->db->query('SELECT COUNT(*) AS jumlah_lulus FROM nilai Where status ="Lulus"');
        $data['jumlahKelas'] = $queryJumlahKelas->row_array();
        $data['jumlahMateri'] = $queryJumlahMateri->row_array();
        $data['jumlahPegawai'] = $queryJumlahKaryawan->row_array();
        $data['jumlahLulus'] = $queryJumlahLulus->row_array();
        $data['pegawai'] = $query->row_array();
		$data['berita'] = $this->Direksi_model->get_all_berita();
        $this->load->view('layout/direksi_header', $data);
		$this->load->view('direksi/berita_direksi', $data);
	}

    public function pencapaian_d()
	{
        $idPegawai = $this->session->userdata('user_id');
        $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
        $data['pegawai'] = $query->row_array();

        $queryKelas = $this->db->query('SELECT * FROM kelas');
        $data['dataKelas'] = $queryKelas->result_array();

        $queryMateri = $this->db->query('SELECT * FROM materi');
        $data['dataMateri'] = $queryMateri->result_array();

        $nilai = $this->db->query('SELECT * FROM nilai');
        $data['dataNilai'] = $nilai->result_array();

        $queryNilaiRataRataKelas = $this->db->query('SELECT m.kategori_kelas, AVG(n.nilai) AS rata_rata_nilai FROM materi m JOIN nilai n ON m.id_materi = n.id_materi GROUP BY m.kategori_kelas' );
		$dataNilaiRataRataKelas = $queryNilaiRataRataKelas->result_array();
		$data['dataNilaiRataRataKelas'] = $dataNilaiRataRataKelas;
        $this->load->view('layout/direksi_header', $data);
		$this->load->view('direksi/rekapcapai_direksi', $data);
	}

    public function rekap_direksi()
	{
        $idPegawai = $this->session->userdata('user_id');
        $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
        $data['pegawai'] = $query->row_array();
		$idPegawai = $this->session->userdata('user_id');
    
        // Mengambil data nilai dengan join ke tabel materi dan pegawai
        $data['nilai'] = $this->db->select('nilai.*, materi.*, pegawai.nama as nama_pegawai')
            ->from('nilai')
            ->join('materi', 'nilai.id_materi = materi.id_materi')
            ->join('pegawai', 'nilai.id_pegawai = pegawai.id_pegawai')
            
            ->get()
            ->result_array();
        // var_dump($data);
        $this->load->view('layout/direksi_header', $data);
        $this->load->view('direksi/rekaplapor_direksi', $data);
	}

    public function dashboard_direksi()
    {
        $idPegawai = $this->session->userdata('user_id');
        $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
        $data['pegawai'] = $query->row_array();

        $queryJumlahKelas = $this->db->query('SELECT COUNT(id_kelas) AS jumlah_kelas FROM  kelas');
        $queryJumlahMateri = $this->db->query('SELECT COUNT(id_materi) AS jumlah_materi FROM  materi');
        $queryJumlahKaryawan = $this->db->query('SELECT COUNT(id_pegawai) AS jumlah_pegawai FROM  pegawai');
        $queryJumlahLulus = $this->db->query('SELECT COUNT(*) AS jumlah_lulus FROM nilai Where status ="Lulus"');
        $data['jumlahKelas'] = $queryJumlahKelas->row_array();
        $data['jumlahMateri'] = $queryJumlahMateri->row_array();
        $data['jumlahPegawai'] = $queryJumlahKaryawan->row_array();
        $data['jumlahLulus'] = $queryJumlahLulus->row_array();

        $data['nilai'] = $this->db->select('nilai.*, materi.*, pegawai.nama as nama_pegawai')
            ->from('nilai')
            ->join('materi', 'nilai.id_materi = materi.id_materi')
            ->join('pegawai', 'nilai.id_pegawai = pegawai.id_pegawai')
            
            ->get()
            ->result_array();
        
        $this->load->view('layout/direksi_header', $data);
        $this->load->view('direksi/dashboard_direksi', $data);
    }
}