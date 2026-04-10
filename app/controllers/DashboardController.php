<?php

class DashboardController{

public function admin(){

    if(!isset($_SESSION['login']) || $_SESSION['role']!='admin'){
        header("Location:index.php?page=login");
        exit;
    }

    require __DIR__ . "/../views/admin/layout_admin.php";

}

}