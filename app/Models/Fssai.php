<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Fssai
 *
 * @property \Illuminate\Database\Eloquent\Collection[] User
 * @property \Illuminate\Database\Eloquent\Collection[] Restaurant
 * @property integer user_id
 * @property integer restaurant_id
 * @property string certificate_number
 * @property string expiry_date
 * @property string certificate_image
 */

class Fssai extends Model
{
    //
    public $table = 'fssai_details';
    public $primaryKey = 'id';

    public $fillable = [
        'user_id',
        'restaurant_id',
        'certificate_number',
        'expiry_date',
        'certificate_image'
    ]; 

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'certificate_number' => 'string',
        'expiry_date' => 'date',
        'certificate_image' => 'string',
    ];    
    
    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'updated_at',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     **/
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id', 'id');
    }  
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     **/
    public function restaurant()
    {
        return $this->belongsTo(\App\Models\Restaurant::class, 'restaurant_id', 'id');
    }    
}
