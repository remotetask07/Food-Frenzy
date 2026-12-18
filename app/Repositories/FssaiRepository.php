<?php

namespace App\Repositories;

use App\Models\Fssai;
use InfyOm\Generator\Common\BaseRepository;

/**
 * Class FssaiRepository
 * @package App\Repositories
 *
 * @method Fssai findWithoutFail($id, $columns = ['*'])
 * @method Fssai find($id, $columns = ['*'])
 * @method Fssai first($columns = ['*'])
*/
class FssaiRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'id',
        'user_id',
        'restaurant_id',
        'Fssai_number',
        'certificate_image',
    ];

    /**
     * Configure the Model
     **/
    public function model()
    {
        return Fssai::class;
    }
}
