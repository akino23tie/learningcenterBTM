<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pdf extends CI_Controller {

    public function __construct() {
		parent::__construct();
		$this->load->model('Materi_model');
Header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
Header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
Header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed

	}

    public function pdf_disiplin() {
        $idPegawai = $this->session->userdata('user_id');
        $query = $this->db->query('SELECT * FROM pegawai WHERE id_pegawai = ?', array($idPegawai));
        $data['pegawai'] = $query->row_array();
        $notifikasi = $this->db->query('SELECT * FROM notifikasi WHERE id_pegawai = ? AND status = ?', array($idPegawai, "0"))->result_array();
    	$data['notifikasi'] = $notifikasi;
		$data['jumlah_notifikasi'] = count($notifikasi);
        $idPdf = $this->input->get('id_pdf');
        $data['pdfs'] = $this->Materi_model->getPdfsById( $idPdf);
        $this->load->view('layout/karyawan_header', $data);
        $this->load->view('materi_pdf/halaman_pdf_disiplin', $data);
    }

    // public function pdf_disiplin() {
    //     $data['pdfs'] = $this->Materi_model->getPdf();
    //     $this->load->view('materi_pdf/halaman_pdf_disiplin', $data);
    // }

    // public function pdf_disiplin2() {
    //     $id_pdf = $this->input->get('id_pdf');
    //     $pdf = $this->Materi_model->get_pdf_by_id($id_pdf);

    //     if ($pdf) {
    //         $filepath = './assets/materi/pdf/' . $pdf['file_pdf'];

    //         if (file_exists($filepath)) {
    //             header('Content-type: application/pdf');
    //             header('Content-Disposition: inline; filename="' . basename($filepath) . '"');
    //             header('Content-Transfer-Encoding: binary');
    //             header('Accept-Ranges: bytes');
    //             @readfile($filepath);
    //         } else {
    //             show_404();
    //         }
    //     } else {
    //         show_404();
    //     }
    // }
}
?>