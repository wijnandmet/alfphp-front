<?php
namespace App\Controllers;

use ALF\Database\Query;
use App\Models\TestModel;

class TestController {
    public function index():string {

		$r = (new Query(TestModel::class))->where('title', '%e%', 'LIKE')->where('title', 'appel')->get();


        return view('index')->with(['results' => $r])->render();
    }
}