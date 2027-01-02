<?php
namespace App\Http\Controllers;
use App\Models\Lead; use Illuminate\Http\Request; use App\Support\SiteSettings;
class HomeController extends Controller {
    public function index() { return view('home', ['products' => config('shayanpos.products')]); }
    public function contact() { return view('contact'); }
    public function team() { return view('team'); }

    /**
     * Serves the admin-uploaded OG image (stored in DB as data URI,
     * because git deploy wipes public/uploads). og:image points here
     * when a custom image exists; otherwise falls back to the default.
     */
    public function ogImage(Request $request) {
        $dataUri = SiteSettings::ogImageDataUri();
        if (!$dataUri || !preg_match('#^data:([^;]+);base64,(.*)$#s', $dataUri, $m)) {
            return redirect('/images/og-image.jpg');
        }
        $binary = base64_decode($m[2], true);
        if ($binary === false) return redirect('/images/og-image.jpg');
        $etag = '"'.sha1($binary).'"';
        if ($request->header('If-None-Match') === $etag) {
            return response('', 304, ['ETag' => $etag, 'Cache-Control' => 'public, max-age=86400']);
        }
        return response($binary, 200, [
            'Content-Type' => $m[1],
            'Content-Length' => strlen($binary),
            'Cache-Control' => 'public, max-age=86400',
            'ETag' => $etag,
        ]);
    }
    public function storeLead(Request $request) {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'name' => 'required|string|max:100', 'shop_name' => 'nullable|string|max:150',
            'phone' => 'required|string|max:20', 'email' => 'nullable|email|max:150',
            'product' => 'required|in:pos,pos_website', 'billing_model' => 'nullable|in:lifetime,monthly', 'address' => 'nullable|string|max:500', 'message' => 'nullable|string|max:2000',
            'website' => 'nullable|max:0',
        ], [
            'name.required' => 'আপনার নাম লিখুন।', 'phone.required' => 'মোবাইল নম্বর লিখুন।',
            'email.email' => 'সঠিক ইমেইল ঠিকানা লিখুন।', 'product.required' => 'প্যাকেজ বাছাই করুন।',
        ]);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput()->withFragment('order');
        }
        $data = $validator->validated();
        unset($data['website']);
        $data['billing_model'] = $data['billing_model'] ?? 'lifetime';
        if (!\Illuminate\Support\Facades\Schema::hasColumn('leads', 'billing_model')) {
            \Illuminate\Support\Facades\Schema::table('leads', fn ($t) => $t->string('billing_model')->default('lifetime'));
        }
        if (!\Illuminate\Support\Facades\Schema::hasColumn('leads', 'address')) {
            \Illuminate\Support\Facades\Schema::table('leads', fn ($t) => $t->string('address')->nullable());
        }
        Lead::create($data);
        return back()->with('lead_success', 'ধন্যবাদ! আপনার অর্ডারটি পেয়েছি। আমরা শীঘ্রই কল করে বিস্তারিত জানিয়ে দেব।')->withFragment('order');
    }
    public function sitemap() {
        $base = rtrim(SiteSettings::get('canonical_base') ?: url('/'), '/');
        $urls = [['/', '1.0'], ['/privacy', '0.5'], ['/terms', '0.5'], ['/refund', '0.5'], ['/contact', '0.8'], ['/team', '0.7']];
        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach ($urls as [$path, $priority]) {
            $xml .= "\n<url><loc>".e($base.$path)."</loc><changefreq>weekly</changefreq><priority>{$priority}</priority></url>";
        }
        $xml .= "\n</urlset>";
        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }
    public function page(string $slug) {
        abort_unless(in_array($slug, ['privacy','terms','refund'], true), 404);
        return view('page', ['slug' => $slug]);
    }
}
