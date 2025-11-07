<?php
// app/controllers/HomeController.php
class HomeController {
    public function index() {
        // Data to pass to the view
        $data = [
            'title' => 'Natija App - Islamic Schools Result Management System',
            'body_class' => 'index-page',
            'vendor_css' => [
                'bootstrap/css/bootstrap.min.css',
                'bootstrap-icons/bootstrap-icons.css',
                'aos/aos.css',
                'glightbox/css/glightbox.min.css',
                'swiper/swiper-bundle.min.css'
            ],
            'vendor_js' => [
                'bootstrap/js/bootstrap.bundle.min.js',
                'aos/aos.js',
                'glightbox/js/glightbox.min.js', 
                'purecounter/purecounter_vanilla.js',
                'swiper/swiper-bundle.min.js',
                'php-email-form/validate.js'
            ]
        ];
        
        // Load the view with data
        $this->loadView('home/index', $data);
    }
    
    private function loadView($viewPath, $data = []) {
        // Extract data to variables
        extract($data);
        
        // Load the view file
        require_once "../app/views/{$viewPath}.php";
    }
}