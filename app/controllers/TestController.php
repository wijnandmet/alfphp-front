<?php

namespace App\Controllers;

use ALF\Database\Query;
use App\Models\TestModel;
use App\Validations\TestValidation;

class TestController
{
    public function index(): string
    {
        $r = TestModel::model()
            ->where('title', '%e%', 'LIKE')
            ->with(['category', 'categories'])
            ->paginate(5);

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
        // 2. save
        $result = TestModel::fill($validated);

        redirect('/test')->with(['success' => 'Opgeslagen'])->send();
    }

    public function edit(TestModel $test):string {
        return view('edit')
            ->with(['test' => $test])
            ->render();
    }

    public function update(TestModel $test, TestValidation $validation):void {
        $validated = $validation->execute();

        $test->save($validated);

        redirect('/test')->with(['success' => 'Opgeslagen'])->send();
    }

    public function destroy(TestModel $test):void {
        $test->delete();

        redirect('/test')->with(['success' => 'Verwijderd'])->send();
    }
}