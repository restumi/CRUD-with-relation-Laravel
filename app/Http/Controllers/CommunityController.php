<?php

namespace App\Http\Controllers;

use App\Models\Community;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CommunityController extends Controller
{
    public function index()
    {
        $communities = Community::all();
        return view('community.index', compact('communities'));
    }

    public function create()
    {
        return view('community.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:communities'
        ]);

        Community::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        return redirect()->route('communities.index')->with('success', 'Comunity created!');
    }

    public function myCommunities()
    {
        $communities = Auth::user()->communities;
        return view('community.my', compact('communities'));
    }

    public function join(Community $community)
    {
        $user = Auth::user();

        if(!$user->communities()->where('community_id', $community->id)->exists()){
            $user->communities()->attach($community->id);
        }

        return back()->with('success', 'Joined!');
    }

    public function leave(Community $community)
    {
        Auth::user()->communities()->detach($community->id);
        return back()->with('success', 'Left community!');
    }

    public function show(Community $community)
    {
        $community->load('users');
        return view('community.show', compact('community'));
    }
}
