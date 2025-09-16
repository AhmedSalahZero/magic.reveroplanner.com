<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
class UsersController extends Controller
{
    public function deleteAccount()
    {
        Auth::user()->delete();
        return redirect()->route('login');

    }
}
