<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sertifikat extends CI_Controller {

    public function __construct() {
		parent::__construct();
		$this->load->model('Sertifikat_model');
	}

	public function kelas_sertifikat(){
                
        $data['kelas_materi'] = $this->Sertifikat_model->get_all_kelas();
        $this->load->view('layout/karyawan_header');
	$this->load->view('karyawan/sertifikat_karyawan', $data);
	}

        public function tampil_sertifikat(){
                $idPegawai = $this->session->userdata('user_id');
        $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
        $data['pegawai'] = $query->row_array();
                $notifikasi = $this->db->query('SELECT * FROM notifikasi WHERE id_pegawai = ? AND status = ?', array($idPegawai, "0"))->result_array();
                $data['notifikasi'] = $notifikasi;
		$data['jumlah_notifikasi'] = count($notifikasi);
                $this->load->view('layout/karyawan_header', $data);
                $this->load->view('karyawan/sertifikat_karyawan');
        }
}
