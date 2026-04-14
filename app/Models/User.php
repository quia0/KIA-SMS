<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        "name","email","password","role",
        "school","course","contact_number",
        "address","year_level","gpa",
    ];
    protected $hidden = ["password","remember_token"];
    protected $casts  = [
        "email_verified_at" => "datetime",
        "password"          => "hashed",
    ];

    public function isAdmin(): bool   { return $this->role === "admin"; }
    public function isStudent(): bool { return $this->role === "student"; }

    public function applications(): HasMany { return $this->hasMany(Application::class); }
    public function notifications(): HasMany { return $this->hasMany(ScholarNotification::class); }
}
