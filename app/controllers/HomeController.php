<?php
// app/controllers/HomeController.php
class HomeController {
    public function index() {
        // Load the index view
        require_once '../app/views/home/index.php';
    }
}