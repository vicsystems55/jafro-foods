<?php

namespace Tests\Feature;

use App\Models\TradeEnquiry;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class PublicWebsiteTest extends TestCase
{
    use DatabaseTransactions;

    /** @test */
    public function public_pages_render_with_the_new_business_positioning()
    {
        $this->get('/')->assertOk()->assertSee('Built for modern trade.');
        $this->get('/our-products')->assertOk()->assertSee('Original Chin-Chin');
        $this->get('/about-us')->assertOk()->assertSeeInOrder(['The business', 'behind every bite.']);
        $this->get('/contact-us')->assertOk()->assertSee('Trade enquiry form');
        $this->get('/wholesale')->assertOk()->assertSee('Made for shelves');
        $this->get('/quality-and-product-information')->assertOk()->assertSee('Confidence starts');
        $this->get('/how-we-work')->assertOk()->assertSee('One order');
    }

    /** @test */
    public function a_valid_trade_enquiry_is_saved()
    {
        $response = $this->post('/trade-enquiries', [
            'contact_name' => 'Test Buyer',
            'company_name' => 'Example Retail Ltd',
            'email' => 'buyer@example.test',
            'phone' => '+44 0000 000000',
            'business_type' => 'retailer',
            'country' => 'United Kingdom',
            'products' => 'Original Chin-Chin',
            'expected_volume' => 'Trial order',
            'message' => 'Please share current trade information.',
            'website' => '',
            'started_at' => now()->subSeconds(10)->timestamp,
        ]);

        $response->assertRedirect()->assertSessionHas('success');
        $this->assertDatabaseHas('trade_enquiries', [
            'email' => 'buyer@example.test',
            'status' => 'new',
        ]);
    }

    /** @test */
    public function trade_enquiries_require_contact_and_business_details()
    {
        $this->post('/trade-enquiries', [])->assertSessionHasErrors([
            'contact_name', 'email', 'business_type', 'message',
        ]);
        $this->assertSame(0, TradeEnquiry::count());
    }
}
