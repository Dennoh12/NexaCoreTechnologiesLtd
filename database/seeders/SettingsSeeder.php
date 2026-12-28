<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'company_name'        => 'NexaCore Technologies Ltd',
            'tagline'             => 'Your Digital Transformation Partner',
            'about_short'         => 'We are a Nairobi-based IT company delivering cutting-edge digital solutions to businesses across Kenya and East Africa.',
            'site_url'            => 'https://nexacoretech.co.ke',
            'currency'            => 'KES',
            'contact_email'       => 'info@nexacoretech.co.ke',
            'contact_phone'       => '+254 700 000 000',
            'address'             => 'NexaCore House, Westlands',
            'business_hours'      => "Mon to Fri: 8am to 6pm\nSat: 9am to 2pm",
            'city'                => 'Nairobi',
            'country'             => 'Kenya',
            'social_facebook'     => 'https://facebook.com/nexacoretech',
            'social_twitter'      => 'https://twitter.com/nexacoretech',
            'social_linkedin'     => 'https://linkedin.com/company/nexacoretech',
            'social_instagram'    => 'https://instagram.com/nexacoretech',
            'mail_from_name'      => 'NexaCore Technologies',
            'mail_from_address'   => 'noreply@nexacoretech.co.ke',
            'default_tax_rate'    => '16',
            'payment_terms_days'  => '14',
            'invoice_footer'      => 'Payment can be made via M-Pesa Paybill or Bank Transfer. For queries, contact accounts@nexacoretech.co.ke.',
            'maintenance_mode'    => '0',
        ];

        foreach ($settings as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
