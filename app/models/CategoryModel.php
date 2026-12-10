<?php

namespace App\Models;

use ALF\Database\Model;

class CategoryModel extends Model
{
    public string $table = 'categories';

    public array $columns = [
        'title' => ['type' => 'varchar', 'maxlength' => 255, 'minlength' => 0, 'nullable' => false, 'default' => null],
    ];


    public function test()
    {
        return $this->hasOne(TestModel::class);
    }

    public function tests()
    {
        return $this->hasMany(TestModel::class);
    }
}