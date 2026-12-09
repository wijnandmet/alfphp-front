<?php

namespace App\controllers;

use ALF\database\Query;
use App\models\TestModel;

class TestController
{
    public function index(): string
    {
        $r = TestModel::model()
            ->where('title', '%e%', 'LIKE')
            ->get();

        return view('index')
            ->with(['results' => $r])
            ->render();
    }

    public function show(TestModel $test): string
    {
        return view('detail')
            ->with(['test' => $test])
            ->render();
    }
}