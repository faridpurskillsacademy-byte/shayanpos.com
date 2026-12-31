@php $r = $release ?? null; @endphp
<div class="settings-grid">
<label>ভার্সন * <small>যেমন 1.2.0 — আগের ভার্সনের চেয়ে বড় হতে হবে</small>
<input name="version" required maxlength="20" placeholder="1.2.0" value="{{ old('version', $r?->version) }}"></label>
<label>প্রোডাক্ট * <small>কোন ক্লায়েন্টরা এই আপডেট পাবে</small>
<select name="product" required>
@foreach($products as $value => $label)
<option value="{{ $value }}" @selected(old('product', $r?->product ?? 'both') === $value)>{{ $label }}</option>
@endforeach
</select></label>
<label>রিলিজের তারিখ <small>খালি রাখলে আজকের তারিখ</small>
<input type="date" name="released_at" value="{{ old('released_at', $r?->released_at?->format('Y-m-d')) }}"></label>
<label class="switch-row"><input type="checkbox" name="mandatory" value="1" @checked(old('mandatory', $r?->mandatory))>
<span><b>বাধ্যতামূলক আপডেট (mandatory)</b><small>ক্লায়েন্ট সফটওয়্যার এই আপডেট না নিয়ে চলতে পারবে না — শুধু জরুরি ঠিকঠাকের জন্য।</small></span></label>
<label class="wide">Changelog — কী কী বদলালো <small>প্রতি লাইনে একটা করে পয়েন্ট লিখুন, ক্লায়েন্ট আপডেট নোটিসে দেখবে</small>
<textarea name="notes" rows="5" maxlength="10000" placeholder="নতুন রিপোর্ট যোগ হয়েছে&#10;বিল প্রিন্টের সমস্যা ঠিক করা হয়েছে">{{ old('notes', $r?->notes) }}</textarea></label>
<label class="wide">ডাউনলোড লিংক (zip URL) <small>আপডেট zip ফাইলটা যেখানে হোস্ট করা আছে তার সরাসরি লিংক — এই সার্ভারে zip রাখলে deploy-এ মুছে যাবে, তাই বাইরের লিংক দিন</small>
<input name="download_url" type="url" maxlength="1000" placeholder="https://.../shayanpos-1.2.0.zip" value="{{ old('download_url', $r?->download_url) }}"></label>
<label>Zip ফাইলের নাম <small>খালি রাখলে লিংক থেকে নেওয়া হবে</small>
<input name="file_name" maxlength="255" placeholder="shayanpos-1.2.0.zip" value="{{ old('file_name', $r?->file_name) }}"></label>
<label>Zip ফাইলের সাইজ (MB) <small>ঐচ্ছিক তথ্য</small>
<input name="file_size_mb" type="number" step="0.01" min="0" max="2048" placeholder="12.5" value="{{ old('file_size_mb', $r?->file_size ? round($r->file_size / 1048576, 2) : '') }}"></label>
</div>
