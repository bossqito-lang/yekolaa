<?php

namespace App\Controllers;

class Pages extends BaseController
{
    public function terms()
    {
        return $this->render('pages/terms');
    }

    public function privacy()
    {
        return $this->render('pages/privacy');
    }

    public function about()
    {
        return $this->render('pages/about');
    }

    public function contact()
    {
        return $this->render('pages/contact');
    }

    public function help()
    {
        return $this->render('pages/help');
    }

    public function faq()
    {
        return $this->render('pages/faq');
    }
} 