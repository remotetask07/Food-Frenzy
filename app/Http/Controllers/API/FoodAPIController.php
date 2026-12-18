<?php
/**
 * File name: FoodAPIController.php
 * Last modified: 2020.05.04 at 09:04:19
 * Author: SmarterVision - https://codecanyon.net/user/smartervision
 * Copyright (c) 2020
 *
 */

namespace App\Http\Controllers\API;


use App\Criteria\Foods\NearCriteria;
use App\Criteria\Foods\FoodsOfCategoriesCriteria;
use App\Criteria\Foods\FoodsOfCuisinesCriteria;
use App\Criteria\Foods\TrendingWeekCriteria;
use App\Http\Controllers\Controller;
use App\Models\Food;
use App\Repositories\CustomFieldRepository;
use App\Repositories\FoodRepository;
use App\Repositories\UploadRepository;
use Flash;
use Illuminate\Http\Request;
use InfyOm\Generator\Criteria\LimitOffsetCriteria;
use Prettus\Repository\Criteria\RequestCriteria;
use Prettus\Repository\Exceptions\RepositoryException;
use Prettus\Validator\Exceptions\ValidatorException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Str;
use Log;

/**
 * Class FoodController
 * @package App\Http\Controllers\API
 */
class FoodAPIController extends Controller
{
    /** @var  FoodRepository */
    private $foodRepository;
    /**
     * @var CustomFieldRepository
     */
    private $customFieldRepository;
    /**
     * @var UploadRepository
     */
    private $uploadRepository;


      public function __construct(FoodRepository $foodRepo, CustomFieldRepository $customFieldRepo, UploadRepository $uploadRepo)
    {
        parent::__construct();
        $this->foodRepository = $foodRepo;
        $this->customFieldRepository = $customFieldRepo;
        $this->uploadRepository = $uploadRepo;
    }

    /**
     * Display a listing of the Food.
     * GET|HEAD /foods
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        try{
            $this->foodRepository->pushCriteria(new RequestCriteria($request));
            $this->foodRepository->pushCriteria(new LimitOffsetCriteria($request));
            $this->foodRepository->pushCriteria(new FoodsOfCuisinesCriteria($request));
            $this->foodRepository->pushCriteria(new NearCriteria($request));
            if ($request->get('trending', null) == 'week') {
                $this->foodRepository->pushCriteria(new TrendingWeekCriteria($request));
            } else {
                
            }

//            $this->foodRepository->orderBy('closed');
            //$this->foodRepository->orderByDesc('out_of_stock');
            $foods = $this->foodRepository->orderBy('out_of_stock','ASC')->all();

        } catch (RepositoryException $e) {
            return $this->sendError($e->getMessage());
        }

        return $this->sendResponse($foods->toArray(), 'Foods retrieved successfully');
    }
    
    public function getMediaFood(Request $request)
    {
        try{
            $this->foodRepository->pushCriteria(new RequestCriteria($request));
            $this->foodRepository->pushCriteria(new LimitOffsetCriteria($request));
            $this->foodRepository->pushCriteria(new FoodsOfCuisinesCriteria($request));
            $this->foodRepository->pushCriteria(new NearCriteria($request));
            if ($request->get('trending', null) == 'week') {
                $this->foodRepository->pushCriteria(new TrendingWeekCriteria($request));
            }
            
            if($request->filled('id')){
                $foods = $this->foodRepository->whereHas('media', function($q){
                            return $q->where('collection_name', 'video');
                        })->orderByDesc('out_of_stock')->all()->toArray();
                        
                $array= [2];
                    
                foreach($foods as $food){
                 if($food['id'] == $request->get('id')){
                     $array[0]= $food;
                 }else{
                     $array[]= $food;
                 }   
                }      
                $collection= collect($array);
                //dd($collection);
                $collection1= collect();
                foreach($collection as $collect){
                  foreach($collect['media'] as $media){
                      if($media['collection_name'] == 'image'){
                          continue;
                      }
                      $collect['media'][1]= $media;
                      $collection1->push($collect);
                  }  
                }
                $page= (Paginator::resolveCurrentPage() ?: 1);
                $foods= new LengthAwarePaginator($collection1->forPage($page, 10), $collection1->count(), 10, $page, []);
            }else{
                $collection= collect();            
                $foods = $this->foodRepository->whereHas('media', function($q){
                                return $q->where('collection_name', 'video');
                            })->orderByDesc('out_of_stock')->get();
                            
                foreach($foods as $food){
                    foreach($food->getMedia('video') as $video){
                        $food_a= $food->toArray();
                        $food_a['media'][1] = $video;
                        $collection->push($food_a);
                    }
                }
                $page= (Paginator::resolveCurrentPage() ?: 1);
                $foods= new LengthAwarePaginator($collection->forPage($page, 10), $collection->count(), 10, $page, []);
            }

//            $this->foodRepository->orderBy('closed');
//            $this->foodRepository->orderBy('area');
            

        } catch (RepositoryException $e) {
            return $this->sendError($e->getMessage());
        }

        return $this->sendResponse($foods->toArray(), 'Foods retrieved successfully');
    }

    /**
     * Display a listing of the Food.
     * GET|HEAD /foods/categories
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function categories(Request $request)
    {
        try{
            $this->foodRepository->pushCriteria(new RequestCriteria($request));
            $this->foodRepository->pushCriteria(new LimitOffsetCriteria($request));
            $this->foodRepository->pushCriteria(new FoodsOfCuisinesCriteria($request));
            $this->foodRepository->pushCriteria(new FoodsOfCategoriesCriteria($request));

            $foods = $this->foodRepository->all();

        } catch (RepositoryException $e) {
            return $this->sendError($e->getMessage());
        }

        return $this->sendResponse($foods->toArray(), 'Foods retrieved successfully');
    }

    /**
     * Display the specified Food.
     * GET|HEAD /foods/{id}
     *
     * @param  int $id
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Request $request, $id)
    {
        /** @var Food $food */
        if (!empty($this->foodRepository)) {
            try{
                $this->foodRepository->pushCriteria(new RequestCriteria($request));
                $this->foodRepository->pushCriteria(new LimitOffsetCriteria($request));
            } catch (RepositoryException $e) {
                return $this->sendError($e->getMessage());
            }
            $food = $this->foodRepository->findWithoutFail($id);
        }

        if (empty($food)) {
            return $this->sendError('Food not found');
        }

        return $this->sendResponse($food->toArray(), 'Food retrieved successfully');
    }

    /**
     * Store a newly created Food in storage.
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $input = $request->all();
        $customFields = $this->customFieldRepository->findByField('custom_field_model', $this->foodRepository->model());
        try {
            $food = $this->foodRepository->create($input);
            $food->customFieldsValues()->createMany(getCustomFieldsValues($customFields, $request));
            if (isset($input['image']) && $input['image']) {
                $cacheUpload = $this->uploadRepository->getByUuid($input['image']);
                $mediaItem = $cacheUpload->getMedia('image')->first();
                $mediaItem->copy($food, 'image');
            }
            if (isset($input['video']) && count($input['video']) > 0) {
                foreach($input['video'] as $video){
                    $cacheUpload = $this->uploadRepository->getByUuid($video);
                    $mediaItem = $cacheUpload->getMedia('video')->first();
                    $mediaItem->copy($food, 'video');
                }
            }
        } catch (ValidatorException $e) {
            return $this->sendError($e->getMessage());
        }

        return $this->sendResponse($food->toArray(), __('lang.saved_successfully', ['operator' => __('lang.food')]));
    }

    /**
     * Update the specified Food in storage.
     *
     * @param int $id
     * @param Request $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function update($id, Request $request)
    {
        $food = $this->foodRepository->findWithoutFail($id);

        if (empty($food)) {
            return $this->sendError('Food not found');
        }
        $input = $request->all();
        $customFields = $this->customFieldRepository->findByField('custom_field_model', $this->foodRepository->model());
        try {
            $food = $this->foodRepository->update($input, $id);

            if (isset($input['image']) && $input['image']) {
              $food->getFirstMedia('image')->delete();
                $cacheUpload = $this->uploadRepository->getByUuid($input['image']);
                $mediaItem = $cacheUpload->getMedia('image')->first();
                $mediaItem->copy($food, 'image');
            }
            if (isset($input['video']) && count($input['video']) > 0) {
                foreach($input['video'] as $video){
                    $cacheUpload = $this->uploadRepository->getByUuid($video);
                    $mediaItem = $cacheUpload->getMedia('video')->first();
                    $mediaItem->copy($food, 'video');
                }
            }
            foreach (getCustomFieldsValues($customFields, $request) as $value) {
                $food->customFieldsValues()
                    ->updateOrCreate(['custom_field_id' => $value['custom_field_id']], $value);
            }
        } catch (ValidatorException $e) {
            return $this->sendError($e->getMessage());
        }

        return $this->sendResponse($food->toArray(), __('lang.updated_successfully', ['operator' => __('lang.food')]));

    }

    /**
     * Remove the specified Food from storage.
     *
     * @param int $id
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $food = $this->foodRepository->findWithoutFail($id);

        if (empty($food)) {
            return $this->sendError('Food not found');
        }

        $food = $this->foodRepository->delete($id);

        return $this->sendResponse($food, __('lang.deleted_successfully', ['operator' => __('lang.food')]));

    }
    
    public function uploadFile(Request $request){
        $uuid= Str::uuid()->toString();
        $request->merge(['uuid'=>$uuid]);
        $input = $request->all();
        try {
            $upload = $this->uploadRepository->create($input);
            $upload->addMedia($input['file'])
                ->withCustomProperties(['uuid' => $input['uuid'], 'user_id' => auth()->id()])
                ->toMediaCollection($input['field']);
                return $this->sendResponse($uuid, 'Foods media upload successfully');
        } catch (\Exception $e) {
            \Log::error($e->getMessage());
            return $this->sendResponse(false, 'Failed to upload food media');
        }
    }
    
    public function removeFile(Request $request){
        $input = $request->all();
        
        $food = $this->foodRepository->findWithoutFail($input['id']);
        try {
            if ($food->hasMedia($input['field'])) {
                if($input['field'] == "video"){
                  $uuid= $input['uuid'];                 
                    $file= $food->getMedia($input['field'])->filter(function($q) use($uuid){                    
                    	return $q->custom_properties['uuid'] == $uuid;
                  	})->first();                    
                    $file->delete();
                }else{
                $food->getFirstMedia($input['field'])->delete();
                }
                return $this->sendResponse(true, 'Foods media removed successfully');
            }
            return $this->sendResponse(false, 'Food media collection not found!');
        } catch (\Exception $e) {
            \Log::error($e->getMessage());
            return $this->sendResponse(false, $e->getMessage());
          //return $this->sendResponse(false, 'Failed to remove food media');
        }
    }

}
