<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    protected $fillable = ['judul', 'deskripsi', 'nama', 'kelas', 'jurusan', 'foto'];
}