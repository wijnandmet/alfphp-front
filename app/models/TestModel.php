<?php

namespace App\Models;

use ALF\Database\Model;

class TestModel extends Model
{
    public string $table = 'tests';

    public array $columns = [
        'title' => ['type' => 'varchar', 'maxlength' => 255, 'minlength' => 0, 'nullable' => true, 'default' => null],
    ];

    public function category() {
        return $this->hasOne(CategoryModel::class);
    }

    public function categories() {
        return $this->hasManyThrough(CategoryModel::class, TestCategoryModel::class);
    }
}