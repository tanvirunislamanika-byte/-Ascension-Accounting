<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use App\Action\File;
use App\Models\Configer;
use App\Http\Requests\StoreConfigerRequest;
use App\Http\Requests\UpdateConfigerRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class ConfigerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $configer = Configer::latest()->first();
        return view('Backend.Pages.Configure.index', compact('configer'));
    }


public function update(Request $request, Configer $configer)
{
    // Gate check...

    // This will now work reliably
    $configer->update([
        'name'        => $request->name,
        'contact_email'       => $request->email,
        'app_password'      => $request->app_password,
        'contact_num'       => $request->phone,
        'address'     => $request->address,
        'companydetail' => $request->companydetail,
        'facebook'    => $request->facebook,
        'twitter'     => $request->twitter,
        'youtube'     => $request->youtube,
        'instagram'   => $request->instagram,
        'video'       => $request->video,
    ]);

    // Logo uploads (these will now be present in $request->file())
    if ($request->hasFile('logo')) {
        if ($configer->logo) {
            File::deleteFile($configer->logo);
        }
        $configer->logo = File::upload($request->file('logo'), 'Configuration', [1000, 400]);
    }

    if ($request->hasFile('logo_two')) {
        if ($configer->logo_two) {
            File::deleteFile($configer->logo_two);
        }
        $configer->logo_two = File::upload($request->file('logo_two'), 'Configuration', [1000, 400]);
    }

    $configer->save(); // If you updated attributes directly

    $this->notificationMessage('Website Configuration Updated Successfully!');
    return redirect()->route('admin.configure');
}
}
