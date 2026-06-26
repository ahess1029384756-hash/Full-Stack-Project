<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Auth;


class AdminAuthController extends Controller
{
    public function login_form(Request $request){
          return view('dashbord.pages.login');
    }

    public function login_check(Request $request){
        if (Auth::guard('dash')->attempt($request->except('_token'))) {
        return to_route('dash.index');
     } else {
         return to_route('admin.login.form');
     }


    }

    public function logout(){
        Auth::guard('dash')->logout();
        return to_route('admin.login.form');

    }


}
