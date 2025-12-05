<?php

namespace App\Controllers;

class Errors extends BaseController
{
    public function show404()
    {
        return $this->render('errors/html/error_404');
    }

    public function show500()
    {
        return $this->render('errors/html/error_500');
    }
} 