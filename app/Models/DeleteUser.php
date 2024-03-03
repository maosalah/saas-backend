<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeleteUser extends Model
{
    use HasFactory;
     protected $table = 'delete_user';
        public function user()
        {
            return $this->belongsTo(User::class);
        }
}
