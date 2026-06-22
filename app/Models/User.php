<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Laravel\Passport\HasApiTokens;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Permission\Traits\HasPermissions;
use Spatie\Translatable\HasTranslations;
use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;


class User extends Authenticatable implements FilamentUser, HasMedia
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;
    use SoftDeletes;
    use InteractsWithMedia;

    protected $translatedAttributes = ['name'];
    // Role ID constants
    public const ADMIN = 1;
    public const USER = 2;
    public const PREPARER = 3;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $guarded = [];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];


    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


    public function details()
    {

        return $this->hasOne(UserDetail::class);
    }


    public function children()
    {
        return $this->hasMany(User::class, 'parent_id', 'id');
    }

    public function parent()
    {
        return $this->belongsTo(User::class, 'parent_id', 'id');
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function address()
    {
        return $this->hasMany(UserAddress::class);
    }

    public function favoriteProducts()
    {
        return $this->belongsToMany(Product::class, 'favorites', 'user_id', 'product_id');
    }

    protected $casts = [
        'details' => 'object',
        'documents' => 'array',
    ];





    public function canAccessPanel($panel): bool
    {
        return in_array($this->role_id, [
            self::ADMIN,
        ]);
    }

    public function isPreparer(): bool
    {
        return $this->role_id === self::PREPARER;
    }

    public function isActivePreparer(): bool
    {
        return $this->isPreparer() && $this->status === 'active' && $this->is_active == true;
    }

    public function getProfilePhotoUrlAttribute()
    {
        return $this->getFirstMediaUrl('profile_photos')
            ?: asset('site/assets/images/dashboard_user_img.jpg');
    }

    public function getProfilePhotoThumbUrlAttribute()
    {
        return $this->getFirstMediaUrl('profile_photos', 'thumb')
            ?: asset('site/assets/images/dashboard_user_img.jpg');
    }
    
}
