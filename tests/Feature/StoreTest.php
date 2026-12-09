<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Cart;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Support\StoreId;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class StoreTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function member(): Account
    {
        return Account::findOrFail('AC002');
    }

    private function admin(): Account
    {
        return Account::findOrFail('AC001');
    }

    private function profileData(): array
    {
        return [
            'username' => 'raka.updated',
            'full_name' => 'Raka Updated',
            'email' => 'raka.updated@example.test',
            'address' => 'Jl. Melati 12, Bandung',
        ];
    }

    private function productData(): array
    {
        return [
            'name' => 'Desktop Organizer',
            'description' => 'A compact organizer for a study desk.',
            'price' => 125000,
            'stock' => 8,
            'category_id' => 'CA004',
        ];
    }

    private function image(): UploadedFile
    {
        return new UploadedFile(public_path('assets/products/desk-lamp.jpg'), 'lamp.jpg', 'image/jpeg', null, true);
    }

    public function test_demo_counts_and_reseeding_preserve_existing_data(): void
    {
        $this->assertDatabaseCount('products', 5);
        $this->assertDatabaseCount('categories', 5);
        $this->assertDatabaseCount('accounts', 2);
        $this->assertDatabaseCount('transactions', 2);
        $this->assertDatabaseCount('transaction_details', 2);
        Product::find('PR001')->update(['stock' => 7]);
        $this->seed();
        $this->assertSame(7, Product::find('PR001')->stock);
        $this->assertDatabaseCount('transactions', 2);
        $this->assertTrue(Hash::check('AdminPass123!', $this->admin()->password));
    }

    public function test_rebranding_preserves_stock_purchases_and_custom_products(): void
    {
        Product::find('PR001')->update([
            'name' => 'Miles Davis - Kind of Blue',
            'image' => 'assets/products/kind-of-blue.webp',
            'stock' => 7,
        ]);
        Product::find('PR002')->update([
            'name' => '33-half Studio Tee',
            'image' => 'assets/products/33half-studio-tee.png',
            'stock' => 4,
        ]);
        Product::find('PR005')->update(['name' => 'My Custom Notebook']);
        ProductCategory::find('CA001')->update(['name' => 'Vinyl Records']);
        TransactionDetail::find('TD001')->update(['product_name' => '33-half Studio Tee']);
        $this->member()->update(['username' => 'raka.records']);

        $migration = require database_path('migrations/2026_12_09_000002_rebrand_demo_catalogue.php');
        $migration->up();

        $this->assertSame('Wireless Headphones', Product::find('PR001')->name);
        $this->assertSame(7, Product::find('PR001')->stock);
        $this->assertSame(4, Product::find('PR002')->stock);
        $this->assertSame('My Custom Notebook', Product::find('PR005')->name);
        $this->assertSame('Electronics', ProductCategory::find('CA001')->name);
        $this->assertSame('raka.member', $this->member()->username);
        $detail = TransactionDetail::find('TD001');
        $this->assertSame('Everyday Cotton Hoodie', $detail->product_name);
        $this->assertSame(225000, $detail->price);
        $this->assertSame(1, $detail->quantity);
        $this->assertDatabaseCount('products', 5);
        $this->assertDatabaseCount('transactions', 2);
    }

    public function test_catalogue_and_footer_use_general_store_branding(): void
    {
        $this->get('/')->assertOk()->assertSee('tokapedia-logo.svg')
            ->assertDontSee('33-half')->assertDontSee('record-border')->assertDontSee('Keep records playing');

        foreach (Product::all() as $product) {
            $this->assertFileExists(public_path($product->image));
            $this->assertStringNotContainsString('33half', $product->image);
        }
    }

    public function test_public_pages_and_guest_navigation(): void
    {
        foreach (['/', '/login', '/register', '/search', '/products/PR001'] as $url) {
            $this->get($url)->assertOk()->assertSee('TokAPedia');
        }
        $this->get('/')->assertSee('Login')->assertSee('Register')->assertDontSee('Manage Product')->assertDontSee('Add to Cart');
        $this->get('/products/PR001')->assertSee('Login to Buy');
        $this->get('/products/PR999')->assertNotFound();
    }

    public function test_login_accepts_username_and_email_and_rejects_bad_credentials(): void
    {
        $this->post('/login', ['login' => 'raka.member', 'password' => 'wrong'])->assertSessionHasErrors('login');
        $this->assertGuest();
        $this->post('/login', ['login' => 'raka.member', 'password' => 'MemberPass123!'])->assertRedirect('/');
        $this->assertAuthenticatedAs($this->member());
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
        $this->post('/login', ['login' => 'admin@tokapedia.test', 'password' => 'AdminPass123!'])->assertRedirect('/');
        $this->assertAuthenticatedAs($this->admin());
    }

    public function test_registration_hashes_password_sets_member_and_ignores_role_input(): void
    {
        $data = [...$this->profileData(), 'password' => 'NewPassword123!', 'role' => 'Admin'];
        $this->post('/register', $data)->assertRedirect('/');
        $account = Account::where('email', $data['email'])->firstOrFail();
        $this->assertSame('AC003', $account->id);
        $this->assertSame('Member', $account->role);
        $this->assertTrue(Hash::check($data['password'], $account->password));
        $this->assertAuthenticatedAs($account);
        $this->get('/login')->assertRedirect('/');
        $this->get('/register')->assertRedirect('/');
    }

    public function test_registration_validates_required_fields_email_and_password(): void
    {
        $this->post('/register', [])->assertSessionHasErrors(['username', 'full_name', 'email', 'password', 'address']);
        $this->post('/register', [...$this->profileData(), 'email' => 'invalid', 'password' => 'short'])->assertSessionHasErrors(['email', 'password']);
        $this->post('/register', [...$this->profileData(), 'email' => $this->member()->email, 'password' => 'Password123!'])->assertSessionHasErrors('email');
        $this->assertDatabaseCount('accounts', 2);
    }

    public function test_search_works_for_every_role_remembers_keyword_and_has_empty_states(): void
    {
        $this->get('/search?keyword=Keyboard')->assertOk()->assertSee('Results for:')->assertSee('Compact Wireless Keyboard');
        $this->get('/')->assertSee('Last search: Keyboard');
        $this->get('/search?keyword=unfindable')->assertOk()->assertSee('No products found.');
        $this->get('/search?keyword=')->assertSessionHasErrors('keyword');
        $this->get('/search?keyword=%20%20')->assertSessionHasErrors('keyword');

        foreach ([$this->member(), $this->admin()] as $account) {
            $this->actingAs($account)->get('/search?keyword=Hoodie')->assertOk()->assertSee('Everyday Cotton Hoodie');
        }
    }

    public function test_guests_and_wrong_roles_cannot_access_protected_routes(): void
    {
        foreach (['/cart', '/checkout', '/history', '/transactions/TR001', '/profile', '/manage/products', '/manage/products/create', '/manage/products/PR001/edit', '/manage/categories'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
        $adminRequests = [
            ['get', '/manage/products'], ['get', '/manage/products/create'],
            ['get', '/manage/products/PR001/edit'], ['post', '/manage/products'],
            ['put', '/manage/products/PR001'], ['get', '/manage/categories'],
            ['post', '/manage/categories'], ['put', '/manage/categories/CA001'],
        ];
        $this->actingAs($this->member());
        foreach ($adminRequests as [$method, $url]) {
            $this->$method($url)->assertForbidden();
        }
        $this->actingAs($this->admin());
        foreach ([['get', '/cart'], ['post', '/cart/PR001'], ['put', '/cart/CA001'], ['delete', '/cart/CA001'], ['get', '/checkout'], ['post', '/checkout'], ['get', '/history'], ['get', '/transactions/TR001']] as [$method, $url]) {
            $this->$method($url)->assertForbidden();
        }
    }

    public function test_member_and_admin_navigation_and_pages(): void
    {
        $this->actingAs($this->member())->get('/')->assertSee('Cart')->assertSee('History')->assertSee('raka.member')->assertSee('Add to Cart')->assertDontSee('Manage Product');
        foreach (['/cart', '/history', '/transactions/TR001', '/profile', '/products/PR002'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->actingAs($this->admin())->get('/')->assertSee('Manage Product')->assertSee('Manage Category')->assertDontSee('Add to Cart');
        foreach (['/manage/products', '/manage/products/create', '/manage/products/PR001/edit', '/manage/categories', '/profile'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_cart_reserves_releases_and_merges_quantities(): void
    {
        $this->actingAs($this->member());
        $this->post('/cart/PR001')->assertRedirect('/cart')->assertSessionHas('success');
        $this->assertSame(23, Product::find('PR001')->stock);
        $this->post('/cart/PR001', ['quantity' => 3])->assertRedirect('/cart');
        $cart = Cart::firstOrFail();
        $this->assertSame(4, $cart->quantity);
        $this->assertSame(20, Product::find('PR001')->stock);
        $this->assertDatabaseCount('carts', 1);
        $this->put('/cart/'.$cart->id, ['quantity' => 2])->assertRedirect('/cart');
        $this->assertSame(22, Product::find('PR001')->stock);
        $this->put('/cart/'.$cart->id, ['quantity' => 24])->assertRedirect('/cart');
        $this->assertSame(0, Product::find('PR001')->stock);
        $this->delete('/cart/'.$cart->id)->assertRedirect('/cart');
        $this->assertSame(24, Product::find('PR001')->stock);
        $this->assertDatabaseCount('carts', 0);
        $this->post('/cart/PR001', ['quantity' => null])->assertRedirect('/cart');
        $this->assertSame('CA002', Cart::first()->id);
    }

    public function test_invalid_cart_quantities_do_not_change_stock(): void
    {
        $this->actingAs($this->member());
        foreach ([0, -1, 1.5, 'abc', 25] as $quantity) {
            $this->post('/cart/PR001', ['quantity' => $quantity])->assertSessionHasErrors('quantity');
        }
        $this->assertSame(24, Product::find('PR001')->stock);
        $this->assertDatabaseCount('carts', 0);
        $this->post('/cart/PR001', ['quantity' => 2]);
        $cart = Cart::firstOrFail();
        foreach ([0, -1, 1.2, 25] as $quantity) {
            $this->put('/cart/'.$cart->id, ['quantity' => $quantity])->assertSessionHasErrors('quantity');
        }
        $this->assertSame(22, Product::find('PR001')->stock);
        $this->assertSame(2, $cart->fresh()->quantity);
    }

    public function test_two_members_cannot_reserve_more_than_available_stock(): void
    {
        $other = Account::create([...$this->profileData(), 'id' => 'AC003', 'password' => 'Password123!', 'role' => 'Member']);
        $this->actingAs($this->member())->post('/cart/PR001', ['quantity' => 20])->assertRedirect('/cart');
        $this->actingAs($other)->post('/cart/PR001', ['quantity' => 5])->assertSessionHasErrors('quantity');
        $this->post('/cart/PR001', ['quantity' => 4])->assertRedirect('/cart');
        $this->assertSame(0, Product::find('PR001')->stock);
        $this->assertSame(24, (int) Cart::sum('quantity'));
    }

    public function test_cart_and_receipt_ownership_are_enforced(): void
    {
        $other = Account::create([...$this->profileData(), 'id' => 'AC003', 'password' => 'Password123!', 'role' => 'Member']);
        $this->actingAs($this->member())->post('/cart/PR001');
        $cart = Cart::firstOrFail();
        $this->actingAs($other)->get('/cart')->assertSee('Cart is empty.')->assertDontSee('Wireless Headphones');
        $this->put('/cart/'.$cart->id, ['quantity' => 2])->assertNotFound();
        $this->delete('/cart/'.$cart->id)->assertNotFound();
        $this->get('/transactions/TR001')->assertNotFound();
        $this->get('/history')->assertSee('No transactions found.')->assertDontSee('TR001');
        $this->assertSame(23, Product::find('PR001')->stock);
    }

    public function test_checkout_snapshots_prices_and_names_without_double_stock_deduction(): void
    {
        $this->actingAs($this->member());
        $this->post('/cart/PR001', ['quantity' => 2]);
        $this->post('/cart/PR003', ['quantity' => 1]);
        $this->get('/checkout')->assertOk()->assertSee($this->member()->address)->assertSee('1.135.000');
        $this->post('/checkout', ['shipping_address' => 'A different delivery address', 'total' => 1, 'price' => 1])->assertRedirect('/transactions/TR003');
        $transaction = Transaction::findOrFail('TR003');
        $this->assertSame(1135000, $transaction->total);
        $this->assertSame('A different delivery address', $transaction->shipping_address);
        $this->assertSame('Jl. Cempaka Putih 18, Jakarta Pusat', $this->member()->address);
        $this->assertSame(22, Product::find('PR001')->stock);
        $this->assertDatabaseCount('carts', 0);
        Product::find('PR001')->update(['name' => 'Updated product', 'price' => 1]);
        $this->get('/transactions/TR003')->assertSee('Wireless Headphones')->assertSee('485.000')->assertSee('1.135.000')->assertSee('View History')->assertSee('Back to Home');
        $this->get('/history')->assertSee('TR003')->assertSee('1.135.000');
        $this->post('/checkout', ['shipping_address' => 'Repeat'])->assertSessionHasErrors('cart');
        $this->assertDatabaseCount('transactions', 3);
    }

    public function test_empty_checkout_and_invalid_address_or_purchase_are_rejected(): void
    {
        $this->actingAs($this->member());
        $this->get('/checkout')->assertRedirect('/cart')->assertSessionHasErrors('cart');
        $this->post('/checkout', ['shipping_address' => 'Address'])->assertSessionHasErrors('cart');
        $this->post('/cart/PR001');
        $this->post('/checkout', [])->assertSessionHasErrors('shipping_address');
        Product::find('PR001')->update(['price' => 0]);
        $this->post('/checkout', ['shipping_address' => 'Address'])->assertSessionHasErrors('cart');
        $this->assertDatabaseCount('transactions', 2);
        $this->assertDatabaseCount('carts', 1);
        $this->assertSame(23, Product::find('PR001')->stock);
    }

    public function test_checkout_rolls_back_the_entire_purchase_when_a_detail_fails(): void
    {
        $this->actingAs($this->member());
        $this->post('/cart/PR001');
        $this->post('/cart/PR002');
        DB::table('id_sequences')->insert(['name' => 'transaction_details', 'number' => 998]);
        $this->post('/checkout', ['shipping_address' => 'Address'])->assertSessionHasErrors('id');
        $this->assertDatabaseCount('transactions', 2);
        $this->assertDatabaseCount('transaction_details', 2);
        $this->assertDatabaseCount('carts', 2);
        $this->assertSame(23, Product::find('PR001')->stock);
        $this->assertSame(998, DB::table('id_sequences')->where('name', 'transaction_details')->value('number'));
    }

    public function test_admin_can_create_and_update_products_and_keep_or_replace_images(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());
        $this->post('/manage/products', [...$this->productData(), 'image' => $this->image()])->assertRedirect('/manage/products')->assertSessionHas('success');
        $product = Product::findOrFail('PR006');
        Storage::disk('public')->assertExists($product->image);
        $original = $product->image;
        $this->put('/manage/products/PR006', [...$this->productData(), 'stock' => 0])->assertRedirect('/manage/products');
        $this->assertSame($original, $product->fresh()->image);
        $this->put('/manage/products/PR006', [...$this->productData(), 'image' => $this->image()])->assertRedirect('/manage/products');
        $this->assertNotSame($original, $product->fresh()->image);
        Storage::disk('public')->assertMissing($original);
        Storage::disk('public')->assertExists($product->fresh()->image);
    }

    public function test_invalid_product_fields_and_uploads_are_rejected(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());
        $this->post('/manage/products', [])->assertSessionHasErrors(['name', 'description', 'price', 'stock', 'category_id', 'image']);
        $this->post('/manage/products', [...$this->productData(), 'price' => -1, 'stock' => -1, 'category_id' => 'CA999', 'image' => UploadedFile::fake()->create('script.php', 2)])->assertSessionHasErrors(['price', 'stock', 'category_id', 'image']);
        $this->put('/manage/products/PR001', [...$this->productData(), 'price' => 1.5])->assertSessionHasErrors('price');
        $this->assertDatabaseCount('products', 5);
    }

    public function test_admin_stock_updates_keep_existing_reservations_usable(): void
    {
        $this->actingAs($this->member())->post('/cart/PR001', ['quantity' => 2]);
        $this->actingAs($this->admin())->put('/manage/products/PR001', [...$this->productData(), 'stock' => 0])->assertRedirect('/manage/products');
        $this->actingAs($this->member())->post('/checkout', ['shipping_address' => 'Address'])->assertRedirect('/transactions/TR003');
        $this->assertSame(0, Product::find('PR001')->stock);
    }

    public function test_category_management_validates_and_saves_names(): void
    {
        $this->actingAs($this->admin());
        $this->post('/manage/categories', ['name' => ''])->assertSessionHasErrors('name');
        $this->post('/manage/categories', ['name' => 'Turntable Accessories'])->assertRedirect('/manage/categories');
        $this->assertDatabaseHas('categories', ['id' => 'CA006', 'name' => 'Turntable Accessories']);
        $this->put('/manage/categories/CA006', ['name' => 'Listening Accessories'])->assertRedirect('/manage/categories');
        $this->put('/manage/categories/CA006', ['name' => ' '])->assertSessionHasErrors('name');
        $this->assertDatabaseHas('categories', ['id' => 'CA006', 'name' => 'Listening Accessories']);
    }

    public function test_profile_updates_validate_unique_email_and_ignore_role(): void
    {
        $this->actingAs($this->member());
        $this->put('/profile', [...$this->profileData(), 'role' => 'Admin'])->assertRedirect('/profile');
        $this->assertSame('Member', $this->member()->role);
        $this->put('/profile', $this->profileData())->assertRedirect('/profile');
        $this->put('/profile', [...$this->profileData(), 'email' => $this->admin()->email])->assertSessionHasErrors('email');
        $this->put('/profile', [])->assertSessionHasErrors(['username', 'full_name', 'email', 'address']);
        $this->get('/profile')->assertSee('Raka Updated')->assertSee('readonly', false);
    }

    public function test_ids_are_not_reused_after_deletion_and_have_a_clear_limit(): void
    {
        $this->assertSame('PR006', StoreId::next(Product::class, 'PR'));
        $this->assertSame('PR007', StoreId::next(Product::class, 'PR'));
        DB::table('id_sequences')->where('name', 'products')->update(['number' => 999]);
        $this->expectException(ValidationException::class);
        StoreId::next(Product::class, 'PR');
    }

    public function test_catalogue_management_and_history_empty_states(): void
    {
        TransactionDetail::query()->delete();
        Transaction::query()->delete();
        Product::query()->delete();
        $this->get('/')->assertOk()->assertSee('No products found.');
        $this->actingAs($this->admin())->get('/manage/products')->assertOk()->assertSee('No products found.');
        ProductCategory::query()->delete();
        $this->get('/manage/categories')->assertOk()->assertSee('No categories found.');
        $this->actingAs($this->member())->get('/history')->assertOk()->assertSee('No transactions found.');
    }
}
