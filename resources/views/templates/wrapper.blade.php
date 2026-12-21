<!DOCTYPE html>
<html>
    <head>
        <title>{{ config('app.name', 'Pterodactyl') }}</title>

        @section('meta')
            <meta charset="utf-8">
            <meta http-equiv="X-UA-Compatible" content="IE=edge">
            <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
            <meta name="csrf-token" content="{{ csrf_token() }}">
            <meta name="robots" content="noindex">
            <link rel="apple-touch-icon" sizes="180x180" href="/favicons/apple-touch-icon.png">
            <link rel="icon" type="image/png" href="/favicons/favicon-32x32.png" sizes="32x32">
            <link rel="icon" type="image/png" href="/favicons/favicon-16x16.png" sizes="16x16">
            <link rel="manifest" href="/favicons/manifest.json">
            <link rel="mask-icon" href="/favicons/safari-pinned-tab.svg" color="#bc6e3c">
            <link rel="shortcut icon" href="/favicons/favicon.ico">
            <meta name="msapplication-config" content="/favicons/browserconfig.xml">
            <meta name="theme-color" content="#0e4688">
        @show

        @section('user-data')
            @if(!is_null(Auth::user()))
                <script>
                    window.PterodactylUser = {!! json_encode(Auth::user()->toVueObject()) !!};
                </script>
            @endif
            @if(!empty($siteConfiguration))
                <script>
                    window.SiteConfiguration = {!! json_encode($siteConfiguration) !!};
                </script>
            @endif
        @show

        @yield('assets')

        @include('layouts.scripts')
        <style>
            /* المتغيرات العامة للوحة */
            :root {
                --blue: #0044ff !important;
                --gray-50: #f0f0f0 !important;
                --gray-100: #d4d4d4 !important;
                --gray-200: #b0b0b0 !important;
                --gray-300: #888888 !important;
                --gray-400: #666666 !important;
                --gray-500: #444444 !important;
                --gray-600: #222222 !important;
                --gray-700: #1a1a1a !important;
                --gray-800: #0f0f0f !important;
                --gray-900: #060606 !important;
                --gray-950: #000000 !important;
            }
            
            /* 1. تطبيق التدرج اللوني على الخلفية الكاملة للموقع */
            body, html, #app, .bg-neutral-950, .bg-neutral-900 {
                background: linear-gradient(145deg, #111111, #0a0a0a) !important;
                background-blend-mode: soft-light !important; 
                background-attachment: fixed !important; /* لجعل التدرج ثابتاً أثناء التمرير */
                color: #d4d4d4 !important;
            }
            
            /* 2. تطبيق اللون المخصص للصناديق، القوائم، والبطاقات (Cards) */
            .bg-neutral-900, .bg-neutral-800, [class*="ContentBox"], [class*="Card"], .ContentBox___styled-sc {
                background-color: rgb(26, 26, 26) !important;
                background-image: none !important; /* إلغاء أي تدرج فرعي قديم */
                border-color: rgba(255, 255, 255, 0.05) !important; /* خط حدود خفيف وناعم */
            }

            /* تحسين مظهر الجداول والقوائم لتتناسب مع الخلفية الجديدة */
            table, thead, tbody tr {
                background-color: transparent !important;
            }
            tr:hover {
                background-color: rgba(255, 255, 255, 0.02) !important; /* تأثير خفيف عند مرور الماوس */
            }
/* ===== تثبيت دائرة تحميل C.a. Star الذكية رغماً عن الملف المؤقت ===== */
/* ===== قهر السكريبت وتثبيت حلقة تحميل C.a. Star الذكية ===== */

/* ===== تثبيت دائرة تحميل C.a. Star الذكية رغماً عن الملف المؤقت ===== */
/* ===== قهر السكريبت وتثبيت حلقة تحميل C.a. Star الذكية ===== */


/* تطبيق الخصائص المخصصة والأنميشن على الـ SVG والدائرة التي يحقنها السكريبت */

/* ===== تثبيت مظهر الـ SVG المحقون داخل حاوية اللوحة ===== */

/* 1. تنظيف الحاوية الافتراضية لمنع أي تداخل */


/* 2. تشغيل أنميشن الدوران الخاص بك على الـ SVG المستدعى */
/* ===== استهداف شجرة زر الـ Login وسحق الحركة القديمة للـ React ===== */

/* 1. ضبط الحاوية الضيقة للزر لكي تسمح بظهور الدائرة */
/* ===== قهر الـ React وتثبيت أنميشن C.a. Star الملس والمزدوج داخل الزر ===== */

/* 1. ضبط أبعاد الحاوية الافتراضية داخل الزر */
/* ===== تفعيل السيركل الأبيض وأنيميشن التمدد الملس لثيم C.a. Star ===== */

/* 1. إظهار الحاوية الافتراضية داخل شجرة الزر بالأبعاد الصحيحة وبدون إخفاء */
/* ===== استدعاء كود C.a. Star Dynamickal الصافي والصحيح غصباً عن الـ React ===== */

/* ===== سحق الزوايا المربعة وتفعيل دائرة C.a. Star الديناميكية الملساء ===== */

.Spinner__SpinnerComponent-sc-p63ahb-0.kdjXrf {
    width: 20px !important;
    height: 20px !important;
    margin-bottom: 6px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    
    /* إجبار الحاوية المربعة على أن تصبح دائرة ناعمة رغماً عن الـ React */
    border-radius: 50% !important; 
    border-style: solid !important;
    border-width: 6.5 !important; /* النحافة الثابتة التي حددتها */
    border-width: 4px !important; 
    
    /* حقن التلوين المعتمد على كودك */
    fill: none !important;
    stroke: #fff !important; /* أبيض نقي */
    stroke-linecap: round !important;
    
    /* تفعيل الأنميشن المزدوج الملس الخاص بك على الدائرة مباشرة */
    animation: spin-danmickal 0.8s linear infinite, morph-danmickal 1.65s ease-in-out infinite !important;
     animation: morph-danmickal 1.65s ease-in-out infinite;
}

/* مفاتيح الحركة الصافية لثيم C.a. Star */
@keyframes spin-danmickal { 
    100% { transform: rotate(360deg); } 
}

@keyframes morph-danmickal {
    0% { stroke-dasharray: 1.8942, 185; stroke-dashoffset: 0; }
    50% { stroke-dasharray: 90, 185; stroke-dashoffset: -99; }
    100% { stroke-dasharray: 90, 185; stroke-dashoffset: -124; }
}
/* ===== تعديل خلفية الحاوية لثيم C.a. Star المخصص ===== */
.brHKuZ {
  
  background-color: rgb(48, 48, 48) !important; /* سحق الـ hsl القديم */
  background-image: none !important;
  
  /* تحسين الظلال لكي تتناسق مع الخلفية الداكنة الجديدة */
  --tw-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3), 0 2px 4px -1px rgba(0, 0, 0, 0.2) !important;
  box-shadow: var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow) !important;
}
.kikXZ:not([type="checkbox"]):not([type="radio"]) {

  background-color: rgb(48, 48, 48) !important;

}
.lbwZzj:not([type="checkbox"]):not([type="radio"]) {

  background-color: rgba(255, 255, 255, 0.1) !important; 

}
.dqajBA {

  background-color: rgba(255, 255, 255, 0.1) !important;

}
.bg-gray-700 {
  --tw-bg-opacity: 1;
  background-color: #212121 !important;
}
.py-4 {

  border-radius: 28px !important;
    
  border-top-left-radius: 2px !important;
  border-bottom-right-radius: 2px !important;
}
.gDpwnP {

background: rgba(255,255,255,0.05) !important;
  border: 1px solid rgba(255,255,255,0.1) !important;
  border-radius: 28px !important;
    
  border-top-left-radius: 2px !important;
  border-bottom-right-radius: 2px !important;

}
.blFFRf {

  background-color: rgb(10, 10, 10) !important;
  box-shadow: var(--tw-ring-offset-shadow,0 0 #0000),var(--tw-ring-shadow,0 0 #0000),var(--tw-shadow) !important;
    border-radius: 28px !important;
    
  border-top-left-radius: 2px !important;
  border-bottom-right-radius: 2px !important;

}
.gQhdbh {
  padding: 0.5rem;
  border-width: 1px;
  -moz-box-align: center;
  align-items: center;
  line-height: 1.25rem;
  border-radius: 1.3rem;
  display: flex;
  width: 100%;
  font-size: 0.875rem;
  --tw-text-opacity: 1;
  color: rgba(255,255,255,var(--tw-text-opacity));
  --tw-bg-opacity: 1;
 background-color: #800000;
  --tw-border-opacity: 1;
  border-color: rgba(153,27,27,var(--tw-border-opacity));
}
/* 🚀 سحق لون الخط الأزرق (الفيسبوكي) وتحويله بالكامل لثيمك */


/* 3. استهداف أي عنصر داخلي محقون قد يولده الـ React لرسم الخط */
div[class*="ProgressBar___StyledDiv"] > div,
.ProgressBar___StyledDiv-sc-14ayc3f-1 > div {
    background-color: #800000 !important;
    background: #800000 !important;
    box-shadow: 0 0 10px #800000, 0 0 5px #800000 !important;
}
*, ::before, ::after {

  border-color: hsl(210, 16%, 82%) !important;

  border-radius: 2px 28px !important;
}
.eAXhWk {
  position: relative;
  display: inline-block;
 

  font-size: 0.875rem;
  line-height: 1.25rem;
  transition-property: all;
  transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
  transition-duration: 150ms;

  background: linear-gradient(135deg, rgb(51, 51, 51), rgb(17, 17, 17)); !important;
  box-shadow: rgb(51, 51, 51) 1px 1px 0px, rgb(34, 34, 34) 2px 2px 0px, rgb(26, 26, 26) 3px 3px 0px; !important;
}
/*  استهداف الكلاس الكامل المكتوب في الـ Inspect عندك لسحق الخط الأزرق السفلي */
/* استهداف كلاس الهوفر والـ Active المنفصلين فقط */
/* الطريقة الأضمن للمستقبل باستهداف الحاوية الثابتة */
/*  التطبيق الصحيح 100% بعد ضبط حالة الأحرف */
/*  الكود الصحيح والنهائي بعد تنظيف الحروف بعين الصقر */
/*  تغيير لون الخلفية بالكامل (Background Color) عند الهوفر بعيون الصقر */
.biRpJR > a:active, 
.biRpJR > button:active, 
.biRpJR > .navigation-link:active, 
.biRpJR > a:hover, 
.biRpJR > button:hover, 
.biRpJR > .navigation-link:hover, 
.biRpJR > a.active, 
.biRpJR > button.active, 
.biRpJR > .navigation-link.active {
    background-color: #333 !important; 
   box-shadow: rgb(227, 227, 227) 0px -2px inset !important;
}
.brHKuZ > div > a:active, .brHKuZ > div > div:active, .brHKuZ > div > a.active, .brHKuZ > div > div.active {
  --tw-text-opacity: 1;
 
  box-shadow: rgb(227, 227, 227) 0px -2px inset !important;
}
</style>


<script>
            const clearFooter = setInterval(() => {
                // اصطياد الرابط الذي يوجه لموقعهم القديم
                const targetLink = document.querySelector('a[href*="pterodactyl.io"]');
                
                if (targetLink) {
                    // استبدال النص بالهوية الخاصة بكم
                    targetLink.innerHTML = "Cloud Crystal&reg;";
                    targetLink.setAttribute('href', '#'); // تحويل الرابط ليصبح داخلياً
                    
                    // إيقاف السكريبت فوراً بعد نجاح العملية لتوفير المعالجة
                    clearInterval(clearFooter);
                }
            }, 100); // يفحص كل 100 ملي ثانية حتى يظهر العنصر ويعدله
        </script>


    </head>
    <body class="{{ $css['body'] ?? 'bg-neutral-50' }}">
        @section('content')
            @yield('above-container')
            @yield('container')
            @yield('below-container')
        @show
        @section('scripts')
            {!! $asset->js('main.js') !!}
        @show
    </body>
</html>
