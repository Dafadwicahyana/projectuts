<?php
namespace App\Http\Controllers;


class TeamController extends Controller {
    public function index() {
    $teams = [
            ['name' => 'Los Angeles Lakers', 'logo' => '/images/team-logo.svg'],
            ['name' => 'Golden State Warriors', 'logo' => '/images/team-logo.svg'],
            ['name' => 'Boston Celtics', 'logo' => '/images/team-logo.svg'],
        ];
        return view('teams', compact('teams'));
    }
}