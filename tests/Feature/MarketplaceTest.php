<?php

namespace Tests\Feature;

use App\Models\{Category, Order, PayoutRequest, Product, User, Vendor};
use App\Services\CheckoutService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MarketplaceTest extends TestCase
{
    use RefreshDatabase;

    private function makeVendor(string $shop, float $commission = 5, string $status = 'approved'): Vendor
    {
        $user = User::create(['name' => $shop.' Owner', 'email' => str()->slug($shop).'@example.com',
            'password' => 'password', 'role' => 'vendor']);
        return Vendor::create(['user_id' => $user->id, 'shop_name' => $shop, 'slug' => str()->slug($shop),
            'phone' => '01000000001', 'status' => $status, 'commission_rate' => $commission]);
    }

    private function makeProduct(Vendor $vendor, string $name, int $price, int $stock = 10, string $status = 'approved'): Product
    {
        $category = Category::firstOrCreate(['slug' => 'fashion'], ['name' => 'Fashion']);
        return Product::create(['vendor_id' => $vendor->id, 'category_id' => $category->id, 'name' => $name,
            'slug' => str()->slug($name), 'price' => $price, 'stock' => $stock, 'status' => $status]);
    }

    public function test_catalog_shows_approved_products_and_search_works(): void
    {
        $vendor = $this->makeVendor('Alpha Shop');
        $this->makeProduct($vendor, 'Winter Hoodie', 850);
        $this->makeProduct($vendor, 'Hidden Pending Item', 100, status: 'pending');

        $this->get('/')->assertOk()->assertSee('Winter Hoodie')->assertDontSee('Hidden Pending Item');
        $this->get('/?q=Hoodie')->assertOk()->assertSee('Winter Hoodie');
        $this->get('/?q=nonexistent')->assertOk()->assertDontSee('Winter Hoodie');
    }

    public function test_guest_cod_checkout_splits_order_and_calculates_commission(): void
    {
        $alpha = $this->makeVendor('Alpha Shop', 5);      // 5% commission
        $beta = $this->makeVendor('Beta Shop', 10);       // 10% commission
        $hoodie = $this->makeProduct($alpha, 'Winter Hoodie', 1000);
        $lamp = $this->makeProduct($beta, 'Desk Lamp', 500);

        $this->withSession(['cart' => [$hoodie->id => 2, $lamp->id => 1]])
            ->post('/checkout', [
                'customer_name' => 'Demo Buyer', 'customer_phone' => '01000000000',
                'customer_address' => 'Demo address', 'delivery_zone' => 'outside_dhaka',
            ])->assertRedirect();

        $order = Order::with('subOrders')->sole();
        $this->assertSame(2500, $order->subtotal);          // 2*1000 + 500
        $this->assertSame(120, $order->delivery_charge);    // outside Dhaka
        $this->assertSame(2620, $order->total);
        $this->assertSame('cod', $order->payment_method);
        $this->assertCount(2, $order->subOrders);           // split per vendor

        $alphaSub = $order->subOrders->firstWhere('vendor_id', $alpha->id);
        $this->assertSame(2000, $alphaSub->subtotal);
        $this->assertSame(100, $alphaSub->commission_amount); // 5% of 2000
        $this->assertSame(1900, $alphaSub->vendor_earning);

        $betaSub = $order->subOrders->firstWhere('vendor_id', $beta->id);
        $this->assertSame(50, $betaSub->commission_amount);   // 10% of 500
        $this->assertSame(450, $betaSub->vendor_earning);

        $this->assertSame(8, $hoodie->fresh()->stock);        // stock decremented
    }

    public function test_dhaka_delivery_charge_and_empty_cart_guard(): void
    {
        $vendor = $this->makeVendor('Alpha Shop');
        $product = $this->makeProduct($vendor, 'Winter Hoodie', 1000);

        $order = app(CheckoutService::class)->placeOrder(
            ['customer_name' => 'Demo', 'customer_phone' => '01000000000',
             'customer_address' => 'Dhaka', 'delivery_zone' => 'dhaka'],
            [$product->id => 1]
        );
        $this->assertSame(80, $order->delivery_charge);
        $this->assertSame(1080, $order->total);

        $this->withSession(['cart' => []])->get('/checkout')->assertRedirect(route('home'));
    }

    public function test_vendor_balance_and_payout_request_flow(): void
    {
        $vendor = $this->makeVendor('Alpha Shop', 5);
        $product = $this->makeProduct($vendor, 'Winter Hoodie', 2000);
        $order = app(CheckoutService::class)->placeOrder(
            ['customer_name' => 'Demo', 'customer_phone' => '01000000000',
             'customer_address' => 'Dhaka', 'delivery_zone' => 'dhaka'],
            [$product->id => 1]
        );
        // Balance is available only after delivery.
        $this->assertSame(0, $vendor->availableBalance());
        $order->update(['status' => 'delivered']);
        $this->assertSame(1900, $vendor->availableBalance()); // 2000 - 5%

        $this->actingAs($vendor->user)
            ->post('/vendor/payouts', ['amount' => 1000, 'method' => 'bkash', 'account_number' => '01000000001'])
            ->assertRedirect();
        $this->assertSame(900, $vendor->availableBalance());
        $this->assertDatabaseHas('payout_requests', ['vendor_id' => $vendor->id, 'amount' => 1000, 'status' => 'pending']);

        // Over-balance payout is rejected.
        $this->actingAs($vendor->user)
            ->post('/vendor/payouts', ['amount' => 5000, 'method' => 'bkash', 'account_number' => '01000000001'])
            ->assertSessionHasErrors('amount');
        $this->assertSame(1, PayoutRequest::count());
    }

    public function test_admin_approves_vendor_and_product_and_roles_are_enforced(): void
    {
        $admin = User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'password', 'role' => 'admin']);
        $vendor = $this->makeVendor('New Shop', 5, 'pending');
        $product = $this->makeProduct($vendor, 'Pending Product', 300, status: 'pending');

        // Vendor cannot reach admin; product hidden until both approvals land.
        $this->actingAs($vendor->user)->get('/admin')->assertForbidden();
        $this->get('/')->assertDontSee('Pending Product');

        $this->actingAs($admin)->patch("/admin/vendors/{$vendor->id}", ['status' => 'approved', 'commission_rate' => 5])->assertRedirect();
        $this->actingAs($admin)->patch("/admin/products/{$product->id}", ['status' => 'approved'])->assertRedirect();
        $this->assertTrue($vendor->fresh()->isApproved());
        $this->get('/')->assertSee('Pending Product');
    }

    public function test_vendor_registration_starts_pending_with_default_commission(): void
    {
        $this->post('/vendor/register', [
            'name' => 'New Seller', 'shop_name' => 'Fresh Shop', 'email' => 'fresh@example.com',
            'phone' => '01000000002', 'password' => 'password123', 'password_confirmation' => 'password123',
        ])->assertRedirect(route('vendor.dashboard'));

        $vendor = Vendor::where('shop_name', 'Fresh Shop')->sole();
        $this->assertSame('pending', $vendor->status);
        $this->assertSame('5.00', (string) $vendor->commission_rate);
    }
}
