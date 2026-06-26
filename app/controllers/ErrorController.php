<?php
class ErrorController extends Controller {
    public function index() {
        $data['title'] = '404 - Halaman Tidak Ditemukan';
        $this->view('error/404', $data);
    }
}
