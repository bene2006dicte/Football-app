<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainController extends Controller
{
     public function home() {
    return view("club.home");
  }
     public function login() {
    return view("club.login");
  }
     public function profil() {
    return view("club.profil");
  }

}
