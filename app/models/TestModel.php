<?php

namespace App\models;

use ALF\database\Model;

class TestModel extends Model
{
    public string $table = 'tests';

    public array $columns = [
        'title' => ['type' => 'varchar', 'maxlength' => 255, 'minlength' => 0, 'nullable' => true, 'default' => null],
    ];

    public function category() {
        return $this->hasOne(CategoryModel::class);
    }
}