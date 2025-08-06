<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\Setting;
// use Image;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;
class SiteSettingController extends Controller
{
    public function general()
    {
        return view('admin.siteSettings.index');
    }

    public function generalStore(Request $request)
    {
        $request->validate([
            'email' => 'nullable|email',
        ]);
        Setting::update('site_name', $request->get('site_name'));
        Setting::update('email', $request->get('email'));
        Setting::update('telephone', $request->get('telephone'));
        Setting::update('mobile1', $request->get('mobile1'));
        Setting::update('mobile2', $request->get('mobile2'));
        Setting::update('address', $request->get('address'));
        Setting::update('office_time', $request->get('office_time'));

        return redirect()->route('admin.settings.general')->with('success','Site Settings Updated Successfully');

    }

    public function socialMediaStore(Request $request)
    {
        Setting::update('pinterest', $request->get('pinterest'));
        Setting::update('flicker', $request->get('flicker'));
        Setting::update('facebook', $request->get('facebook'));
        Setting::update('instagram', $request->get('instagram'));
        Setting::update('twitter', $request->get('twitter'));
        Setting::update('whatsapp', $request->get('whatsapp'));
        Setting::update('viber', $request->get('viber'));
        Setting::update('youtube', $request->get('youtube'));
        Setting::update('tiktok', $request->get('tiktok'));

        return redirect()->route('admin.settings.general')->with('success','Site Settings Updated Successfully');

    }

    public function homePageStore(Request $request)
    {
        // Validate the request
        $request->validate([
            'image_name' => 'nullable|image|mimes:png,jpg,jpeg',
        ]);

        // Retrieve existing homePage settings
        $settings = Setting::get('homePage') ?? [];

        // Handle image upload if present
        if ($request->hasFile('image_name')) {
            $file = $request->file('image_name');
            $imageType = $file->getClientOriginalExtension();
            $imageName = md5($file->getClientOriginalName() . microtime()) . '.' . $imageType;
            $path = 'public/home-page/';

            // Ensure the storage directory exists
            if (!Storage::exists($path)) {
                Storage::makeDirectory($path);
            }

            // Delete the old image if it exists
            if (!empty($settings['image_name']) && Storage::exists($path . $settings['image_name'])) {
                Storage::delete($path . $settings['image_name']);
            }

            // Store new image
            $image = Image::make($file)->encode('jpg', 100);
            Storage::put($path . $imageName, (string) $image);

            // Update settings with the new image details
            $settings['image_name'] = $imageName;
            $settings['image_type'] = $imageType;
        }

        // Update settings with other homepage data
        foreach ($request->except('_token', 'image_name') as $key => $value) {
            $settings[$key] = $value;
        }

        // Save the updated settings
        Setting::update('homePage', $settings);

        return redirect()->route('admin.settings.general')->with('success', 'Home Page Updated Successfully');
    }


    public function contactUsStore(Request $request)
    {
        // Validate the request
        $request->validate([
            'image_name' => 'nullable|image|mimes:png,jpg,jpeg',
        ]);

        // Retrieve existing contactUs settings
        $settings = Setting::get('contactUs') ?? [];

        // Handle image upload if present
        if ($request->hasFile('image_name')) {
            $file = $request->file('image_name');
            $imageType = $file->getClientOriginalExtension();
            $imageName = md5($file->getClientOriginalName() . microtime()) . '.' . $imageType;
            $path = 'public/contact-page/';

            // Ensure the storage directory exists
            if (!Storage::exists($path)) {
                Storage::makeDirectory($path);
            }

            // Delete the old image if it exists
            if (!empty($settings['image_name']) && Storage::exists($path . $settings['image_name'])) {
                Storage::delete($path . $settings['image_name']);
            }

            // Store new image
            $image = Image::make($file)->encode('jpg', 100);
            Storage::put($path . $imageName, (string) $image);

            // Update settings with the new image details
            $settings['image_name'] = $imageName;
            $settings['image_type'] = $imageType;
        }

        // Update settings with other homepage data
        foreach ($request->except('_token', 'image_name') as $key => $value) {
            $settings[$key] = $value;
        }

        // Save the updated settings
        Setting::update('contactUs', $settings);

        return redirect()->route('admin.settings.general')->with('success', 'Contact Page Updated Successfully');
    }

    public function seoManager()
    {
        return view('admin.siteSettings.seo-manager');
    }

    public function seoManagerStore(Request $request)
    {
        // Validate the request
        $request->validate([
            'og_image' => 'nullable|image|mimes:png,jpg,jpeg',
        ]);

        // Retrieve existing homePageSeo settings
        $settings = Setting::get('homePageSeo') ?? [];

        // Handle image upload if present
        if ($request->hasFile('og_image')) {
            $file = $request->file('og_image');
            $imageType = $file->getClientOriginalExtension();
            $imageName = md5($file->getClientOriginalName() . microtime()) . '.' . $imageType;
            $path = 'public/site-settings/';

            // Ensure the storage directory exists
            if (!Storage::exists($path)) {
                Storage::makeDirectory($path);
            }

            // Delete the old image if it exists
            if (!empty($settings['og_image']) && Storage::exists($path . $settings['og_image'])) {
                Storage::delete($path . $settings['og_image']);
            }

            // Store new image
            $image = Image::make($file)->encode('jpg', 100);
            Storage::put($path . $imageName, (string) $image);

            // Update settings with the new image details
            $settings['og_image'] = $imageName;
            $settings['image_type'] = $imageType;
        }

        // Update settings with other homePageSeo data
        foreach ($request->except('_token', 'og_image') as $key => $value) {
            $settings[$key] = $value;
        }

        // Save the updated settings
        Setting::update('homePageSeo', $settings);

        return back()->with('success', 'Seo Manager Updated Successfully');
    }

}
