<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Client extends Model
{
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'subscription',
        'first_name',
        'last_name',
        'email',
        'phone',
        'address',
        'city',
        'postal_code',
        'state',
        'country',
        'company',
        // 'is_company',
        'vat_number',
    ];

    /**
     * Get the subscriptions for the client.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function subscriptions() : \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Subscription::class);
    }

//  /**
//      * @return array<string, string>
//      */
//     protected function casts(): array
//     {
//         return [
//             'is_company' => 'boolean',
//             '1' => 'true',
//             '0' => 'false',
//         ];
//     }


    /**
     * Get the domain name registrations for the client.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function domains() : \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(DomainNameRegistration::class);
    }
}

