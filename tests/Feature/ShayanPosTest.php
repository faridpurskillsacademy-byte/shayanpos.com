<?php
namespace Tests\Feature;
use App\Models\{Client, License};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class ShayanPosTest extends TestCase {
    use RefreshDatabase;
    public function test_homepage_shows_pricing(): void {
        $this->get('/')->assertOk()->assertSee('ShayanPOS')->assertSee('25,000');
    }
    public function test_lead_can_be_submitted(): void {
        $this->post('/lead', ['name'=>'Test','phone'=>'01700000000','product'=>'pos'])
            ->assertRedirect();
        $this->assertDatabaseHas('leads', ['phone'=>'01700000000']);
    }
    public function test_license_verify_domain_bound(): void {
        $client = Client::create(['shop_name'=>'Demo Shop','owner_name'=>'Owner','phone'=>'01700000000',
            'domain'=>'demo.example.com','product'=>'pos','billing_model'=>'lifetime','status'=>'active']);
        $key = License::generateKey();
        License::create(['client_id'=>$client->id,'key_prefix'=>substr($key,0,8),
            'key_hash'=>License::hashKey($key),'domain'=>'demo.example.com','product'=>'pos',
            'type'=>'lifetime','outlet_limit'=>1,'status'=>'active']);
        $this->postJson('/api/license/verify', ['key'=>$key,'domain'=>'demo.example.com'])
            ->assertOk()->assertJson(['valid'=>true,'result'=>'valid']);
        $this->postJson('/api/license/verify', ['key'=>$key,'domain'=>'other.example.com'])
            ->assertStatus(403)->assertJson(['valid'=>false,'result'=>'domain_mismatch']);
    }
}
