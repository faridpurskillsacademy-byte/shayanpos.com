# ShayanPOS — shayanpos.com

Laravel + MySQL. মেইন সাইট: ল্যান্ডিং, ফিচার, ২টি ডেমো লিংক, প্রাইসিং, লিড ফর্ম,
সুপার অ্যাডমিন (`/admin`), ক্লায়েন্ট প্যানেল (`/client`), ডোমেইন-ভিত্তিক লাইসেন্স API
(`POST /api/license/verify`)।

প্রোডাক্ট: শুধু POS (এককালীন ৳25,000 / মাসিক ৳2,000) এবং POS + ওয়েবসাইট
(এককালীন ৳45,000 / মাসিক ৳3,500)। প্রতি ক্লায়েন্টে আলাদা ডোমেইন + হোস্টিংয়ে
আলাদা ইনস্টল — মাল্টি-টেন্যান্ট নয়।

## Hostinger ইনস্টল (প্রথমবার)

1. hPanel → Databases → MySQL database + user বানাও।
2. Git auto-deployment দিয়ে এই রিপো `public_html`-এ কানেক্ট করো (branch: `main`)।
3. `.env.example` কপি করে `.env` বানাও এবং নিজে টাইপ করে বসাও:
   `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, আর প্রথম অ্যাডমিনের জন্য
   `ADMIN_EMAIL` + `ADMIN_PASSWORD`। `.env` কখনো Git-এ push করবে না।
4. `vendor/` ফোল্ডার রিপোতেই আছে (production, `--no-dev`), তাই সার্ভারে
   `composer install` চালানো বাধ্যতামূলক নয়। Hostinger-এর PHP-তে
   `proc_open` বন্ধ থাকায় আগের deploy-এ composer script fail করেছিল —
   install-time script (`post-autoload-dump` ইত্যাদি) সরিয়ে দেওয়া হয়েছে,
   যাতে auto-deploy-এর `composer install` ধাপটাও `proc_open` ছাড়াই চলে।
   চাইলে hPanel → PHP Configuration → `disable_functions` থেকে
   `proc_open` সরিয়ে দিলেও চলবে, তবে এখন আর দরকার নেই।
5. hPanel Terminal/SSH-তে একবার চালাও:

```bash
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force
php artisan config:cache && php artisan route:cache && php artisan view:cache
```

6. Seed হয়ে গেলে `.env` থেকে `ADMIN_PASSWORD` মুছে ফেলো।
7. `storage/` ও `bootstrap/cache/` ফোল্ডারে write permission দাও (775)।
8. Cron (প্রতি মিনিট): `php /home/USER/public_html/artisan schedule:run`

এরপর থেকে Git push হলেই Hostinger auto-deploy হবে। নতুন migration থাকলে
deploy-এর পর `php artisan migrate --force` চালাতে হবে।

## লোকাল ডেভেলপমেন্ট

```bash
composer install
cp .env.example .env   # DB_CONNECTION=sqlite করে নিলে MySQL ছাড়াই চলবে
php artisan key:generate
php artisan migrate
php artisan test
php artisan serve
```

## লাইসেন্স যাচাই

ক্লায়েন্ট ইনস্টল থেকে:

```http
POST https://shayanpos.com/api/license/verify
{"key": "SHP-XXXX-XXXX-XXXX", "domain": "shopname.com", "version": "1.0.0"}
```

সঠিক ডোমেইনে `valid: true`; অন্য ডোমেইনে 403 `domain_mismatch`।
মাসিকে মেয়াদ শেষে ৭ দিন গ্রেস, তারপর read-only (ক্লায়েন্ট সিস্টেমে প্রয়োগ হবে)।

## আপডেট বিতরণ (Central Updates)

Admin → **আপডেট / রিলিজ** (`/admin/releases`): ভার্সন, প্রোডাক্ট
(শুধু POS / POS+ওয়েবসাইট / দুটোই), changelog, zip ডাউনলোড URL,
zip ফাইলের নাম/সাইজ, mandatory ফ্ল্যাগ ও রিলিজের তারিখ দিয়ে রিলিজ
প্রকাশ/এডিট/মুছা যায়। zip ফাইল এই সার্ভারে রাখা হয় না (deploy-এ
`public/uploads` মুছে যায়) — বাইরে হোস্ট করে সরাসরি লিংক দিতে হয়।

ক্লায়েন্ট ইনস্টল থেকে আপডেট চেক:

```http
GET https://shayanpos.com/api/updates/check?product=pos&version=1.0.0&domain=shopname.com&license_key=SHP-XXXX-XXXX-XXXX
```

`product`: `pos` অথবা `shop`/`pos_website`। সঠিক লাইসেন্সে
`update_available`, `latest_version`, `changelog`, `download_url`,
`mandatory` পাওয়া যায়। লাইসেন্স কী ছাড়া শুধু সর্বশেষ ভার্সনের তথ্য
(`update_available: false`, ডাউনলোড লিংক লুকানো); ভুল লাইসেন্সে 403।
ক্লায়েন্ট প্যানেলেও নতুন ভার্সন থাকলে আপডেট নোটিস দেখায়।

## OG শেয়ার ছবি আপলোড

Admin → **SEO ও Tracking**: OG ছবি সরাসরি আপলোড করা যায়
(JPG/PNG/WebP, সর্বোচ্চ ৫ MB, অটো ১২০০×৬৩০)। ছবি ডাটাবেজে থাকে
(deploy-এ মুছবে না) এবং `/og-image` থেকে serve হয় — `og:image` ও
`twitter:image` সেখানেই পয়েন্ট করে। আপলোড না থাকলে OG Image URL
ফিল্ডের ছবি (ডিফল্ট `/images/og-image.jpg`) ব্যবহৃত হয়; "আপলোড করা
ছবি মুছুন" বাটনে ডিফল্টে ফেরা যায়।

## SEO, Tracking ও পাসওয়ার্ড রিসেট

- Admin → **SEO ও Tracking** (`/admin/settings`): SEO title/description/keywords,
  canonical, OG title/description/image, robots index, Google/Bing verification,
  GA4, GTM, Meta Pixel, TikTok Pixel, Microsoft Clarity, custom head/body script।
  সেভ করলেই public সাইটে চালু; admin প্যানেলে tracking চলে না।
  Sitemap: `/sitemap.xml`।
- Login পেজে center logo, password eye toggle ও **পাসওয়ার্ড ভুলে গেছেন?** লিংক।
  `/forgot-password` থেকে email-এ reset লিংক যায় (৬০ মিনিট মেয়াদ)।
- Reset email পাঠাতে সার্ভারের `.env`-তে SMTP ঠিক থাকতে হবে:
  `MAIL_MAILER=smtp`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`,
  `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS=contact@shayanpos.com`।
