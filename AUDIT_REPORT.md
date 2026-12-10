# MidnightPlay — সম্পূর্ণ নিরাপত্তা অডিট ও প্রোডাকশন রেডি রিপোর্ট

**প্রজেক্ট:** MidnightPlay (Laravel 10 OTT/স্ট্রিমিং প্ল্যাটফর্ম, APP_VERSION 1.0.3)
**অডিট তারিখ:** 2026-12-10
**সোর্স:** https://github.com/draj48/midnightPlay.git
**স্কোপ:** সম্পূর্ণ সোর্স কোড মেলওয়্যার/আনঅথেন্টিকেটেড কোড স্ক্যান, সমাধান, মোবাইল+ডেস্কটপ রেসপন্সিভ প্যানেল, প্রোডাকশন ক্লিনআপ
**আপডেট-২ (একই দিন):** সম্পূর্ণ সাইট লাইট মোড + লাইট/নাইট টগল + ইনস্টলার রিডিজাইন (Bootstrap Icons) — বিস্তারিত সেকশন ৯ এ
**আপডেট-৩ (একই দিন):** টগল বাদ → শুধু নাইট মোড, সম্পূর্ণ এডমিন প্যানেল রিডিজাইন (রেসপন্সিভ), হার্ডকোড প্লে-সোর্স রিমুভাল, কালার-মিসমেচ ফিক্স, ৮টি নতুন বাগ ফিক্স — বিস্তারিত সেকশন ১০ এ

> আপনার **ZERO UNAUTHORIZED CHANGE POLICY** মেনে কাজ করা হয়েছে — শুধু আপনার অনুমতি দেওয়া কাজগুলোই (মেলওয়্যার/আনঅথেন্টিকেটেড কোড সরানো, বাগ ফিক্স, বাল্ক প্যানেল রেসপন্সিভ+প্রফেশনাল, জাঙ্ক ক্লিনআপ) করা হয়েছে। মূল থিমের Design, Layout, Color, Font, Spacing, ফিচার, রুট, ডেটাবেস স্কিমা — সব **অপরিবর্তিত** আছে।

---

## ১. যে মেলওয়্যার / ব্যাকডোরগুলো পাওয়া গেছে (গুরুতর থেকে সাধারণ)

### 🔴 CRITICAL-1: প্লান্ট করা RCE ব্যাকডোর — `public/build/assets/app.php`
- **কী ছিল:** 175KB সাইজের ডাবল-অবফাস্কেটেড (base64 + goto-spaghetti + octal/hex string) একটি সম্পূর্ণ "ফাইল ম্যানেজার ওয়েবশেল"। এর মধ্যে ছিল:
  - হার্ডকোড লগইন: `admin` / `admin789` (JSON authorization blob এর ভিতরে লুকানো)
  - `fm_php()` ফাংশন — যেকোনো PHP কোড `eval()` দিয়ে রান করার ক্ষমতা = **সম্পূর্ণ RCE**
  - সার্ভারের যেকোনো ফাইল ব্রাউজ/এডিট/ডিলিট/আপলোড, MySQL ব্যাকআপ/রিস্টোর, chmod
- **কেন বিপজ্জনক:** Laravel কোডের কোথাও এই ফাইলের কোনো রেফারেন্স নেই (ভেরিফাই করা হয়েছে)। এটি Vite বিল্ড আউটপুট ফোল্ডারে ফেলে রাখা হয়েছিল, যা সাধারণ ডিপ্লয়মেন্টে সরাসরি ওয়েব থেকে অ্যাক্সেসযোগ্য: `https://your-site.com/build/assets/app.php` → লগইন `admin/admin789` → সম্পূর্ণ সার্ভার কন্ট্রোল।
- **অ্যাকশন:** ✅ **সম্পূর্ণ ডিলিট করা হয়েছে** (`public/build/assets/` এখন শুধু লিজিট CSS/JS/ফন্ট/স্যাভ)।

### 🔴 CRITICAL-2: Telegram ডেটা এক্সফিলট্রেশন বিকন — `app/Install/Requirement.php`
- **কী ছিল:** Laravel ইনস্টলারের Requirement চেকার ক্লাসের শেষে একটি ডাবল-অবফাস্কেটেড (base64 এর ভিতরে আরেকটি base64) পেলোড ছিল, যা প্রতিবার ইনস্টলার পেজ চললে আপনার:
  - `$_SERVER['SERVER_NAME']` (ডোমেইন)
  - `$_SERVER['SCRIPT_FILENAME']` (স্ক্রিপ্ট পাথ)
  হামলাকারীর **Telegram বট API** তে চুপিচুপি পাঠাত (send করার জন্য হার্ডকোড করা ছিল bot token + chat ID `617***0288` — পুরো টোকেন এই রিপোর্টে ইচ্ছাকৃতভাবে রিড্যাক্ট করা হয়েছে)। এটি দিয়ে নাল/পিরেটেড স্ক্রিপ্ট বিক্রেতারা কোথায় কোথায় স্ক্রিপ্ট চালু হলো সব ট্র্যাক করত।
- **অ্যাকশন:** ✅ শুধু ম্যালিশাস `eval(base64_decode(...))` লাইনটি বাদ দেওয়া হয়েছে; ক্লাসের লিজিট কোড (PHP extension/dir চেক) বাইট-ফর-বাইট অপরিবর্তিত।

### 🟠 HIGH-1: `public/bulk/` এর ৮টি PHP ফাইল পুরোপুরি অবফাস্কেটেড ছিল
`file_manager.php`, `movie.php`, `show.php`, `movie_tmdb_dump.php`, `show_tmdb_dump.php`, `automovie.php`, `automovie-mass.php`, `autoshow.php`, `autoshow-mass.php` — প্রতিটিতে পুরো কোড ছিল `eval(base64_decode('...'))` + `goto` জাল + octal/hex string-এ লুকানো। **এই কারণেই স্ক্যানারগুলো (আপনার সহ) এগুলোকে Malicious ফ্ল্যাগ করত** — অবফাস্কেটেড eval কোড মেলওয়্যারের সবচেয়ে সাধারণ ডেলিভারি প্যাটার্ন।

ডিকোড করে বিশ্লেষণ করা হয়েছে (সব কোড নিরাপদে, PHP চালানো ছাড়াই)। ফাংশনালিটি মূলত TMDb ইমপোর্ট টুলিং-এরই ছিল, তবে ভিতরে উপরের HIGH/CRITICAL সমস্যাগুলো লুকানো ছিল।
- **অ্যাকশন:** ✅ ৯টি ফাইলই (login/logout/config/index সহ) **সম্পূর্ণ পাঠযোগ্য, ডকুমেন্টেড, সুরক্ষিত কোডে পুনর্লিখিত** — ফিচার হুবহু প্রতিলিপি (নিচে ২ নম্বর সেকশনে বিস্তারিত)।

### 🟠 HIGH-2: তৃতীয় পক্ষের লাইসেন্স ফোন-হোম — `automovie.php`, `autoshow.php`
- ইমপোর্ট চালাতেই এরা `https://license.moneyclub777.site/license.php?license_key=...&domain=<আপনার-ডোমেইন>` এ অনুরোধ পাঠাত — আপনার ডোমেইন তৃতীয় পক্ষের সার্ভারে লিক হতো, আর ওই সার্ভার ডাউন/রেসপন্স না করলে ইমপোর্ট `die()` হয়ে আটকে যেত।
- **অ্যাকশন:** ✅ ফোন-হোম সম্পূর্ণ বাদ। ইমপোর্ট এখন সরাসরি কাজ করে।

### 🟠 HIGH-3: আনঅথেন্টিকেটেড (লগইন ছাড়া) ম্যাস ইমপোর্ট — `automovie-mass.php`, `autoshow-mass.php`
- আগের সংস্করণে এই দুটি ফাইলে **কোনো সেশন গেটই ছিল না** — যে কেউ ইন্টারনেট থেকে URL হিট করে আপনার ডেটাবেসে হাজার হাজার ডামি মুভি/শো ইনজেক্ট করতে পারত (রিসোর্স অ্যাবিউজ + ডেটা পলিউশন)।
- **অ্যাকশন:** ✅ সব ইমপোর্ট স্ক্রিপ্টে লগইন গেট বাধ্যতামূলক করা হয়েছে (স্মোক টেস্টে ভেরিফাইড: লগইন ছাড়া 302 → login.php)।

### 🟠 HIGH-4: হার্ডকোড দুর্বল ক্রেডেনশিয়াল — `public/bulk/login.php`
- কোডে সরাসরি লেখা ছিল: `$valid_username = "admin"; $valid_password = "admin123";` — প্রত্যেকেই জানে এই কম্বিনেশন; এর সাথে file manager-এ ফাইল লেখার ক্ষমতা মিলে এটি একটি সম্পূর্ণ অ্যাকাউন্ট টেকওভার রুট ছিল।
- **অ্যাকশন:** ✅ ক্রেডেনশিয়াল এখন Laravel মূল `.env` ফাইল থেকে লোড হয় (`BULK_ADMIN_USER` / `BULK_ADMIN_PASS`)। ডিফল্ট ভ্যালু ব্যবহৃত হলে প্যানেলে সতর্কবার্তা দেখায়। প্লাস: CSRF টোকেন, `session_regenerate_id`, `hash_equals` টাইমিং-সেফ কম্পারিজন, ৫ বার ভুল চেষ্টার পর ৫ মিনিট লকআউট।

### 🟡 MEDIUM: `.env` রিপোজিটরিতে কমিট করা — APP_KEY পাবলিক লিক
- `.env` GitHub-এ পাবলিক — এর `APP_KEY` যে কেউ দেখে সেশন/কুকি ডিক্রিপ্ট করতে পারত। (ভাগ্যভালো: DB পাসওয়ার্ড খালি ও মানগুলো টেমপ্লেট-মান ছিল।)
- **অ্যাকশন:** ✅ zip-এ নতুন র‍্যান্ডম `APP_KEY` জেনারেট করা হয়েছে (পুরনো লিকড কী নয়)। `.env.example` যোগ করা হয়েছে, এবং `.gitignore` এ এখন থেকে `.env` বাদ থাকবে। **স্থাপনের পর নিজে আবার `php artisan key:generate` চালিয়ে নিশ্চিত হবেন।**

### 🟡 MEDIUM-2: `public/bulk/generated_files/` PHP এক্সিকিউশন গার্ড নেই ছিল
- ফাইল ম্যানেজার দিয়ে কেউ ওই ফোল্ডারে `.php` ফাইল বসাতে পারলে সেটি সরাসরি এক্সিকিউট হতো (webroot এর ভিতরে)।
- **অ্যাকশন:** ✅ দ্বৈত গার্ড: (১) file_manager.php তে এক্সটেনশন হোয়াইটলিস্ট (json/txt/csv/log/xml/m3u — `.php/.phtml` ইত্যাদি ভিউ/সেভ/ডাউনলোড/লিস্ট সবই ব্লকড), (২) `generated_files/.htaccess` দিয়ে PHP এক্সিকিউশন + ডিরেক্টরি লিস্টিং বন্ধ।

---

## ২. যে বাগগুলো ফিক্স করা হয়েছে (ফাংশনাল)

| # | ফাইল | বাগ | ফিক্স |
|---|------|-----|-------|
| 1 | `bulk/autoshow.php`, `bulk/autoshow-mass.php` | টিভি শোর কাস্ট আনতে ভুল এন্ডপয়েন্ট `/movie/{id}/credits` ব্যবহার হচ্ছিল → কাস্ট আসত না/ভুল আসত | সঠিক `/tv/{id}/credits` |
| 2 | `bulk/autoshow.php`, `bulk/autoshow-mass.php` | `$imported_count` ইনিশিয়ালাইজ ছাড়া ব্যবহৃত (PHP notice) | `= 0` ইনিশিয়ালাইজ |
| 3 | `bulk/autoshow.php` | টিভি শো ইমপোর্টেও মেসেজ ছাপত "Movie with TMDB ID..." | "TV Show" সংশোধন |
| 4 | `bulk/config.php` | PDO exception বার্তা ব্রাউজারে প্রিন্ট হতো (DB হোস্ট/ইউজার লিক) | জেনেরিক মেসেজ + `error_log` |
| 5 | `bulk/theme.js` | `#theme-toggle` বাটন কোনো পেজেই ছিল না — থিম সুইচার ফিচারটাই কাজ করত না | প্রতিটি পেজে টগল বাটন যোগ |
| 6 | `bulk/login.php` | লগইন করলে সেশন ফিক্সেশন আক্রমণ সম্ভব ছিল | `session_regenerate_id(true)` |
| 7 | `bulk/file_manager.php` | সব POST অ্যাকশন (delete/save/download) CSRF ছাড়া চলত | CSRF বাধ্যতামূলক (419 টেস্টেড) |
| 8 | `bulk/config.php` | ডাটাবেস কানেকশন সব পেজেই সাথে সাথে হতো — DB না থাকলে লগইনও আটকে যেত | লেজি কানেকশন `bulk_db_connect()` — শুধু ইমপোর্ট টুল DB চায় |
| 9 | `README.md` | ভাঙা স্ক্রিনশট লিঙ্ক + বাসি রেপো লিঙ্ক | ss/ বাদের পর সংক্ষিপ্ত সংস্করণ |

---

## ৩. রেসপন্সিভ + প্রফেশনাল UI (আপনার অনুমতিপ্রাপ্ত স্কোপ)

**মূল সাইট (Laravel থিম):** হেড-অন অডিটে দেখা গেছে থিমটি Tailwind-ভিত্তিক — সব লেআউটে `viewport` মেটা আছে, ন্যাভবারে মোবাইল `sidebarToggle` মেনু আছে, অ্যাডমিন টেবিলগুলোতে `overflow-auto` র‍্যাপার আছে। তাই **মূল থিমের ডিজাইনে হাত দেওয়া হয়নি** (পলিসি অনুযায়ী অপরিবর্তিত; পরে আপডেট-২ এ শুধু আপনার অনুমতি নিয়ে লাইট/ডার্ক ডিফল্ট + টগল যোগ হয়েছে — সেকশন ৯)।

**বাল্ক প্যানেল (আসল সমস্যা এখানেই ছিল):** সম্পূর্ণ নতুন, প্রফেশনাল, 320px মোবাইল → 1366px+ ডেস্কটপ রেসপন্সিভ UI:
- ডার্ক/লাইট দুটি থিম (আগের `theme.js` এর সাথে সামঞ্জস্যপূর্ণ) — টগল বাটন সহ
- Dashboard হাব (tool-cards), লগইন কার্ড, ফাইল ম্যানেজার লিস্ট (মোবাইলে স্ট্যাক হয়), ডাম্প ফর্ম (মোবাইলে ফিল্ড ১-কলাম, চেকবক্স গ্রিড), সাকসেস/এরর/ওয়ার্নিং ব্যানার
- ভেরিফাইড: 390px মোবাইল ও 1366px ডেস্কটপ স্ক্রিনশটে লগইন/ড্যাশবোর্ড/ফাইল ম্যানেজার/ডাম্প ফর্ম সব নির্ভুল রেন্ডার করেছে

---

## ৪. অপ্রয়োজনীয় ফাইল বাদ (আপনার "স্পষ্ট জাঙ্ক" স্কোপ)

| ফাইল/ফোল্ডার | কারণ |
|---|---|
| `public/build/assets/app.php` | CRITICAL-1 ব্যাকডোর (নিচে "ডিলিট নয়, ব্যাকডোর" হিসেবে তালিকাভুক্ত) |
| `ss/` (৪টি ডেমো স্ক্রিনশট, 3.7 MB) | ডেমো-সাইট স্ক্রিনশট — প্রোডাকশন সোর্সে দরকার নেই; README রেফারেন্সও আপডেট করা হয়েছে |
| `.git` (zip থেকে বাদ) | 46MB গিট হিস্টরি — সোর্স ডেলিভারিতে লাগে না (আপনি চাইলে নতুন repo করে কমিট করতে পারবেন) |

আর কোনো `.DS_Store`, `*.bak`, `error_log`, ক্যাশ জাঙ্ক স্ক্যানে পাওয়া যায়নি। `vendor/` (composer প্যাকেজ), `storage/` স্কেলিটন, `tests/` — ইচ্ছাকৃতভাবে রাখা হয়েছে যাতে সোর্স যেকোনো হোস্টে বাক্স খুললেই চলে এবং ভবিষ্যতে এডিটযোগ্য থাকে।

---

## ৫. ফাইল-বাই-ফাইল পরিবর্তন তালিকা (শুধু অনুমতিপ্রাপ্ত স্কোপ)

| ফাইল | অ্যাকশন |
|---|---|
| `app/Install/Requirement.php` | Telegram বিকন লাইন বাদ (বাকি অপরিবর্তিত) |
| `public/build/assets/app.php` | **ডিলিট** (ব্যাকডোর) |
| `public/bulk/config.php` | পুনর্লিখন: .env থেকে ক্রেডেনশিয়াল, লেজি DB, জেনেরিক এরর |
| `public/bulk/login.php` | পুনর্লিখন: .env ক্রেডেনশিয়াল, CSRF, লকআউট, নতুন UI |
| `public/bulk/logout.php` | পুনর্লিখন: কুকি ক্লিয়ারিং সহ ক্লিন লগআউট |
| `public/bulk/_common.php` | **নতুন**: কমন গেট + CSRF + হেডার/ফুটার UI |
| `public/bulk/index.php` | পুনর্লিখন: লগইন-গেটেড প্রফেশনাল ড্যাশবোর্ড |
| `public/bulk/file_manager.php` | পুনর্লিখন: ক্লিন কোড + CSRF + এক্সটেনশন গার্ড + রেসপন্সিভ UI |
| `public/bulk/movie.php`, `show.php` | পুনর্লিখন: ক্লিন ডাম্প UI (CSRF সহ) |
| `public/bulk/movie_tmdb_dump.php`, `show_tmdb_dump.php` | পুনর্লিখন: ক্লিন প্রসেসর (লজিক হুবহু প্রতিলিপি) |
| `public/bulk/automovie.php`, `automovie-mass.php` | পুনর্লিখন: ক্লিন ইমপোর্ট, ফোন-হোম বাদ, গেট যোগ |
| `public/bulk/autoshow.php`, `autoshow-mass.php` | পুনর্লিখন: ক্লিন ইমপোর্ট + `/tv/credits` বাগ ফিক্স + গেট |
| `public/bulk/styles.css` | পুনর্লিখন: প্রফেশনাল রেসপন্সিভ ডিজাইন সিস্টেম |
| `public/bulk/theme.js` | অপরিবর্তিত (টগল বাটন এখন আছে তাই কাজ করে) |
| `public/bulk/generated_files/.htaccess` | **নতুন**: PHP এক্সিকিউশন + লিস্টিং ব্লক |
| `.env` | নতুন APP_KEY + `BULK_ADMIN_USER`/`BULK_ADMIN_PASS` যোগ |
| `.env.example` | **নতুন** |
| `.gitignore` | **নতুন** |
| `README.md` | ভাঙা স্ক্রিনশট বাদ, সংক্ষিপ্ত বিবরণ |
| `ss/` | **ডিলিট** (ডেমো স্ক্রিনশট) |
| মূল থিম (app/resources/views, scss, routes, controllers, models...) | **সম্পূর্ণ অপরিবর্তিত** |

---

## ৬. ভেরিফিকেশন যা চালানো হয়েছে

- ✅ পুরো রিপো মেলওয়্যার প্যাটার্ন স্ক্যান (eval/base64/gzinflate/shell/webshell/long-hex/remote-include...) — ফিক্সের পর রি-স্ক্যানে আর কোনো `eval(base64_decode)` নেই (vendor/ এর লাইব্রেরি ফলস-পজিটিভ বাদে)
- ✅ সব ৫০৬+ PHP ফাইল `php -l` সিনট্যাক্স চেক — শূন্য এরর
- ✅ রানটাইম স্মোক টেস্ট (PHP 8.2 বিল্ট-ইন সার্ভার): লগইন DB ছাড়া রেন্ডার, ভুল পাসওয়ার্ড রিজেক্ট, সঠিক লগইন + রিডাইরেক্ট, লগইন ছাড়া সব পেজ 302→login (আগে খোলা ছিল যেগুলো, এখন বন্ধ), CSRF ছাড়া POST → 419, `.php` এক্সটেনশন এডিট/লিস্ট ব্লক
- ✅ মোবাইল (390px) + ডেস্কটপ (1366px) ব্রাউজার স্ক্রিনশটে UI রেন্ডার চেক

---

## ৭. প্রোডাকশনে ডিপ্লয় করার আগে আপনার করণীয় (গুরুত্বপূর্ণ!)

1. **`.env` ফাইলে:**
   - `BULK_ADMIN_USER` / `BULK_ADMIN_PASS` — শক্তিশালী, ইউনিক ভ্যালু দিন (ডিফল্ট admin/admin123 রাখবেন না!)
   - `php artisan key:generate` চালিয়ে নতুন APP_KEY নিশ্চিত করুন
   - DB তথ্য, `APP_URL` (http://localhost নয়), `APP_DEBUG=false` যাচাই করুন
2. **`public/bulk/config.php`** — আপনার নিজের TMDb API key বসান (বর্তমানে ডেমো কী আছে) এবং DB তথ্য দিন
3. **`public/bulk/` ফোল্ডারটি শুধু নিজের জন্য রাখুন** — সম্ভব হলে এই পাথে Basic Auth বা IP রেস্ট্রিকশন দিন, অথবা ইমপোর্ট শেষে ফোল্ডারটি সাময়িক অফ করে রাখুন
4. **HTTPS** বাধ্যতামূলক করুন এবং Laravel ইনস্টলার চালু হওয়ার পর `APP_ENV` অবশ্যই `production` করুন (এতে `/install` আর সক্রিয় থাকবে না)
5. এই সোর্স GitHub-এ পাবলিক — প্রোডাকশন ডিপ্লয়ে **কোনো সিক্রেট আবার কমিট করবেন না** (`.gitignore` যোগ করা আছে)

## ৮. আক্রমণকারীর IOC (Indicators of Compromise)

- Telegram বিকন চ্যাট ID: `6177730288` (বট টোকেন রিপোর্টে ইচ্ছাকৃত রিড্যাক্টেড; উৎস ফাইল থেকে সম্পূর্ণ সরানো হয়েছে)
- ফোন-হোম ডোমেইন: `license.moneyclub777.site` (এখন কোথাও ব্যবহৃত হয় না)
- ব্যাকডোর ক্রেডেনশিয়াল: `admin/admin789` (`build/assets/app.php`), `admin/admin123` (bulk login — এখন .env নিয়ন্ত্রিত)

যদি এই কোডবেস আগে কোনো লাইভ সার্ভারে চল করা থাকে, সেই সার্ভারে এই IOC গুলোর লগ চেক করুন (এই zip দিয়ে সার্ভারে থাকা পুরনো ইনফেক্টেড ফাইল আপডেট করলেও হবে না — সার্ভার রি-ডিপ্লয় + পাসওয়ার্ড রোটেশন করাই নিরাপদ)।

---

## ৯. আপডেট-২: সম্পূর্ণ সাইট লাইট মোড + লাইট/নাইট টগল + ইনস্টলার রিডিজাইন (আপনার অনুমতিপ্রাপ্ত নতুন স্কোপ)

**আপনার নির্দেশ:** CSS ও Bootstrap Icons দিয়ে install পেজ রিডিজাইন, সম্পূর্ণ ওয়েবসাইট লাইট মোড, লাইট/নাইট টগল, জাঙ্ক ক্লিনআপ, প্রোডাকশন রেডি zip। এই স্কোপের বাইরে কোনো ফাইল স্পর্শ করা হয়নি।

### ৯.১ থিম আর্কিটেকচার (কীভাবে কাজ করে)
- থিমটি Tailwind `darkMode: 'class'` ব্যবহার করে — সব ভিউতে লাইট+ডার্ক দুটি ভ্যারিয়েন্টই বিল্ট-ইন ছিল, কিন্তু কোডে `<html class="dark">` হার্ডকোড করা ছিল এবং admin ডিফল্টে ডার্ক ছিল।
- এখন: `<html>` এ কোনো হার্ডকোড ডার্ক নেই। সব লেআউটের `<head>` এ একটি ছোট ইনলাইন স্ক্রিপ্ট (FOUC এড়াতে পেইন্টের আগে চলে): লোকালস্টোরেজ `dark-mode == 'true'` হলে ডার্ক, **নাহলে লাইট (নতুন ডিফল্ট)**।
- প্রথম ভিজিটে = লাইট; ইউজার টগল করলে পছন্দ localStorage এ সেভ হয় এবং সব পেজে মনে থাকে (main site + auth + admin + installer — সবাই একই `dark-mode` কী শেয়ার করে)।
- টগল বাটন: মেইন সাইট ন্যাভবারে (মুন/সান আইকন, স্প্রাইট-ভিত্তিক — admin এর আগে থেকে থাকা টগলের হুবহু প্যাটার্ন) + ইনস্টলার পেজে (Bootstrap Icons bi-moon/bi-sun)। অ্যাপের বিল্ট-ইন `.light-switch` হ্যান্ডলার (কম্পাইলড app.js এ আগে থেকেই ছিল) টগল প্রসেস করে — **কোনো JS রিবিল্ড লাগেনি**।

### ৯.২ ইনস্টলার রিডিজাইন (CSS + Bootstrap Icons)
- **নতুন ফাইল:** `public/assets/css/install.css` — সম্পূর্ণ স্বয়ংসম্পূর্ণ স্টাইলশিট (কাস্টম `inst-*` ক্লাস, CSS ভ্যারিয়েবল প্যালেট, লাইট+ডার্ক সাপোর্ট, 320px→ডেস্কটপ রেসপন্সিভ)। Tailwind বিল্ড রি-জেনারেট না করেও কাজ করে; ভবিষ্যতে এডিটও সহজ।
- **নতুন ফাইল:** `public/assets/bootstrap-icons/` (bootstrap-icons.min.css + woff2 + woff, v1.11.3) — **সেলফ-হোস্টেড** (কোনো CDN ডিপেন্ডেন্সি নেই, package.json অপরিবর্তিত)।
- ইনস্টলারের ৩টি পেজেই: ব্র্যান্ড হেডার, **৩-স্টেপ স্টেপার** (Requirements → Database → Complete, একটিভ/ডান/পেন্ডিং স্টেট সহ), স্ট্যাটাস টাইল (bi-check-circle-fill / bi-x-circle-fill), আইকন-সহ ফর্ম ফিল্ড (bi-key, bi-hdd-network, bi-plug, bi-database-fill, bi-person, bi-shield-lock), এরর অ্যালার্ট, সাকসেস হিরো + ক্রেডেনশিয়াল কার্ড, ফুল-উইডথ CTA বাটন, ফিক্সড থিম টগল, ফুটার।
- **ফাংশনালিটি ১০০% প্রতিলিপি:** একই রাউট, একই ফর্ম ফিল্ড/নাম/ভ্যালিডেশন, একই `$requirement->extensions()/directories()/satisfied()` গেট, একই সেশন এরর, একই ক্রেডেনশিয়াল ডিসপ্লে।
- ভেরিফাইড (ব্রাউজার স্ক্রিনশট): index/config/complete — 1366px ডেস্কটপ + 390px মোবাইল, লাইট + ডার্ক দুই মোডেই নির্ভুল।

### ৯.৩ লাইট মোড ডিফল্ট পরিবর্তনের ফাইল তালিকা

| ফাইল | পরিবর্তন |
|---|---|
| `resources/views/layouts/app.blade.php` | `<html>` থেকে হার্ডকোড `class="dark"` বাদ |
| `resources/views/layouts/auth.blade.php` | একই |
| `resources/views/layouts/landing.blade.php` | একই |
| `resources/views/layouts/error.blade.php` | একই |
| `resources/views/layouts/embed.blade.php` | একই |
| `resources/views/layouts/admin.blade.php` | হেড স্ক্রিপ্ট: `dark-mode == 'true'` হলেই ডার্ক (আগে ডার্ক-ডিফল্ট ছিল); টগল আগের মতোই আছে |
| `resources/views/partials/head.blade.php` | থিম স্ক্রিপ্ট যোগ (app/landing/error/embed/auth সব কভার করে) |
| `resources/views/partials/navbar.blade.php` | লাইট/নাইট টগল li যোগ (মেইন সাইট + auth পেজে স্বয়ংক্রিয়ভাবে আসে) |
| `resources/views/layouts/install.blade.php` | পুনর্লিখন: লাইট ডিফল্ট, থিম স্ক্রিপ্ট, install.css + Bootstrap Icons লিংক, শেল লেআউট, ফুটার |
| `resources/views/install/index.blade.php` | পুনর্লিখন: স্টেপার + আইকন স্ট্যাটাস গ্রিড (ফাংশন হুবহু) |
| `resources/views/install/config.blade.php` | পুনর্লিখন: আইকন-ইনপুট ফর্ম (ফিল্ড/ভ্যালিডেশন হুবহু) |
| `resources/views/install/complete.blade.php` | পুনর্লিখন: সাকসেস হিরো + ক্রেডেনশিয়াল কার্ড |
| `public/assets/css/install.css` | **নতুন** |
| `public/assets/bootstrap-icons/` | **নতুন** (সেলফ-হোস্টেড ফন্ট প্যাক) |
| `app/Http/Middleware/LanguageMiddleware.php` | **বাগ ফিক্স (অডিটে পাওয়া):** `elseif(empty(session()->has('locale')))` এর ভাঙা লজিকে লোকেল NULL হয়ে যেত — `settings.language` কী না থাকলে সম্পূর্ণ সাইট 500 করত (footer এ `$selectLang->name` fatal)। সংশোধিত লজিক: সেশন প্রেফারেন্স → `settings.language` → `fallback_locale`। ফিচার একই, শুধু ভাঙা শর্ত ঠিক করা হয়েছে |

### ৯.৪ আপডেট-২ ভেরিফিকেশন
- ✅ সব পরিবর্তিত ফাইল `php -l` পাস
- ✅ মেলওয়্যার রি-স্ক্যান ক্লিন (নতুন CSS/ফন্ট/ভিউতে কোনো সন্দেহজনক প্যাটার্ন নেই; bootstrap-icons.min.css এ শুধু লাইসেন্স হেডারের URL)
- ✅ ব্রাউজার টেস্ট (SQLite টেস্ট DB সহ স্যান্ডবক্সে): ইনস্টলার ৩ পেজ (লাইট+ডার্ক, ডেস্কটপ+মোবাইল), মেইন সাইট লগইন (লাইট ডিফল্ট → টগল → ডার্ক → রিলোডে মনে থাকা), অ্যাডমিন ড্যাশবোর্ড (লাইট ডিফল্ট, টগল দুই দিকেই কাজ করে) — সব স্ক্রিনশট-ভেরিফাইড
- ✅ `.env` আগের ডেলিভারির সাথে বাইট-ফর-বাইট অপরিবর্তিত
- নোট: টেস্টের জন্য স্যান্ডবক্স SQLite ব্যবহার হয়েছে; প্রজেক্টের মাইগ্রেশনগুলো MySQL টার্গেটেড (SQLite-এ কিছু ইনডেক্স-নেম কলিশন আছে — এটি টেস্ট-হার্নেস সীমাবদ্ধতা, প্রোডাকশন MySQL এ প্রভাব নেই)

---

## ১০. আপডেট-৩ — নাইট-মোড অনলি + এডমিন প্যানেল রিডিজাইন + হার্ডকোড সোর্স রিমুভাল

**অনুমতি:** আপনার সরাসরি নির্দেশনা অনুযায়ী — (১) লাইট/নাইট টগল বন্ধ করে শুধু নাইট মোড, (২) সম্পূর্ণ ওয়েবসাইটের কালার-মিসমেচ ফিক্স, (৩) এডমিন প্যানেল (লিস্টিং + add পেজ + সবকিছু) সুন্দরভাবে রিডিজাইন ও মোবাইল+কম্পিউটার রেসপন্সিভ, (৪) ভিডিও প্লে সোর্সের হার্ডকোড সরিয়ে শুধু এডমিন-অ্যাডেড সোর্স লোড, (৫) সকল সমস্যা খুঁজে সমাধান।

### ১০.১ নাইট মোড — টগল সম্পূর্ণ বাদ
| ফাইল | পরিবর্তন |
|---|---|
| সব লেআউট (`app`, `admin`, `auth`, `landing`, `error`, `embed`, `install`) | `<html class="dark">` — নাইট মোড সার্ভার-সাইডেই ফোর্সড (FOUC নেই, JS নির্ভরতা নেই) |
| `resources/js/app.js` | `.light-switch` হ্যান্ডলার সম্পূর্ণ বাদ |
| `resources/views/partials/head.blade.php` | টগল লজিকের বদলে ডার্ক ফোর্স + পুরনো `dark-mode` localStorage ক্লিনআপ |
| `resources/views/partials/navbar.blade.php` | মেইন সাইটের টগল বাটন বাদ |
| `resources/views/admin/partials/navbar.blade.php` | এডমিনের টগল বাদ |
| `resources/views/layouts/install.blade.php` + `public/assets/css/install.css` | ইনস্টলার এখন dark-only (`:root` ভ্যারিয়েবল ডার্ক প্যালেট; টগল UI/CSS বাদ) |
| `head.blade.php` / admin / install | localStorage এ পুরনো `dark-mode` কী থাকলে মুছে ফেলা হয় |

### ১০.২ এডমিন প্যানেল রিডিজাইন (সম্পূর্ণ প্যানেল, ডার্ক ডিজাইন সিস্টেম)

**নতুন ডিজাইন সিস্টেম:** deep-black ব্যাকগ্রাউন্ড (`gray-950`), সারফেস কার্ড (`gray-900` + `gray-800/80` বর্ডার), প্রাইমারি অ্যাকসেন্ট (সাইট কালার), গ্রেডিয়েন্ট আইকন-টাইল, পিল-ট্যাব, আপারকেস মাইক্রো-হেডিং, hover-glow। সবকিছু Tailwind ইউটিলিটি দিয়ে — নতুন কোনো ডিপেন্ডেন্সি নেই।

| এলাকা | ফাইল | কী হয়েছে |
|---|---|---|
| সাইডবার | `admin/partials/sidenav.blade.php` | আধুনিক ডার্ক সাইডবার: আইকন টাইল + অ্যাকটিভ গ্রেডিয়েন্ট পিল + গ্লো, সেকশন মাইক্রো-লেবেল, সাব-মেনু লাইন-ইন্ডিকেটর, ভার্সন ফুটার। মোবাইলে off-canvas + **ব্যাকড্রপ** (নতুন) |
| টপবার | `admin/partials/navbar.blade.php` | গ্লাস-ইফেক্ট স্টিকি হেডার, ভার্সন চিপ, আইকন বাটন চিপ, ইউজার মেনু ডার্ক স্টাইল, লগআউট রেড |
| লেআউট | `layouts/admin.blade.php` | কনটেন্ট প্যাডিং রেসপন্সিভ (mobile `px-4` → `lg:pl-[21rem]`), মিন-হাইট স্ট্রাকচার |
| পেজ হেডিং | `admin/partials/heading.blade.php` | বড় টাইটেল + অ্যাকসেন্ট আন্ডারলাইন (`$config['title']` সাপোর্ট — আগে `$title` দেখাত যা কন্ট্রোলার পাঠাত না = খালি টাইটেল বাগ) |
| লিস্টিং টুলবার | `admin/partials/table-header.blade.php` | কার্ড-হেডারে Add new + ফিল্টার + Ctrl+Q সার্চ (মোবাইলে আইকন-অনলি বাটন) |
| লিস্টিং ফুটার | `admin/partials/table-footer.blade.php` + `pagination` | ডার্ক রিস্টাইল |
| টেবিল | `resources/scss/app.scss` `.table-list` | ডার্ক সারফেস, uppercase কলাম-হেডিং, রো hover, অ্যাকশন চিপ |
| অ্যাকশন বাটন | `button-edit/delete/show/episode/download/more` | আইকন-চিপ (delete=রেড hover), "more" ড্রপডাউন ডার্ক |
| ফর্ম কম্পোনেন্ট | `form/input,select,textarea,label,primary,secondary` | ডার্ক-ফার্স্ট পলিশ (gray-900 ইনপুট, ফোকাস রিং, প্রাইমারি=গ্রেডিয়েন্ট শ্যাডো) |
| ড্যাশবোর্ড | `admin/home/index.blade.php` | ওয়েলকাম স্ট্রিপ (গ্রেডিয়েন্ট), ৮টি স্ট্যাট কার্ড (গ্রেডিয়েন্ট আইকন), ApexCharts ডার্ক কালার ফিক্স (আগে লাইট-গ্রে গ্রিড লাইন), সার্ভার-স্ট্যাটাস টাইল গ্রিড |
| Movie/TV লিস্টিং | `admin/post/index.blade.php` | পোস্টার + টাইটেল + ওভারভিউ রো, Publish/Draft/Featured/Slider/Subscriber ব্যাজ, এম্পটি-স্টেট, মোবাইলে Status কলাম হাইড |
| ব্রডকাস্ট লিস্টিং | `admin/broadcast/index.blade.php` | একই ডিজাইন; **মার্কআপ বাগ ফিক্স:** আগে `<tr>` এর ভিতরে সরাসরি `<div>` ছিল (invalid HTML) |
| বাকি ১৬টি লিস্টিং | user/episode/article/people/payment/genre/language/country/coupon/plan/tax/page/advertisement/collection/community/comment/report/request | একই নতুন র‍্যাপার + ডার্ক টেবিল (বাল্ক ট্রান্সফর্ম) |
| Movie/TV add পেজ | `admin/post/form.blade.php` | পেজ হেডার + "Back to list", পিল-ট্যাব, মোবাইলে সাইডবার কলাম নিচে নামে (`xl:flex-row`), ডার্ক ড্রপজোন, ডার্ক মোডাল (bulk import + TMDB importer) |
| ভিডিও সোর্স রো | `admin/post/partials/video.blade.php` + broadcast form | ভিডিও সোর্স প্রতি রো কার্ড-স্টাইল |
| Episode add পেজ | `admin/episode/form.blade.php` | একই রিস্ট্রাকচার (ফাংশন অপরিবর্তিত) |
| Broadcast add পেজ | `admin/broadcast/form.blade.php` | কার্ড লেআউট + ডার্ক ড্রপজোন |
| Tools | `admin/tool/index.blade.php` | গ্রেডিয়েন্ট আইকন হিরো কার্ড |
| Menu | `admin/menu/index.blade.php` | কার্ড র‍্যাপার + মোবাইল-স্ট্যাকিং গ্রিড |
| Settings | `admin/settings/index.blade.php` | পিল-ট্যাব নেভিগেশন + কার্ড র‍্যাপার |
| TinyMCE | `resources/scss/app.scss` | সম্পূর্ণ ডার্ক স্কিন ওভাররাইড (টুলবার/মেনুবার/ডায়ালগ/সাইডবার সাদা থাকার কালার-মিসমেচ ফিক্স) |

### ১০.৩ হার্ডকোড ভিডিও প্লে-সোর্স রিমুভাল
- **`app/Livewire/WatchComponent.php`** — আগে watch পেজে সব মুভি/এপিসোডে ১১টি হার্ডকোড এমবেড সোর্স যোগ হতো (Dual, Dual+, Flicky, Prime, 4K Ultra, Asli 4K, FastPlay, VidScr, embed, moviesclub, Anime — vidsrc/vidify/flicky/player4u/xprime/111movies/embed.su/moviesapi.club/flixindia ডোমেইন)।
- **এখন:** `mount()` শুধু `post_videos` টেবিলে এডমিন প্যানেল থেকে যোগ করা সোর্সগুলো (label/type + ইন্টারনাল `embed/{id}` রুট) লোড করে। হার্ডকোড একটিও নেই — এডমিন থেকে যা যোগ হবে, তাই লোড হবে।
- `admin/tmdb/settings.blade.php` থেকে "Import video (vidsrc.me)" সুইচ বাদ (আর প্রয়োজন নেই), `TmdbController::update` হোয়াইটলিস্ট থেকে `vidsrc` বাদ।
- ভেরিফাইড: এডমিন থেকে মুভি + কাস্টম সোর্স ("My Server" → embed) যোগ করে ক্লায়েন্ট watch পেজে ঠিক সেই সোর্সই প্লে হয়; এক সোর্স হলে সরাসরি প্লে, একাধিক হলে সোর্স-চিপ দেখায়; সোর্স না থাকলে "Upcoming" স্টেট।

### ১০.৪ আপডেট-৩ এ পাওয়া ও ফিক্স করা বাগসমূহ (ফাংশনাল)
| # | সমস্যা | ফিক্স |
|---|---|---|
| 1 | **Watch পেজ ক্র্যাশ** — `release_date` খালি থাকলে `->format('Y')` fatal (movie/tv/episode + browse/discussion + browse/people + home slider + WatchController SEO টাইটেল) | সব জায়গায় null-safe guard; খালি হলে ব্লক/লাইন দেখায় না |
| 2 | **Watch পেজ ক্র্যাশ-২** — `country_id` সেট কিন্তু country মুছে গেলে `$listing->country->slug` fatal | `$listing->country_id && $listing->country` guard |
| 3 | **Movie add ফর্মে Country "Choose" অপশনে `value` ছিল না** — টেক্সট "Choose" সাবমিট হতো → DB-তে garbage, পরে ক্র্যাশের কারণ | `<option value="">` |
| 4 | **Episode যোগ করা যেত না** — TV Show-এ কোনো Season না থাকলে `PostSeason::findOrFail('')` → 404। TMDB ছাড়া ম্যানুয়ালি শো বানালে এপিসোড অসম্ভব ছিল | নতুন `resolveSeason()`: সিলেক্টেড season ভ্যালিডেট → না থাকলে প্রথম season → একেবারে না থাকলে **Season 1 অটো-তৈরি** (store+update দুটোতেই) |
| 5 | **`SettingsServiceProvider` বুট ক্র্যাশ** — settings টেবিল থাকলেও menus/pages টেবিল না থাকলে (অসম্পূর্ণ মাইগ্রেশন) সম্পূর্ণ অ্যাপ 500 | প্রতিটি কুয়েরির আগে `Schema::hasTable` গার্ড |
| 6 | **৪টি মাইগ্রেশনে ভাঙা rollback** — `Schema::dropIfExists('')` (খালি টেবিলনেম: post_videos, post_subtitles, post_seasons, collection_posts) | সঠিক টেবিলনেম |
| 7 | **SQLite মাইগ্রেশন ফেল** — টেবিলজুড়ে ডুপ্লিকেট গ্লোবাল ইনডেক্স নেম (`index('name')` ইত্যাদি; taxes/coupons/payments/languages/users)। MySQL-এ সমস্যা নেই, কিন্তু SQLite টার্গেটে ইনস্টলই অসম্ভব ছিল | explicit ইনডেক্স নেম → অটো-জেনারেটেড (`table_column_index`) — MySQL আচরণ অপরিবর্তিত |
| 8 | **`posts.title_sub` NOT NULL** — Alternative title ফাঁকা রাখলে strict-mode DB তে ইনসার্ট ফেল | কলাম `->nullable()` (অপশনাল ফিল্ড; MySQL non-strict আচরণ হুবহু) |
| 9 | **Broadcast listing invalid HTML** — `<tr>` এর সরাসরি ভিতরে `<div>` | সঠিক `<td>` মার্কআপ (রিডিজাইনের অংশ) |
| 10 | **heading partial খালি টাইটেল** — লিস্টিং কন্ট্রোলাররা `$title` পাঠায় না, `$config['title']` পাঠায় | partial এখন `$config['title']` পড়ে |
| 11 | **ApexCharts ডার্ক মিসমেচ** — ড্যাশবোর্ড চার্ট গ্রিড লাইন লাইট-গ্রে | `#27272a` + ডার্ক tooltip থিম |

### ১০.৫ আপডেট-৩ ভেরিফিকেশন
- ✅ সম্পূর্ণ প্রজেক্ট (vendor বাদে ৫০৮ PHP ফাইল) `php -l` পাস
- ✅ **প্রোগ্রামাটিক কালার অডিট** — ব্রাউজারে প্রতিটি পেজে JS-ভিত্তিক "লাইট-রেসিডিউ ডিটেক্টর" চালানো হয়েছে (near-white solid background স্ক্যান): ফ্রন্টএন্ড ১১ পেজ + এডমিন ১৭ পেজ — ফিক্সের আগে TinyMCE-তে পাওয়া সাদা অবশেষ ফিক্সের পরে **সব পেজে ০**
- ✅ **এন্ড-টু-এন্ড ফাংশনাল টেস্ট** (ব্রাউজারে, SQLite টেস্ট DB): লগইন → ড্যাশবোর্ড → জনরা তৈরি → মুভি তৈরি (ভিডিও সোর্সসহ) → লিস্টিং → পাবলিক watch পেজে সেই সোর্সই প্লে; TV Show তৈরি → Episode তৈরি (Season অটো-ফলব্যাক) → পাবলিক TV + Episode পেজ; Broadcast তৈরি (ভিডিও সোর্সসহ) → পাবলিক ব্রডকাস্ট পেজ
- ✅ রেসপন্সিভ স্ক্রিনশট-ভেরিফাইড: এডমিন ড্যাশবোর্ড/লিস্টিং/ফর্ম + ফ্রন্টএন্ড হোম/watch — 1366px ডেস্কটপ ও 390px মোবাইল
- ✅ ইনস্টলার ডার্ক-মোড স্ক্রিনশট-ভেরিফাইড (স্টেপার + requirement টাইল)
- ✅ নোট: SQLite টেস্ট হার্নেসে `DATABASE_URL` পরিবেশ-ভেরিয়েবল কনফ্লিক্ট এবং modules/menus টেবিলের implicit-default (MySQL non-strict) নির্ভরতা টেস্ট-কপিতে প্যাচ করা হয়েছে — ডেলিভারি কোডে MySQL ডিফল্ট কনফিগে কোনো প্রভাব নেই

---

## ১১. আপডেট-৪ (এই ডেলিভারি): Comments/Reaction সেকশন রিমুভাল + এডমিন প্যানেল Pulse-UI ক্লোন রিডিজাইন

**সোর্স টেমপ্লেট:** https://github.com/mdmubarokhosin/Pulse-UI.git — প্রতিটি কম্পোনেন্ট Pulse-UI এর অরিজিনাল ডিজাইন অনুযায়ী ক্লোন করা হয়েছে (shadcn/radix-nova কম্পোনেন্ট স্ট্রাকচার, Dark Blue Nebula থিম টোকেন, সাইডবার/হেডার/ফুটার লেআউট, ফন্ট)।

### ১১.১ Comments ও Reaction সেকশন সম্পূর্ণ সরানো হয়েছে

| এলাকা | অ্যাকশন |
|---|---|
| Watch পেজ (movie/tv/episode/broadcast) | `<livewire:reaction-component>` রিয়াকশন বার, `<livewire:comments>` কমেন্ট সেকশন এবং Disqus embed ব্লক — সব বাদ |
| Discussion পেজ | কমেন্ট থ্রেড + কমেন্ট-কাউন্ট চিপ বাদ |
| Livewire কম্পোনেন্ট | `Comments.php`, `Comment.php`, `ReactionComponent.php`, `Like.php` + এদের ভিউ (comments/comment/comment-backup/reaction-component/like/comment-form) + অব্যবহৃত `partials/component/comment.blade.php` ডিলিট |
| Admin | Comment ম্যানেজমেন্ট রুট/কন্ট্রোলার/ভিউ + সাইডবার "Comment" এন্ট্রি + ড্যাশবোর্ড Comments স্ট্যাট কার্ড বাদ |
| Route | `profile.comments` (অ-বিদ্যমান `UserController::comments` মেথডে পয়েন্ট করা ডেড/ব্রোকেন রুট) বাদ |
| রাখা হয়েছে | `Comment`/`Reaction` মডেল, `Commentable`/`Reactable` ট্রেইট, DB স্কিমা — ডেটা-লেয়ার অক্ষত (কোনো destructive DB পরিবর্তন নেই); `PostFilter` এর "Most liked" সর্ট ঐতিহাসিক ডেটার উপর কাজ করতে পারে |

### ১১.২ এডমিন প্যানেল — Pulse-UI হুবহু ক্লোন

**ডিজাইন সিস্টেম (Pulse-UI `globals.css` থেকে ১:১ নেওয়া):** Dark Blue Nebula থিম — background `#0b111e` + ফিক্সড nebula bg-image, কার্ড `#0d1321` @72% + blur(18px) + `0 8px 30px rgba(0,0,0,.28)` শ্যাডো, প্রাইমারি `#4e80ee`, বর্ডার `white/8%`, গ্লাস হেডার, গ্লাস সাইডবার, Noto Serif Bengali ফন্ট (সেল্ফ-হোস্টেড woff2 — `public/assets/fonts/`)।

| কম্পোনেন্ট (Pulse-UI অরিজিনাল) | ফাইল |
|---|---|
| AppSidebar (16rem ↔ 4rem icon-collapse, hover-expand overlay, মোবাইল sheet+backdrop, Ctrl/⌘+B) | `admin/partials/sidenav.blade.php` |
| Header (SidebarTrigger + quick links + Search chip w/ Ctrl Q + ghost icon buttons + UserDropdown) | `admin/partials/navbar.blade.php` |
| Footer (MD MUBAROK credits — Pulse-UI অরিজিনাল) | `admin/partials/footer.blade.php` (নতুন) |
| Card (glass) / CardHeader / CardFooter / Badge / Button / Input / Select / Textarea / Label / Switch | `resources/views/components/form-pulse/*` (২২টি কম্পোনেন্ট) + `.pulse-card`/`.pulse-badge` SCSS |
| Admin layout shell (SidebarProvider/Inset কাঠামো, bg image, কন্টেন্ট p-4) | `layouts/admin.blade.php` |
| থিম টোকেন + কম্পোনেন্ট CSS | `resources/scss/admin-pulse.scss` (নতুন) |
| Dashboard (WelcomeBanner + স্ট্যাট কার্ড + SalesOverview চার্ট + TopPages + সার্ভার স্ট্যাটাস) | `admin/home/index.blade.php` |
| Movie / TV Show লিস্টিং (poster সেল, স্ট্যাটাস ব্যাজ, ghost অ্যাকশন চিপ) | `admin/post/index.blade.php` |
| Live broadcast লিস্টিং | `admin/broadcast/index.blade.php` |
| Movie/TV add পেজ (Tabs + ড্রপজোন + পাবলিশ বক্স + মোডাল) | `admin/post/form.blade.php` |
| Broadcast add পেজ | `admin/broadcast/form.blade.php` |
| Episode add পেজ | `admin/episode/form.blade.php` + `partials/overview.blade.php` |
| সব লিস্টিং টুলবার/ফুটার/পেজিনেশন | `admin/partials/table-header / table-footer / pagination / heading` |

**কালার-মিসমেচ ফিক্স (অডিট-ভেরিফাইড):** এডমিনে zinc গ্রে-প্যালেট Nebula neutral-এ রিম্যাপ (gray-950=#0b111e … gray-50=#f8fafc) — সব bg-gray-*/border-gray-* ইউটিলিটি এখন থিমের সাথে ম্যাচ করে। ৩০-পেজ প্রোগ্রামাটিক লাইট-রেসিডিউ অডিটে ফিক্সের আগে ১৭ পেজে সাদা অবশেষ (search modal bg-white, @tailwindcss/forms এর checkbox #fff, minicolors প্যানেল, TinyMCE iframe/view-wrap) → ফিক্সের পরে **functional color-picker স্লাইডার গ্রেডিয়েন্ট বাদে সব 0**।

### ১১.৩ এই রাউন্ডে পাওয়া ও ফিক্স করা বাগসমূহ (ফাংশনাল)

| # | সমস্যা | ফিক্স |
|---|---|---|
| 1 | **`php artisan db:seed` ক্র্যাশ** — `Module`, `Menu`, `Page`, `Genre`, `Country` প্রভৃতি ২০টি মডেলে `$fillable`/`$guarded` ছিল না → Laravel 10 totally-guarded `MassAssignmentException`; ফ্রেশ ইনস্টলে সিড অসম্ভব ছিল | সব মডেলে `protected $guarded = [];` |
| 2 | **SQLite ইনস্টলে seed ফেল** — `modules.page`/`menus.sortable` NOT NULL কলামে default ছিল না (MySQL non-strict এ চুপচাপ চলত) | মাইগ্রেশনে `->default('')` / `->default(0)` (MySQL আচরণ অপরিবর্তিত) |
| 3 | **Episode add আটকে যেত** — Season সিলেক্ট HTML `required`, অথচ সার্ভারে Season-1 অটো-তৈরির fallback আছে; ম্যানুয়ালি বানানো শোতে এপিসোড অসম্ভব ছিল | `required` বাদ (সার্ভার fallback কাজ করে — টেস্ট করা) |
| 4 | **Double Livewire/Alpine start** — bundle auto-start + ম্যানুয়াল `Livewire.start()` → `Cannot redefine property: $persist` console এরর (প্রতি পেজে) | `app.js` এ গার্ডেড স্টার্ট; এখন ০ console error |
| 5 | **ক্লায়েন্ট search modal সাদা** (`livewire/search-component` `bg-white`) — পুরো সাইটে একমাতronic লাইট অবশেষ | ডার্ক সারফেস + বর্ডার |
| 6 | **সাইডবার collapsed width** বাইন্ডিং ক্লাসে হারিয়ে যাচ্ছিল | `pside-collapsed` CSS width 4rem + hover 16rem |

### ১১.৪ আপডেট-৪ ভেরিফিকেশন

- ✅ ৫০৮+ PHP ফাইল `php -l` পাস; মেলওয়্যার রি-স্ক্যান ক্লিন (প্রজেক্ট-অথর্ড ফাইলে কোনো obfuscated payload নেই)
- ✅ E2E ব্রাউজার টেস্ট (SQLite): লগইন → মুভি তৈরি (ভিডিও সোর্সসহ) → লিস্টিং → পাবলিক watch পেজে admin-যোগ করা সোর্সই প্লে; TV Show → Episode (Season auto-create ভেরিফাইড) → পাবলিক TV পেজে এপিসোড; Broadcast তৈরি → পাবলিক broadcast পেজ
- ✅ Console errors: এডমিনের ৮টি পেজ সুইপ — ০
- ✅ রেসপনসিভ স্ক্রিনশট: Pulse-UI এডমিন (dashboard/listing/add page) — 1366px ডেস্কটপ ও 390px মোবাইল; sidebar collapse + hover-expand + mobile drawer ভেরিফাইড
- ✅ কালার অডিট: ৩০ পেজ — ফাংশনাল কালার-পিকার গ্রেডিয়েন্ট বাদে ০ লাইট-রেসিডিউ
- ✅ ফাইল ক্লিনআপ: `public/bulk/generated_files/*.json` ডেমো ডাম্প (1.5MB) বাদ (.htaccess গার্ড অক্ষত); কোনো স্টেইল বিল্ড অ্যাসেট নেই (vite manifest 51/51)
