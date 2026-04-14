<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LogoController extends Controller
{
    public function index()
    {
        $logo = Setting::get('site_logo');
        $favicon = Setting::get('site_favicon');
        $siteName = Setting::get('site_name', 'FOCUS Kenya');

        return view('admin.logo.index', compact('logo', 'favicon', 'siteName'));
    }

    public function uploadLogo(Request $request)
    {
        $request->validate([
            'logo' => 'required|image|mimes:jpeg,png,jpg,svg|max:2048'
        ]);

        // Delete old logo
        $oldLogo = Setting::get('site_logo');
        if ($oldLogo && file_exists(public_path($oldLogo))) {
            unlink(public_path($oldLogo));
        }

        $file = $request->file('logo');
        $filename = 'logo_' . time() . '.' . $file->getClientOriginalExtension();

        // Create directory if not exists
        $uploadPath = public_path('uploads/settings');
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        $file->move($uploadPath, $filename);
        $logoPath = 'uploads/settings/' . $filename;

        Setting::set('site_logo', $logoPath, 'image', 'Site Logo');

        return redirect()->back()->with('success', 'Logo uploaded successfully!');
    }

    public function uploadFavicon(Request $request)
    {
        $request->validate([
            'favicon' => 'required|image|mimes:ico,png,jpg|max:1024'
        ]);

        // Delete old favicon
        $oldFavicon = Setting::get('site_favicon');
        if ($oldFavicon && file_exists(public_path($oldFavicon))) {
            unlink(public_path($oldFavicon));
        }

        $file = $request->file('favicon');
        $filename = 'favicon_' . time() . '.' . $file->getClientOriginalExtension();

        $uploadPath = public_path('uploads/settings');
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        $file->move($uploadPath, $filename);
        $faviconPath = 'uploads/settings/' . $filename;

        Setting::set('site_favicon', $faviconPath, 'image', 'Site Favicon');

        return redirect()->back()->with('success', 'Favicon uploaded successfully!');
    }

    public function updateSiteName(Request $request)
    {
        $request->validate([
            'site_name' => 'required|string|max:255'
        ]);

        Setting::set('site_name', $request->site_name, 'text', 'Site Name');

        return redirect()->back()->with('success', 'Site name updated successfully!');
    }

    public function removeLogo()
    {
        $logo = Setting::get('site_logo');
        if ($logo && file_exists(public_path($logo))) {
            unlink(public_path($logo));
        }

        Setting::set('site_logo', null, 'image', 'Site Logo');

        return redirect()->back()->with('success', 'Logo removed successfully!');
    }

    public function removeFavicon()
    {
        $favicon = Setting::get('site_favicon');
        if ($favicon && file_exists(public_path($favicon))) {
            unlink(public_path($favicon));
        }

        Setting::set('site_favicon', null, 'image', 'Site Favicon');

        return redirect()->back()->with('success', 'Favicon removed successfully!');
    }
}
