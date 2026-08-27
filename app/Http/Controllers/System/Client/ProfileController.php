<?php

namespace App\Http\Controllers\System\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Intervention\Image\Facades\Image;

use App\Models\User;

use Auth;

use App\Http\Requests\Client\UpdateClientProfileRequest;

class ProfileController extends Controller
{
    public function __construct()
        {
            $this->middleware('auth');
        }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
       $user = User::findOrFail(Auth::user()->id);
       return view(('system.client.profile.profile'), compact('user'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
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
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit()
    {
        $client = User::findOrFail(Auth::user()->id);
        if(!isset($client) || empty($client)) {
        	abort(404);
        }
        return view('system.client.profile.edit', compact('client'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
     
       User::whereId(Auth::user()->id)
            ->update([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'state' => $request->state,
                'mobile' => $request->mobile,
				'tax_id' => $request->tax_id,
                'email' => $request->email,
                'street_address' => $request->street_address,
                'city' => $request->city,
                'country' => $request->country,
                'state' => $request->state,
                'post_code' => $request->post_code,
                'wallet_address' => $request->wallet_address,
                'profile_image' => $request->profile_image,
            ]);

           
         
        if ($request->hasFile('id_card')) 
        {    
          	$user = User::find(Auth::user()->id);

	        $image = $request->file('id_card');
	        $filename = time() . '.' . $image->getClientOriginalExtension();
	        $location = 'assets/img/client/id_cards/'. $filename;
	        Image::make($image)->save($location);
	          
	        $user->id_card = $filename;
	        $user->save();
        } 
      
        return redirect()->route('profile.index')
                         ->with('success', "Profile updated successfully.");    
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
