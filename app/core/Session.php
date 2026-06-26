<?php
class Session {
    public static function init() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function set($key, $value) {
        $_SESSION[$key] = $value;
    }

    public static function get($key) {
        return isset($_SESSION[$key]) ? $_SESSION[$key] : null;
    }

    public static function exists($key) {
        return isset($_SESSION[$key]);
    }

    public static function destroy($key) {
        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }
    }

    public static function checkLogin() {
        if (!isset($_SESSION['user_id'])) {
            self::setFlash('error', 'Akses Ditolak', 'Silakan login terlebih dahulu.');
            header('Location: ' . BASEURL . '/auth/login');
            exit;
        }
    }

    public static function checkAdmin() {
        self::checkLogin();
        if ($_SESSION['user_role'] !== 'admin') {
            self::setFlash('error', 'Akses Terbatas', 'Halaman ini hanya untuk Administrator.');
            header('Location: ' . BASEURL . '/employee/dashboard');
            exit;
        }
    }

    public static function checkEmployee() {
        self::checkLogin();
        if ($_SESSION['user_role'] !== 'karyawan') {
            self::setFlash('error', 'Akses Terbatas', 'Halaman ini hanya untuk Karyawan.');
            header('Location: ' . BASEURL . '/admin/dashboard');
            exit;
        }
    }

    // Set flash message (will be shown via SweetAlert2)
    public static function setFlash($type, $title, $message) {
        $_SESSION['flash'] = [
            'type' => $type, // success, error, warning, info
            'title' => $title,
            'message' => $message
        ];
    }

    // Get and clear flash message
    public static function getFlash() {
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }
        return null;
    }

    // CSRF Token Generation
    public static function generateCsrfToken() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    // CSRF Token Validation
    public static function validateCsrfToken($token) {
        if (!isset($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
            self::setFlash('error', 'Keamanan Terlarang', 'Token CSRF tidak valid. Silakan muat ulang halaman.');
            return false;
        }
        return true;
    }
}
Session::init();
