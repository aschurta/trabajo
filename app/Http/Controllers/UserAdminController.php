<?php

namespace App\Http\Controllers;

use App\Models\InternalUser;
use Illuminate\Http\Request;

class UserAdminController extends Controller
{
    public function index()
    {
        $internalUsers = InternalUser::all();
        return view('internal-users.index', compact('internalUsers'));
    }

    public function create()
    {
        return view('internal-users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:internal_users',
            'role' => 'required|string|max:255',
        ]);

        InternalUser::create($request->all());

        return redirect()->route('internal-users.index')->with('success', 'Usuario interno creado exitosamente.');
    }
}
