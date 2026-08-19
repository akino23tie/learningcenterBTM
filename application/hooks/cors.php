<?php
if ( ! defined('BASEPATH')) exit('No direct script access allowed');

function addCorsHeaders() {
    // Mengambil instance CI
    $CI =& get_instance();

    // Menambahkan header CORS
    $CI->output
        ->set_header('Access-Control-Allow-Origin: https://hc.baktitimah.co.id')
        ->set_header('Access-Control-Allow-Methods: GET, POST, OPTIONS')
        ->set_header('Access-Control-Allow-Headers: Content-Type, Authorization');
        
    // Jika metode request adalah OPTIONS, berhenti di sini (biasanya untuk preflight request)
    if ($CI->input->method(TRUE) === 'OPTIONS') {
        $CI->output->set_status_header(200)->_display();
        exit;
    }
}
