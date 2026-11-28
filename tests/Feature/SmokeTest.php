<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Database\Seeders\DatabaseSeeder;

class SmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_products_endpoint_returns_catalog()
    {
        $response = $this->getJson('/api/products');
        $response->assertStatus(200);
        $response->assertJsonStructure(['success', 'products']);
        $this->assertNotEmpty($response->json('products'));
    }

    public function test_categories_endpoint_and_active_toggle_filter()
    {
        // 1. Get active categories for public
        $catRes = $this->getJson('/api/categories');
        $catRes->assertStatus(200);
        $catRes->assertJsonStructure(['success', 'categories']);
        $categories = $catRes->json('categories');
        $this->assertCount(2, $categories); // vegetables and fruits

        // 2. Admin login & toggle fruits inactive
        $admin = User::where('role', 'admin')->first();
        $token = $admin->createToken('test_admin')->plainTextToken;

        $fruitsCategory = Category::where('slug', 'fruits')->first();
        $this->assertNotNull($fruitsCategory);

        $toggleRes = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->putJson('/api/admin/categories/' . $fruitsCategory->id . '/toggle');
        $toggleRes->assertStatus(200);
        $this->assertFalse($toggleRes->json('is_active'));

        // 3. Check public categories now excludes fruits
        $updatedCatRes = $this->getJson('/api/categories');
        $this->assertCount(1, $updatedCatRes->json('categories'));
        $this->assertEquals('vegetables', $updatedCatRes->json('categories.0.slug'));

        // 4. Check public products now excludes fruits products
        $prodRes = $this->getJson('/api/products');
        $prods = $prodRes->json('products');
        foreach ($prods as $p) {
            $this->assertNotEquals('fruits', $p['category_id']);
        }
    }

    public function test_products_have_unit_options()
    {
        $tomato = Product::where('name', 'like', '%Tomato%')->first();
        $this->assertNotNull($tomato);
        $this->assertIsArray($tomato->unit_options);
        $this->assertGreaterThanOrEqual(2, count($tomato->unit_options));
        $this->assertEquals('500 g', $tomato->unit_options[0]['unit']);
    }

    public function test_admin_login_with_correct_credentials()
    {
        $response = $this->postJson('/api/admin/login', [
            'login' => '9999999999',
            'password' => 'admin123'
        ]);
        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
    }

    public function test_admin_login_rejects_invalid_password()
    {
        $response = $this->postJson('/api/admin/login', [
            'login' => '9999999999',
            'password' => 'wrongpass'
        ]);
        $response->assertStatus(401);
    }

    public function test_customer_otp_flow_and_order_placement()
    {
        // 1. Send OTP
        $sendOtpRes = $this->postJson('/api/auth/send-otp', [
            'phone' => '9876543210'
        ]);
        $sendOtpRes->assertStatus(200);
        $otp = $sendOtpRes->json('otp');

        // 2. Register with OTP
        $regRes = $this->postJson('/api/auth/register', [
            'phone' => '9876543210',
            'name' => 'Ramesh Kumar',
            'password' => 'secret123',
            'otp' => $otp
        ]);
        $regRes->assertStatus(200);
        $token = $regRes->json('token');

        // 3. Place Order
        $orderRes = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/orders', [
                'customer_name' => 'Ramesh Kumar',
                'phone' => '9876543210',
                'address' => 'Flat 101, Sai Apartments',
                'latitude' => '19.0760',
                'longitude' => '72.8777',
                'slot' => 'Instant (25-35 Mins)',
                'items' => [
                    ['id' => 1, 'name' => 'Tomato', 'qty' => 2, 'price' => 35, 'unit' => '1 kg']
                ],
                'subtotal' => 70,
                'delivery_fee' => 25,
                'total_amount' => 95,
                'payment_method' => 'Cash on Delivery'
            ]);
        $orderRes->assertStatus(200);
        $orderRes->assertJson(['success' => true]);
    }

    public function test_settings_can_be_read_and_updated_by_admin()
    {
        $getRes = $this->getJson('/api/settings');
        $getRes->assertStatus(200);
        $getRes->assertJsonStructure(['whatsapp_number', 'support_phone']);

        $admin = User::where('role', 'admin')->first();
        $token = $admin->createToken('test_admin')->plainTextToken;

        $updateRes = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/admin/settings', [
                'whatsapp_number' => '9988776655',
                'support_phone' => '9988776655',
                'store_location' => 'અમદાવાદ, ગુજરાત',
                'delivery_notice' => '૧૫ મિનિટમાં ડિલિવરી'
            ]);
        $updateRes->assertStatus(200);
        $updateRes->assertJson(['success' => true]);

        // Verify updated
        $verifyRes = $this->getJson('/api/settings');
        $this->assertEquals('9988776655', $verifyRes->json('whatsapp_number'));
    }

    public function test_admin_can_view_customers_directory_with_orders_history()
    {
        $admin = User::where('role', 'admin')->first();
        $token = $admin->createToken('test_admin')->plainTextToken;

        $res = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/admin/customers');

        $res->assertStatus(200);
        $res->assertJsonStructure([
            'success',
            'customers' => [
                '*' => [
                    'id',
                    'name',
                    'phone',
                    'orders_count',
                    'total_spent',
                    'recent_orders'
                ]
            ],
            'summary' => [
                'total_customers',
                'customers_with_orders',
                'repeat_customers',
                'total_revenue'
            ]
        ]);
    }

    public function test_admin_settings_support_msg91_otp_configuration_and_toggle()
    {
        $admin = User::where('role', 'admin')->first();
        $token = $admin->createToken('test_admin')->plainTextToken;

        // Toggle to MSG91 mode with keys
        $updateRes = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/admin/settings', [
                'otp_mode' => 'msg91',
                'msg91_auth_key' => 'TEST_AUTH_KEY_12345',
                'msg91_template_id' => 'TEST_TEMPLATE_6789',
                'msg91_sender_id' => 'BFMART'
            ]);
        $updateRes->assertStatus(200);

        $settings = $this->getJson('/api/settings');
        $this->assertEquals('msg91', $settings->json('otp_mode'));
        $this->assertEquals('TEST_AUTH_KEY_12345', $settings->json('msg91_auth_key'));
        $this->assertEquals('TEST_TEMPLATE_6789', $settings->json('msg91_template_id'));

        // Toggle back to demo mode
        $toggleBack = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/admin/settings', [
                'otp_mode' => 'demo'
            ]);
        $toggleBack->assertStatus(200);

        $settingsDemo = $this->getJson('/api/settings');
        $this->assertEquals('demo', $settingsDemo->json('otp_mode'));
    }

    public function test_test_sms_endpoint_in_demo_mode()
    {
        $admin = User::where('role', 'admin')->first();
        $token = $admin->createToken('test_admin')->plainTextToken;

        $res = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/admin/test-sms', [
                'phone' => '9876543210'
            ]);

        $res->assertStatus(200);
        $res->assertJson(['success' => true]);
    }

    public function test_free_delivery_toggle_and_settings()
    {
        $admin = User::where('role', 'admin')->first();
        $token = $admin->createToken('test_admin')->plainTextToken;

        // 1. Disable Free Delivery
        $res = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/admin/settings', [
                'enable_free_delivery' => false,
                'free_delivery_min_order' => 599.0
            ]);
        $res->assertStatus(200);

        $settings = $this->getJson('/api/settings');
        $this->assertFalse($settings->json('enable_free_delivery'));
        $this->assertEquals(599.0, $settings->json('free_delivery_min_order'));

        // 2. Re-enable Free Delivery
        $res2 = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/admin/settings', [
                'enable_free_delivery' => true,
                'free_delivery_min_order' => 499.0
            ]);
        $res2->assertStatus(200);

        $settings2 = $this->getJson('/api/settings');
        $this->assertTrue($settings2->json('enable_free_delivery'));
    }

    public function test_store_closure_modes_and_order_validation()
    {
        $admin = User::where('role', 'admin')->first();
        $token = $admin->createToken('test_admin')->plainTextToken;

        // 1. Set Tomorrow Closed
        $closeTomorrow = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/admin/settings', [
                'is_store_closed' => true,
                'store_closure_type' => 'tomorrow_only',
                'store_closed_reason' => 'Market Holiday Tomorrow',
                'allow_advance_orders' => true,
                'store_reopen_date' => 'Day After Tomorrow'
            ]);
        $closeTomorrow->assertStatus(200);

        // Attempt order for tomorrow should be rejected
        $orderReject = $this->postJson('/api/orders', [
            'customer_name' => 'Kiran Vala',
            'phone' => '9876543210',
            'address' => 'Gundavadi Main Road',
            'slot' => 'Tomorrow (29 Nov) - Morning Slot (7:30 AM - 10:00 AM)',
            'items' => [['id' => 1, 'name' => 'Tomato', 'qty' => 1, 'price' => 30, 'unit' => '500 g']],
            'subtotal' => 30,
            'delivery_fee' => 20,
            'total_amount' => 50,
            'payment_method' => 'Cash on Delivery'
        ]);
        $orderReject->assertStatus(422);
        $this->assertStringContainsString('closed for tomorrow', strtolower($orderReject->json('message')));

        // Order for Day After Tomorrow should succeed
        $orderSuccess = $this->postJson('/api/orders', [
            'customer_name' => 'Kiran Vala',
            'phone' => '9876543210',
            'address' => 'Gundavadi Main Road',
            'slot' => 'Day After Tomorrow (30 Nov) - Morning Slot (7:30 AM - 10:00 AM)',
            'items' => [['id' => 1, 'name' => 'Tomato', 'qty' => 1, 'price' => 30, 'unit' => '500 g']],
            'subtotal' => 30,
            'delivery_fee' => 20,
            'total_amount' => 50,
            'payment_method' => 'Cash on Delivery'
        ]);
        $orderSuccess->assertStatus(200);
        $this->assertTrue($orderSuccess->json('success'));

        // 2. Set Immediate Close (No advance orders)
        $closeImmediate = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/admin/settings', [
                'is_store_closed' => true,
                'store_closure_type' => 'immediate',
                'allow_advance_orders' => false
            ]);
        $closeImmediate->assertStatus(200);

        $orderBlockImmediate = $this->postJson('/api/orders', [
            'customer_name' => 'Kiran Vala',
            'phone' => '9876543210',
            'address' => 'Gundavadi Main Road',
            'slot' => 'Instant (25-35 Mins)',
            'items' => [['id' => 1, 'name' => 'Tomato', 'qty' => 1, 'price' => 30, 'unit' => '500 g']],
            'subtotal' => 30,
            'delivery_fee' => 20,
            'total_amount' => 50,
            'payment_method' => 'Cash on Delivery'
        ]);
        $orderBlockImmediate->assertStatus(422);
        $this->assertStringContainsString('temporarily closed', strtolower($orderBlockImmediate->json('message')));

        // 3. Reopen store
        $reopen = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/admin/settings', [
                'is_store_closed' => false
            ]);
        $reopen->assertStatus(200);
    }

    public function test_customer_order_edit_and_cancel_with_slot_cutoff(): void
    {
        $customer = User::firstOrCreate(
            ['phone' => '9898012345'],
            [
                'name' => 'Dipak Bhai',
                'password' => bcrypt('password123'),
                'role' => 'customer'
            ]
        );
        $customerToken = $customer->createToken('test')->plainTextToken;

        // 1. Create an order with a future slot (Tomorrow Evening) -> cutoff not passed
        $orderFuture = Order::create([
            'order_code' => 'BFM-' . strtoupper(uniqid()),
            'user_id' => $customer->id,
            'customer_name' => 'Dipak Bhai',
            'phone' => '9898012345',
            'address' => 'Gundavadi Main Road, Rajkot',
            'slot' => 'Tomorrow (29 Nov) - Evening Slot (4:30 PM - 7:00 PM)',
            'items' => [['id' => 1, 'name' => 'Tomato', 'qty' => 1, 'price' => 30, 'unit' => '500 g']],
            'subtotal' => 30,
            'delivery_fee' => 20,
            'total_amount' => 50,
            'payment_method' => 'Cash on Delivery',
            'status' => 'Pending'
        ]);

        // Customer edits order items before cutoff -> Should Succeed (200)
        $editResponse = $this->withHeader('Authorization', 'Bearer ' . $customerToken)
            ->putJson("/api/orders/{$orderFuture->id}", [
                'items' => [
                    ['id' => 1, 'name' => 'Tomato', 'qty' => 2, 'price' => 30, 'unit' => '500 g'],
                    ['id' => 2, 'name' => 'Bataka', 'qty' => 1, 'price' => 25, 'unit' => '1 kg']
                ],
                'subtotal' => 85,
                'delivery_fee' => 20,
                'total_amount' => 105,
                'address' => 'Gundavadi Main Road, Opp Temple, Rajkot',
                'slot' => 'Tomorrow (29 Nov) - Evening Slot (4:30 PM - 7:00 PM)'
            ]);
        $editResponse->assertStatus(200);
        $this->assertTrue($editResponse->json('success'));
        $this->assertEquals(105, $orderFuture->fresh()->total_amount);
        $this->assertEquals(2, count($orderFuture->fresh()->items));

        // 2. Customer cancels order before cutoff -> Should Succeed (200)
        $cancelResponse = $this->withHeader('Authorization', 'Bearer ' . $customerToken)
            ->deleteJson("/api/orders/{$orderFuture->id}");
        $cancelResponse->assertStatus(200);
        $this->assertTrue($cancelResponse->json('success'));
        $this->assertEquals('Cancelled', $orderFuture->fresh()->status);

        // 3. Test Cutoff Passed: Order created in past or slot already passed
        $orderExpired = Order::create([
            'order_code' => 'BFM-' . strtoupper(uniqid()),
            'user_id' => $customer->id,
            'customer_name' => 'Dipak Bhai',
            'phone' => '9898012345',
            'address' => 'Gundavadi Main Road, Rajkot',
            'slot' => 'Today - Morning Slot (7:30 AM - 10:00 AM)',
            'items' => [['id' => 1, 'name' => 'Tomato', 'qty' => 1, 'price' => 30, 'unit' => '500 g']],
            'subtotal' => 30,
            'delivery_fee' => 20,
            'total_amount' => 50,
            'payment_method' => 'Cash on Delivery',
            'status' => 'Pending',
            'created_at' => now('Asia/Kolkata')->subDays(2) // 2 days ago
        ]);

        // Attempting to edit after cutoff passed -> Should return 422 with Contact Chandreshbhai message
        $editBlocked = $this->withHeader('Authorization', 'Bearer ' . $customerToken)
            ->putJson("/api/orders/{$orderExpired->id}", [
                'items' => [['id' => 1, 'name' => 'Tomato', 'qty' => 3, 'price' => 30, 'unit' => '500 g']],
                'subtotal' => 90,
                'total_amount' => 110
            ]);
        $editBlocked->assertStatus(422);
        $this->assertStringContainsString('cutoff time', strtolower($editBlocked->json('message')));
        $this->assertStringContainsString('chandreshbhai', strtolower($editBlocked->json('message')));

        // Attempting to cancel after cutoff passed -> Should return 422
        $cancelBlocked = $this->withHeader('Authorization', 'Bearer ' . $customerToken)
            ->deleteJson("/api/orders/{$orderExpired->id}");
        $cancelBlocked->assertStatus(422);
        $this->assertStringContainsString('cutoff time has passed', strtolower($cancelBlocked->json('message')));

        // 4. Verify my-orders API attaches is_cutoff_passed flag
        $myOrders = $this->withHeader('Authorization', 'Bearer ' . $customerToken)
            ->getJson('/api/orders/my-orders');
        $myOrders->assertStatus(200);
        $ordersList = $myOrders->json('orders');
        $this->assertNotEmpty($ordersList);
        $this->assertArrayHasKey('is_cutoff_passed', $ordersList[0]);
    }
}
