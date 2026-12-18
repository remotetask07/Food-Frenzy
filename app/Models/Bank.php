<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


/**
 * Class Bank
 *
 * @property \Illuminate\Database\Eloquent\Collection[] User
 * @property \Illuminate\Database\Eloquent\Collection[] Restaurant
 * @property integer user_id
 * @property integer restaurant_id
 * @property string account_number
 * @property string account_type
 * @property string ifsc_code
 */

class Bank extends Model
{
    //
    public $table = 'bank_details';
    public $primaryKey = 'id';

    public $fillable = [
        'user_id',
        'restaurant_id',
        'account_number',
        'account_type',
        'ifsc_code'
    ]; 

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'account_number' => 'integer',
        'account_type' => 'string',
        'ifsc_code' => 'string',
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
