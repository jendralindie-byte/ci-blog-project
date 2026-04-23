<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Blog extends CI_Controller {

    private $dataArtikel = [
        ["id"=>1,"judul"=>"Artikel Pertama","isi"=>"Ini isi artikel pertama"],
        ["id"=>2,"judul"=>"Artikel Kedua","isi"=>"Ini isi artikel kedua"]
    ];

    public function index() {
        $data['artikel'] = $this->dataArtikel;
        $this->load->view('home', $data);
    }

    public function detail($id) {
        foreach ($this->dataArtikel as $a) {
            if ($a['id'] == $id) {
                $data['artikel'] = $a;
            }
        }
        $this->load->view('detail', $data);
    }

    public function tentang() {
        $this->load->view('tentang');
    }

    public function tambah() {
        $this->load->view('tambah');
    }
}
