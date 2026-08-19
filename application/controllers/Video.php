<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Video extends CI_Controller {

    public function __construct() {
		parent::__construct();
		$this->load->model('Materi_model');
	}

    public function video_disiplin() {
        $idPegawai = $this->session->userdata('user_id');
        $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
        $data['pegawai'] = $query->row_array();
        $notifikasi = $this->db->query('SELECT * FROM notifikasi WHERE id_pegawai = ? AND status = ?', array($idPegawai, "0"))->result_array();
    	$data['notifikasi'] = $notifikasi;
		$data['jumlah_notifikasi'] = count($notifikasi);
        $idVidio = $this->input->get('id_vidio');
        $data['videos'] = $this->Materi_model->getVideosById( $idVidio);
        
        // $data['videos'] = $this->Materi_model->getVideos('kedisiplinan');
        // $data['pdfs'] = $this->Materi_model->getPdf('kedisiplinan');
        $this->load->view('layout/karyawan_header', $data);
        $this->load->view('materi_video/halaman_video_disiplin', $data);
    }

    // public function video_disiplin() {
    //     $idVidio = $this->input->get('id_vidio');
    //     $kategoriKelas = $this->input->get('kategori_kelas'); // Mendapatkan kategori kelas dari URL
    //     $data['videos'] = $this->Materi_model->getVideosById($idVidio, $kategoriKelas);
        
    //     $this->load->view('layout/karyawan_header');
    //     $this->load->view('materi_video/halaman_video_disiplin', $data);
    // }
    
}
?>