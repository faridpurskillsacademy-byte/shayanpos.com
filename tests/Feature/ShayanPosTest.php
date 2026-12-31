<?php
namespace Tests\Feature;
use App\Models\{Client, License, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class ShayanPosTest extends TestCase {
    use RefreshDatabase;
    public function test_homepage_shows_pricing(): void {
        $this->get('/')->assertOk()->assertSee('ShayanPOS')->assertSee('25,000')->assertSee('আপনার বাছাই করা প্যাকেজ')->assertSee('data-choose-package', false)->assertSee('faridpurwebhost.com', false);
    }
    public function test_lead_can_be_submitted(): void {
        $this->post('/lead', ['name'=>'Test','phone'=>'01700000000','product'=>'pos_website','billing_model'=>'monthly'])
            ->assertRedirect();
        $this->assertDatabaseHas('leads', ['phone'=>'01700000000','product'=>'pos_website','billing_model'=>'monthly']);
    }
    public function test_admin_can_save_seo_and_tracking_settings(): void {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get('/admin/settings')->assertOk()->assertSee('SEO ও Tracking সেটিংস');
        $this->actingAs($admin)->post('/admin/settings', [
            'seo_title' => 'Test POS Title', 'seo_description' => 'Test description',
            'canonical_base' => 'https://shayanpos.com/', 'robots_index' => '1',
            'ga4_id' => 'G-TEST12345', 'meta_pixel_id' => '1234567890',
        ])->assertRedirect()->assertSessionHas('success');
        $this->assertDatabaseHas('site_settings', ['key' => 'ga4_id', 'value' => 'G-TEST12345']);
        $this->get('/')->assertOk()->assertSee('Test POS Title', false)
            ->assertSee('gtag/js?id=G-TEST12345', false)
            ->assertSee('rel="canonical" href="https://shayanpos.com/"', false);
        $this->get('/sitemap.xml')->assertOk()->assertSee('https://shayanpos.com/privacy', false);
    }
    public function test_login_page_has_center_logo_eye_and_forgot_link(): void {
        $this->get('/login')->assertOk()
            ->assertSee('auth-logo', false)->assertSee('images/logo.png', false)
            ->assertSee('class="eye"', false)->assertSee('/forgot-password', false);
        $this->get('/forgot-password')->assertOk()->assertSee('রিসেট লিংক পাঠান');
    }
    public function test_password_reset_via_email_link(): void {
        \Illuminate\Support\Facades\Notification::fake();
        $user = User::factory()->create(['email' => 'reset@example.com']);
        $this->post('/forgot-password', ['email' => 'reset@example.com'])
            ->assertRedirect()->assertSessionHas('success');
        \Illuminate\Support\Facades\Notification::assertSentTo($user, \App\Notifications\ResetPasswordNotification::class);
        $token = \Illuminate\Support\Facades\Password::broker()->createToken($user);
        $this->get('/reset-password/'.$token.'?email=reset@example.com')->assertOk()->assertSee('নতুন পাসওয়ার্ড');
        $this->post('/reset-password', [
            'token' => $token, 'email' => 'reset@example.com',
            'password' => 'newpassword123', 'password_confirmation' => 'newpassword123',
        ])->assertRedirect('/login')->assertSessionHas('success');
        $this->post('/login', ['email' => 'reset@example.com', 'password' => 'newpassword123'])
            ->assertRedirect('/client');
    }
    public function test_guest_cannot_access_settings(): void {
        $this->get('/admin/settings')->assertRedirect('/login');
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
