<?php
// app/Controllers/HomeController.php
namespace App\Controllers;

use App\Models\HomeModel;

class HomeController extends BaseController {
    public function index() {
        $model = new HomeModel($this->config);
        $data = $model->getData();
        $this->render('home', ['data' => $data]);
    }

    public function about() {
        $this->render('about');
    }
}
