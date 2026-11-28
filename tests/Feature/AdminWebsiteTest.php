<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\TradeEnquiry;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminWebsiteTest extends TestCase
{
    use DatabaseTransactions;

    /** @test */
    public function guests_are_redirected_from_the_admin_area()
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/products')->assertRedirect('/admin/login');
    }

    /** @test */
    public function an_administrator_can_sign_in_and_view_the_dashboard()
    {
        $user = User::create(['name' => 'Admin', 'email' => 'admin@example.test', 'password' => Hash::make('valid-password-123')]);
        $this->post('/admin/login', ['email' => $user->email, 'password' => 'valid-password-123'])
            ->assertRedirect(route('admin.dashboard'));
        $this->get('/admin')->assertOk()->assertSee('Operations inbox');
    }

    /** @test */
    public function an_authenticated_administrator_can_create_a_product()
    {
        $user = User::create(['name' => 'Admin', 'email' => 'admin2@example.test', 'password' => Hash::make('valid-password-123')]);
        $this->actingAs($user)->post('/admin/products', [
            'name' => 'Test Product', 'flavour' => 'Test', 'description' => 'A test catalogue product.',
            'range_type' => 'Test range', 'trade_note' => 'Testing only.', 'sort_order' => 90, 'is_active' => 1,
        ])->assertRedirect(route('admin.products.index'));
        $this->assertTrue(Product::where('slug', 'test-product')->exists());
    }

    /** @test */
    public function viewing_a_new_enquiry_moves_it_to_reviewing()
    {
        $user = User::create(['name' => 'Admin', 'email' => 'admin3@example.test', 'password' => Hash::make('valid-password-123')]);
        $enquiry = TradeEnquiry::create(['contact_name'=>'Buyer','email'=>'buyer@example.test','business_type'=>'retailer','message'=>'A test enquiry.','status'=>'new']);
        $this->actingAs($user)->get(route('admin.enquiries.show', $enquiry))->assertOk();
        $this->assertSame('reviewing', $enquiry->fresh()->status);
    }
}
