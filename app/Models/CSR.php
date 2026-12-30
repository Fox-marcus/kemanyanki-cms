<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class CSR extends Model {
    protected $table = 'csr_activities';
    protected $fillable = ['title', 'slug', 'description', 'image', 'date', 'featured', 'sort_order'];
}