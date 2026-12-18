<?php

namespace App\Repositories;

use App\Models\Gst;
use InfyOm\Generator\Common\BaseRepository;

/**
 * Class GstRepository
 * @package App\Repositories
 *
 * @method Gst findWithoutFail($id, $columns = ['*'])
 * @method Gst find($id, $columns = ['*'])
 * @method Gst first($columns = ['*'])
*/
class GstRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'id',
        'user_id',
        'restaurant_id',
        'gst_number',
        'certificate_image',
    ];

    /**
     * Configure the Model
     **/
    public function model()
    {
        return Gst::class;
    }
}
