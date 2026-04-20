<?php

namespace App\Http\Controllers;

use App\Models\Frontend\home;

use App\Models\Configer;
use App\Models\ConsultancyRequest;
use App\Models\Client;
use App\Models\Service;
use App\Models\ServiceDetail;
use App\Models\Testimonial;
use App\Models\About;
use App\Models\ConsultingServices;
use App\Models\Reason;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;


class HomePageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(){

        $data = [];
        $data['configer'] = Configer::latest()->first();
        $data['services'] = Service::latest()->get();  
        $data['testimonial'] = Testimonial::latest()->get();  
        $data['reasons'] = Reason::where('status','enable')->latest()->get();// Fetch all services from the database

        return view("Pages.home", $data);
    }
    
    
    public function about(){
        
        $data['about'] = About::first(); 
        
        return view("Pages.about", $data);
    }

    public function consultation_Services(){
        
       $data['consultationServices'] = ConsultingServices::where('status', 'enable')->get(); 
        return view("Pages.consultation_services.index", $data);
    }
    public function services(){
        $data = [];
        $data['configer'] = Configer::latest()->first();
        $data['services'] = Service::get();
        return view("Pages.services", $data);
    }
    public function clients(){
        $data = [];
        $data['configer'] = Configer::latest()->first();
        $data['clients'] = Client::latest()->get();
        return view("Pages.clients", $data);
    }
    public function contact(){
        $data = [];
        $data['configer'] = Configer::latest()->first();

        return view("Pages.contact", $data);
    }
    
    
public function contact_store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'phone' => 'required',
        'service' => 'required',
        'message' => 'nullable',
    ]);

    Contact::create([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'service' => $request->service,
        'message' => $request->message,
        'status' => 'pending',
    ]);

    $config = Configer::latest()->first();

    // Prepare data
    $contactData = [
        'name'    => $request->name,
        'email'   => $request->email,
        'phone'   => $request->phone,
        'service' => $request->service,
        'message' => $request->message,
    ];

    // ✅ Only send email if config exists AND both fields are not empty
    if (!empty($config?->contact_email) && !empty($config?->app_password)) {

        $contact_email = $config->contact_email;
        $app_password  = $config->app_password;

        config([
            'mail.mailers.dynamic_smtp' => [
                'transport'  => 'smtp',
                'host'       => 'smtp.gmail.com',
                'port'       => 587,
                'encryption' => 'tls',
                'username'   => $contact_email,
                'password'   => $app_password,
                'timeout'    => null,
            ],
            'mail.from.address' => $contact_email,
            'mail.from.name'    => 'My Website',
        ]);

        try {
            Mail::mailer('dynamic_smtp')->send(
                'emails.email',
                ['contact' => $contactData],
                function ($message) use ($contact_email, $request) {
                    $message->to($contact_email)
                            ->subject('New Contact Form Submission')
                            ->from($contact_email, 'My Website')
                            ->replyTo($request->email, $request->name);
                }
            );
        } catch (\Exception $e) {
            // ✅ Ignore mail error silently (optional: log it)
            \Log::error('Mail send failed: ' . $e->getMessage());
        }
    }
    return redirect()->back()->with('success', 'Your contact request has been submitted successfully!');
}

    public function tax($id){
        $data = [];
        $data['configer'] = Configer::latest()->first();
        $data['serviceDetail'] = ServiceDetail::find($id);
        $data['service'] = $data['serviceDetail'] ? $data['serviceDetail']->service : null;
        return view("Pages.Tax.index", $data);
    }
    public function bookkeeping($id){
        $data = [];
        $data['configer'] = Configer::latest()->first();
        $data['serviceDetail'] = ServiceDetail::find($id);
        $data['service'] = $data['serviceDetail'] ? $data['serviceDetail']->service : null;
        return view("Pages.Bookkeeping.index", $data);
    }
    public function accounting($id){
        $data = [];
        $data['configer'] = Configer::latest()->first();
        $data['serviceDetail'] = ServiceDetail::find($id);
        $data['service'] = $data['serviceDetail'] ? $data['serviceDetail']->service : null;
        return view("Pages.Accounting.index", $data);
    }


}
