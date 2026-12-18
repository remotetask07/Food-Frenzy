<?php

namespace App\Repositories;

use App\Models\Pan;
use InfyOm\Generator\Common\BaseRepository;

/**
 * Class PanRepository
 * @package App\Repositories
 *
 * @method Pan findWithoutFail($id, $columns = ['*'])
 * @method Pan find($id, $columns = ['*'])
 * @method Pan first($columns = ['*'])
*/
class PanRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'id',
        'user_id',
        'restaurant_id',
        'pan_number',
        'entity_name',
        'entity_address',
        'pan_image',
    ];

    /**
     * Configure the Model
     **/
    public function model()
    {
        return Pan::class;
    }
}
