<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chalan extends Model
{
    protected $fillable = ['user_id', 'type', 'photo', 'note'];

    public const TYPES = ['Loading', 'Delivery', 'Return'];

    public function driver() { return $this->belongsTo(User::class, 'user_id'); }
}
