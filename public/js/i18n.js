/* ShayanPOS EN translation layer: translates Bangla UI text to English when locale=en.
   Exact phrase match first, then longest-phrase replacement inside longer text. */
(function(){
var D={
/* nav / layout / footer */
"ফিচার":"Features","ডেমো":"Demo","প্রাইসিং":"Pricing","জিজ্ঞাসা":"FAQ","লগইন":"Login","লগআউট":"Logout","ড্যাশবোর্ড":"Dashboard",
"অর্ডার করুন":"Order Now","দ্রুত লিংক":"Quick Links","যোগাযোগ":"Contact","পলিসি":"Policy","প্রাইভেসি পলিসি":"Privacy Policy",
"শর্তাবলি":"Terms","রিফান্ড পলিসি":"Refund Policy","সর্বস্বত্ব সংরক্ষিত।":"All rights reserved.","সর্বস্বত্ব সংরক্ষিত":"All rights reserved",
"হোস্টিং ও ডোমেইন সাপোর্ট:":"Hosting & domain support:","WhatsApp-এ কথা বলুন":"Chat on WhatsApp","POS ডেমো দেখুন":"View POS Demo",
"POS + ওয়েবসাইট ডেমো":"POS + Website Demo","মেনু":"Menu","ওয়েবসাইট দেখুন":"View Website","আমার প্রোফাইল":"My Profile",
"পাসওয়ার্ড বদলান":"Change Password","সুপার অ্যাডমিন":"Super Admin","ক্লায়েন্ট প্যানেল":"Client Panel","ক্লায়েন্ট":"Clients",
"ম্যানেজমেন্ট":"Management","আমার প্যানেল":"My Panel","লাইসেন্স":"Licenses","ইনভয়েস":"Invoices","লিড":"Leads","টিকিট":"Tickets",
"রিপোর্ট":"Reports","SEO ও Tracking":"SEO & Tracking","আমার ইনভয়েস":"My Invoices","সাপোর্ট টিকিট":"Support Tickets",
"WhatsApp সাপোর্ট":"WhatsApp Support","ShayanPOS ড্যাশবোর্ড":"ShayanPOS Dashboard",
/* hero / home */
"বাংলাদেশের দোকানের জন্য POS সফটওয়্যার":"POS software for shops in Bangladesh",
"দোকানের হিসাব, স্টক আর বিল — সব এক সফটওয়্যারে":"Shop accounts, stock and billing — all in one software",
"দোকানের হিসাব, স্টক আর বিল —":"Shop accounts, stock and billing —","সব এক সফটওয়্যারে":"all in one software",
"অফলাইন দোকানের জন্য শুধু POS, আর অনলাইন দোকানের জন্য POS + ওয়েবসাইট। নিজের ডোমেইন ও হোস্টিংয়ে ইনস্টল, ডেটা সম্পূর্ণ আপনার কাছে।":"POS only for offline shops, POS + website for online shops. Installed on your own domain & hosting — your data stays fully yours.",
"অফলাইন দোকানের জন্য শুধু POS, আর অনলাইন দোকানের জন্য POS + ওয়েবসাইট।":"POS only for offline shops, POS + website for online shops.",
"নিজের ডোমেইনে ইনস্টল":"Install on your own domain","১৪ দিন অফলাইন সুবিধা":"14-day offline facility","৭ দিনের গ্যারান্টি":"7-day guarantee",
"আজকের দোকান":"Today's Shop","আজকের বিক্রি":"Today's Sales","মোট বিল":"Total Bills","স্টকে পণ্য":"Products in Stock","বাকি বকেয়া":"Outstanding Due",
"স্টক কম:":"Low stock:","টি পণ্য":"products","বিল":"Bill","সব মডিউল":"All Modules",
"বিলিং":"Billing","বারকোড স্ক্যান":"Barcode Scan","স্টক ম্যানেজমেন্ট":"Stock Management","বাকি হিসাব":"Due Accounts",
"আউটলেট সিস্টেম":"Outlet System","লাভের রিপোর্ট":"Profit Reports","লেবেল প্রিন্ট":"Label Printing","অনলাইন ওয়েবসাইট":"Online Website",
"মাল্টি-ইউজার":"Multi-User","সব ধরনের দোকান":"Every Type of Shop","যে দোকানেই হোক,":"Whatever your shop,",
"মুদি দোকান":"Grocery Shop","ফার্মেসি":"Pharmacy","সুপার শপ":"Super Shop","কসমেটিকস":"Cosmetics","পোশাকের দোকান":"Clothing Shop",
"ইলেকট্রনিক্স":"Electronics","বইয়ের দোকান":"Book Shop","হার্ডওয়্যার":"Hardware","মোবাইল শপ":"Mobile Shop","বেকারি":"Bakery",
"জুয়েলারি":"Jewellery","অনলাইন শপ":"Online Shop",
"এক প্ল্যাটফর্মে":"One Platform","সব ফিচার":"All Features","বিল থেকে স্টক, বাকি থেকে রিপোর্ট — দোকানের প্রতিদিনের কাজ এক জায়গায়।":"From billing to stock, dues to reports — your shop's daily work in one place.",
"বিলিং ও বারকোড":"Billing & Barcode","স্ক্যান করে মুহূর্তে বিল, থার্মাল প্রিন্টার সাপোর্ট।":"Scan and bill in seconds, thermal printer support.",
"স্টক ও আউটলেট অনুযায়ী স্টক":"Stock & Outlet-wise Stock","কোন আউটলেটে কত মাল, এক নজরে দেখুন।":"See stock in every outlet at a glance.",
"বাকি ও কাস্টমার হিসাব":"Dues & Customer Accounts","কার কাছে কত বাকি, খাতা ছাড়াই হিসাব।":"Track who owes what, without a ledger book.",
"বিক্রি ও লাভের রিপোর্ট":"Sales & Profit Reports","দিন, মাস, পণ্য অনুযায়ী বিক্রি ও লাভ।":"Sales and profit by day, month and product.",
"বারকোড লেবেল প্রিন্ট":"Barcode Label Printing","পণ্যের লেবেল নিজেই প্রিন্ট করুন।":"Print product labels yourself.",
"আউটলেট ও স্টক ট্রান্সফার":"Outlets & Stock Transfer","এক আউটলেট থেকে আরেকটিতে মাল পাঠান সহজে।":"Move stock between outlets easily.",
"মাল্টি-ইউজার ও পারমিশন":"Multi-User & Permissions","ক্যাশিয়ার, ম্যানেজার — যার যা অধিকার।":"Cashier, manager — each with their own rights.",
"অনলাইন ওয়েবসাইট ও COD অর্ডার":"Online Website & COD Orders","ওয়েবসাইটের অর্ডার সরাসরি POS স্টকে।":"Website orders sync straight into POS stock.",
"লাইভ ডেমো":"Live Demo","দুটি ডেমো,":"Two demos,","নিজে চালিয়ে দেখুন":"try them yourself",
"কেনার আগে নমুনা ডেটা দিয়ে পুরো সিস্টেম ঘুরে দেখুন।":"Explore the full system with sample data before you buy.",
"অফলাইন দোকানের জন্য। নমুনা ডেটা দিয়ে বিল, স্টক ও রিপোর্ট চালিয়ে দেখুন।":"For offline shops. Try billing, stock and reports with sample data.",
"অনলাইন দোকানের জন্য। ওয়েবসাইট থেকে অর্ডার, POS-এ স্টক সিঙ্ক।":"For online shops. Orders from the website, stock synced in POS.",
"ডেমো খুলুন":"Open Demo","ডেমো দেখুন":"View Demo","ওয়েবসাইট ডেমো":"Website Demo",
"স্বচ্ছ দাম":"Transparent Pricing","শুধু POS, নাকি POS + ওয়েবসাইট — এককালীন বা মাসিক, যেটা সুবিধা।":"POS only or POS + website — one-time or monthly, whichever suits you.",
"এককালীন":"One-time","মাসিক":"Monthly","জনপ্রিয়":"Popular","মাসিক থেকে শুরু":"Monthly from","মাস":"month","দিন":"days",
"এককালীন কিনুন অথবা মাসিক ভাড়ায় চালান — দুটোতেই সব ফিচার।":"Buy one-time or run it monthly — all features in both.",
"৫০% অগ্রিম, ইনস্টলের পর বাকি ৫০%":"50% advance, remaining 50% after install",
"এক মাস ফ্রি সাপোর্ট, তারপর":"One month free support, then","এক মাস ফ্রি সাপোর্ট":"One month free support",
"ন্যূনতম ৩ মাস, সম্পূর্ণ অগ্রিম, প্রতি মাসের ৫ তারিখ শেষ তারিখ":"Minimum 3 months, full advance, due by the 5th of each month",
"বার্ষিক একবারে পেমেন্টে ২ মাস ফ্রি":"Pay yearly at once, get 2 months free",
"ওয়ান-টাইম সেটআপ ফি":"One-time setup fee","ন্যূনতম ৩ মাস":"minimum 3 months","বার্ষিক পেমেন্টে ২ মাস ফ্রি":"2 months free on yearly payment",
"অতিরিক্ত আউটলেট:":"Extra outlet:","এককালীন /":"one-time /","মাসিক":"monthly",
"ডোমেইন ও হোস্টিং আলাদা খরচ":"Domain & hosting charged separately","এই প্যাকেজে অর্ডার করুন":"Order This Package",
"বোনাস":"Bonus","গ্যারান্টি":"Guarantee","টাকা ফেরত গ্যারান্টি":"Money-Back Guarantee",
"ফ্রি ইনস্টলেশন ও সেটআপ, ১ ঘণ্টা অনলাইন ট্রেনিং, প্রোডাক্ট আপলোড গাইড, বারকোড লেবেল সেটআপ সাহায্য।":"Free installation & setup, 1-hour online training, product upload guide, barcode label setup help.",
"ইনস্টলেশনের ৭ দিনের মধ্যে সফটওয়্যার কাজ না করলে সম্পূর্ণ টাকা ফেরত (শর্ত প্রযোজ্য)।":"Full refund within 7 days of installation if the software doesn't work (terms apply).",
"দোকানদারদের কথা":"What Shop Owners Say","যারা ব্যবহার করছেন,":"Those who use it,","তাদের অভিজ্ঞতা":"their experience",
"আগে খাতায় বাকি হিসাব মিলাতে রাত হয়ে যেত। এখন বিলের সাথে সাথেই বাকি আপডেট হয়ে যায়।":"Matching dues in the ledger used to take all night. Now dues update the moment a bill is made.",
"মুদি দোকান মালিক":"Grocery Shop Owner","ফরিদপুর":"Faridpur",
"স্টক কমলে আগেই বুঝতে পারি, কোন পণ্য বেশি চলছে সেটাও রিপোর্টে পরিষ্কার দেখা যায়।":"I know in advance when stock runs low, and reports clearly show which products sell best.",
"ফার্মেসি মালিক":"Pharmacy Owner","ঢাকা":"Dhaka",
"ওয়েবসাইটের অর্ডার আর দোকানের স্টক একসাথে মিলে থাকে, আলাদা হিসাব রাখতে হয় না।":"Website orders and shop stock stay in sync — no separate accounts to maintain.",
"অনলাইন শপ মালিক":"Online Shop Owner","চট্টগ্রাম":"Chattogram",
"ক্যাশিয়ার বদল হলেও হিসাব ঠিক থাকে, কার পারমিশন কতটা সেটা আমি ঠিক করে দিই।":"Accounts stay correct even when cashiers change; I decide each person's permissions.",
"সুপার শপ মালিক":"Super Shop Owner","খুলনা":"Khulna",
"দুটি আউটলেটের স্টক এক জায়গা থেকে দেখি, মাল ট্রান্সফারও সহজে হয়ে যায়।":"I see both outlets' stock from one place, and transfers are easy.",
"কসমেটিকস শপ মালিক":"Cosmetics Shop Owner","রাজশাহী":"Rajshahi",
"শুরু করা সহজ":"Easy to Start","তিন ধাপে":"In Three Steps","দোকান চালু":"your shop is live",
"প্যাকেজ বাছুন":"Choose a Package","আপনার ডোমেইন ও হোস্টিংয়ে আমরা ইনস্টল করে দিই, ডেটা থাকে আপনার কাছেই।":"We install it on your domain & hosting; your data stays with you.",
"ট্রেনিং নিয়ে বিক্রি শুরু":"Get Trained & Start Selling","১ ঘণ্টা অনলাইন ট্রেনিং আর প্রোডাক্ট আপলোড গাইডসহ শুরু করুন।":"Start with 1-hour online training and a product upload guide.",
"প্রশ্নোত্তর":"Questions & Answers","সাধারণ":"General","ইন্টারনেট না থাকলে চলবে?":"Will it work without internet?",
"চলবে":"Yes, it will","লাইসেন্স যাচাইয়ের পর ১৪ দিন অফলাইনে চলার সুযোগ থাকে, যাতে দোকান না থামে।":"After license verification it can run offline for 14 days, so your shop never stops.",
"ডোমেইন ও হোস্টিং কার নামে থাকবে?":"Whose name will the domain & hosting be in?","আপনার নিজের নামে।":"In your own name.",
"থেকে বা নিজের পছন্দের জায়গা থেকে কিনতে পারবেন। মাসিক প্যাকেজে হোস্টিং":"or from anywhere you prefer. On monthly packages, hosting from",
"থেকে কেনা বাধ্যতামূলক, ডোমেইন নয়।":"is mandatory, domain is not.",
"পেমেন্ট কীভাবে করব?":"How do I pay?","ও BRAC Bank-এর মাধ্যমে।":"and BRAC Bank.",
"প্রিন্টার ও বারকোড স্ক্যানার চলবে?":"Will printers & barcode scanners work?",
"সাধারণ থার্মাল প্রিন্টার ও USB বারকোড স্ক্যানার সাপোর্ট করে। কেনার আগে মডেল জানালে যাচাই করে দেব।":"Standard thermal printers and USB barcode scanners are supported. Share your model before buying and we'll verify.",
"অর্ডার / যোগাযোগ":"Order / Contact","আজই":"Today","শুরু করুন":"Get Started",
"ফর্মটি পূরণ করুন, আমরা কল করে বিস্তারিত জানিয়ে দেব।":"Fill in the form and we'll call you with the details.",
"জরুরি হলে":"If urgent","এ মেসেজ করুন":"message us on","এ কথা বলুন":"talk on",
"আপনার বাছাই করা প্যাকেজ":"Your Selected Package","আপনার নাম *":"Your Name *","দোকানের নাম":"Shop Name",
"মোবাইল নম্বর *":"Mobile Number *","ইমেইল":"Email","প্যাকেজ বদলাতে চাইলে *":"Change Package *","পেমেন্ট মডেল *":"Payment Model *",
"ঠিকানা":"Address","দোকানের ঠিকানা (এলাকা, জেলা)":"Shop address (area, district)","বার্তা / মেসেজ":"Message",
"কিছু জানতে চাইলে লিখুন":"Write anything you'd like to ask","পাঠান":"Send",
"ধন্যবাদ! আপনার অর্ডারটি পেয়েছি। আমরা শীঘ্রই কল করে বিস্তারিত জানিয়ে দেব।":"Thank you! We received your order. We'll call you soon with the details.",
"ফর্মটি পাঠানো যায়নি:":"The form could not be sent:",
/* panel common */
"সুপার অ্যাডমিন ড্যাশবোর্ড":"Super Admin Dashboard","সক্রিয় / মোট ক্লায়েন্ট":"Active / Total Clients","সক্রিয় লাইসেন্স":"Active Licenses",
"বকেয়া":"Due","নতুন লিড":"New Leads","খোলা সাপোর্ট টিকিট":"Open Support Tickets","সাম্প্রতিক ক্লায়েন্ট":"Recent Clients",
"মেয়াদ শেষের কাছাকাছি লাইসেন্স":"Licenses Expiring Soon","দোকান":"Shop","মালিক":"Owner","মোবাইল":"Mobile","ডোমেইন":"Domain",
"প্রোডাক্ট":"Product","মডেল":"Model","স্ট্যাটাস":"Status","অ্যাকশন":"Action","কোনো ক্লায়েন্ট নেই":"No clients yet","নেই":"None",
"এডিট":"Edit","মুছুন":"Delete","দেখুন":"View","কপি":"Copy","সেভ করুন":"Save","আপডেট করুন":"Update","বাতিল":"Cancel",
"নাম":"Name","নাম *":"Name *","মোবাইল নম্বর":"Mobile Number","প্রোফাইল ছবি":"Profile Photo","ছবি মুছুন":"Remove Photo",
"প্রোফাইল সেভ করুন":"Save Profile","বর্তমান পাসওয়ার্ড":"Current Password","নতুন পাসওয়ার্ড":"New Password",
"পাসওয়ার্ড ভুলে গেছেন?":"Forgot password?","পাসওয়ার্ড":"Password","মনে রাখুন":"Remember me",
"অ্যাকাউন্ট নেই?":"Don't have an account?","লগইনে ফিরুন":"Back to login","বিষয়":"Subject","বিষয় *":"Subject *",
"বার্তা":"Message","বার্তা *":"Message *","ধরন":"Type","গুরুত্ব":"Priority","টিকিট পাঠান":"Send Ticket","উত্তর দিন":"Reply",
"সময়":"Time","তারিখ":"Date","পরিমাণ":"Amount","মোট":"Total","সব":"All","খুঁজুন":"Search","ডাউনলোড":"Download","প্রিন্ট":"Print",
"যোগ করুন":"Add","নতুন":"New","সক্রিয়":"Active","স্থগিত":"Suspended","মেয়াদ শেষ":"Expired","পরিশোধিত":"Paid","আংশিক":"Partial",
"আউটলেট":"Outlet","নম্বর":"Number","আজীবন":"Lifetime","এককালীন":"One-time"
};
var digits={'০':'0','১':'1','২':'2','৩':'3','৪':'4','৫':'5','৬':'6','৭':'7','৮':'8','৯':'9'};
var keys=Object.keys(D).sort(function(a,b){return b.length-a.length;});
function tr(s){
  if(!s||!/[\u0980-\u09FF]/.test(s))return s;
  var t=s.trim();
  if(D[t])return s.replace(t,D[t]);
  var out=s;
  for(var i=0;i<keys.length;i++){var k=keys[i];if(k.length>=3&&out.indexOf(k)>-1)out=out.split(k).join(D[k]);}
  out=out.replace(/[\u09E6-\u09EF]/g,function(c){return digits[c]||c;});
  return out;
}
function walk(root){
  var w=document.createTreeWalker(root,NodeFilter.SHOW_TEXT,{acceptNode:function(n){
    var p=n.parentNode;if(!p)return NodeFilter.FILTER_REJECT;
    var tag=p.nodeName;if(tag==='SCRIPT'||tag==='STYLE'||tag==='TEXTAREA')return NodeFilter.FILTER_REJECT;
    return /[\u0980-\u09FF]/.test(n.nodeValue)?NodeFilter.FILTER_ACCEPT:NodeFilter.FILTER_REJECT;}});
  var nodes=[];while(w.nextNode())nodes.push(w.currentNode);
  nodes.forEach(function(n){var v=tr(n.nodeValue);if(v!==n.nodeValue)n.nodeValue=v;});
  root.querySelectorAll&&root.querySelectorAll('[placeholder],[title],[aria-label]').forEach(function(el){
    ['placeholder','title','aria-label'].forEach(function(a){var v=el.getAttribute(a);if(v){var nv=tr(v);if(nv!==v)el.setAttribute(a,nv);}});});
  if(document.title)document.title=tr(document.title);
}
function run(){walk(document.body);}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',run);else run();
var busy=false;
new MutationObserver(function(){if(busy)return;busy=true;setTimeout(function(){run();busy=false;},120);})
  .observe(document.documentElement,{childList:true,subtree:true,characterData:true});
})();
