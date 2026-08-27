<?php

namespace App\Http\Controllers\System\Client;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Session;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
        public function __construct()
        {
            $this->middleware('auth');
        }

    /**
     * Show the application dashboard.
     *
     *  @return \Illuminate\Contracts\Support\Renderable
     */
        public function home()
        {
            return view('system.client.home.home');
        }

    
    

}
