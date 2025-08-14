<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class AuthController extends Controller
{
    public function connect(Request $request) {
        $données=$request->only('email', 'password');
        // return $request;
        if(Auth::attempt($données)){
       

       return redirect('club.profil');
    }
    else {
            return back()->withErrors ([ 
                'error' => 'E-mail ou mot de passe invalide•s',
            ])->withInput();
        }
  }   
  public function logout(Request $request)
{
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('club/login')->with('status', 'Déconnexion réussie.');
}
 
                                                               
}
