<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;
use App\Domain\User\UserService;
class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
    public function __construct(
        protected UserService $userService
    ) {
    }
    protected function uid(){
        $requestUid = request()->get('test_user_session');
       
        if ($requestUid != null && $this->userService->getRole() === 'admin') {
            return $requestUid;
        } else {
           
            return Auth::id();
        }
    }
}
