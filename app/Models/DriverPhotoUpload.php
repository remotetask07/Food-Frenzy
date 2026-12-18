<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class DriverPhotoUpload 
 * @package App\Models
 * @version October 23, 2021, 10:00 am UTC
 *
 * @property \App\Models\Order order
 * @property \App\Models\Driver driver
 * @property integer order_id
 * @property integer driver_id
 * @property string photo
 */

class DriverPhotoUpload extends Model
{
    //
    public $table = 'deliveryboy_photo_uploads';
    public $primaryKey = 'id';

    public $fillable = [
        'order_id',
        'driver_id',
        'photo',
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
    public function order()
    {
        return $this->belongsTo(\App\Models\Order::class, 'order_id', 'id');
    }  
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     **/
    public function driver()
    {
        return $this->belongsTo(\App\Models\Driver::class, 'driver_id', 'id');
    }     
}
