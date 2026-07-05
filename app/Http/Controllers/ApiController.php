<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use DB;
class ApiController extends Controller
{
    public function allUsers()
    {
       $users = User::count();
        return response()->json($users);
        dd($users);
    }
}
