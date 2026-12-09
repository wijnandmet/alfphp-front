<?php

namespace App\controllers;

use ALF\database\Query;
use App\models\TestModel;
use App\Validations\TestValidation;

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

    public function create():string {
        return view('create')
            ->render();
    }

    public function store(TestValidation $validation):void {
        $validated = $validation->execute();

        // 1. validations
        // 2. save
        // 3. redirect
    }
}