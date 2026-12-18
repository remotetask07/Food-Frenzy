<?php
/**
 * File name: UserController.php
 * Last modified: 2020.06.11 at 16:10:52
 * Author: SmarterVision - https://codecanyon.net/user/smartervision
 * Copyright (c) 2020
 */

namespace App\Http\Controllers;

use App\DataTables\UserDataTable;
use App\Events\UserRoleChangedEvent;
use App\Http\Requests\CreateUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Repositories\CustomFieldRepository;
use App\Repositories\RoleRepository;
use App\Repositories\UploadRepository;
use App\Repositories\UserRepository;
use Flash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response;
use Prettus\Validator\Exceptions\ValidatorException;

class WebController extends Controller
{
    /** @var  UserRepository */
    private $userRepository;
    /**
     * @var RoleRepository
     */
    private $roleRepository;

    private $uploadRepository;

    /**
     * @var CustomFieldRepository
     */
    private $customFieldRepository;

    public function __construct(UserRepository $userRepo, RoleRepository $roleRepo, UploadRepository $uploadRepo,
                                CustomFieldRepository $customFieldRepo)
    {
        parent::__construct();
        $this->userRepository = $userRepo;
        $this->roleRepository = $roleRepo;
        $this->uploadRepository = $uploadRepo;
        $this->customFieldRepository = $customFieldRepo;
    }

    /**
     * Display a listing of the User.
     *
     * @param UserDataTable $userDataTable
     * @return Response
     */
  
  
    public function about()
    {
        return view('about');
    }
  
    public function termsofservice()
    {
        return view('termsofservice');
    }
  
    public function onlineordering()
    {
        return view('onlineordering');
    }
  
    public function csrpolicy()
    {
        return view('csr');
    }
  
    public function guidelines()
    {
        return view('guidelinespolicies');
    }
  
    public function apipolicy()
    {
        return view('apipolicy');
    }
  

  
   public function contact()
    {
        return view('contact');
    }
  
  
  
    public function home()
    {
        return view('welcome');
    }
  
  
      public function privacy()
    {
        return view('privacypolicy');
    }
  
      public function policy()
    {
        return view('privacypolicy');
    }

   
}
