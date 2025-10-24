<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UsersController extends Controller
{
    public function index()
    {
        // Logic to retrieve and return users can be added here
        return view('pages.setup.users.main');
    }
}
