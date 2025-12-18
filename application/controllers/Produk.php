<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Produk_model');
    }

    public function index() {
        $data['semua_produk'] = $this->Produk_model->get_all();
        $this->load->view('list_produk', $data);
    }

    public function tambah() {
        $this->load->view('tambah_produk');
    }

    public function simpan() {
        $this->Produk_model->insert_data();
        redirect('produk');
    }

    public function edit($id) {
        $data['produk'] = $this->Produk_model->get_by_id($id);
        $this->load->view('edit_produk', $data);
    }

    public function update($id) {
        $this->Produk_model->update_data($id);
        redirect('produk');
    }

    public function hapus($id) {
        $this->Produk_model->delete_data($id);
        redirect('produk');
    }
}