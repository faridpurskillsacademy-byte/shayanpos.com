<?php
namespace Tests\Feature;
use App\Models\{Client, Invoice, Lead, License, Release, SupportTicket, User};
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
    public function test_license_view_regenerate_and_revoke(): void {
        $admin = User::factory()->create(['role'=>'admin']);
        $client = Client::create(['shop_name'=>'Demo Shop','owner_name'=>'Owner','phone'=>'01700000000',
            'domain'=>'demo.example.com','product'=>'pos','billing_model'=>'lifetime','status'=>'active']);
        [$license, $key] = License::issue(['client_id'=>$client->id,'domain'=>'demo.example.com',
            'product'=>'pos','type'=>'lifetime','outlet_limit'=>1]);
        // view: plain key poreo dekha jay (encrypted store)
        $this->assertSame($key, $license->fresh()->plainKey());
        $this->actingAs($admin)->get('/admin/licenses')->assertOk()
            ->assertSee($key)->assertSee('Regenerate')->assertSee('Revoke');
        // regenerate: purono key invalid, notun key valid + viewable
        $this->actingAs($admin)->post('/admin/licenses/'.$license->id.'/regenerate')
            ->assertRedirect()->assertSessionHas('newKey');
        $newKey = session('newKey');
        $this->assertNotSame($key, $newKey);
        $this->assertSame($newKey, $license->fresh()->plainKey());
        $this->postJson('/api/license/verify', ['key'=>$key,'domain'=>'demo.example.com'])
            ->assertStatus(403)->assertJson(['valid'=>false]);
        $this->postJson('/api/license/verify', ['key'=>$newKey,'domain'=>'demo.example.com'])
            ->assertOk()->assertJson(['valid'=>true,'result'=>'valid']);
        // revoke: verify fail; regenerate korle abar active
        $this->actingAs($admin)->post('/admin/licenses/'.$license->id.'/revoke')->assertRedirect();
        $this->assertSame('revoked', $license->fresh()->status);
        $this->postJson('/api/license/verify', ['key'=>$newKey,'domain'=>'demo.example.com'])
            ->assertStatus(403)->assertJson(['valid'=>false,'result'=>'revoked']);
        $this->actingAs($admin)->post('/admin/licenses/'.$license->id.'/regenerate')->assertRedirect();
        $this->assertSame('active', $license->fresh()->status);
        $this->postJson('/api/license/verify', ['key'=>session('newKey'),'domain'=>'demo.example.com'])
            ->assertOk()->assertJson(['valid'=>true]);
        // guest admin license page dekhte parbe na
        auth()->logout();
        $this->get('/admin/licenses')->assertRedirect('/login');
    }

    public function test_lead_convert_creates_client_and_dynamic_bill(): void {
        $admin = User::factory()->create(['role'=>'admin']);
        $lead = Lead::create(['name'=>'Owner','shop_name'=>'Test Shop','phone'=>'01700000000',
            'email'=>'owner@example.com','product'=>'pos_website','billing_model'=>'monthly','address'=>'Faridpur','status'=>'new']);
        $this->actingAs($admin)->get('/admin/leads')->assertOk()->assertSee('ক্লায়েন্ট করুন');
        $this->actingAs($admin)->get('/admin/leads/'.$lead->id.'/convert')->assertOk()
            ->assertSee('সেটআপ ফি')->assertSee('data-bill-builder', false);
        \Illuminate\Support\Facades\Mail::fake();
        $this->actingAs($admin)->post('/admin/leads/'.$lead->id.'/convert', [
            'shop_name'=>'Test Shop','owner_name'=>'Owner','phone'=>'01700000000','email'=>'owner@example.com',
            'domain'=>'testshop.example.com','product'=>'pos_website','billing_model'=>'monthly',
            'months'=>3,'extra_outlets'=>1,'create_invoice'=>1,'create_license'=>1,'create_account'=>1,
            'items'=>[
                ['code'=>'setup_pos_website','description'=>'Setup','quantity'=>1,'unit_price'=>8000],
                ['code'=>'monthly_pos_website','description'=>'Monthly 3','quantity'=>3,'unit_price'=>3500],
                ['code'=>'outlet_monthly','description'=>'Outlet','quantity'=>3,'unit_price'=>500],
            ],'advance_percent'=>100,
        ])->assertRedirect();
        $lead->refresh(); $this->assertSame('converted',$lead->status); $this->assertNotNull($lead->client_id);
        $invoice = Invoice::where('client_id',$lead->client_id)->firstOrFail();
        $this->assertSame(20000,$invoice->total); $this->assertSame(20000,$invoice->advance_amount);
        $this->assertSame(3,$invoice->items()->count());
        $this->assertDatabaseHas('licenses',['client_id'=>$lead->client_id,'outlet_limit'=>2]);
        $this->assertDatabaseHas('users',['email'=>'owner@example.com','role'=>'client']);
        \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\InvoiceMail::class,
            fn ($m) => $m->hasTo('owner@example.com') && $m->invoice->id === $invoice->id);
        $loginMail = null;
        \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\ClientLoginMail::class,
            function ($m) use (&$loginMail) { $loginMail = $m; return $m->hasTo('owner@example.com'); });
        $this->assertNotEmpty($loginMail->password);
        $this->assertGreaterThanOrEqual(12, strlen($loginMail->password));
        auth()->logout();
        $this->post('/login', ['email'=>'owner@example.com','password'=>$loginMail->password])
            ->assertRedirect('/client');
        $this->actingAs($admin);
        // payment add -> partial -> paid
        $this->actingAs($admin)->post('/admin/invoices/'.$invoice->id.'/payments',
            ['amount'=>10000,'method'=>'bkash','trxid'=>'T1'])->assertRedirect();
        $this->assertSame('partial',$invoice->fresh()->status);
        $this->actingAs($admin)->post('/admin/invoices/'.$invoice->id.'/payments',
            ['amount'=>10000,'method'=>'nagad'])->assertRedirect();
        $this->assertSame('paid',$invoice->fresh()->status);
        // yearly template math: 12 months pay 10
        $items = \App\Support\Billing::defaultItems('pos','monthly',12,0);
        $this->assertSame(5000 + 10*2000, collect($items)->sum(fn($i)=>$i['quantity']*$i['unit_price']));
        $life = \App\Support\Billing::defaultItems('pos','lifetime',3,2);
        $this->assertSame(25000 + 2*5000, collect($life)->sum(fn($i)=>$i['quantity']*$i['unit_price']));
    }

    public function test_ticket_flow_admin_and_client(): void {
        $admin = User::factory()->create(['role'=>'admin']);
        $clientUser = User::factory()->create(['role'=>'client','email'=>'shop@example.com']);
        $other = User::factory()->create(['role'=>'client']);
        $client = Client::create(['user_id'=>$clientUser->id,'shop_name'=>'Ticket Shop','owner_name'=>'Owner',
            'email'=>'shop@example.com','phone'=>'01700000000','domain'=>'ticket.example.com',
            'product'=>'pos','billing_model'=>'lifetime','status'=>'active']);
        // client creates ticket
        $this->actingAs($clientUser)->post('/client/tickets',
            ['subject'=>'Printer problem','message'=>'Bill print hocche na','priority'=>'urgent','category'=>'technical'])
            ->assertRedirect();
        $ticket = SupportTicket::firstOrFail();
        $this->assertSame('open', $ticket->status); $this->assertSame($client->id, $ticket->client_id);
        // other client cannot see it
        $this->actingAs($other)->get('/client/tickets/'.$ticket->id)->assertForbidden();
        // admin menu/list/detail
        $this->actingAs($admin)->get('/admin/tickets')->assertOk()
            ->assertSee('সাপোর্ট টিকিট')->assertSee('Printer problem')->assertSee('/admin/tickets', false);
        $this->actingAs($admin)->get('/admin/tickets/'.$ticket->id)->assertOk()->assertSee('Bill print hocche na');
        // admin reply -> answered + reply row
        \Illuminate\Support\Facades\Mail::fake();
        $this->actingAs($admin)->post('/admin/tickets/'.$ticket->id.'/reply',
            ['message'=>'Driver reinstall korun'])->assertRedirect()->assertSessionHas('success');
        $this->assertSame('answered', $ticket->fresh()->status);
        $this->assertDatabaseHas('support_ticket_replies',
            ['support_ticket_id'=>$ticket->id,'is_admin'=>1,'message'=>'Driver reinstall korun']);
        // client reply -> back to open; client closes
        $this->actingAs($clientUser)->get('/client/tickets')->assertOk()->assertSee('Printer problem');
        $this->actingAs($clientUser)->post('/client/tickets/'.$ticket->id.'/reply',
            ['message'=>'Thik hoyeche, dhonnobad'])->assertRedirect();
        $this->assertSame('open', $ticket->fresh()->status);
        $this->actingAs($clientUser)->post('/client/tickets/'.$ticket->id.'/status',
            ['status'=>'closed'])->assertRedirect();
        $this->assertSame('closed', $ticket->fresh()->status);
        $this->assertNotNull($ticket->fresh()->closed_at);
        // admin creates ticket on behalf + filter
        $this->actingAs($admin)->post('/admin/tickets',
            ['client_id'=>$client->id,'subject'=>'Training lagbe','message'=>'Staff training',
             'priority'=>'normal','category'=>'training'])->assertRedirect();
        $this->actingAs($admin)->get('/admin/tickets?status=open&category=training')
            ->assertOk()->assertSee('Training lagbe');
        $this->get('/admin/tickets')->assertOk(); // still admin session
        auth()->logout();
        $this->get('/admin/tickets')->assertRedirect('/login');
    }
    public function test_admin_edit_delete_all_lists(): void {
        $admin = User::factory()->create(['role' => 'admin']);
        $client = Client::create(['shop_name'=>'Edit Shop','owner_name'=>'Owner','phone'=>'01700000001',
            'email'=>'edit@example.com','domain'=>'editshop.example','product'=>'pos',
            'billing_model'=>'lifetime','status'=>'active']);
        [$license] = License::issue(['client_id'=>$client->id,'domain'=>$client->domain,'product'=>'pos',
            'type'=>'lifetime','outlet_limit'=>1,'starts_at'=>now()->toDateString()]);
        $invoice = \App\Support\Billing::createInvoice($client,
            \App\Support\Billing::defaultItems('pos','lifetime'), ['advance_percent'=>50]);
        $lead = Lead::create(['name'=>'Lead One','phone'=>'01700000002','product'=>'pos','status'=>'new']);
        $ticket = SupportTicket::create(['client_id'=>$client->id,'subject'=>'Help','message'=>'Problem','status'=>'open']);
        // edit pages + buttons on every list
        foreach (['/admin/clients','/admin/licenses','/admin/invoices','/admin/leads','/admin/tickets'] as $url)
            $this->actingAs($admin)->get($url)->assertOk()->assertSee('✏️ এডিট')->assertSee('🗑 মুছুন');
        foreach (["/admin/clients/{$client->id}/edit","/admin/licenses/{$license->id}/edit",
                  "/admin/invoices/{$invoice->id}/edit","/admin/leads/{$lead->id}/edit",
                  "/admin/tickets/{$ticket->id}/edit"] as $url)
            $this->actingAs($admin)->get($url)->assertOk();
        // updates
        $this->actingAs($admin)->post("/admin/clients/{$client->id}", [
            'shop_name'=>'Edited Shop','owner_name'=>'Owner','phone'=>'01700000001','email'=>'edit@example.com',
            'domain'=>'newshop.example','product'=>'pos','billing_model'=>'lifetime','status'=>'active',
        ])->assertRedirect('/admin/clients');
        $this->assertSame('newshop.example', $license->fresh()->domain); // license domain sync
        $this->actingAs($admin)->post("/admin/licenses/{$license->id}", [
            'domain'=>'newshop.example','product'=>'pos','type'=>'monthly','outlet_limit'=>3,
            'status'=>'active','expires_at'=>now()->addMonths(3)->toDateString(),
        ])->assertRedirect('/admin/licenses');
        $this->assertSame(3, $license->fresh()->outlet_limit);
        $this->actingAs($admin)->post("/admin/invoices/{$invoice->id}/payments",
            ['amount'=>12500,'method'=>'bkash'])->assertRedirect();
        $payment = $invoice->payments()->first();
        $this->actingAs($admin)->post("/admin/payments/{$payment->id}",
            ['amount'=>10000,'method'=>'nagad','trxid'=>'TX1'])->assertRedirect();
        $this->assertSame('partial', $invoice->fresh()->status);
        $this->actingAs($admin)->post("/admin/invoices/{$invoice->id}", [
            'title'=>'Edited bill','items'=>[['code'=>'custom','description'=>'Custom','quantity'=>1,'unit_price'=>20000]],
            'advance_percent'=>50,'status'=>'unpaid',
        ])->assertRedirect('/admin/invoices');
        $this->assertSame(20000, $invoice->fresh()->total);
        $this->actingAs($admin)->post("/admin/leads/{$lead->id}", [
            'name'=>'Lead Edited','phone'=>'01700000002','product'=>'pos_website',
            'billing_model'=>'monthly','status'=>'contacted',
        ])->assertRedirect('/admin/leads');
        $this->actingAs($admin)->post("/admin/tickets/{$ticket->id}", [
            'client_id'=>$client->id,'subject'=>'Help edited','message'=>'Problem',
            'priority'=>'high','category'=>'technical','status'=>'answered',
        ])->assertRedirect('/admin/tickets');
        $this->assertSame('Help edited', $ticket->fresh()->subject);
        // deletes
        $this->actingAs($admin)->post("/admin/payments/{$payment->id}/delete")->assertRedirect();
        $this->assertSame('unpaid', $invoice->fresh()->status);
        $this->actingAs($admin)->post("/admin/tickets/{$ticket->id}/delete")->assertRedirect('/admin/tickets');
        $this->actingAs($admin)->post("/admin/leads/{$lead->id}/delete")->assertRedirect('/admin/leads');
        $this->actingAs($admin)->post("/admin/invoices/{$invoice->id}/delete")->assertRedirect('/admin/invoices');
        $this->actingAs($admin)->post("/admin/licenses/{$license->id}/delete")->assertRedirect('/admin/licenses');
        $this->actingAs($admin)->post("/admin/clients/{$client->id}/delete")->assertRedirect('/admin/clients');
        $this->assertDatabaseMissing('clients', ['id'=>$client->id]);
        $this->assertDatabaseMissing('support_tickets', ['id'=>$ticket->id]);
        auth()->logout();
        $this->post("/admin/clients/{$client->id}/delete")->assertRedirect('/login');
    }

    public function test_ticket_attachments_and_reply_rating(): void {
        \Illuminate\Support\Facades\Storage::fake('local');
        \Illuminate\Support\Facades\Mail::fake();
        $admin = User::factory()->create(['role'=>'admin']);
        $clientUser = User::factory()->create(['role'=>'client','email'=>'att@example.com']);
        $other = User::factory()->create(['role'=>'client']);
        $client = Client::create(['user_id'=>$clientUser->id,'shop_name'=>'Attach Shop','owner_name'=>'Owner',
            'email'=>'att@example.com','phone'=>'01700000000','domain'=>'att.example.com',
            'product'=>'pos','billing_model'=>'lifetime','status'=>'active']);
        $shot = \Illuminate\Http\UploadedFile::fake()->image('screenshot.jpg', 100, 80);
        $this->actingAs($clientUser)->post('/client/tickets',
            ['subject'=>'Error screenshot','message'=>'Dekhun','attachments'=>[$shot]])->assertRedirect();
        $ticket = SupportTicket::firstOrFail();
        $att = $ticket->initialAttachments()->firstOrFail();
        $this->assertSame('screenshot.jpg', $att->original_name);
        \Illuminate\Support\Facades\Storage::disk('local')->assertExists($att->stored_path);
        // owner + admin download, other client blocked, bad extension rejected
        $this->actingAs($clientUser)->get("/client/tickets/{$ticket->id}/attachments/{$att->id}")->assertOk();
        $this->actingAs($admin)->get("/admin/tickets/{$ticket->id}/attachments/{$att->id}")->assertOk();
        $this->actingAs($other)->get("/client/tickets/{$ticket->id}/attachments/{$att->id}")->assertForbidden();
        $bad = \Illuminate\Http\UploadedFile::fake()->create('shell.php', 10, 'application/x-php');
        $this->actingAs($clientUser)->post('/client/tickets',
            ['subject'=>'Bad','message'=>'x','attachments'=>[$bad]])->assertSessionHasErrors('attachments.0');
        // admin reply with pdf attachment, client rates it 5 stars
        $pdf = \Illuminate\Http\UploadedFile::fake()->create('guide.pdf', 50, 'application/pdf');
        $this->actingAs($admin)->post('/admin/tickets/'.$ticket->id.'/reply',
            ['message'=>'Guide dilam','attachments'=>[$pdf]])->assertRedirect();
        $reply = $ticket->replies()->firstOrFail();
        $this->assertSame(1, $reply->attachments()->count());
        $this->actingAs($clientUser)->get('/client/tickets/'.$ticket->id)->assertOk()
            ->assertSee('screenshot.jpg')->assertSee('guide.pdf')->assertSee('স্টার দিন');
        $this->actingAs($other)->post("/client/tickets/{$ticket->id}/replies/{$reply->id}/rate", ['rating'=>1])->assertForbidden();
        $this->actingAs($clientUser)->post("/client/tickets/{$ticket->id}/replies/{$reply->id}/rate", ['rating'=>5])
            ->assertRedirect()->assertSessionHas('success');
        $this->assertSame(5, $reply->fresh()->rating);
        $this->actingAs($admin)->get('/admin/tickets/'.$ticket->id)->assertOk()->assertSee('ক্লায়েন্টের রেটিং: 5/৫');
    }

    public function test_admin_can_upload_og_image_and_it_is_served(): void {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->get('/og-image')->assertRedirect('/images/og-image.jpg');
        $file = \Illuminate\Http\UploadedFile::fake()->image('share.jpg', 1600, 900);
        $this->actingAs($admin)->post('/admin/settings', [
            'seo_title' => 'T', 'seo_description' => 'D',
            'canonical_base' => 'https://shayanpos.com', 'og_image_file' => $file,
        ])->assertRedirect()->assertSessionHas('success');
        $this->assertDatabaseHas('site_settings', ['key' => 'og_image_mime', 'value' => 'image/jpeg']);
        // homepage og:image now points at the served uploaded image
        $this->get('/')->assertOk()->assertSee('property="og:image" content="https://shayanpos.com/og-image?v=', false);
        $this->get('/og-image')->assertOk()->assertHeader('Content-Type', 'image/jpeg');
        // remove resets to default
        $this->actingAs($admin)->post('/admin/settings/og-image/remove')
            ->assertRedirect()->assertSessionHas('success');
        $this->get('/')->assertOk()
            ->assertSee('property="og:image" content="https://shayanpos.com/images/og-image.jpg"', false);
        $this->get('/og-image')->assertRedirect('/images/og-image.jpg');
    }
    public function test_admin_release_crud_and_update_check_api(): void {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->get('/admin/releases')->assertRedirect('/login');
        $this->actingAs($admin)->post('/admin/releases', [
            'version' => '1.2.0', 'product' => 'both', 'notes' => "নতুন রিপোর্ট\nবাগ ঠিক",
            'download_url' => 'https://example.com/shayanpos-1.2.0.zip',
            'file_size_mb' => '12.5', 'mandatory' => '1', 'released_at' => '2026-12-31',
        ])->assertRedirect()->assertSessionHas('success');
        $release = Release::firstOrFail();
        $this->assertSame('shayanpos-1.2.0.zip', $release->file_name);
        $this->assertTrue($release->mandatory);
        $this->actingAs($admin)->get('/admin/releases')->assertOk()->assertSee('v1.2.0')->assertSee('বাধ্যতামূলক');
        // same version+product rejected, edit + delete work
        $this->actingAs($admin)->post('/admin/releases', ['version' => '1.2.0', 'product' => 'both'])
            ->assertSessionHasErrors('version');
        $this->actingAs($admin)->post('/admin/releases/'.$release->id, [
            'version' => '1.2.1', 'product' => 'pos', 'notes' => 'fix',
            'download_url' => 'https://example.com/shayanpos-1.2.1.zip',
        ])->assertRedirect('/admin/releases');

        $client = Client::create(['shop_name'=>'Demo Shop','owner_name'=>'Owner','phone'=>'01700000000',
            'domain'=>'demo.example.com','product'=>'pos','billing_model'=>'lifetime','status'=>'active',
            'installed_version'=>'1.0.0']);
        [$license, $key] = License::issue(['client_id'=>$client->id,'domain'=>'demo.example.com',
            'product'=>'pos','type'=>'lifetime','outlet_limit'=>1]);
        // valid license: update available with download url
        $this->getJson('/api/updates/check?product=pos&version=1.0.0&domain=demo.example.com&license_key='.$key)
            ->assertOk()->assertJson(['update_available'=>true,'latest_version'=>'1.2.1',
                'download_url'=>'https://example.com/shayanpos-1.2.1.zip']);
        // already latest
        $this->getJson('/api/updates/check?product=pos&version=1.2.1&domain=demo.example.com&license_key='.$key)
            ->assertOk()->assertJson(['update_available'=>false,'download_url'=>null]);
        // no license: info only, no download
        $this->getJson('/api/updates/check?product=pos&version=1.0.0')
            ->assertOk()->assertJson(['update_available'=>false,'license_required'=>true,'download_url'=>null]);
        // bad license: 403
        $this->getJson('/api/updates/check?product=pos&version=1.0.0&domain=demo.example.com&license_key=SHP-XXXX-XXXX-XXXX')
            ->assertStatus(403)->assertJson(['update_available'=>false]);
        // wrong domain: 403
        $this->getJson('/api/updates/check?product=shop&version=1.0.0&domain=other.example.com&license_key='.$key)
            ->assertStatus(403)->assertJson(['result'=>'domain_mismatch']);
        // client panel notice (update check above recorded 1.2.1; reset)
        $client->update(['installed_version' => '1.0.0']);
        $clientUser = User::factory()->create(['role'=>'client']);
        $client->update(['user_id' => $clientUser->id]);
        $this->actingAs($clientUser)->get('/client')->assertOk()
            ->assertSee('নতুন আপডেট এসেছে: v1.2.1');
        // delete
        $this->actingAs($admin)->post('/admin/releases/'.$release->id.'/delete')
            ->assertRedirect('/admin/releases');
        $this->assertSame(0, Release::count());
    }
}
