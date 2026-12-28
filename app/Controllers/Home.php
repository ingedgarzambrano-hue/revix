<?php

namespace App\Controllers;

class Home extends BaseController
{
  public function index()
  {
    //return view('dashboard');
    return $this->template
      ->page_title('Starter Page')
      ->render('starter_page');
  }
}
