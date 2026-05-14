<?php
declare(strict_types=1);

namespace App\Controllers;

use Core\Controller;
use Core\Response;

class Home extends Controller
{
    public function index(): Response
    {
        return $this->view('Home/index.html');
    }
}
