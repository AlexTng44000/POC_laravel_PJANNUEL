<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use App\Models\User;

class UserController extends Controller
{

    public function index()
    {
        $users = Cache::remember('users_list', 60, function () {
            return User::all();
        });

        return response()->json($users);
    }

    public function store(Request $request)
    {
        $user = User::create($request->all());

        Log::info('User created', [
            'id' => $user->id,
            'email' => $user->email
        ]);

        return response()->json($user);
    }

}