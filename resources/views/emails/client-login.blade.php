<!doctype html><html lang="bn"><body style="margin:0;background:#eef6ee;font-family:Arial,sans-serif;color:#123528">
<div style="max-width:640px;margin:24px auto;background:#fff;border-radius:18px;overflow:hidden;border:1px solid #d8ead8">
  <div style="background:#0b3d2e;color:#fff;padding:24px 28px">
    <div style="font-size:26px;font-weight:800">Shayan<span style="color:#b8e62e">POS</span></div>
    <div style="opacity:.85;margin-top:4px">ক্লায়েন্ট প্যানেল লগইন তথ্য</div>
  </div>
  <div style="padding:26px 28px">
    <p>আসসালামু আলাইকুম <b>{{ $client->owner_name }}</b>,</p>
    <p>আপনার দোকান <b>{{ $client->shop_name }}</b> ({{ $client->domain }})-এর ShayanPOS ক্লায়েন্ট অ্যাকাউন্ট তৈরি হয়েছে। এই প্যানেল থেকে আপনার প্যাকেজ, লাইসেন্স, ইনভয়েস দেখতে ও সাপোর্ট টিকিট খুলতে পারবেন।</p>
    <div style="background:#f0f9f0;border:1px solid #bfe3c8;border-radius:12px;padding:18px;margin:18px 0">
      <div style="margin-bottom:10px">লগইন ইমেইল<br><b style="font-size:17px">{{ $client->email }}</b></div>
      @if($password)
      <div>অটো-জেনারেট করা পাসওয়ার্ড<br><b style="font-size:17px;letter-spacing:.5px">{{ $password }}</b></div>
      @else
      <div>আপনার আগের অ্যাকাউন্টের পাসওয়ার্ডই চলবে। ভুলে গেলে লগইন পেজ থেকে “পাসওয়ার্ড ভুলে গেছেন?” দিয়ে রিসেট করুন।</div>
      @endif
    </div>
    <p><a href="{{ $loginUrl }}" style="display:inline-block;background:#0e7a4d;color:#fff;text-decoration:none;font-weight:700;padding:13px 26px;border-radius:999px">ক্লায়েন্ট প্যানেলে লগইন করুন</a></p>
    @if($password)
    <p style="background:#fff8e6;border:1px solid #f2d492;border-radius:12px;padding:14px 16px"><b>নিরাপত্তার জন্য:</b> প্রথম লগইনের পর প্রোফাইল পেজ থেকে পাসওয়ার্ডটি বদলে নিজের পছন্দের পাসওয়ার্ড বসিয়ে নিন। এই ইমেইল কারো সাথে শেয়ার করবেন না।</p>
    @endif
    <p>কোনো সমস্যা হলে WhatsApp করুন: <a href="https://wa.me/{{ config('shayanpos.whatsapp') }}" style="color:#0e7a4d;font-weight:700">+{{ config('shayanpos.whatsapp') }}</a></p>
    <p>ধন্যবাদ,<br><b>ShayanPOS টিম</b><br>{{ config('shayanpos.contact_email') }} · shayanpos.com</p>
  </div>
</div></body></html>
