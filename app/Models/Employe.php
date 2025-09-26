<?php

namespace App\Models;
use App\Services\EmployeService;

use Illuminate\Database\Eloquent\Model;

class Employe extends Model
{
    protected $table = 'employe';
    protected $primaryKey = 'numEmp';
    public $timestamps = false;
}
