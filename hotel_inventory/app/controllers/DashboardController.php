<?php

class DashboardController {

    public function __construct() {
        if (!isset($_SESSION['user'])) {
            header("Location: index.php");
            exit;
        }
    }

    public function index() {
        require '../app/views/dashboard/index.php';
    }
}
