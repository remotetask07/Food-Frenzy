<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


/**
 * Class Pan
 *
 * @property \Illuminate\Database\Eloquent\Collection[] User
 * @property \Illuminate\Database\Eloquent\Collection[] Restaurant
 * @property integer user_id
 * @property integer restaurant_id
 * @property string Pan_number
 * @property string entity_name
 * @property string entity_address
 * @property string pan_image
 */

class Pan extends Model
{
    //
    public $table = 'pan_details';
    public $primaryKey = 'id';

    public $fillable = [
        'user_id',
        'restaurant_id',
        'pan_number',
        'entity_name',
        'entity_address',
        'pan_image',
    ]; 
    
    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'pan_number' => 'string',
        'entity_name' => 'string',
        'entity_address' => 'string',
        'pan_image' => 'string',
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
