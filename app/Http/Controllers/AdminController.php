<?php

namespace App\Http\Controllers;

use App\Action\File;
use App\Models\Admin;

use App\Models\Client;
use App\Models\Service;
use App\Models\About;
use App\Models\Contact;
use App\Models\Reason;
use App\Models\Testimonial;
use App\Models\ServiceDetail;
use App\Models\ConsultingServices;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function switchLanguage($locale)
    {
        $supportedLocales = ['en', 'bn'];

        if (! in_array($locale, $supportedLocales, true)) {
            $locale = config('app.locale', 'en');
        }

        session()->put('locale', $locale);

        return redirect()->back();
    }

    public function index()
    {
        $admins = Admin::latest()->get();
        return view('Backend.Pages.Admin.index', compact('admins'));
    }
    
    public function services()
    {
            $servicesQuery = Service::query();

            if (Schema::hasColumn('services', 'sort_order')) {
                $servicesQuery->orderBy('sort_order');
            }

            $services = $servicesQuery->latest()->get();
            return view('Backend.Pages.Services.index', compact('services'));
        
    }
        public function services_create()
            {
                
                return view('Backend.Pages.Services.create');
            }

     public function services_store(Request $request)
        {    
            
            $request->validate([
                'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'service_name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'link' => 'nullable|url',
                
            ]);
           // dd($request->all());

            try {
                if (Schema::hasColumn('services', 'sort_order')) {
                    DB::transaction(function () use ($request) {
                        // Keep newest service at the top by shifting existing serials.
                        Service::query()->increment('sort_order');

                        $service = new Service();
                        $service->service_name = $request->service_name;
                        $service->description = $request->description;
                        $service->link = $request->link;
                        $service->status = 'enable'; // Default status
                        $service->sort_order = 1;

                        if ($request->hasFile('logo')) {
                            $file = $request->file('logo');
                            $filename = time() . '_' . $file->getClientOriginalName();
                            $path = $file->storeAs('uploads/services', $filename, 'public');
                            $service->logo = $path;
                        }

                        $service->save();
                    });
                } else {
                    $service = new Service();
                    $service->service_name = $request->service_name;
                    $service->description = $request->description;
                    $service->link = $request->link;
                    $service->status = 'enable'; // Default status

                    if ($request->hasFile('logo')) {
                        $file = $request->file('logo');
                        $filename = time() . '_' . $file->getClientOriginalName();
                        $path = $file->storeAs('uploads/services', $filename, 'public');
                        $service->logo = $path;
                    }

                    $service->save();
                }

                return redirect()->route('admin.services')->with('success', 'Service created successfully.');
            } catch (\Throwable $e) {
                return redirect()->back()->with('error', 'Failed to create service.');
            }
        }

    public function services_edit($service_id){
            $service = Service::findOrFail($service_id);

            return view('Backend.Pages.Services.edit', compact('service'));
        } 
    public function services_update(Request $request, $service_id)
    {       
            $service = Service::findOrFail($service_id);

    $request->validate([
        'service_name' => 'required',
        'description' => 'required',
        'link' => 'nullable',
        'status' => 'required'
    ]);

    if ($request->hasFile('logo')) {

        $logoPath = $request->file('logo')->store('services', 'public');

        $service->logo = $logoPath;
    }

    $service->service_name = $request->service_name;
    $service->description = $request->description;
    $service->link = $request->link;
    $service->status = $request->status;

    $service->save();

    return redirect()->route('admin.services')
        ->with('success','Service updated successfully');
    }                             
        
    public function services_destroy(Service $service)
    {
        // Delete the logo file if it exists
        if ($service->logo && \Storage::disk('public')->exists($service->logo)) {
            \Storage::disk('public')->delete($service->logo);
        }

        // Delete the service record
        $deletedSortOrder = (int) ($service->sort_order ?? 0);
        $service->delete();

        // Close the gap in serials to keep ordering continuous.
        if (Schema::hasColumn('services', 'sort_order') && $deletedSortOrder > 0) {
            Service::query()
                ->where('sort_order', '>', $deletedSortOrder)
                ->decrement('sort_order');
        }

        return redirect()->back()->with('success', 'Service deleted successfully.');
    }

    public function service_show(Service $service)
    {
        $data = [];
        $data['service'] = $service;
        $data['services'] = Service::where('id', '!=', $service->id)->latest()->take(3)->get();
        // dd('sfasdf');

        return view("Backend.Pages.Services.service-details", $data);
    }

    public function service_details_index($service_id)
    {
        $service = Service::findOrFail($service_id);
        $details = ServiceDetail::where('service_id', $service_id)->get();
        
        return view("Backend.Pages.Services.service-details", [
            'service' => $service,
            'details' => $details
        ]);
    }

    public function service_details_update(Request $request, Service $service)
    {
        $request->validate([
            'page_title' => 'required|string|max:255',
            'page_intro' => 'required|string',
            'detail_heading' => 'required|string|max:255',
            'detail_content' => 'required|string',
            'detail_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
        ]);

        $service->page_title = $request->page_title;
        $service->page_intro = $request->page_intro;
        $service->detail_heading = $request->detail_heading;
        $service->detail_content = $request->detail_content;

        if ($request->hasFile('detail_image')) {
            if ($service->detail_image && \Storage::disk('public')->exists($service->detail_image)) {
                \Storage::disk('public')->delete($service->detail_image);
            }

            $file = $request->file('detail_image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $service->detail_image = $file->storeAs('uploads/services/details', $filename, 'public');
        }

        $service->save();

        return redirect()->back()->with('success', 'Service details updated successfully.');
    }


    public function clients()
    {
        $clients = Client::orderBy('sort_order', 'asc')->get();
        return view('Backend.Pages.Clients.clients', compact('clients'));
    }
    public function clients_create()
{
    return view('Backend.Pages.Clients.create');
}

    public function clientsStore(Request $request)
    {
        // 1. Validate Input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048', // Max 2MB
            'opinion' => 'nullable|string|max:1000',
        ]);

        // 2. Create Client
        // The model's mutator (setLogoAttribute) will handle the file upload logic
        $client = Client::create($validated);
        return redirect()->route('admin.clients')->with('success', 'Data saved successfully.');

    }
    public function statusUpdate(Request $request)
    {
        $contact = Contact::find($request->id);

        $contact->status = $request->status;
        $contact->save();

        return response()->json(['success' => true]);
    }

    public function clientsUpdate(Request $request, $id)
    {
        $client = Client::findOrFail($id);

        // Validate Data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'opinion' => 'nullable|string|max:1000',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        // Update Text Fields
        $client->name = $validated['name'];
        $client->opinion = $validated['opinion'];

        // Handle Logo Upload
        if ($request->hasFile('logo')) {
            // Delete old file from storage if it exists
            if ($client->logo && \Storage::disk('public')->exists($client->logo)) {
                \Storage::disk('public')->delete($client->logo);
            }

            // Upload new file
            $file = $request->file('logo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('uploads/clients', $filename, 'public');
            
            $client->logo = $path;
        }

        $client->save();

        // Redirect back to the list with a success message
        return redirect()->back()->with('success', 'Client updated successfully!');
    
    }
    public function about()
{
    $about = About::first(); // get existing data
    return view('Backend.Pages.About.index', compact('about'));
}
    

public function aboutUpdate(Request $request)
{
    // Validate Data
    $validated = $request->validate([
        'tag' => 'nullable|string|max:255',
        'title' => 'required|string|max:255',
        'description' => 'nullable|string|max:1000',
    ]);

    // Get first row or create new
    $about = About::first() ?? new About();

    // Assign values
    $about->tag = $validated['tag'] ?? null;
    $about->title = $validated['title'];
    $about->description = $validated['description'] ?? null;

    // Save data
    $about->save();

    return redirect()->back()->with('success', 'About saved/updated successfully!');
}

    public function reviews()
    {
         $testimonials = Testimonial::where('is_active', true)
            ->latest()
            ->get();

        return view('Backend.Pages.Testimonial.index', compact('testimonials'));
    }
    
    public function reviewsStore(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'position'    => 'nullable|string|max:255',
            'rating'      => 'required|integer|min:1|max:5',
            'review'      => 'required|string',
            'avatar'      => 'nullable|image|mimes:jpg,png,jpeg,webp|max:2048',
        ]);

        $avatarPath = null;

        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('testimonials', 'public');
        }

        Testimonial::create([
            'name'        => $request->name,
            'position'    => $request->position,
            'rating'      => $request->rating,
            'review'      => $request->review,
            'avatar'      => $avatarPath,
            'is_active'   => true,
        ]);

        return back()->with('success', 'Testimonial added successfully');
    }

    public function reviewsUpdate(Request $request, Testimonial $testimonial)
    {
        // Validate input (optional but recommended)
        $request->validate([
            'name' => 'string|max:255',
            'position' => 'string|max:255',
            'review' => 'string',
            'rating' => 'integer|min:1|max:5',
            'avatar' => 'image|mimes:jpg,jpeg,png,gif,webp|max:2048',
        ]);

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            // Delete previous image if exists
            if ($testimonial->avatar && file_exists(storage_path('app/public/' . $testimonial->avatar))) {
                unlink(storage_path('app/public/' . $testimonial->avatar));
            }

            // Store new image
            $imagePath = $request->file('avatar')->store('testimonials', 'public');
            $testimonial->avatar = $imagePath;
        }

        // Update other fields
        $testimonial->name = $request->name;
        $testimonial->position = $request->position;
        $testimonial->review = $request->review;
        $testimonial->rating = $request->rating;

        $testimonial->save();

        return back()->with('success', 'Testimonial updated successfully');
    }

    public function testimonialsDelete(Testimonial $testimonial)
    {
        // Delete the previous image if exists
        if ($testimonial->avatar && file_exists(public_path('uploads/testimonials/' . $testimonial->avatar))) {
            unlink(public_path('uploads/testimonials/' . $testimonial->avatar));
        }

        $testimonial->delete();

        return back()->with('success', 'Testimonial deleted successfully');
    }
    
    public function contact()
    {
        $contact = Contact::latest()->get();
        return view('Backend.Pages.Contact.index', compact('contact'));    
    }


   



public function reasons()
    {
        $reasons = Reason::latest()->get();
        return view('Backend.Pages.Reasons.index', compact('reasons'));
    }

public function reasons_create()
            {
                
                return view('Backend.Pages.Reasons.create');
            }


    public function reasonsstore(Request $request)
    {
        // 1. Validate the input
        $validated = $request->validate([
            'icon'        => 'required|image|mimes:jpeg,png,jpg,svg|max:2048', // Max 2MB
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        // 2. Handle the Image Upload
        $iconPath = null;
        if ($request->hasFile('icon')) {
            // Stores in 'storage/app/public/icons'
            $iconPath = $request->file('icon')->store('icons', 'public');
        }

        // 3. Store data in the database
        Reason::create([
            'icon'   => $iconPath,
            'title'       => $validated['title'],
            'description' => $validated['description'],            
        ]);

        // 4. Redirect back with success message
        return redirect()->route('admin.reasons.index')->with('success', 'Reason created successfully!');
    }
    public function reasonStatusUpdate(Request $request)
{
    $reasons = Reason::find($request->id);

    if($reasons){
        $reasons->status = $request->status;
        $reasons->save();
    }

    return response()->json([
        'success' => true
    ]);
}

 public function services_details($service_id)
    {
        $service_details = ServiceDetail::find($service_id);
        return view('Backend.Pages.Services.service-details', compact('service_details'));    
    }
    public function service_details_create($service_id)
    {
        $service = Service::findOrFail($service_id);
        return view('Backend.Pages.Services.service-details-create', compact('service'));    
    }

    public function serviceDetailStore(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'page_title' => 'required|string|max:255',
            'top_intro_text' => 'required|string',
            'content_heading' => 'required|string|max:255',
            'details_content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'status' => 'required|in:enable,disable',
        ]);

        $detail = new ServiceDetail();
        $detail->service_id = $request->service_id;
        $detail->page_title = $request->page_title;
        $detail->top_intro_text = $request->top_intro_text;
        $detail->content_heading = $request->content_heading;
        $detail->details_content = $request->details_content;
        $detail->status = $request->status;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $detail->image = $file->storeAs('uploads/service-details', $filename, 'public');
        }

        $detail->save();

        return redirect()->route('admin.services.details', $request->service_id)
                        ->with('success', 'Service detail created successfully.');
    }

    public function serviceDetailEdit($detail_id)
    {
        $detail = ServiceDetail::findOrFail($detail_id);
        $service = $detail->service;
        
        return view('Backend.Pages.Services.service-details-create', compact('service', 'detail'));
    }

    public function serviceDetailUpdate(Request $request, $detail_id)
    {
        $detail = ServiceDetail::findOrFail($detail_id);
        
        $request->validate([
            'page_title' => 'required|string|max:255',
            'top_intro_text' => 'required|string',
            'content_heading' => 'required|string|max:255',
            'details_content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'status' => 'required|in:enable,disable',
        ]);

        $detail->page_title = $request->page_title;
        $detail->top_intro_text = $request->top_intro_text;
        $detail->content_heading = $request->content_heading;
        $detail->details_content = $request->details_content;
        $detail->status = $request->status;

        if ($request->hasFile('image')) {
            if ($detail->image && \Storage::disk('public')->exists($detail->image)) {
                \Storage::disk('public')->delete($detail->image);
            }
            
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $detail->image = $file->storeAs('uploads/service-details', $filename, 'public');
        }

        $detail->save();

        return redirect()->route('admin.services.details', $detail->service_id)
                        ->with('success', 'Service detail updated successfully.');
    }

    public function serviceDetailDestroy($detail_id)
    {
        $detail = ServiceDetail::findOrFail($detail_id);
        $service_id = $detail->service_id;
        
        if ($detail->image && \Storage::disk('public')->exists($detail->image)) {
            \Storage::disk('public')->delete($detail->image);
        }
        
        $detail->delete();

        return redirect()->route('admin.services.details', $service_id)
                        ->with('success', 'Service detail deleted successfully.');
    }

   public function consultationServices()
    {
        $consultationServices = ConsultingServices::latest()->get();
        return view('Backend.Pages.Consultation_services.index', compact('consultationServices'));
    }

    public function consultationServicesCreate()
    {
        return view('Backend.Pages.Consultation_services.create');
    }

    public function consultationServicesEdit($id)
    {
        $service = ConsultingServices::findOrFail($id);
        return view('Backend.Pages.Consultation_services.edit', compact('service'));
    }

    public function consultationServiceUpdate(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required|in:enable,disable',
            'image' => 'nullable|image',
        ]);

        $service = ConsultingServices::findOrFail($id);
        $service->title = $request->title;
        $service->description = $request->description;
        $service->status = $request->status;

        if ($request->hasFile('image')) {
            if ($service->image && \Storage::disk('public')->exists($service->image)) {
                \Storage::disk('public')->delete($service->image);
            }
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $service->image = $file->storeAs('uploads/consultation-services', $filename, 'public');
        }

        $service->save();

        return redirect()->route('admin.consultation.services')
            ->with('success', 'Consultation service updated successfully.');
    }

    public function consultationServicesDestroy($id)
    {
        $service = ConsultingServices::findOrFail($id);

        if ($service->image && \Storage::disk('public')->exists($service->image)) {
            \Storage::disk('public')->delete($service->image);
        }

        $service->delete();

        return redirect()->route('admin.consultation.services')
            ->with('success', 'Consultation service deleted successfully.');
    }

    public function consultationServicesStatusUpdate(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:enable,disable',
        ]);

        $service = ConsultingServices::findOrFail($id);
        $service->status = $request->status;
        $service->save();

        return redirect()->route('admin.consultation.services')
            ->with('success', 'Consultation service status updated successfully.');
    }

    public function consultationServicesStore(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'status' => 'required|in:enable,disable',
        ]);

        $consultingService = new ConsultingServices();
        $consultingService->title = $request->title;
        $consultingService->description = $request->description;
        $consultingService->status = $request->status;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $consultingService->image = $file->storeAs('uploads/consultation-services', $filename, 'public');
        }

        $consultingService->save();

        return redirect()->route('admin.consultation.services')
                        ->with('success', 'Consultation service created successfully.');
    }

    



}
