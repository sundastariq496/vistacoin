<?php

namespace App\Http\Controllers\System\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subscriber;
use App\Models\Contact;
use App\Mail\SubscriberEmail;
use App\Mail\ContactFormEmail;
use DB;
use Mail;
use Validator;
use Session;
use App\Http\Requests\Client\ContactFormRequest;

class FrontendController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        return view('system.front.pages.index');  

    }

   
    public function subscriberStore(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'email' => 'required|email|max:255|string',
        ]);

        if ($validator->fails()) {
            return response()->json('validator',401);
        }
        $subscriber_email = $request->email;

        $subscriber = new Subscriber();

        $subscriber->email = $subscriber_email;

        try{
            $subscriber->save();
            
        }
        catch (\Illuminate\Database\QueryException $e){

            $errorCode = $e->errorInfo[1];
            if($errorCode == 1062){
                return response()->json(['response' => 'Duplicate'], '400');
            }
        }
        return response()->json(['response' => 'partial_success'], '201');

//        $objSubscriber = new \stdClass();
//        $objSubscriber->email = $subscriber_email;
//
//        try {
//
//            Mail::to($subscriber_email)->send(new SubscriberEmail($objSubscriber));
//
//        } catch(\Exception $e) {
//         //   echo $e->getMessage();
//            return response()->json(['response' => 'partial_success'], '200');
//        }
//
//        return response()->json(['response' => 'success'], '200');

    }


    public function contactStore(ContactFormRequest $request)
    {
        
        $objContact = new Contact();
        $objContact->name = $request->name;
        $objContact->email = $request->email;
        $objContact->subject = $request->subject;
        $objContact->message = $request->message;
        $objContact->save();
        
        try {
            
            Mail::to('do-not-reply@peacecoin.io')->send(new ContactFormEmail($objContact));
            
                   } catch(\Exception $e) {
                      echo $e->getMessage();
                       return response()->json(['response' => 'partial_success'], '200');
                   }
            
                   return response()->json(['response' => 'success'], '200');

        // Mail::to('sundas.tariq496@outlook.com')->send(new ContactFormEmail($objContact));
   
        // return back()->with('success', 'Thank You! We have received your enquiry and will respond to you within 24 hours. 
        //  For urgent enquiries please call us on one of the telephone numbers.');

    }
    
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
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
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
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
