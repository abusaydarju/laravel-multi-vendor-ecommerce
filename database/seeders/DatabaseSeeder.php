<?php

namespace Database\Seeders;

use App\Models\{Category, Product, User, Vendor};
use App\Services\CheckoutService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Clearly fake demo data only. No real customers, vendors or orders.
 * Demo logins (password for all: "password"):
 *   admin@example.com / vendor1@example.com / vendor2@example.com / customer@example.com
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');
        User::create(['name' => 'Demo Admin', 'email' => 'admin@example.com', 'password' => $password, 'role' => 'admin']);
        User::create(['name' => 'Demo Customer', 'email' => 'customer@example.com', 'phone' => '01000000000', 'password' => $password, 'role' => 'customer']);

        $categories = collect(['Fashion', 'Electronics', 'Home & Living'])
            ->mapWithKeys(fn ($name) => [$name => Category::create(['name' => $name, 'slug' => Str::slug($name)])]);

        $shops = [
            ['Demo Fashion Store', 'vendor1@example.com', 'approved', [
                ['Premium Winter Hoodie', 'Fashion', 850, 'Warm 300 GSM demo hoodie.'],
                ['Cotton Panjabi', 'Fashion', 1250, 'Demo festive panjabi.'],
                ['Ladies Ready Hijab', 'Fashion', 650, 'Demo ready-to-wear hijab.'],
            ]],
            ['Demo Gadget Shop', 'vendor2@example.com', 'approved', [
                ['Wireless Earbuds', 'Electronics', 1490, 'Demo Bluetooth earbuds.'],
                ['LED Desk Lamp', 'Home & Living', 990, 'Demo rechargeable desk lamp.'],
                ['Wall Clock', 'Home & Living', 1680, 'Demo modern wall clock.'],
            ]],
            ['Pending Demo Shop', 'vendor3@example.com', 'pending', [
                ['Unapproved Demo Product', 'Fashion', 500, 'Waiting for admin approval.'],
            ]],
        ];

        foreach ($shops as [$shopName, $email, $status, $products]) {
            $user = User::create(['name' => $shopName.' Owner', 'email' => $email, 'phone' => '01000000001', 'password' => $password, 'role' => 'vendor']);
            $vendor = Vendor::create([
                'user_id' => $user->id, 'shop_name' => $shopName, 'slug' => Str::slug($shopName),
                'phone' => '01000000001', 'address' => 'Demo address, Dhaka', 'status' => $status,
                'commission_rate' => config('shop.default_commission_rate'),
            ]);
            foreach ($products as [$name, $category, $price, $description]) {
                Product::create([
                    'vendor_id' => $vendor->id, 'category_id' => $categories[$category]->id,
                    'name' => $name, 'slug' => Str::slug($name), 'description' => $description,
                    'price' => $price, 'stock' => 50, 'status' => $status === 'approved' ? 'approved' : 'pending',
                ]);
            }
        }

        // One delivered demo order so vendor balance/payout screens have data.
        $demoProducts = Product::visible()->take(2)->get();
        if ($demoProducts->count() === 2) {
            $order = app(CheckoutService::class)->placeOrder(
                ['customer_name' => 'Demo Customer', 'customer_phone' => '01000000000',
                 'customer_address' => 'Demo address, Dhaka', 'delivery_zone' => 'dhaka'],
                $demoProducts->mapWithKeys(fn ($p) => [$p->id => 1])->all()
            );
            $order->update(['status' => 'delivered']);
            $order->subOrders()->update(['status' => 'delivered']);
        }

        $this->command?->info('Demo logins (password: password): admin@example.com, vendor1@example.com, vendor2@example.com, customer@example.com');
    }
}
