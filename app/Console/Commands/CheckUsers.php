<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Vendor;

class CheckUsers extends Command
{
    protected $signature = 'check:users';
    protected $description = 'Check users and vendors in database';

    public function handle()
    {
        $this->info('=== Veritabanı Kullanıcı Kontrolü ===');
        
        $userCount = User::count();
        $vendorCount = Vendor::count();
        
        $this->info("Toplam Kullanıcı Sayısı: {$userCount}");
        $this->info("Toplam Satıcı Sayısı: {$vendorCount}");
        
        $this->info("\n=== Kullanıcı Listesi ===");
        $users = User::with('vendor')->get();
        
        foreach ($users as $user) {
            $vendorInfo = $user->vendor ? " (Satıcı: {$user->vendor->business_name})" : " (Normal Kullanıcı)";
            $this->line("ID: {$user->id} - {$user->name} ({$user->email}){$vendorInfo}");
        }
        
        return 0;
    }
}