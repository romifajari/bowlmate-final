<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    public const STAFF = 'staff';

    public const CUSTOMER = 'customer';

    protected $fillable = ['slug', 'name', 'description'];

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
