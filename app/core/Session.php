<?php
// app/core/Session.php
class Session {
    public static function start() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function set($key, $value) {
        self::start();
        $_SESSION[$key] = $value;
    }

    public static function get($key) {
        self::start();
        return $_SESSION[$key] ?? null;
    }

    public static function destroy() {
        self::start();
        session_destroy();
    }

    public static function isLoggedIn() {
        self::start();
        return isset($_SESSION['user_id']);
    }

    // Flash message methods - FIXED VERSION
    public static function setFlash($type, $message) {
        self::start();
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message,
            'timestamp' => time() // Add timestamp to prevent issues
        ];
    }

    public static function getFlash() {
        self::start();
        $flash = $_SESSION['flash'] ?? null;
        
        // Only return if flash is recent (within 5 seconds)
        if ($flash && isset($flash['timestamp']) && (time() - $flash['timestamp'] < 5)) {
            unset($_SESSION['flash']);
            return $flash;
        }
        
        // Clear old flash
        unset($_SESSION['flash']);
        return null;
    }

    public static function hasFlash() {
        self::start();
        return isset($_SESSION['flash']);
    }
}