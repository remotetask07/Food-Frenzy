<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


/**
 * Class Gst
 *
 * @property \Illuminate\Database\Eloquent\Collection[] User
 * @property \Illuminate\Database\Eloquent\Collection[] Restaurant
 * @property integer user_id
 * @property integer restaurant_id
 * @property string gst_number
 * @property string certificate_image
 */

class Gst extends Model
{
    //
    public $table = 'gst_details';
    public $primaryKey = 'id';

    public $fillable = [
        'user_id',
        'restaurant_id',
        'gst_number',
        'certificate_image',
    ]; 

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'gst_number' => 'string',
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
