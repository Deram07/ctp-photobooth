<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visitor extends Model
{
    use HasFactory;

    protected $table = 'visitors';

 // app/Models/Visitor.php

protected $fillable = [
    'name', // Pastikan ini sama dengan kolom di database
    'phone_number', // Pastikan ini sama dengan kolom di database
    'email',
    'photo_path',

    ];
}
