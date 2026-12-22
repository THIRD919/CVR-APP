<?php
declare(strict_types=1);

require __DIR__ . '/includes/content.php';

/**
 * ตัวแปรเนื้อหาจาก includes/content.php (บอก editor ให้รู้จัก ไม่มีผลกับการทำงาน)
 * @var array $site
 * @var array $lineOAs
 * @var array $tiers
 * @var array $pointRules
 * @var array $cvapUse
 * @var array $cvapCannot
 * @var array $tierConditions
 * @var array $specialties
 * @var array $reports
 * @var array $awards
 * @var array $rationale
 * @var array $objectives
 * @var array $targets
 * @var array $kpis
 * @var string $expectedOutcome
 */

/** escape ข้อความก่อนแสดงผล */
function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

/** ไอคอน SVG แบบเส้น */
function icon(string $name, string $class = ''): string
{
    $paths = [
        'check'    => '<path d="m5 12 4.5 4.5L19 7"/>',
        'cross'    => '<path d="M6 6l12 12M18 6 6 18"/>',
        'chat'     => '<path d="M4 5h16v11H9l-5 4Z"/><path d="M8 10h8M8 13h5"/>',
        'doc'      => '<path d="M6 3h8l4 4v14H6Z"/><path d="M14 3v4h4M9 12h6M9 16h6"/>',
        'clock'    => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'award'    => '<circle cx="12" cy="9" r="6"/><path d="m8.5 14-1.5 7 5-3 5 3-1.5-7"/>',
        'download' => '<path d="M12 4v11m0 0-4-4m4 4 4-4M5 20h14"/>',
        'login'    => '<path d="M14 4h4a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-4"/><path d="M4 12h11m0 0-4-4m4 4-4 4"/>',
        'qr'       => '<rect x="4" y="4" width="6" height="6" rx="1"/><rect x="14" y="4" width="6" height="6" rx="1"/><rect x="4" y="14" width="6" height="6" rx="1"/><path d="M14 14h2v2h-2zM18 18h2v2h-2zM14 18h2M18 14h2"/>',
    ];
    $p = $paths[$name] ?? '';
    $cls = trim('size-[1.15em] shrink-0 ' . $class);
    return '<svg class="' . $cls . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $p . '</svg>';
}

/** ไอคอน LINE (สี่เหลี่ยมมุมมนสีเขียว + ตัวอักษร LINE) */
function line_badge(string $class = 'size-6'): string
{
    return '<svg class="shrink-0 ' . $class . '" viewBox="0 0 24 24" aria-hidden="true">'
        . '<rect width="24" height="24" rx="6" fill="#06C755"/>'
        . '<text x="12" y="14.6" text-anchor="middle" font-family="Arial, sans-serif" font-size="7" font-weight="700" fill="#fff">LINE</text>'
        . '</svg>';
}

/** หัวข้อของแต่ละ section */
function section_head(string $eyebrow, string $title, ?string $sub = null, bool $subItalic = false): string
{
    $h  = '<header class="mb-10 max-w-[760px] max-sm:mb-7" data-reveal>';
    $h .= '<p class="mb-2.5 text-[.85rem] font-semibold tracking-[.02em] text-brand-purple">' . e($eyebrow) . '</p>';
    $h .= '<h2 class="mb-2 text-[clamp(1.6rem,3vw,2.2rem)] font-bold text-navy">' . e($title) . '</h2>';
    if ($sub !== null) {
        $h .= '<p class="text-muted' . ($subItalic ? ' italic' : '') . '">' . e($sub) . '</p>';
    }
    return $h . '</header>';
}

/* ---------- ชุด class ที่ใช้ซ้ำ ---------- */
$btn        = 'inline-flex items-center gap-2 rounded-full font-semibold no-underline transition duration-200 hover:-translate-y-0.5';
$btnPrimary = $btn . ' bg-brand-grad text-white shadow-[0_8px_20px_rgb(46_155_214/.3)] hover:shadow-[0_12px_26px_rgb(46_155_214/.38)]';
$btnGhost   = $btn . ' bg-white text-navy ring-2 ring-inset ring-line hover:ring-brand-blue';
$card       = 'rounded-[18px] bg-white shadow-card';

$tierBadge = [
    'silver'   => 'bg-[linear-gradient(120deg,#a7b0bd,#6f7a8c)]',
    'gold'     => 'bg-[linear-gradient(120deg,#f2b48f,#d9784a)]',
    'platinum' => 'bg-[linear-gradient(120deg,#4e74c4,#6a4fb0)]',
];
?>
<!DOCTYPE html>
<html lang="th" class="scroll-smooth scroll-pt-20 motion-reduce:scroll-auto">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($site['name']) ?> · CMU</title>
    <meta name="description" content="โครงการเครือข่ายส่งต่อสัตว์ป่วยและความร่วมมือทางวิชาการ คณะสัตวแพทยศาสตร์ มหาวิทยาลัยเชียงใหม่ สะสมคะแนน CVAP รับสิทธิประโยชน์ Silver, Gold, Platinum Partner">
    <link rel="icon" type="image/png" href="assets/img/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Thai:wght@400;500;600;700&family=Poppins:wght@700;800&family=Open+Sans:wght@400;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS v4 (CDN – คอมไพล์ class ในเบราว์เซอร์) -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style type="text/tailwindcss">
        @theme {
            --color-brand-blue: #2e9bd6;
            --color-brand-blue-600: #1f7fb8;
            --color-brand-purple: #8e5bb8;
            --color-purple-soft: #e6daf3;
            --color-navy: #1d3a8a;
            --color-ink: #1b2440;
            --color-muted: #5b6684;
            --color-line: #e3e8f2;
            --color-tint: #f4f8fd;

            --font-sans: "IBM Plex Sans Thai", system-ui, sans-serif;
            --font-display: Poppins, "IBM Plex Sans Thai", sans-serif;
            --font-logo: "Open Sans", sans-serif;

            --shadow-card: 0 10px 30px rgb(29 58 138 / .08);
            --shadow-card-lg: 0 24px 60px rgb(29 58 138 / .16);

            /* xs = จอเล็กกว่า 400px, nav = จุดที่เมนูเต็มแสดง (≥1121px) */
            --breakpoint-xs: 25.0625rem;
            --breakpoint-nav: 70.0625rem;
        }

        @utility wrap {
            width: min(1160px, 100% - 40px);
            margin-inline: auto;
            @media (width < 40rem) { width: calc(100% - 32px); }
        }
        @utility bg-brand-grad {
            background-image: linear-gradient(120deg, #2e9bd6 0%, #5a86cf 50%, #8e5bb8 100%);
        }
        @utility text-grad {
            background-image: linear-gradient(120deg, #2e9bd6 0%, #5a86cf 50%, #8e5bb8 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        @utility border-grad {
            border-color: transparent;
            background: linear-gradient(#fff, #fff) padding-box,
                        linear-gradient(120deg, #2e9bd6 0%, #5a86cf 50%, #8e5bb8 100%) border-box;
        }
        @utility hero-ribbon {
            border-radius: 9999px;
            background:
                radial-gradient(circle at center, #fff 46%, transparent 47%),
                conic-gradient(from 200deg, #7cc8f0, #2e9bd6, #6a4fb0, #b495d6, #7cc8f0);
            opacity: .22;
        }

        @layer base {
            body { @apply bg-white font-sans text-ink leading-[1.7] antialiased max-sm:text-[15px]; }
            h1, h2, h3 { @apply leading-[1.3]; }
            h1, h2, h3, p, li, strong { overflow-wrap: break-word; }
        }

        /* แอนิเมชันตอนเลื่อนมาเห็น (ควบคุมด้วย app.js) */
        .reveal { opacity: 0; transform: translateY(18px); transition: opacity .6s, transform .6s; }
        .reveal.is-visible { opacity: 1; transform: none; }
        @media (prefers-reduced-motion: reduce) { .reveal { opacity: 1; transform: none; transition: none; } }
        @media print { .reveal { opacity: 1 !important; transform: none !important; } }
    </style>
</head>
<body>

<!-- ===== NAV ===== -->
<header id="top" data-nav
        class="sticky top-0 z-50 border-b border-transparent bg-white/85 backdrop-blur-md transition data-scrolled:border-line data-scrolled:shadow-[0_4px_20px_rgb(29_58_138/.06)] print:hidden">
    <div class="wrap flex h-[80px] items-center justify-between gap-4 max-sm:h-[68px]">
        <a href="#top" class="block min-w-0 shrink no-underline">
            <img src="assets/img/logo-cvr-app.png" width="1603" height="497"
                 alt="CVR-APP – <?= e($site['full_name']) ?>, <?= e($site['faculty_en']) ?>"
                 class="block h-[60px] w-auto max-w-full max-sm:h-[48px]">
        </a>

        <button type="button" data-nav-toggle aria-label="เปิดเมนู" aria-expanded="false" aria-controls="nav-menu"
                class="group shrink-0 cursor-pointer p-2 nav:hidden">
            <span class="my-[5px] block h-0.5 w-[22px] rounded bg-navy transition group-aria-expanded:translate-y-[7px] group-aria-expanded:rotate-45"></span>
            <span class="my-[5px] block h-0.5 w-[22px] rounded bg-navy transition group-aria-expanded:opacity-0"></span>
            <span class="my-[5px] block h-0.5 w-[22px] rounded bg-navy transition group-aria-expanded:-translate-y-[7px] group-aria-expanded:-rotate-45"></span>
        </button>

        <nav id="nav-menu" data-nav-menu
             class="invisible absolute inset-x-0 top-full flex max-h-[calc(100vh-80px)] -translate-y-2 flex-col items-stretch overflow-y-auto border-b border-line bg-white px-5 pt-2 pb-5 opacity-0 shadow-[0_18px_30px_rgb(29_58_138/.1)] transition duration-200
                    data-open:visible data-open:translate-y-0 data-open:opacity-100
                    nav:visible nav:static nav:max-h-none nav:translate-y-0 nav:flex-row nav:items-center nav:gap-[1.1rem] nav:overflow-visible nav:border-0 nav:bg-transparent nav:p-0 nav:opacity-100 nav:shadow-none xl:gap-6">
            <?php foreach (['#tiers' => 'ระดับสมาชิก', '#points' => 'สะสมคะแนน', '#support' => 'บริการเครือข่าย', '#about' => 'เกี่ยวกับโครงการ'] as $href => $label): ?>
                <a href="<?= $href ?>" class="border-b border-line py-3.5 font-medium whitespace-nowrap text-muted no-underline hover:text-brand-blue-600 nav:border-0 nav:py-0"><?= e($label) ?></a>
            <?php endforeach; ?>
            <a href="<?= e($site['ebook_url']) ?>" target="_blank" rel="noopener"
               class="<?= $btnGhost ?> mt-3.5 justify-center px-[1.1em] py-2 text-[.9rem] whitespace-nowrap nav:mt-0">
                <?= icon('doc') ?> E-Book NOVEL
            </a>
            <a href="<?= e($site['pdf']) ?>" target="_blank" rel="noopener"
               class="<?= $btnPrimary ?> mt-3 justify-center px-[1.1em] py-2 text-[.9rem] whitespace-nowrap nav:mt-0">
                <?= icon('download') ?> เอกสารโครงการ
            </a>
        </nav>
    </div>
</header>

<main>

    <!-- ===== HERO ===== -->
    <section class="relative isolate overflow-hidden pt-[72px] pb-14 max-sm:pt-9 max-sm:pb-10">
        <div aria-hidden="true"
             class="hero-ribbon absolute -top-[140px] -right-[220px] -z-10 size-[680px] max-lg:-top-[180px] max-lg:-right-[260px] max-lg:size-[520px] print:hidden"></div>
        <div class="wrap lg:grid lg:grid-cols-[minmax(0,1fr)_auto] lg:items-center lg:gap-12">
            <div class="max-w-[820px]">
                <p class="mb-2.5 text-[.85rem] font-semibold tracking-[.02em] text-brand-purple">
                    ปีโครงการ <?= (int) $site['year'] ?> · <?= e($site['faculty']) ?>
                </p>
                <h1 class="mb-2 text-[clamp(2rem,4.4vw,3.3rem)] font-bold text-navy">
                    ส่งต่อเคส สะสมคะแนน<br>
                    <span class="text-grad">ยกระดับสู่ Platinum Partner</span>
                </h1>
                <p class="max-w-[40em] text-[1.1rem] text-muted [&_strong]:text-ink">
                    เข้าร่วมเครือข่าย <strong><?= e($site['full_name']) ?></strong>
                    ทุกเคสที่ส่งต่อและทุกกิจกรรมวิชาการจะได้ <strong>คะแนน CVAP</strong>
                    เพื่อแลกเป็นสิทธิประโยชน์ทางวิชาการ พร้อมรายงานผลเคสกลับถึงคุณภายใน 48 ชั่วโมง
                </p>
                <div class="mt-6 flex flex-wrap gap-3 print:hidden">
                    <a href="#tiers" class="<?= $btnPrimary ?> px-6 py-3 max-sm:flex-auto max-sm:justify-center">ดูสิทธิประโยชน์</a>
                    <a href="#points" class="<?= $btnGhost ?> px-6 py-3 max-sm:flex-auto max-sm:justify-center">เกณฑ์การได้คะแนน</a>
                    <?php if (in_array($site['login_url'], ['', '#'], true)): /* ยังไม่มีระบบ → เปิดหน้าต่าง Coming Soon */ ?>
                        <button type="button" data-dialog-open="login-soon" aria-haspopup="dialog" class="<?= $btnGhost ?> cursor-pointer px-6 py-3 max-sm:flex-auto max-sm:justify-center"><?= icon('login') ?> เข้าสู่ระบบ</button>
                    <?php else: ?>
                        <a href="<?= e($site['login_url']) ?>" class="<?= $btnGhost ?> px-6 py-3 max-sm:flex-auto max-sm:justify-center"><?= icon('login') ?> เข้าสู่ระบบ</a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- ภาพปก E-Book NOVEL CMU: จอ ≥ lg อยู่ขวาของข้อความ / จอเล็กกว่าอยู่ใต้ปุ่ม "เข้าสู่ระบบ" — กดแล้วเปิด E-Book บน Google Drive -->
            <a href="<?= e($site['ebook_url']) ?>" target="_blank" rel="noopener"
               aria-label="เปิด E-Book ศูนย์การเรียนรู้และส่งเสริมสุขภาพทางสัตวแพทย์ภาคเหนือ (NOVEL CMU)"
               class="group relative mx-auto mt-10 block w-full max-w-[340px] rotate-[2deg] no-underline transition duration-300 hover:-translate-y-1.5 hover:rotate-[1deg] max-sm:mt-9 lg:mx-0 lg:mt-0 lg:w-[310px] lg:max-w-none lg:rotate-[4deg] xl:w-[340px] print:hidden">
                <span class="absolute -top-3 -left-3 z-10 rounded-full bg-brand-grad px-3 py-1 text-[.75rem] font-bold tracking-[.06em] text-white shadow-[0_6px_14px_rgb(46_155_214/.35)]">E-BOOK</span>
                <span class="block overflow-hidden rounded-[18px] bg-white shadow-[0_24px_50px_rgb(29_58_138/.22)] ring-1 ring-black/5">
                    <img src="assets/img/ebook-novel-cover.png" width="533" height="499"
                         alt="ปก E-Book ศูนย์การเรียนรู้และส่งเสริมสุขภาพทางสัตวแพทย์ภาคเหนือ"
                         class="block h-[250px] w-full object-cover object-top xl:h-[275px]">
                    <span class="flex items-center justify-between gap-3 px-5 py-3.5">
                        <span class="min-w-0">
                            <span class="block text-[.95rem] leading-tight font-bold text-navy">E-Book NOVEL CMU</span>
                            <span class="block text-[.78rem] text-muted">แนะนำศูนย์และบริการ</span>
                        </span>
                        <span class="inline-flex shrink-0 items-center gap-1 text-[.85rem] font-semibold text-brand-blue-600 transition group-hover:gap-2">
                            อ่านเลย <span aria-hidden="true">→</span>
                        </span>
                    </span>
                </span>
            </a>
        </div>
    </section>

    <!-- ===== 6. ระดับสมาชิก ===== -->
    <section id="tiers" class="py-[88px] max-sm:py-14">
        <div class="wrap">
            <?= section_head('ระดับสมาชิก', 'สามระดับ สิทธิประโยชน์เพิ่มขึ้นตามความร่วมมือ', 'ระดับสมาชิกคำนวณจากคะแนนสะสม CVAP และประกาศทุกเดือนมกราคม') ?>

            <div class="grid gap-5 lg:grid-cols-3">
                <?php foreach ($tiers as $t): $isTop = $t['key'] === 'platinum'; ?>
                    <article data-reveal
                             class="relative <?= $card ?> p-7 transition duration-300 hover:shadow-card-lg lg:hover:-translate-y-1.5 max-sm:p-[22px] sm:max-lg:grid sm:max-lg:grid-cols-[200px_1fr] sm:max-lg:items-start sm:max-lg:gap-x-7 print:shadow-none <?= $isTop ? 'border-2 border-grad' : 'border border-line' ?>">
                        <?php if ($isTop): ?>
                            <span class="absolute -top-3 right-5 rounded-full bg-brand-purple px-3 py-0.5 text-[.78rem] font-semibold text-white">สิทธิ์สูงสุด</span>
                        <?php endif; ?>
                        <div class="inline-block justify-self-start rounded-full px-4 py-1.5 text-[.95rem] font-bold text-white <?= $tierBadge[$t['key']] ?> sm:max-lg:col-start-1">
                            <?= e($t['name']) ?>
                        </div>
                        <p class="mt-4 mb-5 text-muted sm:max-lg:col-start-1 sm:max-lg:mb-0">
                            <strong class="mr-1 font-display text-[1.8rem] text-ink"><?= e($t['range']) ?></strong> คะแนนต่อปี
                        </p>
                        <ul class="sm:max-lg:col-start-2 sm:max-lg:row-span-2 sm:max-lg:row-start-1">
                            <?php foreach ($t['benefits'] as $b): ?>
                                <li class="flex gap-2.5 border-t border-line py-2 text-[.95rem] [&_strong]:text-navy sm:max-lg:first:border-t-0 sm:max-lg:first:pt-0">
                                    <?= icon('check', 'mt-[.3em] text-brand-blue') ?><span><?= $b /* มี <strong> จากไฟล์เนื้อหา */ ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="mt-8 grid gap-5 lg:grid-cols-3">
                <?php foreach ($tierConditions as $c): ?>
                    <div data-reveal class="rounded-r-xl border-l-4 border-brand-blue bg-tint p-[22px]">
                        <h3 class="mb-2 text-base font-bold text-navy"><?= e($c['title']) ?></h3>
                        <p class="text-[.92rem] text-muted"><?= e($c['text']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ===== 4–5. หลักเกณฑ์คะแนน ===== -->
    <section id="points" class="bg-tint py-[88px] max-sm:py-14">
        <div class="wrap">
            <?= section_head('ระบบคะแนน CMU Veterinary Academic Point (CVAP)', 'ได้คะแนนจากอะไรบ้าง', 'CVAP คือคะแนนสะสมสำหรับองค์กรสมาชิก เพื่อใช้รับสิทธิประโยชน์ทางวิชาการ') ?>

            <div data-reveal class="grid gap-8 <?= $card ?> p-7 lg:grid-cols-2 lg:gap-x-12 max-sm:gap-6 max-sm:p-5 print:shadow-none">
                <?php foreach ($pointRules as $i => $g): ?>
                    <?php /* 2 คอลัมน์: 5.1 + 5.2 ซ้อนกันทางซ้าย, 5.3 อยู่ขวาเต็มความสูง */ ?>
                    <div class="min-w-0 <?= $i === 2 ? 'lg:col-start-2 lg:row-span-2 lg:row-start-1' : '' ?>">
                        <h3 class="mb-2 text-[1.05rem] font-bold text-navy"><?= e($g['group']) ?></h3>
                        <ul>
                            <?php foreach ($g['items'] as $it): ?>
                                <li class="flex items-center justify-between gap-4 border-b border-line py-2.5 text-[.95rem] max-sm:flex-col max-sm:items-start max-sm:gap-1">
                                    <span><?= e($it['label']) ?></span>
                                    <?php /* ป้ายกว้างเท่ากันทุกอัน: ช่องตัวเลขกว้างคงที่ชิดขวา + หน่วยชิดซ้าย → ตรงแนวกันทุกแถว */ ?>
                                    <span class="grid w-[9rem] shrink-0 grid-cols-[1.4rem_1fr] items-baseline gap-1.5 rounded-full bg-tint px-3 py-1 text-[.82rem] whitespace-nowrap text-muted">
                                        <b class="text-right font-display text-[1.05rem] text-brand-blue-600 tabular-nums"><?= (int) $it['points'] ?></b>
                                        <span><?= e($it['unit']) ?></span>
                                    </span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endforeach; ?>
                <p class="col-span-full text-[.9rem] text-muted"><strong>หมายเหตุ:</strong> คะแนนสามารถสะสมได้ไม่เกิน 3 ปี</p>
            </div>

            <div class="mt-7 grid gap-5 sm:grid-cols-2">
                <div data-reveal class="<?= $card ?> px-7 py-6 max-sm:p-5 print:shadow-none">
                    <h3 class="mb-2 text-[1.05rem] font-bold text-navy">คะแนน CVAP ใช้สำหรับ</h3>
                    <ul>
                        <?php foreach ($cvapUse as $x): ?>
                            <li class="flex gap-2.5 py-1.5"><?= icon('check', 'mt-[.3em] text-[#1f9d6b]') ?><?= e($x) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div data-reveal class="<?= $card ?> px-7 py-6 max-sm:p-5 print:shadow-none">
                    <h3 class="mb-2 text-[1.05rem] font-bold text-navy">CVAP ไม่สามารถ</h3>
                    <ul>
                        <?php foreach ($cvapCannot as $x): ?>
                            <li class="flex gap-2.5 py-1.5"><?= icon('cross', 'mt-[.3em] text-[#d14b5a]') ?><?= e($x) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== 7–9. บริการเครือข่าย ===== -->
    <?php
    $programHead = function (string $iconName, string $tag, string $title): string {
        return '<div class="flex items-center gap-4 lg:block">'
            . '<span class="grid size-[52px] shrink-0 place-items-center rounded-[14px] bg-brand-grad text-white">' . icon($iconName, 'size-[26px]') . '</span>'
            . '<div><p class="mb-0.5 text-[.8rem] font-semibold text-brand-purple lg:mt-4">' . e($tag) . '</p>'
            . '<h3 class="text-[1.2rem] font-bold text-navy">' . e($title) . '</h3></div></div>';
    };
    $programCard = 'min-w-0 rounded-[18px] border border-line bg-white p-7 shadow-card max-sm:p-5 print:shadow-none';
    $programText = 'mt-3 mb-4 text-[.94rem] text-muted';
    ?>
    <section id="support" class="py-[88px] max-sm:py-14">
        <div class="wrap">
            <?= section_head('บริการสำหรับสมาชิกเครือข่าย', 'ปรึกษาก่อนส่ง รู้ผลหลังส่ง') ?>

            <div class="grid gap-5 lg:grid-cols-3">
                <article data-reveal class="<?= $programCard ?>">
                    <?= $programHead('chat', 'Partner Clinical Support Program', 'Consult Before Referral') ?>
                    <p class="<?= $programText ?>">ขอคำปรึกษาจากคณาจารย์และสัตวแพทย์ผู้เชี่ยวชาญของคณะฯ ผ่านระบบประสานงานของศูนย์ NOVEL ครอบคลุมสาขา</p>
                    <ul class="flex flex-wrap gap-2">
                        <?php foreach ($specialties as $s): ?>
                            <li class="rounded-full bg-tint px-3.5 py-1 text-[.88rem] font-medium text-brand-blue-600"><?= e($s) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </article>

                <article data-reveal class="<?= $programCard ?>">
                    <?= $programHead('doc', 'Referral Communication Program', 'รายงานผลกลับถึงผู้ส่งต่อ') ?>
                    <p class="<?= $programText ?>">ศูนย์ NOVEL เป็นผู้ประสานงานหลักในการสื่อสารกลับไปยังสัตวแพทย์ผู้ส่งต่อ สมาชิกจะได้รับรายงาน เช่น</p>
                    <ul>
                        <?php foreach ($reports as $r): ?>
                            <li class="flex gap-2 py-1 text-[.94rem]"><?= icon('check', 'mt-[.3em] text-brand-blue') ?><?= e($r) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <p class="mt-4 flex items-center gap-2 rounded-xl bg-purple-soft px-4 py-3 text-[.92rem] text-navy">
                        <?= icon('clock') ?><span>เป้าหมายส่งข้อมูลสำคัญภายใน <strong class="whitespace-nowrap">48 ชั่วโมง</strong></span>
                    </p>
                </article>

                <article data-reveal class="<?= $programCard ?>">
                    <?= $programHead('award', 'Partner Recognition Program', 'ตราสัญลักษณ์และรางวัล') ?>
                    <p class="<?= $programText ?>">สมาชิกใช้ตราสัญลักษณ์ CVR-APP ประชาสัมพันธ์องค์กรได้ และคณะฯ จะมอบรางวัลในการประชุมวิชาการประจำปี</p>
                    <ul>
                        <?php foreach ($awards as $a): ?>
                            <li class="flex flex-col border-t border-line py-2">
                                <strong class="text-[.93rem] text-navy"><?= e($a['name']) ?></strong>
                                <span class="text-[.85rem] text-muted"><?= e($a['text']) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </article>
            </div>
        </div>
    </section>

    <!-- ===== 1–3. เกี่ยวกับโครงการ ===== -->
    <section id="about" class="bg-tint py-[88px] max-sm:py-14">
        <div class="wrap">
            <?= section_head('เกี่ยวกับโครงการ', '“' . $site['vision_th'] . '”', $site['vision_en'], true) ?>

            <div class="grid gap-9 lg:grid-cols-[1.4fr_1fr]">
                <div data-reveal class="min-w-0">
                    <h3 class="mb-3 text-[1.1rem] font-bold text-navy">หลักการและเหตุผล</h3>
                    <?php foreach ($rationale as $p): ?>
                        <p class="mb-4 indent-8 text-muted max-sm:indent-4"><?= e($p) ?></p>
                    <?php endforeach; ?>
                </div>
                <div class="grid min-w-0 content-start gap-5">
                    <div data-reveal class="<?= $card ?> p-6 max-sm:p-5 print:shadow-none">
                        <h3 class="mb-2 text-[1.1rem] font-bold text-navy">วัตถุประสงค์</h3>
                        <ol>
                            <?php foreach ($objectives as $i => $o): ?>
                                <li class="relative py-1.5 pl-10 text-[.94rem]">
                                    <span class="absolute top-2 left-0 grid size-7 place-items-center rounded-full bg-tint text-[.85rem] font-bold text-brand-blue-600"><?= $i + 1 ?></span>
                                    <?= e($o) ?>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    </div>
                    <div data-reveal class="<?= $card ?> p-6 max-sm:p-5 print:shadow-none">
                        <h3 class="mb-2 text-[1.1rem] font-bold text-navy">กลุ่มเป้าหมาย</h3>
                        <ul>
                            <?php foreach ($targets as $t): ?>
                                <li class="flex gap-2 py-1 text-[.94rem]"><?= icon('check', 'mt-[.3em] text-brand-blue') ?><?= e($t) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== 10–11. ตัวชี้วัด & ผลที่คาดว่าจะได้รับ ===== -->
    <section id="kpi" class="py-[88px] max-sm:py-14">
        <div class="wrap">
            <?= section_head('ตัวชี้วัดความสำเร็จ', 'เป้าหมายที่เราวัดผลได้') ?>

            <ul class="grid gap-5 xs:grid-cols-2 lg:grid-cols-4">
                <?php foreach ($kpis as $k): ?>
                    <li data-reveal class="flex flex-col gap-1.5 rounded-[18px] border border-line p-[26px] text-muted max-sm:p-[18px]">
                        <span class="font-display text-[2.4rem] leading-none font-extrabold text-navy max-sm:text-[1.9rem]"><?= e($k['value']) ?></span>
                        <span><?= e($k['label']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>

            <blockquote data-reveal class="mt-10 rounded-3xl bg-tint px-10 py-9 text-center text-[1.1rem] max-sm:px-5 max-sm:py-[26px] max-sm:text-base">
                <div class="flex items-center justify-center gap-10 max-sm:gap-5">
                    <img src="assets/img/logo-cvr-app-vertical.png" width="1570" height="1634"
                         alt="CVR-APP – <?= e($site['full_name']) ?>"
                         class="block h-[200px] w-auto mix-blend-multiply max-sm:h-[120px]">
                    <span class="h-[150px] w-px bg-line max-sm:h-[90px]" aria-hidden="true"></span>
                    <img src="assets/img/logo-novel-cmu.png" width="894" height="947"
                         alt="NOVEL CMU – <?= e($site['org_th']) ?>"
                         class="block h-[200px] w-auto max-sm:h-[120px]">
                </div>
                <p class="mx-auto mt-6 max-w-[820px]"><?= e($expectedOutcome) ?></p>
            </blockquote>
        </div>
    </section>

</main>

<!-- ===== FOOTER ===== -->
<footer id="contact" class="bg-navy pt-12 pb-6 text-[.92rem] text-[#c8d3ee]">
    <div class="wrap grid items-center gap-8 lg:grid-cols-[auto_1fr_auto] lg:gap-12 max-lg:justify-items-center max-lg:text-center">
        <!-- 1. โลโก้ (ทำเป็นสีขาวล้วนด้วย filter) -->
        <a href="#top" class="block shrink-0">
            <img src="assets/img/logo-cvr-app.png" width="1603" height="497"
                 alt="CVR-APP – <?= e($site['full_name']) ?>, <?= e($site['faculty_en']) ?>"
                 class="block h-[72px] w-auto max-w-full brightness-0 invert max-sm:h-[56px]">
        </a>

        <!-- 2. เนื้อหา -->
        <div class="min-w-0 lg:border-l lg:border-white/15 lg:pl-12">
            <p class="mb-1 font-semibold text-white"><?= e($site['org_th']) ?></p>
            <p><?= e($site['org_en']) ?><br><?= e($site['faculty']) ?></p>
        </div>

        <!-- 3. ดาวน์โหลดไฟล์ -->
        <div class="flex flex-col gap-3 max-sm:w-full print:hidden">
            <a href="<?= e($site['pdf']) ?>" target="_blank" rel="noopener"
               class="<?= $btn ?> justify-center bg-white px-6 py-3 whitespace-nowrap text-navy">
                <?= icon('download') ?> ดาวน์โหลดเอกสารโครงการ (PDF)
            </a>
            <a href="<?= e($site['ebook_url']) ?>" target="_blank" rel="noopener"
               class="<?= $btn ?> justify-center px-6 py-3 whitespace-nowrap text-white ring-2 ring-inset ring-white/40 hover:bg-white/10 hover:ring-white">
                <?= icon('doc') ?> E-Book NOVEL CMU
            </a>
        </div>
    </div>
    <!-- 4. ช่องทางติดต่อ LINE Official Account (ข้อมูลอยู่ที่ $lineOAs ใน includes/content.php) -->
    <div class="wrap mt-10 border-t border-white/10 pt-10">
        <div class="mb-7 text-center">
            <h2 class="inline-flex items-center gap-2.5 text-[1.15rem] font-bold text-balance text-white max-sm:flex-col max-sm:gap-2">
                <?= line_badge('size-7') ?> ช่องทางติดต่อ LINE Official Account
            </h2>
            <p class="mt-1.5 text-[.88rem]">สแกน QR Code หรือกดปุ่มเพื่อเพิ่มเพื่อนและสอบถามข้อมูล</p>
        </div>

        <?php /* การ์ดแนวนอน: QR ซ้าย / ข้อมูลขวา จัดกึ่งกลางแนวตั้ง — มือถือเรียงแนวตั้งกึ่งกลาง */ ?>
        <div class="mx-auto grid max-w-[1000px] gap-5 md:grid-cols-2">
            <?php foreach ($lineOAs as $oa):
                $isPurple = $oa['accent'] === 'purple';
                $accentText = $isPurple ? 'text-brand-purple' : 'text-brand-blue-600';
                $accentPill = $isPurple ? 'bg-brand-purple/10' : 'bg-brand-blue-600/10';
                $accentBar  = $isPurple ? 'bg-brand-purple' : 'bg-brand-blue-600';
                $url = 'https://line.me/R/ti/p/' . $oa['id'];
            ?>
                <div class="relative flex items-center gap-6 overflow-hidden rounded-[20px] bg-white p-6 text-muted shadow-[0_12px_30px_rgb(0_0_0/.18)] transition duration-200 hover:-translate-y-1 max-sm:flex-col max-sm:gap-4 max-sm:text-center">
                    <span class="absolute inset-x-0 top-0 h-1 <?= $accentBar ?>" aria-hidden="true"></span>

                    <div class="shrink-0 rounded-[16px] bg-tint p-2.5">
                        <img src="<?= e($oa['qr']) ?>" width="132" height="132" loading="lazy"
                             alt="QR Code สำหรับเพิ่มเพื่อน LINE Official <?= e($oa['tag']) ?> (<?= e($oa['id']) ?>)"
                             class="block size-[132px] rounded-[10px] bg-white p-1.5">
                    </div>

                    <div class="flex min-w-0 flex-col items-start max-sm:items-center">
                        <span class="mb-2 rounded-full px-2.5 py-0.5 text-[.75rem] font-semibold <?= $accentPill ?> <?= $accentText ?>"><?= e($oa['tag']) ?></span>
                        <h3 class="mb-2 text-[1.02rem] leading-snug font-bold text-navy"><?= e($oa['name']) ?></h3>
                        <p class="mb-4 flex items-center gap-1.5 text-[.85rem]">
                            <?= icon('qr', $accentText) ?> Line Official ID: <b class="font-semibold text-navy"><?= e($oa['id']) ?></b>
                        </p>
                        <a href="<?= e($url) ?>" target="_blank" rel="noopener"
                           class="<?= $btn ?> bg-[#06C755] px-4 py-2 text-[.85rem] text-white shadow-[0_6px_16px_rgb(6_199_85/.3)] hover:bg-[#05b34c] print:hidden">
                            <?= line_badge('size-5 rounded-md ring-1 ring-white/60') ?> เพิ่มเพื่อนใน LINE
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <p class="wrap mt-7 border-t border-white/10 pt-[18px] text-center text-[.82rem]">© <?= (int) $site['year'] ?> <?= e($site['faculty']) ?></p>
</footer>

<!-- ===== หน้าต่าง "เข้าสู่ระบบ — Coming Soon" (เปิดจากปุ่มเข้าสู่ระบบใน hero) ===== -->
<dialog id="login-soon" aria-labelledby="login-soon-title"
        class="m-auto w-[min(92vw,460px)] overflow-hidden rounded-[22px] bg-white p-0 text-muted shadow-[0_30px_60px_rgb(15_30_80/.3)] backdrop:bg-navy/55 backdrop:backdrop-blur-sm">
    <div class="h-1.5 bg-brand-grad" aria-hidden="true"></div>
    <div class="relative px-8 pt-9 pb-8 text-center max-sm:px-6">
        <button type="button" data-dialog-close aria-label="ปิด"
                class="absolute top-3 right-3 grid size-9 cursor-pointer place-items-center rounded-full text-muted transition hover:bg-tint hover:text-navy">
            <?= icon('cross') ?>
        </button>

        <img src="assets/img/logo-cvr-app.png" width="1603" height="497"
             alt="CVR-APP – <?= e($site['full_name']) ?>"
             class="mx-auto mb-5 block h-[64px] w-auto max-w-full max-sm:h-[52px]">
        <p class="mb-1 text-[.78rem] font-semibold tracking-[.08em] text-brand-purple uppercase">Coming Soon</p>
        <h2 id="login-soon-title" class="mb-3 text-[1.35rem] font-bold text-navy">เตรียมพบกับระบบเร็ว ๆ นี้</h2>
        <p class="mb-3 leading-relaxed">
            ขณะนี้ระบบอยู่ระหว่างการพัฒนา ท่านสามารถติดตามประกาศการเปิดให้บริการอย่างเป็นทางการผ่านเพจ Facebook
            <a href="<?= e($site['facebook_url']) ?>" target="_blank" rel="noopener"
               class="font-semibold text-brand-blue-600 underline decoration-brand-blue-600/40 underline-offset-[3px] transition hover:text-navy hover:decoration-navy">ศูนย์การเรียนรู้และส่งเสริมสุขภาพทางสัตวแพทย์ภาคเหนือ (NOVEL CMU)</a>
        </p>
        <p class="mb-6 text-[.9rem]">ขออภัยในความไม่สะดวก</p>

        <div class="flex flex-wrap justify-center gap-3">
            <button type="button" data-dialog-close autofocus
                    class="<?= $btnPrimary ?> cursor-pointer px-6 py-2.5 text-[.9rem] max-sm:flex-auto max-sm:justify-center">ตกลง</button>
        </div>
    </div>
</dialog>

<script src="assets/js/app.js?v=6" defer></script>
</body>
</html>
