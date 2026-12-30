<?php
// Ubah daftar ini untuk memperbarui keahlian yang tampil di halaman.
$skills = ['PHP', 'HTML', 'CSS', 'JavaScript', 'Tailwind CSS', 'Figma'];

// Salin satu entri untuk menambah proyek. Gunakan id yang unik.
// Isi link dengan 'preview' untuk dialog, atau masukkan URL proyek.
// Isi featured dengan true agar proyek muncul di kartu unggulan.
// Jika mengubah id proyek yang ditautkan dari Bidang Keahlian,
// sesuaikan juga href kartu tersebut.
$projects = [
    [
        'id' => 'talamau-logistik-cargo',
        'featured' => true,
        'title' => 'Talamau Logistik Cargo',
        'category' => 'Aplikasi Logistik Internasional',
        'techStack' => ['PHP'],
        'image' => 'assets/talamau-rute.png',
        'link' => 'preview',
        'demoUrl' => 'https://cargo-trace-final-project-25qx.vercel.app/',
        'sampleTrackingNumber' => 'CT-202611-TBYKLG',
        'description' => 'Aplikasi pengiriman kargo antarnegara melalui jalur laut Teluk Bayur–Port Klang dan jalur udara Bandara Minangkabau–KLIA Sepang.',
        'details' => [
            [
                'title' => 'Bagian yang saya bangun dengan PHP',
                'text' => 'Saya membangun portal publik untuk melihat layanan kargo laut dan udara serta mencari informasi pengiriman melalui formulir pelacakan resi.',
            ],
            [
                'title' => 'Cara kerja pelacakan resi',
                'text' => 'Pengunjung memasukkan nomor resi atau memilih salah satu resi contoh, lalu menekan Lacak Kargo. Portal menampilkan informasi pengiriman yang sesuai, termasuk rute dan riwayat titik pelacakan.',
            ],
        ],
        'screenshots' => [
            ['src' => 'assets/talamau-pelacakan.png', 'caption' => 'Portal publik untuk pelacakan kargo berdasarkan nomor resi'],
            ['src' => 'assets/talamau-rute.png', 'caption' => 'Rute pengiriman Indonesia–Malaysia melalui jalur laut dan udara'],
        ],
    ],
    [
        'id' => 'yuka-catshop',
        'featured' => true,
        'title' => 'Yuka CatShop',
        'category' => 'Desain UI/UX Situs Web',
        'techStack' => ['Figma'],
        'image' => 'assets/yuka-beranda.png',
        'link' => 'preview',
        'figmaUrl' => 'https://www.figma.com/design/EWVZNYmCsUytQmkSvzcG81/Yuka-CatShop-%7C-Website-UI-UX?node-id=0-1&t=tdHAiEh71iOOxZ74-1',
        'description' => 'Rancangan UI/UX untuk toko kebutuhan kucing yang menggabungkan katalog produk, pemesanan layanan, dan pengelolaan stok.',
        'details' => [
            [
                'title' => 'Bagian yang saya rancang di Figma',
                'text' => 'Saya merancang beranda, katalog dengan informasi ketersediaan produk, formulir pemesanan grooming dan penitipan kucing, serta tampilan pemantauan stok. Rancangan katalog dan pemesanan tersedia dalam versi desktop dan ponsel.',
            ],
            [
                'title' => 'Alur pengguna',
                'text' => 'Pengunjung bisa mengecek ketersediaan produk lewat katalog. Saat ingin memesan layanan, mereka memilih grooming atau penitipan kucing dan melanjutkan ke formulir. Untuk grooming, rancangan juga menunjukkan cara memilih slot waktu.',
            ],
        ],
        'screenshots' => [
            ['src' => 'assets/yuka-beranda.png', 'caption' => 'Beranda dan katalog ketersediaan produk'],
            ['src' => 'assets/yuka-grooming.png', 'caption' => 'Tampilan pemesanan grooming dan penitipan kucing'],
        ],
    ],
    [
        'id' => 'archive',
        'title' => 'Arsip',
        'category' => 'Konsep Web Editorial',
        'techStack' => ['HTML', 'CSS Grid'],
        'image' => 'assets/archive.jpg',
        'link' => 'preview',
        'description' => 'Konsep perpustakaan digital dengan tata letak fleksibel untuk menampilkan buku dan benda koleksi.',
    ],
    [
        'id' => 'nocturne',
        'title' => 'Nocturne',
        'category' => 'Konsep Eksperimen Kreatif',
        'techStack' => ['Canvas API', 'JavaScript'],
        'image' => 'assets/nocturne.jpg',
        'link' => 'preview',
        'description' => 'Eksperimen pemrograman kreatif tentang cara cahaya lembut dan gerak perlahan mengubah suasana sebuah komposisi digital.',
    ],
];

$projectGroups = [
    'featured' => array_filter($projects, static fn ($project) => !empty($project['featured'])),
    'concepts' => array_filter($projects, static fn ($project) => empty($project['featured'])),
];

function escapeHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$siteName = 'BELLO';
$pageTitle = $siteName . ' — Abel Gusvi Pratama';
$pageDescription = 'Portofolio Abel Gusvi Pratama yang menampilkan proyek PHP, pengembangan web, dan desain UI/UX.';
$previewPath = 'assets/beelo-preview.jpg';
$previewAlt = 'Portofolio ' . $siteName . ' dengan potret Abel Gusvi Pratama di depan latar arsitektur.';

// Isi BEELO_SITE_URL dengan URL publik jika hosting memakai proxy atau subfolder.
$siteUrl = rtrim(getenv('BEELO_SITE_URL') ?: '', '/');
$vercelProductionHost = getenv('VERCEL_PROJECT_PRODUCTION_URL');
if ($siteUrl === '' && $vercelProductionHost) {
    $siteUrl = 'https://' . $vercelProductionHost;
}
$host = $_SERVER['HTTP_HOST'] ?? '';
if ($siteUrl === '' && preg_match('/^[a-z0-9.-]+(?::[0-9]+)?$/iD', $host)) {
    $scheme = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http';
    $folder = rtrim(str_replace(DIRECTORY_SEPARATOR, '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/');
    $siteUrl = $scheme . '://' . $host . $folder;
}
$previewUrl = $siteUrl === '' ? $previewPath : $siteUrl . '/' . $previewPath;
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="<?= escapeHtml($pageDescription) ?>">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="id_ID">
  <meta property="og:site_name" content="<?= escapeHtml($siteName) ?>">
  <meta property="og:title" content="<?= escapeHtml($pageTitle) ?>">
  <meta property="og:description" content="<?= escapeHtml($pageDescription) ?>">
  <?php if ($siteUrl !== ''): ?>
    <meta property="og:url" content="<?= escapeHtml($siteUrl . '/') ?>">
  <?php endif; ?>
  <meta property="og:image" content="<?= escapeHtml($previewUrl) ?>">
  <meta property="og:image:type" content="image/jpeg">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:image:alt" content="<?= escapeHtml($previewAlt) ?>">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= escapeHtml($pageTitle) ?>">
  <meta name="twitter:description" content="<?= escapeHtml($pageDescription) ?>">
  <meta name="twitter:image" content="<?= escapeHtml($previewUrl) ?>">
  <meta name="twitter:image:alt" content="<?= escapeHtml($previewAlt) ?>">
  <meta name="theme-color" content="#F4F0E8">
  <title><?= escapeHtml($pageTitle) ?></title>
  <link rel="icon" href="assets/favicon.svg" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4" defer></script>
  <link rel="stylesheet" href="styles.css">
  <script src="script.js" defer></script>
</head>
<body id="top">
  <a class="skip-link" href="#main">Lewati ke konten utama</a>
  <header class="site-header">
    <div class="site-shell header-inner flex items-center justify-between">
      <a class="wordmark" href="#top" aria-label="<?= escapeHtml($siteName) ?>, beranda"><?= escapeHtml($siteName) ?></a>
      <button class="menu-toggle" type="button" aria-label="Buka navigasi" aria-expanded="false" aria-controls="site-navigation">
        <span></span><span></span>
      </button>
      <nav class="site-nav flex items-center" id="site-navigation" aria-label="Navigasi utama">
        <a href="#about">Tentang</a>
        <a href="#projects">Proyek</a>
        <a href="#contact" class="nav-contact">Kontak <span aria-hidden="true">↗</span></a>
      </nav>
    </div>
  </header>

  <main id="main">
    <section class="hero-section site-shell" aria-labelledby="hero-title">
      <div class="hero-frame">
        <!-- Lapisan 1: foto arsitektur dengan nuansa warna hangat. -->
        <div class="hero-atmosphere" aria-hidden="true"></div>
        <p class="hero-kicker eyebrow"><span></span> Portofolio Desain &amp; Web</p>

        <!-- Lapisan 2: tulisan merek berada di belakang potret. -->
        <h1 id="hero-title" class="hero-title"><?= escapeHtml($siteName) ?></h1>

        <!-- Lapisan 3: potret editorial dengan latar transparan. -->
        <img class="hero-portrait" src="assets/beelo-hero.png" alt="Potret editorial Abel Gusvi Pratama mengenakan jaket kulit hitam" fetchpriority="high">

        <div class="hero-scroll">
          <a class="circle-link" href="#disciplines" aria-label="Gulir ke bidang keahlian">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 5v14m-5-5 5 5 5-5"/></svg>
          </a>
          <a class="hero-work-link" href="#projects">Lihat Karya</a>
        </div>
        <p class="hero-credit"><span>Portofolio karya</span>Abel Gusvi Pratama</p>
      </div>
    </section>

    <section class="disciplines" id="disciplines" aria-labelledby="disciplines-title">
      <div class="site-shell">
        <div class="strip-heading">
          <h2 class="eyebrow" id="disciplines-title">Bidang Keahlian</h2>
        </div>
        <div class="discipline-grid grid">
          <div data-assemble-trigger>
            <a class="discipline-card" data-assemble="left" href="#project-talamau-logistik-cargo">
              <img src="assets/development.jpg" alt="" loading="lazy" width="780" height="488">
              <span>Pengembangan Web</span>
            </a>
          </div>
          <div data-assemble-trigger>
            <a class="discipline-card" data-assemble="up" href="#project-yuka-catshop">
              <img src="assets/design.jpg" alt="" loading="lazy" width="780" height="488">
              <span>Desain UI/UX</span>
            </a>
          </div>
          <div data-assemble-trigger>
            <a class="discipline-card" data-assemble="right" href="#project-nocturne">
              <img src="assets/experiments.jpg" alt="" loading="lazy" width="780" height="488">
              <span>Eksperimen</span>
            </a>
          </div>
        </div>
        <div class="skills" data-assemble-trigger>
          <div class="skills-inner" data-assemble="up">
            <h3 class="eyebrow" id="skills-title">Teknologi &amp; Alat</h3>
            <ul class="skills-list" aria-labelledby="skills-title">
              <?php foreach ($skills as $skill): ?>
                <li><?= escapeHtml($skill) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <section class="about-section site-shell" id="about" aria-labelledby="about-title">
      <div class="about-frame" data-assemble-trigger>
        <div class="about-copy" data-assemble="left-wide">
          <p class="eyebrow">Tentang Abel</p>
          <h2 class="editorial-title" id="about-title">Perancang<br> Digital</h2>
          <div class="about-rule" aria-hidden="true"></div>
          <p>Saya Abel Gusvi Pratama, pengembang web yang berfokus pada aplikasi PHP dan desain antarmuka di Figma. Saya tertarik merancang alur yang mudah diikuti, dari melacak pengiriman hingga memesan layanan.</p>
        </div>
        <div class="about-visual" data-assemble="right-wide">
          <img src="assets/abel-tentang.jpg" alt="Abel Gusvi Pratama berdiri di samping pilar" loading="lazy" width="960" height="1280">
        </div>
      </div>
    </section>

    <section class="projects-section site-shell" id="projects" aria-labelledby="projects-title">
      <div data-assemble-trigger>
        <div class="projects-heading" data-assemble="up">
          <h2 class="editorial-title" id="projects-title">Karya Pilihan</h2>
        </div>
      </div>
      <?php if ($projects === []): ?>
        <p>Belum ada proyek yang ditampilkan.</p>
      <?php else: ?>
        <div id="project-grid">
          <?php foreach ($projectGroups as $group => $entries): ?>
            <?php if ($entries === []) continue; ?>
            <?php $isFeatured = $group === 'featured'; ?>
            <?php if (!$isFeatured): ?>
              <section class="project-concepts" aria-labelledby="concepts-title">
                <div class="project-concepts-heading">
                  <h3 id="concepts-title" class="eyebrow">Konsep &amp; Eksperimen</h3>
                </div>
            <?php endif; ?>
            <div class="project-grid project-grid--<?= $group ?>">
              <?php foreach (array_values($entries) as $index => $project): ?>
                <?php
                $isPreview = $project['link'] === 'preview';
                $screenshots = $project['screenshots'] ?? [];
                $direction = $isFeatured ? ($index % 2 === 0 ? 'left-soft' : 'right-soft') : 'up';
                $demoUrl = $project['demoUrl'] ?? '';
                $figmaUrl = $project['figmaUrl'] ?? '';
                $actionUrl = $demoUrl ?: ($figmaUrl ?: ($isPreview ? '' : $project['link']));
                $actionLabel = $demoUrl ? 'Coba Demo' : ($figmaUrl ? 'Lihat Figma' : 'Buka Proyek');
                ?>
                <article class="project-card<?= $isFeatured ? ' project-card--featured' : '' ?>" id="project-<?= escapeHtml($project['id']) ?>" data-assemble-trigger
                  <?php if ($isPreview): ?>
                    data-description="<?= escapeHtml($project['description']) ?>"
                    data-details="<?= escapeHtml(json_encode($project['details'] ?? [], JSON_THROW_ON_ERROR)) ?>"
                    data-screenshots="<?= escapeHtml(json_encode($screenshots, JSON_THROW_ON_ERROR)) ?>"
                    data-demo-url="<?= escapeHtml($demoUrl) ?>"
                    data-sample-tracking-number="<?= escapeHtml($project['sampleTrackingNumber'] ?? '') ?>"
                    data-figma-url="<?= escapeHtml($figmaUrl) ?>"
                  <?php endif; ?>
                >
                  <div data-assemble="<?= $direction ?>">
                    <?php if ($isFeatured): ?>
                      <div class="project-feature-cover">
                        <img src="<?= escapeHtml($project['image']) ?>" alt="" loading="lazy" decoding="async">
                      </div>
                      <div class="project-feature-body">
                        <div class="project-feature-meta">
                          <p class="project-category eyebrow"><?= escapeHtml($project['category']) ?></p>
                          <p class="project-stack"><?= escapeHtml(implode(' · ', $project['techStack'])) ?></p>
                        </div>
                        <h3 class="project-title"><?= escapeHtml($project['title']) ?></h3>
                        <p class="project-summary"><?= escapeHtml($project['description']) ?></p>
                        <div class="project-feature-actions">
                          <?php if ($actionUrl !== ''): ?>
                            <a class="project-action" href="<?= escapeHtml($actionUrl) ?>" target="_blank" rel="noopener noreferrer">
                              <?= escapeHtml($actionLabel) ?> <span aria-hidden="true">↗</span>
                            </a>
                          <?php endif; ?>
                          <?php if ($isPreview): ?>
                            <button class="project-detail" type="button" aria-haspopup="dialog" data-project-preview
                              aria-label="Lihat detail <?= escapeHtml($project['title']) ?>">Lihat Detail</button>
                          <?php endif; ?>
                        </div>
                      </div>
                    <?php else: ?>
                      <?php if ($isPreview): ?>
                        <button class="project-link" type="button" aria-haspopup="dialog" data-project-preview>
                      <?php else: ?>
                        <a class="project-link" href="<?= escapeHtml($project['link']) ?>">
                      <?php endif; ?>
                          <img src="<?= escapeHtml($project['image']) ?>" alt="" loading="lazy" decoding="async" width="720" height="405">
                          <span class="project-overlay">
                            <span>
                              <span class="project-title"><?= escapeHtml($project['title']) ?></span>
                              <span class="project-stack"><?= escapeHtml(implode(' · ', $project['techStack'])) ?></span>
                            </span>
                            <span class="project-icon" aria-hidden="true">↗</span>
                          </span>
                      <?php if ($isPreview): ?>
                        </button>
                      <?php else: ?>
                        </a>
                      <?php endif; ?>
                      <p class="project-category eyebrow"><?= escapeHtml($project['category']) ?></p>
                    <?php endif; ?>
                  </div>
                </article>
              <?php endforeach; ?>
            </div>
            <?php if (!$isFeatured): ?>
              </section>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>
  </main>

  <footer id="contact" class="site-footer" data-assemble-trigger>
    <div class="site-shell" data-assemble="up">
      <div class="footer-main">
        <div>
          <p class="eyebrow">Kontak</p>
          <h2 class="editorial-title">Mari Bicara.</h2>
        </div>
        <nav aria-label="Tautan media sosial" class="social-links">
          <a href="https://github.com/abelgusvi26" target="_blank" rel="noopener noreferrer">GitHub <span aria-hidden="true">↗</span></a>
          <a href="https://www.instagram.com/abelgusvipratamaa/" target="_blank" rel="noopener noreferrer">Instagram <span aria-hidden="true">↗</span></a>
        </nav>
      </div>
      <div class="footer-base">
        <p>© <?= date('Y') ?> Abel Gusvi Pratama</p>
        <a href="#top">Kembali ke atas <span aria-hidden="true">↑</span></a>
      </div>
    </div>
  </footer>

  <dialog class="project-dialog" id="project-dialog" aria-labelledby="dialog-title">
    <div class="dialog-content">
      <form method="dialog">
        <button class="circle-link dialog-close" type="submit" aria-label="Tutup detail proyek">×</button>
      </form>
      <img id="dialog-image" alt="" width="720" height="480">
      <div class="dialog-copy">
        <p class="eyebrow" id="dialog-category"></p>
        <h2 class="editorial-title" id="dialog-title"></h2>
        <p id="dialog-description"></p>
        <p class="eyebrow" id="dialog-stack"></p>
        <div class="dialog-details" id="dialog-details" hidden></div>
        <a class="dialog-project-link" id="dialog-project-link" target="_blank" rel="noopener noreferrer" hidden><span id="dialog-project-link-label"></span> <span aria-hidden="true">↗</span></a>
        <p class="dialog-sample" id="dialog-sample" hidden>Nomor resi contoh <code></code></p>
        <div class="dialog-screenshots" id="dialog-screenshots" hidden></div>
      </div>
    </div>
  </dialog>
</body>
</html>
