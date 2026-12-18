<?php

namespace App\Repositories;

use App\Models\Restaurant;
use InfyOm\Generator\Common\BaseRepository;
use Prettus\Repository\Contracts\CacheableInterface;
use Prettus\Repository\Traits\CacheableRepository;

/**
 * Class RestaurantRepository
 * @package App\Repositories
 * @version August 29, 2019, 9:38 pm UTC
 *
 * @method Restaurant findWithoutFail($id, $columns = ['*'])
 * @method Restaurant find($id, $columns = ['*'])
 * @method Restaurant first($columns = ['*'])
 */
class RegisteredRestaurantRepository extends BaseRepository implements CacheableInterface
{

    use CacheableRepository;
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'name',
        'owner_name',
        'address',
        'contact'
    ];

    /**
     * Configure the Model
     **/
    public function model()
    {
        return RestaurantRegister::class;
    }

    /**
     * get my restaurants
     */

    // public function myRestaurants()
    // {
    //     return Restaurant::join("user_restaurants", "restaurant_id", "=", "restaurants.id")
    //         ->where('user_restaurants.user_id', auth()->id())->get();
    // }

    // public function myActiveRestaurants()
    // {
    //     return Restaurant::join("user_restaurants", "restaurant_id", "=", "restaurants.id")
    //         ->where('user_restaurants.user_id', auth()->id())
    //         ->where('restaurants.active','=','1')->get();
    // }

}
