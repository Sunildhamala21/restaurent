<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Teams;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index()
	{
		$data['teams'] = Teams::where('status', '=', 1)->get();
		return view('front.teams.index', $data);
	}

	public function show($slug)
	{
		$data['team'] = Teams::where('slug', '=', $slug)->first();
		return view('front.teams.show', $data);
	}
}
