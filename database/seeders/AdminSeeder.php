<?php

namespace Database\Seeders;

use App\Models\HomeAbout;
use App\Models\HomeContact;
use App\Models\HomeSetting;
use App\Models\PaymentSetting;
use App\Models\SeoManager;
use App\Models\SiteSetting;
use App\Models\SmtpSetting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('users')->insert([
	        'name' => 'admin',
	        'email' => 'admin@test.com',
	        'password' => bcrypt('test123'),
	        'is_admin' => '1',
            'status' => '1',
            'email_verified_at' => date('Y'),
	    ]);
        
    }
}
