<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\Models\Order;
use App\Models\Driver;
use App\Models\DriverPhotoUpload;
use App\Repositories\DriverRepository;
use App\Repositories\OrderRepository;

/**
 * Class DriverPhotoUploadAPIController
 * @package App\Http\Controllers\API
 */

class DriverPhotoUploadAPIController extends Controller
{
 
    /** @var  DriverRepository */
    private $driverRepository;
    /** @var  OrderRepository */
    private $orderRepository;

    /**
     * OrderAPIController constructor.
     * @param OrderRepository $orderRepo
     * @param DriverRepository $driverRepo
     */
    public function __construct(DriverRepository $driverRepo, OrderRepository $orderRepo)
    {
        $this->driverRepository = $driverRepo;
        $this->orderRepository = $orderRepo;
    }

    public function create()
    {
        # code...
        return view('form');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function storeImage(Request $request)
    {
        //

        $data = new DriverPhotoUpload();
        $accessToken = $request->api_token;
        if($accessToken) {
            $id = Auth::user()->id;
	    $driver = $this->userRepository ->findWithoutFail($id);
            $data->driver_id = $id;

            

            $data->order_id = $request->input('order_id');
        }
      
 
            if($request->hasFile('photo')) {


               $filenameWithExt = $request->file('photo')->getClientOriginalName ();

               // Get Filename
               $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);

               // Get just Extension
               $extension = $request->file('photo')->getClientOriginalExtension();

                // Filename To store
                $fileNameToStore = $filename.'.'.$extension;

                //File to store at public path
                $location = public_path('assets/drivers_upload/'. $fileNameToStore);

                //resize image and save at public path
                Image::make($request->file('photo'))->resize(200, 200)->save($location);
                
              } 

              $data->photo = $fileNameToStore; 

              $orderId = $request->input('order_id');

              if (!empty($orderId)) {
                DB::table('orders')->where('id', $orderId)->update(['order_status_id' => 4]);
              } else {
                return $this->sendError('Please insert order id');
              }
                
              $data->save();

              return $data;


    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
