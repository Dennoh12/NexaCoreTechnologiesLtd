<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SettingController extends Controller
{
    public function index()
    {
        return view('admin.settings.index');
    }

    public function update(Request $request)
    {
        $allowed = [
            'company_name', 'tagline', 'about_short', 'site_url', 'currency',
            'contact_email', 'contact_phone', 'address', 'city', 'country', 'maps_url', 'business_hours',
            'social_facebook', 'social_twitter', 'social_instagram', 'social_linkedin',
            'social_youtube', 'social_github',
            'mail_from_name', 'mail_from_address', 'invoice_footer',
            'mpesa_shortcode_display', 'default_tax_rate', 'payment_terms_days',
            'stat_projects', 'stat_clients', 'stat_experience', 'stat_technologies',
        ];

        foreach ($allowed as $key) {
            if ($request->has($key)) {
                Setting::set($key, $request->input($key));
            }
        }

        Cache::flush();

        return back()->with('success', 'Settings saved successfully.');
    }

    public function toggleMaintenance()
    {
        $current = Setting::get('maintenance_mode', '0');
        Setting::set('maintenance_mode', $current === '1' ? '0' : '1');
        $status = Setting::get('maintenance_mode') === '1' ? 'enabled' : 'disabled';
        return back()->with('success', "Maintenance mode {$status}.");
    }
}
