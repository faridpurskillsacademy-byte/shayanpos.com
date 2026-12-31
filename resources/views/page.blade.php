@extends('layouts.app')
@section('content')<section class="narrow policy">
@php($en = app()->getLocale() === 'en')
@if($slug==='privacy')
@if($en)
<h1>Privacy Policy</h1><p class="policy-updated">Last updated: 31 December 2026</p>
<h2>1. Your shop data stays with you</h2><p>ShayanPOS is installed on your own domain and hosting. Your products, stock, sales, customers and accounts data stay on your hosting — we do not copy or sell your shop data.</p>
<h2>2. What we collect on shayanpos.com</h2><p>When you place an order or contact us, we collect your name, shop name, mobile number, email, address and message. For clients we also keep billing, invoice, payment and support-ticket records.</p>
<h2>3. License verification</h2><p>Your installed software periodically verifies its license with shayanpos.com. This check sends only the license key and domain name, and we log the time and result of each check to prevent misuse.</p>
<h2>4. Cookies and analytics</h2><p>We use a cookie to remember your language choice (Bangla/English) and a session cookie for login. If analytics tools (such as Google Analytics or Meta Pixel) are enabled in our settings, they may collect anonymous visit statistics.</p>
<h2>5. How we use your information</h2><p>We use your information only to contact you about your order, deliver and support the software, send invoices and payment reminders, and verify licenses. We never sell your personal information to third parties.</p>
<h2>6. Payment information</h2><p>Payments are made through bKash, Nagad, Rocket or bank transfer. We never ask for or store your PIN, OTP or password.</p>
<h2>7. Data security and retention</h2><p>Access to client records is limited to authorized staff. We keep billing and license records while you are a client and as long as required for accounting. You may ask us to correct or delete your contact information at any time.</p>
<h2>8. Changes to this policy</h2><p>We may update this policy when our service changes. The updated version will be published on this page with a new date.</p>
@else
<h1>প্রাইভেসি পলিসি</h1><p class="policy-updated">সর্বশেষ হালনাগাদ: ৩১ ডিসেম্বর ২০২৬</p>
<h2>১. আপনার দোকানের ডেটা আপনার কাছেই থাকে</h2><p>ShayanPOS আপনার নিজের ডোমেইন ও হোস্টিংয়ে ইনস্টল হয়। আপনার পণ্য, স্টক, বিক্রি, কাস্টমার ও হিসাবের ডেটা আপনার হোস্টিংয়েই থাকে — আমরা আপনার দোকানের ডেটা কপি করি না, বিক্রিও করি না।</p>
<h2>২. shayanpos.com-এ আমরা যা সংগ্রহ করি</h2><p>অর্ডার বা যোগাযোগের সময় আপনার নাম, দোকানের নাম, মোবাইল নম্বর, ই-মেইল, ঠিকানা ও বার্তা সংগ্রহ করা হয়। ক্লায়েন্টদের ক্ষেত্রে বিলিং, ইনভয়েস, পেমেন্ট ও সাপোর্ট টিকিটের রেকর্ডও রাখা হয়।</p>
<h2>৩. লাইসেন্স যাচাই</h2><p>আপনার ইনস্টল করা সফটওয়্যার নির্দিষ্ট সময় পরপর shayanpos.com-এ লাইসেন্স যাচাই করে। এই যাচাইয়ে শুধু লাইসেন্স কী ও ডোমেইন নাম পাঠানো হয়, এবং অপব্যবহার রোধে প্রতিটি যাচাইয়ের সময় ও ফলাফল লগ রাখা হয়।</p>
<h2>৪. কুকি ও অ্যানালিটিক্স</h2><p>আপনার ভাষা পছন্দ (বাংলা/English) মনে রাখতে একটি কুকি এবং লগইনের জন্য সেশন কুকি ব্যবহার করা হয়। আমাদের সেটিংসে অ্যানালিটিক্স টুল (যেমন Google Analytics বা Meta Pixel) চালু থাকলে তা বেনামি ভিজিট পরিসংখ্যান সংগ্রহ করতে পারে।</p>
<h2>৫. তথ্য কীভাবে ব্যবহার করি</h2><p>আপনার তথ্য শুধু অর্ডারের বিষয়ে যোগাযোগ, সফটওয়্যার ডেলিভারি ও সাপোর্ট, ইনভয়েস ও পেমেন্ট রিমাইন্ডার পাঠানো এবং লাইসেন্স যাচাইয়ের জন্য ব্যবহার করা হয়। আপনার ব্যক্তিগত তথ্য তৃতীয় পক্ষের কাছে কখনো বিক্রি করা হয় না।</p>
<h2>৬. পেমেন্ট তথ্য</h2><p>পেমেন্ট bKash, Nagad, Rocket বা ব্যাংক ট্রান্সফারের মাধ্যমে হয়। আমরা কখনো আপনার PIN, OTP বা পাসওয়ার্ড চাই না এবং সংরক্ষণও করি না।</p>
<h2>৭. ডেটা নিরাপত্তা ও সংরক্ষণ</h2><p>ক্লায়েন্ট রেকর্ডে শুধু অনুমোদিত স্টাফের অ্যাক্সেস থাকে। আপনি ক্লায়েন্ট থাকা পর্যন্ত এবং হিসাবের প্রয়োজনে বিলিং ও লাইসেন্স রেকর্ড রাখা হয়। যেকোনো সময় আপনার যোগাযোগের তথ্য সংশোধন বা মুছে ফেলতে বলতে পারবেন।</p>
<h2>৮. পলিসি পরিবর্তন</h2><p>সেবায় পরিবর্তন এলে এই পলিসি হালনাগাদ করা হতে পারে। নতুন সংস্করণ নতুন তারিখসহ এই পেজেই প্রকাশ করা হবে।</p>
@endif
@elseif($slug==='terms')
@if($en)
<h1>Terms of Service</h1><p class="policy-updated">Last updated: 31 December 2026</p>
<h2>1. Products and pricing</h2><p>ShayanPOS (POS only) costs ৳25,000 one-time or ৳2,000/month. ShayanPOS + Website costs ৳45,000 one-time or ৳3,500/month. Monthly plans have a one-time setup fee of ৳5,000 (POS) or ৳8,000 (POS + Website). An extra outlet costs ৳5,000 one-time or ৳500/month. Prices may change for new orders; your agreed price stays for your current term.</p>
<h2>2. Payment</h2><p>One-time plans: 50% advance to start, remaining 50% after installation. Monthly plans: full advance, minimum term 3 months, payment due by the 5th of each month. Paying a full year in advance gives 2 months free.</p>
<h2>3. Domain and hosting</h2><p>The software is installed on a separate domain and hosting for each client. On monthly plans, hosting must be purchased from Faridpur Web Host; the domain stays in your own name. On one-time plans you may buy hosting anywhere, but we are not responsible for the quality or uptime of hosting bought elsewhere.</p>
<h2>4. License</h2><p>One license is valid for one specific domain only and cannot be transferred to another domain without our approval. You may not resell, redistribute or copy the software for other shops.</p>
<h2>5. Expiry and grace period</h2><p>When a monthly term ends, you get a 7-day grace period. After that the system switches to read-only mode — you can view and export your data, but cannot add new entries until renewal. Your data is never deleted for non-payment. If your shop internet is down, the software keeps working offline for up to 14 days.</p>
<h2>6. Support</h2><p>The first month of after-sales support is free. After that, support costs ৳2,000/month (POS) or ৳3,000/month (POS + Website). Support covers software issues and guidance; it does not cover your computer, printer, internet or third-party services.</p>
<h2>7. Your responsibilities</h2><p>You are responsible for keeping your login password safe, entering correct data, and keeping regular backups of your hosting. We recommend enabling your hosting provider's daily backup.</p>
<h2>8. Service changes</h2><p>We may update features and these terms over time. Major changes will be announced on this page or by email before they apply to you.</p>
@else
<h1>শর্তাবলি</h1><p class="policy-updated">সর্বশেষ হালনাগাদ: ৩১ ডিসেম্বর ২০২৬</p>
<h2>১. পণ্য ও মূল্য</h2><p>ShayanPOS (শুধু POS) এককালীন ৳২৫,০০০ অথবা মাসিক ৳২,০০০। ShayanPOS + ওয়েবসাইট এককালীন ৳৪৫,০০০ অথবা মাসিক ৳৩,৫০০। মাসিক মডেলে এককালীন সেটআপ ফি POS-এর জন্য ৳৫,০০০ এবং POS + ওয়েবসাইটের জন্য ৳৮,০০০। অতিরিক্ত আউটলেট এককালীন ৳৫,০০০ অথবা মাসিক ৳৫০০। নতুন অর্ডারের ক্ষেত্রে মূল্য পরিবর্তন হতে পারে; আপনার সম্মত মূল্য চলতি মেয়াদে অপরিবর্তিত থাকবে।</p>
<h2>২. পেমেন্ট</h2><p>এককালীন মডেলে কাজ শুরুর আগে ৫০% অগ্রিম, বাকি ৫০% ইনস্টলেশনের পর। মাসিক মডেলে সম্পূর্ণ অগ্রিম, ন্যূনতম মেয়াদ ৩ মাস, প্রতি মাসের ৫ তারিখ পেমেন্টের শেষ তারিখ। এক বছরের পেমেন্ট একবারে করলে ২ মাস ফ্রি।</p>
<h2>৩. ডোমেইন ও হোস্টিং</h2><p>প্রতিটি ক্লায়েন্টের জন্য আলাদা ডোমেইন ও হোস্টিংয়ে সফটওয়্যার ইনস্টল করা হয়। মাসিক মডেলে হোস্টিং Faridpur Web Host থেকে কেনা বাধ্যতামূলক; ডোমেইন আপনার নিজের নামে থাকবে। এককালীন মডেলে যেকোনো জায়গা থেকে হোস্টিং কিনতে পারবেন, তবে অন্যত্র কেনা হোস্টিংয়ের মান বা আপটাইমের দায় ShayanPOS-এর নয়।</p>
<h2>৪. লাইসেন্স</h2><p>একটি লাইসেন্স শুধু একটি নির্দিষ্ট ডোমেইনের জন্য প্রযোজ্য এবং আমাদের অনুমতি ছাড়া অন্য ডোমেইনে স্থানান্তর করা যাবে না। সফটওয়্যারটি অন্য দোকানের জন্য পুনরায় বিক্রি, বিতরণ বা কপি করা যাবে না।</p>
<h2>৫. মেয়াদ শেষ ও গ্রেস পিরিয়ড</h2><p>মাসিক মেয়াদ শেষ হলে ৭ দিনের গ্রেস পিরিয়ড পাবেন। এরপর সিস্টেম শুধু-পড়া (read-only) মোডে যাবে — ডেটা দেখা ও এক্সপোর্ট করা যাবে, কিন্তু রিনিউ না করা পর্যন্ত নতুন এন্ট্রি দেওয়া যাবে না। পেমেন্ট না করার কারণে আপনার ডেটা কখনো মুছে ফেলা হবে না। দোকানের ইন্টারনেট বন্ধ থাকলেও সফটওয়্যার সর্বোচ্চ ১৪ দিন অফলাইনে চলবে।</p>
<h2>৬. সাপোর্ট</h2><p>ইনস্টলেশনের পর প্রথম এক মাস সাপোর্ট ফ্রি। এরপর সাপোর্ট চার্জ POS-এর জন্য মাসিক ৳২,০০০ এবং POS + ওয়েবসাইটের জন্য মাসিক ৳৩,০০০। সাপোর্টের আওতায় সফটওয়্যারের সমস্যা ও গাইডলাইন থাকবে; আপনার কম্পিউটার, প্রিন্টার, ইন্টারনেট বা তৃতীয় পক্ষের সেবা এর আওতায় নয়।</p>
<h2>৭. আপনার দায়িত্ব</h2><p>লগইন পাসওয়ার্ড নিরাপদে রাখা, সঠিক ডেটা এন্ট্রি করা এবং হোস্টিংয়ের নিয়মিত ব্যাকআপ রাখা আপনার দায়িত্ব। হোস্টিং প্রোভাইডারের দৈনিক ব্যাকআপ চালু রাখার পরামর্শ দিচ্ছি।</p>
<h2>৮. সেবা পরিবর্তন</h2><p>সময়ের সাথে ফিচার ও এই শর্তাবলি হালনাগাদ হতে পারে। বড় পরিবর্তন আপনার ক্ষেত্রে প্রযোজ্য হওয়ার আগে এই পেজে বা ই-মেইলে জানানো হবে।</p>
@endif
@else
@if($en)
<h1>Refund Policy</h1><p class="policy-updated">Last updated: 31 December 2026</p>
<h2>1. 7-day guarantee</h2><p>If the software does not work within 7 days of installation and we cannot solve the problem, you will receive a full refund of the software amount you paid.</p>
<h2>2. What is not refundable</h2><p>Domain and hosting charges are not refundable, because they are registered in your name with third-party providers. Work already completed at your request, such as data entry or custom changes, is also not refundable.</p>
<h2>3. Monthly plans</h2><p>Setup fees are refundable only under the 7-day guarantee above. Monthly fees for months already used are not refundable; if you cancel, your service continues until the end of the paid term.</p>
<h2>4. How to request a refund</h2><p>Email us or message us on WhatsApp within the guarantee period with your invoice number and a description of the problem. We will first try to fix it; if we cannot, the refund will be sent to your original payment method within 7 working days.</p>
<h2>5. Chargebacks</h2><p>Please contact us before disputing a payment — most issues can be resolved quickly through support.</p>
@else
<h1>রিফান্ড পলিসি</h1><p class="policy-updated">সর্বশেষ হালনাগাদ: ৩১ ডিসেম্বর ২০২৬</p>
<h2>১. ৭ দিনের গ্যারান্টি</h2><p>ইনস্টলেশনের ৭ দিনের মধ্যে সফটওয়্যার কাজ না করলে এবং আমাদের পক্ষ থেকে সমাধান করা সম্ভব না হলে সফটওয়্যারের জন্য পরিশোধিত সম্পূর্ণ টাকা ফেরত দেওয়া হবে।</p>
<h2>২. যা ফেরতযোগ্য নয়</h2><p>ডোমেইন ও হোস্টিংয়ের খরচ ফেরতযোগ্য নয়, কারণ এগুলো তৃতীয় পক্ষের কাছে আপনার নামে নিবন্ধিত হয়। আপনার অনুরোধে সম্পন্ন কাজ, যেমন ডেটা এন্ট্রি বা কাস্টম পরিবর্তন, ফেরতযোগ্য নয়।</p>
<h2>৩. মাসিক মডেল</h2><p>সেটআপ ফি শুধু উপরের ৭ দিনের গ্যারান্টির আওতায় ফেরতযোগ্য। ব্যবহৃত মাসের ফি ফেরতযোগ্য নয়; বাতিল করলে পরিশোধিত মেয়াদ শেষ হওয়া পর্যন্ত সেবা চলবে।</p>
<h2>৪. রিফান্ড কীভাবে চাইবেন</h2><p>গ্যারান্টির মেয়াদের মধ্যে ইনভয়েস নম্বর ও সমস্যার বিবরণসহ ই-মেইল করুন অথবা WhatsApp-এ বার্তা পাঠান। আমরা প্রথমে সমাধানের চেষ্টা করব; সম্ভব না হলে ৭ কর্মদিবসের মধ্যে আপনার মূল পেমেন্ট মাধ্যমে টাকা ফেরত পাঠানো হবে।</p>
<h2>৫. পেমেন্ট বিরোধ</h2><p>পেমেন্ট নিয়ে বিরোধ তোলার আগে অনুগ্রহ করে আমাদের সাথে যোগাযোগ করুন — বেশিরভাগ সমস্যাই সাপোর্টের মাধ্যমে দ্রুত সমাধান করা যায়।</p>
@endif
@endif
<p class="policy-contact">{{ $en ? 'Contact:' : 'যোগাযোগ:' }} <a href="mailto:{{ config('shayanpos.contact_email') }}">{{ config('shayanpos.contact_email') }}</a> · <a href="https://wa.me/{{ config('shayanpos.whatsapp') }}" target="_blank" rel="noopener">WhatsApp</a></p>
</section>@endsection
