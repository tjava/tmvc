<?php
declare(strict_types=1);

namespace App\Controllers;

use Core\Controller;
use Core\Response;

class Api extends Controller
{
    public function health(): Response
    {
        return $this->json([
            'status' => 'ok',
            'framework' => 'TMVC',
            'php' => PHP_VERSION,
        ]);
    }

    public function echoData(): Response
    {
        return $this->json([
            'data' => $this->request->data(),
            'query' => $this->request->query(),
        ]);
    }
}
