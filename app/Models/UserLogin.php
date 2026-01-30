<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserLogin extends Model
{
    use HasFactory;
    
    // Allow these fields to be mass-assigned
    protected $fillable = ['username', 'email', 'password', 'user_type'];
}