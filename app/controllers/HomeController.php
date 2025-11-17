<?php
class HomeController {
    public function index() {
        $title = 'منصة تعليم اللغات للأطفال';
        $css_file = 'home';
        
        require_once BASE_PATH . '/app/views/home/index.php';
    }
}
?>