<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Hobby;
use Illuminate\Http\Request;

class HobbyController extends Controller
{
    public function index()
    {
        $hobbies = Auth::user()->hobbies;
        return view('hobbies.index', compact('hobbies'));
    }

    public function create()
    {
        return view('hobbies.create');
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string']);

        Auth::user()->hobbies()->create($request->only('name'));

        return redirect()->route('hobbies.index')->with('success', 'hobby successfuly added!');
    }

    public function edit(Hobby $hobby)
    {
        if($hobby->user_id !== Auth::id()){
            abort(403);
        }

        return view('hobbies.edit', compact('hobby'));
    }

    public function update(Request $request, Hobby $hobby)
    {
        if($hobby->user_id !== Auth::id()){
            abort(403);
        }

        $request->validate([
            'name' => 'required|string'
        ]);
        $hobby->update($request->only('name'));

        return redirect()->route('hobbies.index')->with('success', 'Hobby updated!');
    }

    public function destroy(Hobby $hobby)
    {
        if($hobby->user_id !== Auth::id()){
            abort(403);
        }

        $hobby->delete();

        return redirect()->route('hobbies.index')->with('success', 'Hobby deleted!');
    }
}
