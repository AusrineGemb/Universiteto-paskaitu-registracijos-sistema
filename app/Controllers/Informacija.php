<?php

namespace App\Controllers;

class Informacija extends BaseController
{

    public function index()
    {
        $data = array(
            'title' => 'Informacija apie projektą',
        );

        return view('informacija', $data);
    }

}