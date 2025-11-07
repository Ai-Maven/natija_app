<?php
// app/controllers/TestController.php
class TestController {
    public function database() {
        // Only allow in development mode
        if (!defined('DEVELOPMENT_MODE') || !DEVELOPMENT_MODE) {
            header('HTTP/1.0 404 Not Found');
            exit;
        }
        
        echo "<h2>🔧 Development Tools - Database Test</h2>";
        
        try {
            $db = Database::getInstance()->getConnection();
            echo "✅ Database connection successful!<br>";
            
            // Show all tables and record counts
            $tables = ['schools', 'users', 'students', 'classes', 'subjects', 'terms'];
            
            foreach ($tables as $table) {
                $stmt = $db->query("SELECT COUNT(*) as count FROM $table");
                $result = $stmt->fetch();
                echo "✅ $table: {$result['count']} records<br>";
            }
            
            echo "<hr>";
            echo "<h3>🎉 System Ready for Development!</h3>";
            
        } catch (Exception $e) {
            echo "❌ Database error: " . $e->getMessage();
        }
    }
    
    public function session() {
        // Only allow in development mode
        if (!defined('DEVELOPMENT_MODE') || !DEVELOPMENT_MODE) {
            header('HTTP/1.0 404 Not Found');
            exit;
        }
        
        Session::start();
        Session::set('test_key', 'test_value');
        $value = Session::get('test_key');
        
        if ($value === 'test_value') {
            echo "✅ Session test passed!";
        } else {
            echo "❌ Session test failed!";
        }
    }

    public function resetPassword() {
    try {
        $db = Database::getInstance()->getConnection();
        
        // Reset principal password to "password"
        $hashedPassword = password_hash('password', PASSWORD_DEFAULT);
        $stmt = $db->prepare("UPDATE users SET password_hash = ? WHERE email = ?");
        $stmt->execute([$hashedPassword, 'principal@alhikmah.edu.ng']);
        
        echo "Password reset to 'password' for principal@alhikmah.edu.ng";
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
}
}