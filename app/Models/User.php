<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'whatsapp',
        'foto',
        'alamat',
        'password',
        'role',
    ];
    

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function laporans()
    {
        return $this->hasMany(Laporan::class);
    }

    // cara pertama untuk membuat username random otomatis ketika register
    // protected static function booted()
    // {
    //     static::creating(function ($user) {
    //         if (empty($user->role)) {
    //             $base = strtolower(preg_replace('/[^A-Za-z0-9]/', '', $user->name));
    //             $username = $base . mt_rand(1, 999);

    //             while (User::where('username', $username)->exists()) {
    //                 $username = $base . mt_rand(1, 999);
    //             }

    //             $user->username = $username;
    //         }
    //     });
    // }


    // cara kedua untuk membuat username random otomatis ketika register (menggunakan mutator)
    public function username(): Attribute
    {
        return Attribute::make(
            set: function ($value, $attributes) {
                // Jika user sudah ada (update), pakai value aslinya
                if (isset($attributes['id'])) {
                    return $value;
                }

                // Kalau create → generate random
                $base = strtolower(preg_replace('/[^A-Za-z0-9]/', '', $value));
                $username = $base . "IDN" . mt_rand(1, 999);

                while (User::where('username', $username)->exists()) {
                    $username = $base . mt_rand(1, 999);
                }

                return $username;
            }
        );
    }

}
