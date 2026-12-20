<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Staff;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class RestaurantAppTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_home_and_menu_pages_render_correctly(): void
    {
        $home = $this->get('/');
        $home->assertStatus(200);
        $home->assertSee('Pizza Hut');
        $home->assertSee('Black Pepper Pizza');

        $menu = $this->get('/menu');
        $menu->assertStatus(200);
        $menu->assertSee('Daftar Menu Restoran');
        $menu->assertSee('Meat Lovers');

        $filtered = $this->get('/menu?kategori=Pizza&q=Supreme');
        $filtered->assertStatus(200);
        $filtered->assertSee('Super Supreme');
        $filtered->assertDontSee('Garlic Bread');

        $emptySearch = $this->get('/menu?q=MenuTidakAdaXYZ');
        $emptySearch->assertStatus(200);
        $emptySearch->assertSee('Menu tidak ditemukan');
    }

    public function test_customer_registration_login_and_logout_flow(): void
    {
        $this->post('/register', [
            'firstName' => 'Budi',
            'lastName' => 'Santoso',
            'email' => 'budi.test@gmail.com',
            'contact' => '081234567890',
            'password' => 'rahasia123',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseHas('users', [
            'email' => 'budi.test@gmail.com',
            'firstName' => 'Budi',
        ]);

        // Wrong password fails
        $this->post('/login', [
            'email' => 'budi.test@gmail.com',
            'password' => 'salahpassword',
        ])->assertSessionHas('error');

        // Valid login succeeds
        $this->post('/login', [
            'email' => 'budi.test@gmail.com',
            'password' => 'rahasia123',
        ])->assertRedirect(route('menu.index'));

        $this->assertAuthenticatedAs(User::find('budi.test@gmail.com'), 'web');

        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest('web');
    }

    public function test_staff_authentication_and_role_guard(): void
    {
        // Guest redirected to backend login
        $this->get('/backend/beranda')->assertRedirect(route('backend.login'));

        // Delivery boy cannot access admin panel
        $this->post('/login', [
            'email' => 'ravi@gmail.com',
            'password' => 'ravi123',
        ])->assertSessionHas('error');

        $this->assertGuest('staff');

        // Admin can log in and view dashboard
        $this->post('/login', [
            'email' => 'admin@gmail.com',
            'password' => 'admin2024',
        ])->assertRedirect(route('backend.beranda'));

        $this->get('/backend/beranda')
            ->assertStatus(200)
            ->assertSee('Ringkasan Operasional')
            ->assertSee('Rekap Penjualan per Kategori');
    }

    public function test_customer_cart_checkout_and_order_cancel_flow(): void
    {
        $user = User::findOrFail('pelanggan@gmail.com');
        $pizza = MenuItem::where('itemName', 'Super Supreme')->firstOrFail();
        $unavailable = MenuItem::where('status', 'Unavailable')->firstOrFail();

        // Unavailable menu rejected
        $this->actingAs($user, 'web')
            ->postJson('/cart/add', ['itemId' => $unavailable->itemId])
            ->assertStatus(422)
            ->assertJson(['success' => false]);

        // Add available menu
        $this->actingAs($user, 'web')
            ->postJson('/cart/add', ['itemId' => $pizza->itemId])
            ->assertStatus(200)
            ->assertJson(['success' => true]);

        // Adding existing item again increments quantity automatically
        $this->actingAs($user, 'web')
            ->postJson('/cart/add', ['itemId' => $pizza->itemId])
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'quantity' => 2,
            ]);

        $cartItem = Cart::where('email', $user->email)->where('itemName', 'Super Supreme')->firstOrFail();
        $this->assertEquals(2, (int) $cartItem->quantity);
        $this->assertEquals($pizza->price * 2, (int) $cartItem->total_price);

        // Update qty explicitly via PATCH
        $this->actingAs($user, 'web')
            ->patchJson('/cart/' . $cartItem->id, ['quantity' => 2])
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'quantity' => 2,
                'total_price' => $pizza->price * 2,
            ]);

        // Review checkout
        $this->actingAs($user, 'web')
            ->post('/orders/review', [
                'selected_items' => [$cartItem->id],
                'payment_mode' => 'Cash',
            ])
            ->assertStatus(200)
            ->assertSee('Super Supreme');

        // Place order
        $response = $this->actingAs($user, 'web')
            ->post('/orders', [
                'firstName' => 'Pelanggan',
                'lastName' => 'Demo',
                'contact' => '081234567890',
                'address' => 'Jl. Transyogi No. 99 Cibubur',
                'order_note' => 'Tambah saus sambal',
                'payment_mode' => 'Cash',
                'selected_items' => [$cartItem->id],
            ]);

        $order = Order::where('email', $user->email)->orderByDesc('order_id')->firstOrFail();
        $response->assertRedirect(route('orders.confirm', $order->order_id));

        $expectedSubtotal = $pizza->price * 2;
        $this->assertEquals($expectedSubtotal, (int) $order->sub_total);
        $this->assertEquals($expectedSubtotal + 10000, (int) $order->grand_total);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->order_id,
            'itemName' => 'Super Supreme',
            'quantity' => 2,
        ]);
        $this->assertDatabaseMissing('cart', ['id' => $cartItem->id]);

        // Confirm receipt page & order history
        $this->actingAs($user, 'web')->get(route('orders.confirm', $order->order_id))->assertStatus(200);
        $this->actingAs($user, 'web')->get('/orders?status=Pending')->assertStatus(200)->assertSee('#' . $order->order_id);

        // Cancel order
        $this->actingAs($user, 'web')
            ->post(route('orders.cancel', $order->order_id), [
                'cancel_reason' => 'Salah pilih alamat pengantaran',
            ])
            ->assertRedirect(route('orders.index'));

        $this->assertDatabaseHas('orders', [
            'order_id' => $order->order_id,
            'order_status' => 'Cancelled',
            'cancel_reason' => 'Salah pilih alamat pengantaran',
        ]);
    }

    public function test_admin_crud_kategori_menu_order_user_staff_and_reports(): void
    {
        $admin = Staff::where('email', 'admin@gmail.com')->firstOrFail();

        // Kategori CRUD
        $this->actingAs($admin, 'staff')
            ->post(route('backend.kategori.store'), ['catName' => 'Dessert'])
            ->assertRedirect(route('backend.kategori.index'));
        $cat = MenuCategory::where('catName', 'Dessert')->firstOrFail();

        $this->actingAs($admin, 'staff')
            ->put(route('backend.kategori.update', $cat->catId), ['catName' => 'Dessert Spesial'])
            ->assertRedirect(route('backend.kategori.index'));
        $this->assertDatabaseHas('menucategory', ['catName' => 'Dessert Spesial']);

        // Menu CRUD with fake image upload
        $fakeImage = UploadedFile::fake()->image('cake.jpg', 600, 400);
        $this->actingAs($admin, 'staff')
            ->post(route('backend.menu.store'), [
                'itemName' => 'Tiramisu Slice',
                'catName' => 'Dessert Spesial',
                'price' => 38000,
                'status' => 'Available',
                'description' => 'Kue tiramisu lembut dengan taburan kakao.',
                'is_popular' => 1,
                'image' => $fakeImage,
            ])
            ->assertRedirect(route('backend.menu.index'));

        $menu = MenuItem::where('itemName', 'Tiramisu Slice')->firstOrFail();
        $this->actingAs($admin, 'staff')->get(route('backend.menu.show', $menu->itemId))->assertStatus(200);
        $this->actingAs($admin, 'staff')
            ->patch(route('backend.menu.togglePopular', $menu->itemId))
            ->assertRedirect();
        $this->assertFalse($menu->fresh()->is_popular);

        $uploadedPath = public_path('storage/img-menu/' . $menu->image);
        $this->actingAs($admin, 'staff')
            ->delete(route('backend.menu.destroy', $menu->itemId))
            ->assertRedirect(route('backend.menu.index'));
        $this->assertFalse(File::exists($uploadedPath));

        $this->actingAs($admin, 'staff')
            ->delete(route('backend.kategori.destroy', $cat->catId))
            ->assertRedirect(route('backend.kategori.index'));

        // Order status & payment management
        $order = Order::firstOrFail();
        $this->actingAs($admin, 'staff')->get(route('backend.order.show', $order->order_id))->assertStatus(200);

        // Cancelled without reason fails validation
        $this->actingAs($admin, 'staff')
            ->patch(route('backend.order.updateStatus', $order->order_id), [
                'order_status' => 'Cancelled',
                'cancel_reason' => '',
            ])
            ->assertSessionHasErrors('cancel_reason');

        $this->actingAs($admin, 'staff')
            ->patch(route('backend.order.updateStatus', $order->order_id), [
                'order_status' => 'On the way',
            ])
            ->assertRedirect(route('backend.order.show', $order->order_id));

        $this->actingAs($admin, 'staff')
            ->patch(route('backend.order.updatePaymentStatus', $order->order_id), [
                'payment_status' => 'Successful',
            ])
            ->assertRedirect(route('backend.order.show', $order->order_id));

        // Pertemuan 12 Laporan routes & date validation
        $this->actingAs($admin, 'staff')->get(route('backend.laporan.formorder'))->assertStatus(200);
        $this->actingAs($admin, 'staff')->get(route('backend.laporan.formmenu'))->assertStatus(200);
        $this->actingAs($admin, 'staff')->get(route('backend.laporan.formuser'))->assertStatus(200);

        $this->actingAs($admin, 'staff')
            ->post(route('backend.laporan.cetakorder'), [
                'tanggal_awal' => '2026-12-31',
                'tanggal_akhir' => '2025-01-01',
            ])
            ->assertSessionHasErrors('tanggal_akhir');

        $this->actingAs($admin, 'staff')
            ->post(route('backend.laporan.cetakorder'), [
                'tanggal_awal' => '2025-01-01',
                'tanggal_akhir' => '2026-12-31',
            ])
            ->assertStatus(200)
            ->assertSee('Laporan Data Pesanan');

        $this->actingAs($admin, 'staff')
            ->post(route('backend.laporan.cetakmenu'), [
                'tanggal_awal' => '2025-01-01',
                'tanggal_akhir' => '2026-12-31',
            ])
            ->assertStatus(200)
            ->assertSee('Laporan Data Menu Restoran');

        $this->actingAs($admin, 'staff')
            ->post(route('backend.laporan.cetakuser'), [
                'tanggal_awal' => '2024-01-01',
                'tanggal_akhir' => '2026-12-31',
            ])
            ->assertStatus(200)
            ->assertSee('Laporan Data Pelanggan');
    }

    public function test_admin_user_staff_crud_and_profiles(): void
    {
        $admin = Staff::where('email', 'admin@gmail.com')->firstOrFail();

        // User CRUD
        $this->actingAs($admin, 'staff')
            ->post(route('backend.user.store'), [
                'email' => 'baru.user@gmail.com',
                'firstName' => 'Siti',
                'lastName' => 'Rahma',
                'contact' => '081398765432',
                'password' => 'password123',
            ])
            ->assertRedirect(route('backend.user.index'));

        $this->actingAs($admin, 'staff')
            ->put(route('backend.user.update', 'baru.user@gmail.com'), [
                'firstName' => 'Siti',
                'lastName' => 'Rahmawati',
                'contact' => '081398765499',
            ])
            ->assertRedirect(route('backend.user.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'baru.user@gmail.com',
            'lastName' => 'Rahmawati',
        ]);

        $this->actingAs($admin, 'staff')
            ->delete(route('backend.user.destroy', 'baru.user@gmail.com'))
            ->assertRedirect(route('backend.user.index'));

        // Staff CRUD + self-delete guard
        $this->actingAs($admin, 'staff')
            ->delete(route('backend.staff.destroy', $admin->id))
            ->assertSessionHas('error');

        $this->actingAs($admin, 'staff')
            ->post(route('backend.staff.store'), [
                'email' => 'waiter.baru@gmail.com',
                'firstName' => 'Andi',
                'lastName' => 'Pratama',
                'contact' => '081211112222',
                'role' => 'waiter',
                'password' => 'waiter123',
            ])
            ->assertRedirect(route('backend.staff.index'));

        $newStaff = Staff::where('email', 'waiter.baru@gmail.com')->firstOrFail();

        $this->actingAs($admin, 'staff')
            ->put(route('backend.staff.update', $newStaff->id), [
                'firstName' => 'Andi',
                'lastName' => 'Wijaya',
                'contact' => '081211113333',
                'role' => 'admin',
            ])
            ->assertRedirect(route('backend.staff.index'));

        $this->assertDatabaseHas('staff', [
            'id' => $newStaff->id,
            'lastName' => 'Wijaya',
            'role' => 'admin',
        ]);

        $this->actingAs($admin, 'staff')
            ->delete(route('backend.staff.destroy', $newStaff->id))
            ->assertRedirect(route('backend.staff.index'));

        // Admin profile update
        $this->actingAs($admin, 'staff')
            ->put(route('backend.profile.update'), [
                'firstName' => 'Admin',
                'lastName' => 'Pizza Hut',
                'contact' => '081290008888',
            ])
            ->assertRedirect(route('backend.profile.edit'));

        // Customer profile update
        $customer = User::findOrFail('pelanggan@gmail.com');
        $this->actingAs($customer, 'web')
            ->put(route('profile.update'), [
                'firstName' => 'Pelanggan',
                'lastName' => 'Utama',
                'contact' => '081277778888',
            ])
            ->assertRedirect(route('profile.edit'));
    }

    public function test_adding_same_menu_item_repeatedly_increments_cart_quantity_and_caps_at_50(): void
    {
        $user = User::findOrFail('pelanggan@gmail.com');
        Cart::where('email', $user->email)->delete();
        $pizza = MenuItem::where('itemName', 'Meat Lovers')->firstOrFail();

        $this->actingAs($user, 'web')
            ->postJson('/cart/add', ['itemId' => $pizza->itemId])
            ->assertStatus(200)
            ->assertJson(['success' => true, 'quantity' => 1, 'count' => 1]);

        $this->actingAs($user, 'web')
            ->postJson('/cart/add', ['itemId' => $pizza->itemId])
            ->assertStatus(200)
            ->assertJson(['success' => true, 'quantity' => 2, 'count' => 2]);

        $this->actingAs($user, 'web')
            ->postJson('/cart/add', ['itemId' => $pizza->itemId])
            ->assertStatus(200)
            ->assertJson(['success' => true, 'quantity' => 3, 'count' => 3]);

        $row = Cart::where('email', $user->email)->where('itemName', 'Meat Lovers')->firstOrFail();
        $this->assertEquals(3, (int) $row->quantity);
        $this->assertEquals($pizza->price * 3, (int) $row->total_price);

        // Cap at 50 portions
        $row->update(['quantity' => 50, 'total_price' => $pizza->price * 50]);
        $this->actingAs($user, 'web')
            ->postJson('/cart/add', ['itemId' => $pizza->itemId])
            ->assertStatus(422)
            ->assertJson(['success' => false]);
    }

    public function test_reverse_proxy_https_and_cloudflare_headers_emit_secure_or_relative_urls_without_mixed_content(): void
    {
        $user = User::findOrFail('pelanggan@gmail.com');

        // 1. Standard X-Forwarded-Proto: https behind reverse proxy
        $homeHttps = $this->actingAs($user, 'web')
            ->withHeaders([
                'X-Forwarded-Proto' => 'https',
            ])
            ->get('http://itsisan.my.id/');

        $homeHttps->assertStatus(200);
        $this->assertStringNotContainsString('http://itsisan.my.id', $homeHttps->getContent());

        // 2. Cloudflare CF-Visitor https even if intermediate proxy sent X-Forwarded-Proto: http
        $pendingOrder = Order::create([
            'email' => $user->email,
            'firstName' => $user->firstName,
            'lastName' => $user->lastName,
            'phone' => $user->contact,
            'address' => 'Jl. Cibubur No. 10',
            'pmode' => 'Cash',
            'payment_status' => 'Pending',
            'sub_total' => 140000,
            'grand_total' => 150000,
            'order_status' => 'Pending',
            'note' => '',
        ]);

        $ordersHttps = $this->actingAs($user, 'web')
            ->withHeaders([
                'X-Forwarded-Proto' => 'http',
                'CF-Visitor' => '{"scheme":"https"}',
            ])
            ->get('http://itsisan.my.id/orders');

        $ordersHttps->assertStatus(200);
        $this->assertStringNotContainsString('http://itsisan.my.id', $ordersHttps->getContent());

        // Redirects under proxy HTTPS also stay on https://itsisan.my.id
        $cancelRedirect = $this->actingAs($user, 'web')
            ->withHeaders([
                'CF-Visitor' => '{"scheme":"https"}',
            ])
            ->post('http://itsisan.my.id/orders/' . $pendingOrder->order_id . '/cancel', [
                'cancel_reason' => 'Uji pembatalan via HTTPS proxy',
            ]);
        $cancelRedirect->assertRedirect('https://itsisan.my.id/orders');

        // 3. Subsequent plain http://localhost request does NOT stay stuck on https://
        $this->flushHeaders();
        $localHome = $this->get('http://localhost/');
        $localHome->assertStatus(200);
        $this->assertStringNotContainsString('https://localhost', $localHome->getContent());
    }

    public function test_checkout_review_get_fallback_admin_login_while_customer_active_and_non_empty_category_guard(): void
    {
        $user = User::findOrFail('pelanggan@gmail.com');
        $cartItem = Cart::where('email', $user->email)->firstOrFail();

        // POST /orders/review stores checkout selection in session so GET /orders/review works (no 405 on validation redirect)
        $this->actingAs($user, 'web')
            ->post('/orders/review', [
                'selected_items' => [$cartItem->id],
                'payment_mode' => 'Cash',
            ])
            ->assertStatus(200);

        $this->actingAs($user, 'web')
            ->from('/orders/review')
            ->post('/orders', [
                'firstName' => 'Maulana',
                'lastName' => 'Ihsan',
                'contact' => '081234567890',
                'address' => '', // triggers validation failure back to GET /orders/review
                'payment_mode' => 'Cash',
                'selected_items' => [$cartItem->id],
            ])
            ->assertRedirect('/orders/review')
            ->assertSessionHasErrors('address');

        $this->actingAs($user, 'web')
            ->get('/orders/review')
            ->assertStatus(200)
            ->assertSee($cartItem->itemName);

        // Logged-in customer can still open /backend/login without bouncing to /menu
        $this->actingAs($user, 'web')
            ->get('/backend/login')
            ->assertStatus(200)
            ->assertSee('Masuk');

        // Non-empty category cannot be deleted
        $admin = Staff::where('email', 'admin@gmail.com')->firstOrFail();
        $pizzaCat = MenuCategory::where('catName', 'Pizza')->firstOrFail();
        $this->actingAs($admin, 'staff')
            ->delete(route('backend.kategori.destroy', $pizzaCat->catId))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('menucategory', ['catId' => $pizzaCat->catId]);
    }

    public function test_hamburger_icon_and_five_icon_order_status_bar_with_auto_payment_sync(): void
    {
        $user = User::findOrFail('pelanggan@gmail.com');
        $admin = Staff::where('email', 'admin@gmail.com')->firstOrFail();

        // 1. Mobile burger 3-line SVG icon on frontend and backend
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('burger-icon', false)
            ->assertSee('Buka menu navigasi');

        $this->actingAs($admin, 'staff')
            ->get('/backend/beranda')
            ->assertStatus(200)
            ->assertSee('burger-icon', false);

        // 2. Customer 5-icon status tracker on /orders and /profile
        $this->actingAs($user, 'web')
            ->get('/orders')
            ->assertStatus(200)
            ->assertSee('Pesanan Anda')
            ->assertSee('Perlu dibayar')
            ->assertSee('Perlu dikirim')
            ->assertSee('Akan diterima')
            ->assertSee('Selesai')
            ->assertSee('Dibatalkan');

        $this->actingAs($user, 'web')
            ->get('/profile')
            ->assertStatus(200)
            ->assertSee('Pesanan Anda')
            ->assertSee('Perlu dibayar');

        // 3. Admin order detail uses icon stepper (no manual <select id="order_status"> or <select id="payment_status">)
        $cashOrder = Order::create([
            'email' => $user->email,
            'firstName' => $user->firstName,
            'lastName' => $user->lastName,
            'phone' => $user->contact,
            'address' => 'Jl. Cibubur No. 77',
            'pmode' => 'Cash',
            'payment_status' => 'Pending',
            'sub_total' => 140000,
            'grand_total' => 150000,
            'order_status' => 'Pending',
            'note' => '',
        ]);

        $detail = $this->actingAs($admin, 'staff')->get(route('backend.order.show', $cashOrder->order_id));
        $detail->assertStatus(200)
            ->assertSee('Perlu dibayar')
            ->assertSee('Perlu dikirim')
            ->assertSee('Akan diterima')
            ->assertDontSee('<select id="order_status"', false)
            ->assertDontSee('<select id="payment_status"', false);

        // Advancing Cash order to Completed automatically marks payment_status = Successful
        $this->actingAs($admin, 'staff')
            ->patch(route('backend.order.updateStatus', $cashOrder->order_id), [
                'order_status' => 'Completed',
            ])
            ->assertRedirect(route('backend.order.show', $cashOrder->order_id));

        $this->assertDatabaseHas('orders', [
            'order_id' => $cashOrder->order_id,
            'order_status' => 'Completed',
            'payment_status' => 'Successful',
        ]);

        // Cancelling order automatically marks payment_status = Rejected
        $this->actingAs($admin, 'staff')
            ->patch(route('backend.order.updateStatus', $cashOrder->order_id), [
                'order_status' => 'Cancelled',
                'cancel_reason' => 'Stok habis mendadak',
            ])
            ->assertRedirect(route('backend.order.show', $cashOrder->order_id));

        $this->assertDatabaseHas('orders', [
            'order_id' => $cashOrder->order_id,
            'order_status' => 'Cancelled',
            'payment_status' => 'Rejected',
        ]);
    }

    public function test_qris_checkout_and_fullscreen_owi_scan_auto_confirms_payment(): void
    {
        $user = User::findOrFail('pelanggan@gmail.com');
        $pizza = MenuItem::where('itemName', 'Meat Lovers')->firstOrFail();

        $this->actingAs($user, 'web')->postJson('/cart/add', ['itemId' => $pizza->itemId])->assertStatus(200);
        $cartItem = Cart::where('email', $user->email)->where('itemName', 'Meat Lovers')->firstOrFail();

        // Checkout review with QRIS
        $this->actingAs($user, 'web')
            ->post('/orders/review', [
                'selected_items' => [$cartItem->id],
                'payment_mode' => 'QRIS',
            ])
            ->assertStatus(200)
            ->assertSee('QRIS');

        // Place order with QRIS
        $res = $this->actingAs($user, 'web')
            ->post('/orders', [
                'firstName' => 'Maulana',
                'lastName' => 'Ihsan',
                'contact' => '081234567890',
                'address' => 'Jl. Transyogi Cibubur QRIS Test',
                'order_note' => 'Bayar pakai QRIS',
                'payment_mode' => 'QRIS',
                'selected_items' => [$cartItem->id],
            ]);

        $order = Order::where('email', $user->email)->orderByDesc('order_id')->firstOrFail();
        $res->assertRedirect(route('orders.confirm', $order->order_id));
        $this->assertEquals('QRIS', $order->pmode);
        $this->assertEquals('Pending', $order->payment_status);

        // Public scan of /qris/scan?order={id} renders owi.png fullscreen AND auto-marks QRIS payment Successful + Processing
        $scanPage = $this->get('/qris/scan?order=' . $order->order_id);
        $scanPage->assertStatus(200)
            ->assertSee('images/owi.png', false)
            ->assertDontSee('site-header', false);

        $this->assertDatabaseHas('orders', [
            'order_id' => $order->order_id,
            'payment_status' => 'Successful',
            'order_status' => 'Processing',
        ]);

        // Status JSON endpoint returns updated status for live polling
        $this->actingAs($user, 'web')
            ->getJson('/orders/' . $order->order_id . '/status')
            ->assertStatus(200)
            ->assertJson([
                'order_status' => 'Processing',
                'payment_status' => 'Successful',
            ]);
    }
}
