@extends('admin.layout')
@section('title','SEO ও Tracking সেটিংস — ShayanPOS')
@section('admin')
<h1>SEO ও Tracking সেটিংস</h1>
@if($errors->any())<div class="alert error"><b>সেভ হয়নি:</b><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form method="post" action="/admin/settings" class="settings-form" enctype="multipart/form-data">@csrf

<section class="card settings-card">
<div class="settings-head"><span class="settings-ico seo">🔍</span><div>
<h2>SEO সেটিংস</h2><p>Google-এ সাইট কীভাবে দেখাবে — টাইটেল, বর্ণনা, শেয়ার ছবি ও verification।</p></div>
<a class="btn small ghost" href="/sitemap.xml" target="_blank" rel="noopener">Sitemap দেখুন</a></div>
<div class="settings-grid">
<label class="wide">SEO Title * <small>সার্চ রেজাল্টে বড় লেখা (সর্বোচ্চ ১৮০ অক্ষর)</small>
<input name="seo_title" maxlength="180" required value="{{ old('seo_title', $settings['seo_title']) }}"></label>
<label class="wide">Meta Description * <small>টাইটেলের নিচের বর্ণনা (সর্বোচ্চ ৩২০ অক্ষর)</small>
<textarea name="seo_description" rows="3" maxlength="320" required>{{ old('seo_description', $settings['seo_description']) }}</textarea></label>
<label class="wide">Keywords <small>কমা দিয়ে আলাদা করুন</small>
<input name="seo_keywords" maxlength="500" value="{{ old('seo_keywords', $settings['seo_keywords']) }}"></label>
<label>Canonical Domain * <small>মূল ডোমেইন, শেষে / নয়</small>
<input name="canonical_base" type="url" required placeholder="https://shayanpos.com" value="{{ old('canonical_base', $settings['canonical_base']) }}"></label>
<div class="wide og-upload">
<b>OG শেয়ার ছবি</b> <small>Facebook/WhatsApp শেয়ারে যে ছবি দেখাবে (১২০০×৬৩০ সবচেয়ে ভালো)</small>
<div class="og-preview-row">
@if($ogPreviewUrl)<img class="og-preview" src="{{ $ogPreviewUrl }}" alt="OG শেয়ার ছবির প্রিভিউ">@endif
<div class="og-preview-meta">
@if($ogHasCustom)<span class="pill paid">আপলোড করা ছবি চালু</span>
<small>ছবিটি ডাটাবেজে সেভ আছে — deploy হলেও মুছবে না। শেয়ারে এই ছবিই যাবে।</small>
@else<span class="pill partial">ডিফল্ট / URL ছবি চালু</span>
<small>নিজের ছবি আপলোড করলে সেটাই শেয়ারে যাবে।</small>@endif
<label class="og-file">ছবি আপলোড করুন <small>JPG, PNG বা WebP, সর্বোচ্চ ৫ MB — সেভ করলেই ১২০০×৬৩০ করে নেওয়া হবে</small>
<input type="file" name="og_image_file" accept="image/jpeg,image/png,image/webp,.jpg,.jpeg,.png,.webp"></label>
@if($ogHasCustom)<button type="submit" class="btn small danger" formaction="/admin/settings/og-image/remove" formnovalidate onclick="return confirm('আপলোড করা OG ছবি মুছে ডিফল্ট ছবিতে ফিরে যাবেন?')">🗑 আপলোড করা ছবি মুছুন (ডিফল্টে ফিরুন)</button>@endif
</div></div>
<label class="og-url">অথবা OG Image URL <small>আপলোড করা ছবি না থাকলে এই URL-এর ছবি শেয়ারে যাবে</small>
<input name="og_image" type="url" placeholder="https://shayanpos.com/images/og-image.jpg" value="{{ old('og_image', $settings['og_image']) }}"></label>
</div>
<label>OG Title <small>শেয়ারে দেখানো টাইটেল</small>
<input name="og_title" maxlength="180" value="{{ old('og_title', $settings['og_title']) }}"></label>
<label>OG Description <small>শেয়ারে দেখানো বর্ণনা</small>
<input name="og_description" maxlength="320" value="{{ old('og_description', $settings['og_description']) }}"></label>
<label>Google Site Verification <small>Search Console-এর content কোড</small>
<input name="google_verification" maxlength="200" placeholder="google-site-verification কোড" value="{{ old('google_verification', $settings['google_verification']) }}"></label>
<label>Bing Verification <small>Bing Webmaster-এর msvalidate.01 কোড</small>
<input name="bing_verification" maxlength="200" value="{{ old('bing_verification', $settings['bing_verification']) }}"></label>
<label class="switch-row wide"><input type="checkbox" name="robots_index" value="1" @checked(old('robots_index', $settings['robots_index']) == '1')>
<span><b>Google-এ index হতে দিন</b><small>বন্ধ করলে noindex বসবে — সাইট সার্চে আসবে না। সাধারণত চালু রাখুন।</small></span></label>
</div></section>

<section class="card settings-card">
<div class="settings-head"><span class="settings-ico track">📊</span><div>
<h2>Tracking সেটিংস</h2><p>ভিজিটর ও বিজ্ঞাপনের হিসাব — ID বসালেই ওয়েবসাইটে চালু, খালি রাখলে বন্ধ। Admin প্যানেলে tracking চলবে না।</p></div></div>
<div class="settings-grid">
<label>Google Analytics 4 (GA4) <small>Measurement ID</small>
<input name="ga4_id" maxlength="30" placeholder="G-XXXXXXXXXX" value="{{ old('ga4_id', $settings['ga4_id']) }}"></label>
<label>Google Tag Manager (GTM) <small>Container ID</small>
<input name="gtm_id" maxlength="30" placeholder="GTM-XXXXXXX" value="{{ old('gtm_id', $settings['gtm_id']) }}"></label>
<label>Meta (Facebook) Pixel <small>শুধু সংখ্যার Pixel ID</small>
<input name="meta_pixel_id" maxlength="30" inputmode="numeric" placeholder="123456789012345" value="{{ old('meta_pixel_id', $settings['meta_pixel_id']) }}"></label>
<label>TikTok Pixel <small>Pixel ID</small>
<input name="tiktok_pixel_id" maxlength="50" placeholder="CXXXXXXXXXXXXXXXXXXX" value="{{ old('tiktok_pixel_id', $settings['tiktok_pixel_id']) }}"></label>
<label>Microsoft Clarity <small>Project ID — heatmap ও session recording</small>
<input name="clarity_id" maxlength="50" placeholder="abcdefghij" value="{{ old('clarity_id', $settings['clarity_id']) }}"></label>
<label class="wide">Custom Head Script <small>যেকোনো verification/tracking কোড — &lt;/head&gt;-এর আগে বসবে। শুধু বিশ্বস্ত কোড বসান।</small>
<textarea name="custom_head_script" rows="4" maxlength="20000" placeholder="<!-- head script -->">{{ old('custom_head_script', $settings['custom_head_script']) }}</textarea></label>
<label class="wide">Custom Body Script <small>&lt;/body&gt;-এর আগে বসবে (chat widget ইত্যাদি)</small>
<textarea name="custom_body_script" rows="4" maxlength="20000" placeholder="<!-- body script -->">{{ old('custom_body_script', $settings['custom_body_script']) }}</textarea></label>
</div></section>

<div class="settings-actions">
<button class="btn" type="submit">সেটিংস সেভ করুন</button>
<a class="btn ghost" href="/" target="_blank" rel="noopener">ওয়েবসাইট দেখুন</a>
</div>
</form>
@endsection
