<?php
// app/controllers/DashboardController.php
class DashboardController {
    
    public function index() {
        // Check if user is logged in
        Session::start();
        if (!Session::isLoggedIn()) {
            header('Location: login');
            exit;
        }
        
        // Get user info from session
        $user_role = Session::get('user_role');
        $user_name = Session::get('user_name');
        $school_name = Session::get('school_name');
        
        // Load appropriate dashboard based on role
        switch ($user_role) {
            case 'principal':
                $this->principalDashboard();
                break;
            case 'registrar':
                $this->registrarDashboard();
                break;
            case 'teacher':
                $this->teacherDashboard();
                break;
            default:
                // Logout if invalid role
                Session::destroy();
                header('Location: login');
                exit;
        }
    }
    
    private function principalDashboard() {
        $data = [
            'title' => 'Principal Dashboard - Natija App',
            'body_class' => 'dashboard principal-dashboard',
            'user_name' => Session::get('user_name'),
            'school_name' => Session::get('school_name'),
            'user_role' => 'Principal'
        ];
        
        $this->loadView('dashboard/principal', $data);
    }
    
    private function registrarDashboard() {
        $data = [
            'title' => 'Registrar Dashboard - Natija App',
            'body_class' => 'dashboard registrar-dashboard',
            'user_name' => Session::get('user_name'),
            'school_name' => Session::get('school_name'),
            'user_role' => 'Registrar'
        ];
        
        $this->loadView('dashboard/registrar', $data);
    }
    
    private function teacherDashboard() {
        $data = [
            'title' => 'Teacher Dashboard - Natija App',
            'body_class' => 'dashboard teacher-dashboard',
            'user_name' => Session::get('user_name'),
            'school_name' => Session::get('school_name'),
            'user_role' => 'Teacher'
        ];
        
        $this->loadView('dashboard/teacher', $data);
    }
    
    private function loadView($viewPath, $data = []) {
        extract($data);
        require_once "../app/views/{$viewPath}.php";
    }
}