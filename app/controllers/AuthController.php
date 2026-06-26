<?php
class AuthController extends Controller {
    private $userModel;
    private $employeeModel;

    public function __construct() {
        $this->userModel = $this->model('UserModel');
        $this->employeeModel = $this->model('EmployeeModel');
    }

    // Login Action
    public function login() {
        // Redirect if already logged in
        if (Session::exists('user_id')) {
            if (Session::get('user_role') === 'admin') {
                $this->redirect('admin/dashboard');
            } else {
                $this->redirect('employee/dashboard');
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Validate CSRF
            $csrfToken = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
            if (!Session::validateCsrfToken($csrfToken)) {
                $this->redirect('auth/login');
            }

            $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
            $password = isset($_POST['password']) ? $_POST['password'] : '';

            if (empty($email) || empty($password)) {
                Session::setFlash('warning', 'Peringatan', 'Email dan password wajib diisi.');
                $this->redirect('auth/login');
            }

            $user = $this->userModel->verifyLogin($email, $password);
            if ($user) {
                // Set main user session
                Session::set('user_id', $user['id']);
                Session::set('user_name', $user['name']);
                Session::set('user_email', $user['email']);
                Session::set('user_role', $user['role']);

                // If Karyawan, store employee table details in session
                if ($user['role'] === 'karyawan') {
                    $employee = $this->employeeModel->getByUserId($user['id']);
                    if ($employee) {
                        // Check if employee status is active
                        if ($employee['status_aktif'] != 1) {
                            Session::destroy('user_id');
                            Session::destroy('user_name');
                            Session::destroy('user_email');
                            Session::destroy('user_role');
                            Session::setFlash('error', 'Akun Dinonaktifkan', 'Akun karyawan Anda telah dinonaktifkan. Silakan hubungi HRD.');
                            $this->redirect('auth/login');
                        }
                        
                        Session::set('employee_id', $employee['id']);
                        Session::set('employee_nip', $employee['nip']);
                        Session::set('employee_photo', $employee['photo']);
                    } else {
                        // Fallback in case employee record got corrupted
                        Session::destroy('user_id');
                        Session::setFlash('error', 'Data Tidak Lengkap', 'Data profil karyawan tidak ditemukan.');
                        $this->redirect('auth/login');
                    }
                }

                Session::setFlash('success', 'Selamat Datang', 'Halo ' . $user['name'] . ', Anda berhasil masuk ke sistem.');
                if ($user['role'] === 'admin') {
                    $this->redirect('admin/dashboard');
                } else {
                    $this->redirect('employee/dashboard');
                }
            } else {
                Session::setFlash('error', 'Login Gagal', 'Email atau password salah.');
                $this->redirect('auth/login');
            }
        } else {
            // Render Login Form
            $data['title'] = 'Login Masuk';
            $data['csrf_token'] = Session::generateCsrfToken();
            $this->view('auth/login', $data);
        }
    }

    // Logout Action
    public function logout() {
        // Destroy all sessions
        session_unset();
        session_destroy();
        
        // Start a temporary session to show logout success flash
        session_start();
        Session::setFlash('success', 'Berhasil Keluar', 'Anda telah keluar dari aplikasi.');
        $this->redirect('auth/login');
    }
}
