<?php

namespace App\models;

use ALF\database\Model;

class UserModel extends Model
{
    public string $table = 'users';

    public array $columns = ['id', 'name', 'email', 'password', 'created_at', 'updated_at', 'deleted_at'];

    public bool $timestamps = true;

    public bool $softDeletes = true;
}
