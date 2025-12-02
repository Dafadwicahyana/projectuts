<?php
namespace App\Http\Controllers;


class ScheduleController extends Controller {
public function index() {
$schedule = [
['match' => 'Lakers vs Warriors', 'date' => '2025-01-12'],
['match' => 'Celtics vs Nets', 'date' => '2025-01-14'],
['match' => 'Bulls vs Heat', 'date' => '2025-01-15'],
];
return view('schedule', compact('schedule'));
}
}