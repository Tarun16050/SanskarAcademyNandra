<?php

namespace App\Http\Controllers;
class checkDataController extends AppController
{
    public function __invoke()
    {
       dd($this->web);
    }
}