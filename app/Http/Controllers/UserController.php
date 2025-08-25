<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the users.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $users = User::all();
        return view('users.index', compact('users'));
    }

    /**
     * Store a newly created user in storage using Web API.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Redirect ke halaman index, karena sekarang menggunakan Web API
        return redirect()->route('users.index');
    }

    /**
     * Update the specified user in storage using Web API.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        // Redirect ke halaman index, karena sekarang menggunakan Web API
        return redirect()->route('users.index');
    }

    /**
     * Remove the specified user from storage using Web API.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        // Redirect ke halaman index, karena sekarang menggunakan Web API
        return redirect()->route('users.index');
    }
}
