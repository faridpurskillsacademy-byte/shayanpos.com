<!doctype html><html lang="bn"><body style="margin:0;background:#eef6ee;font-family:Arial,sans-serif;color:#123528">
<div style="max-width:640px;margin:24px auto;background:#fff;border-radius:18px;overflow:hidden;border:1px solid #d8ead8">
  <div style="background:#0b3d2e;color:#fff;padding:24px 28px">
    <div style="font-size:26px;font-weight:800">Shayan<span style="color:#b8e62e">POS</span></div>
    <div style="opacity:.85;margin-top:4px">দোকানের হিসাব, স্টক আর বিল — সব এক সফটওয়্যারে</div>
  </div>
  <div style="padding:26px 28px">
    <p>আসসালামু আলাইকুম <b>{{ $invoice->client->owner_name }}</b>,</p>
    <p>আপনার দোকান <b>{{ $invoice->client->shop_name }}</b> ({{ $invoice->client->domain }})-এর জন্য ShayanPOS ইনভয়েস তৈরি হয়েছে। PDF কপি এই ইমেইলের সাথে সংযুক্ত আছে।</p>
    <table style="width:100%;border-collapse:collapse;margin:18px 0">
      <tr><td style="padding:9px 0;color:#5b7266">ইনভয়েস নম্বর</td><td style="text-align:right;font-weight:700">{{ $invoice->number }}</td></tr>
      @foreach($invoice->items as $item)
      <tr><td style="padding:9px 0;border-top:1px solid #e4efe4">{{ $item->description }}@if($item->quantity > 1) × {{ $item->quantity }}@endif</td>
          <td style="text-align:right;border-top:1px solid #e4efe4">৳{{ number_format($item->amount) }}</td></tr>
      @endforeach
      @if($invoice->discount_amount > 0)
      <tr><td style="padding:9px 0;color:#0e7a4d">ছাড়{{ $invoice->discount_reason ? ' ('.$invoice->discount_reason.')' : '' }}</td>
          <td style="text-align:right;color:#0e7a4d">− ৳{{ number_format($invoice->discount_amount) }}</td></tr>
      @endif
      <tr><td style="padding:12px 0;border-top:2px solid #0b3d2e;font-size:18px;font-weight:800">মোট</td>
          <td style="text-align:right;border-top:2px solid #0b3d2e;font-size:18px;font-weight:800">৳{{ number_format($invoice->total) }}</td></tr>
      @if($invoice->advance_amount > 0 && $invoice->advance_amount < $invoice->total)
      <tr><td style="padding:9px 0;font-weight:700">এখন অগ্রিম প্রদেয়</td>
          <td style="text-align:right;font-weight:700">৳{{ number_format($invoice->advance_amount) }}</td></tr>
      @endif
      @if($invoice->due_date)
      <tr><td style="padding:9px 0;color:#5b7266">পেমেন্টের শেষ তারিখ</td>
          <td style="text-align:right">{{ $invoice->due_date->format('d M Y') }}</td></tr>
      @endif
    </table>
    <div style="background:#fff8e6;border:1px solid #f2d492;border-radius:12px;padding:16px 18px">
      <b>পেমেন্ট করুন</b><br>
      bKash / Nagad: <b>01306-968286</b><br>
      Rocket: <b>013069682865</b><br>
      BRAC Bank ট্রান্সফারও করা যাবে — অ্যাকাউন্ট তথ্যের জন্য যোগাযোগ করুন।<br>
      পেমেন্টের সময় ইনভয়েস নম্বর <b>{{ $invoice->number }}</b> উল্লেখ করুন।
    </div>
    <p style="margin-top:20px">কোনো প্রশ্ন থাকলে এই ইমেইলে রিপ্লাই করুন অথবা WhatsApp করুন: <a href="https://wa.me/{{ config('shayanpos.whatsapp') }}" style="color:#0e7a4d;font-weight:700">+{{ config('shayanpos.whatsapp') }}</a></p>
    <p>ধন্যবাদ,<br><b>ShayanPOS টিম</b><br>{{ config('shayanpos.contact_email') }} · shayanpos.com</p>
  </div>
</div></body></html>
