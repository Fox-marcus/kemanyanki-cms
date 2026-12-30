<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Admin extends Model {
    protected $fillable = ['username', 'password_hash', 'email', 'full_name', 'role', 'last_login'];
}