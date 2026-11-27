<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TestTable extends Model
{
    protected $table = 'test_table';

    protected $fillable = [
        'name',
        'address',
        'commodities',
        'territory',
        'contact_person',
        'designation',
        'email'
    ];
}