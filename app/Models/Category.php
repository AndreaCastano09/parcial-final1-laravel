<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    // La PK correcta de tu tabla
    protected $primaryKey = 'id_category';

    // Esto es importante para que Laravel sepa que incrementa la PK
    public $incrementing = true;

    protected $fillable = [
        'category_name',
        'category_description',
        'category_status',
        'category_order',
    ];
    
    public function phones()
    {
        return $this->hasMany(Phone::class, 'category_id', 'id_category');
    }
}
