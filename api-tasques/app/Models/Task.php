<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'comentari', 'categoria_id', 'user_id'];

    // Una tasca pertany a un usuari
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Una tasca pertany a una categoria
    public function categoria()
    {
        return $this->belongsTo(Category::class, 'categoria_id');
    }
}