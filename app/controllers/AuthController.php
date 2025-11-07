<?php
class AuthController {
    
    public function login() {
        Session::start();
        if (Session::isLoggedIn()) {
            header('Location: dashboard');
            exit;
        }
        
        require_once '../app/views/auth/login.php';
    }

    public function authenticate() {
    Session::start();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        try {
            if (empty($email) || empty($password)) {
                throw new Exception('Please enter both email and password.');
            }

            $db = Database::getInstance()->getConnection();

            $stmt = $db->prepare("
                SELECT u.*, s.name as school_name 
                FROM users u 
                JOIN schools s ON u.school_id = s.id 
                WHERE u.email = ? AND u.is_active = 1
            ");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                // Login successful
                Session::set('user_id', $user['id']);
                Session::set('school_id', $user['school_id']);
                Session::set('user_role', $user['role']);
                Session::set('user_name', $user['first_name'] . ' ' . $user['last_name']);
                Session::set('school_name', $user['school_name']);

                $stmt = $db->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
                $stmt->execute([$user['id']]);

                $this->logAudit($user['school_id'], $user['id'], 'login', 'User logged in successfully');

                // Redirect to dashboard with success parameter
                header("Location: dashboard?success=" . urlencode('Login successful! Welcome back.'));
                exit;
                
            } else {
                throw new Exception('Invalid email or password.');
            }

        } catch (Exception $e) {
            // Redirect back to login with error parameter
            $error_message = urlencode($e->getMessage());
            header("Location: login?error=$error_message");
            exit;
        }
    } else {
        header('Location: login');
        exit;
    }
}

 public function logout() {
    Session::start();
    
    if (Session::isLoggedIn()) {
        $this->logAudit(Session::get('school_id'), Session::get('user_id'), 'logout', 'User logged out');
    }
    
    Session::destroy();
    
    // ABSOLUTE PATH: Go directly to home
    header("Location: /natija_app/public/?success=" . urlencode('Logged out successfully!'));
    exit;
}
    private function logAudit($schoolId, $userId, $action, $description) {
        try {
            $db = Database::getInstance()->getConnection();
            $stmt = $db->prepare("
                INSERT INTO audit_logs (school_id, user_id, action, description, ip_address, user_agent) 
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $schoolId,
                $userId,
                $action,
                $description,
                $_SERVER['REMOTE_ADDR'] ?? 'Unknown',
                $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown'
            ]);
        } catch (Exception $e) {
            // Silent fail
        }
    }
}