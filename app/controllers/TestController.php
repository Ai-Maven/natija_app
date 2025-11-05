<?php
// app/controllers/TestController.php
class TestController {
    public function database() {
        try {
            $db = Database::getInstance()->getConnection();
            echo "✅ Database connection successful!<br>";
            
            // Test if schools table exists and has data
            $stmt = $db->query("SELECT COUNT(*) as count FROM schools");
            $result = $stmt->fetch();
            echo "✅ Schools table exists with {$result['count']} records<br>";
            
            // Test if users table exists and has data
            $stmt = $db->query("SELECT COUNT(*) as count FROM users");
            $result = $stmt->fetch();
            echo "✅ Users table exists with {$result['count']} records<br>";
            
            echo "🎉 All database tests passed!";
            
        } catch (Exception $e) {
            echo "❌ Database error: " . $e->getMessage();
        }
    }
    
    public function session() {
        Session::start();
        Session::set('test_key', 'test_value');
        $value = Session::get('test_key');
        
        if ($value === 'test_value') {
            echo "✅ Session test passed!";
        } else {
            echo "❌ Session test failed!";
        }
    }
}