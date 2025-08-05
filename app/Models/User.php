<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use Notifiable;
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = ['id'];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function setNotifyByEmailAttribute($value)
    {
        return $this->attributes['notify_by_email'] = (boolean) $value;
    }

    public function setNotifyByMobileAttribute($value)
    {
        return $this->attributes['notify_by_mobile'] = (boolean) $value;
    }

    public function setIsSuperAdminAttribute($value)
    {
        return $this->attributes['is_super_admin'] = (boolean) $value;
    }

    public function getPreferredNotificationRoutes()
    {
        $routes = collect([]);

        // if ($this->notify_by_email && $this->notify_by_mobile) {
        //     $routes->push('sms', 'mail');
        // }

        if ($this->notify_by_email) {
            $routes->push('mail');
        }

        // elseif ($this->notify_by_mobile) {
        //     $routes->push('sms');
        // }

        return $routes->push('database')->toArray();

    }

    public function websites()
    {
        return $this->belongsToMany(Website::class, 'user_website');
    }
}
