<?php
/**
 * LOPAL KAZAKHSTAN (lopal.kz) — Static & Hybrid HTML Builder + Rollback Engine
 * Генерирует чистые статические HTML-страницы для 100% скорости и SEO
 */

require_once __DIR__ . '/config.php';

/**
 * Полная пересборка всех динамических узлов сайта
 */
function lopal_rebuild_all(): array {
    $results = [];
    $results['news_page'] = lopal_build_news_page();
    $results['products_page'] = lopal_build_products_page();
    $results['dealers'] = lopal_build_dealers();
    $results['sitemap'] = lopal_build_sitemap();
    return $results;
}

/**
 * Генерация страницы Новостей (news.html)
 */
function lopal_build_news_page(): bool {
    $newsList = lopal_read_json('news');
    $settings = lopal_read_json('settings');

    $company = htmlspecialchars($settings['company_name'] ?? 'ТОО «Topmaq oil» (TOPMAQ OIL)', ENT_QUOTES, 'UTF-8');
    $address = htmlspecialchars($settings['address'] ?? 'Казахстан, г. Алматы, ул. Сокпакбаева, 67а', ENT_QUOTES, 'UTF-8');
    $phoneMain = htmlspecialchars($settings['phone_main'] ?? '+7 (707) 523-65-25', ENT_QUOTES, 'UTF-8');
    $phoneMainHref = htmlspecialchars($settings['phone_main_href'] ?? '+77075236525', ENT_QUOTES, 'UTF-8');
    $phoneService = !empty($settings['phone_service']) ? htmlspecialchars($settings['phone_service'], ENT_QUOTES, 'UTF-8') : '';
    $phoneServiceHref = (!empty($settings['phone_service_href']) && $settings['phone_service_href'] !== '+') ? htmlspecialchars($settings['phone_service_href'], ENT_QUOTES, 'UTF-8') : '';
    $email = htmlspecialchars($settings['email'] ?? 'info@lopal.kz', ENT_QUOTES, 'UTF-8');
    $insta = htmlspecialchars($settings['instagram'] ?? '@lopal.kz', ENT_QUOTES, 'UTF-8');
    $instaUrl = htmlspecialchars($settings['instagram_url'] ?? 'https://instagram.com/lopal.kz', ENT_QUOTES, 'UTF-8');
    $wa = htmlspecialchars($settings['whatsapp'] ?? '77075236525', ENT_QUOTES, 'UTF-8');

        $phoneHtml = '<div>📞 <strong>Телефон:</strong> <a href="tel:' . $phoneMainHref . '" style="color:var(--topmaq-gold);">' . $phoneMain . '</a>';
    if (!empty($phoneService) && !empty($phoneServiceHref)) {
        $phoneHtml .= ', <a href="tel:' . $phoneServiceHref . '" style="color:var(--topmaq-gold);">' . $phoneService . '</a>';
    }
    $phoneHtml .= '</div>';

    $cardsHtml = '';
    foreach ($newsList as $idx => $item) {
        if (isset($item['published']) && !$item['published']) {
            continue;
        }
        $id = htmlspecialchars($item['id'] ?? ('news-' . $idx), ENT_QUOTES, 'UTF-8');
        $cat = htmlspecialchars($item['category'] ?? 'corporate', ENT_QUOTES, 'UTF-8');
        $catLabel = htmlspecialchars($item['category_label'] ?? 'Новости LOPAL', ENT_QUOTES, 'UTF-8');
        $badge = htmlspecialchars($item['badge'] ?? 'НОВОСТИ', ENT_QUOTES, 'UTF-8');
        $date = htmlspecialchars($item['date'] ?? date('d.m.Y'), ENT_QUOTES, 'UTF-8');
        $title = htmlspecialchars($item['title'] ?? '', ENT_QUOTES, 'UTF-8');
        $summary = htmlspecialchars($item['summary'] ?? '', ENT_QUOTES, 'UTF-8');
        $img = htmlspecialchars($item['image'] ?? 'assets/branding/topmaq-hero-dark.jpg', ENT_QUOTES, 'UTF-8');

        $badgeClass = 'badge-sq';
        if ($cat === 'nev') $badgeClass = 'badge-nev';
        elseif ($cat === 'dealers') $badgeClass = 'badge-gf7';
        elseif ($cat === 'corporate') $badgeClass = 'badge-oem';

        $cardsHtml .= <<<HTML
          <article class="product-card news-item-card" data-category="{$cat}" data-news-id="{$id}">
            <div class="product-card-top" style="height: 220px; padding: 0; overflow: hidden; background: #0F172A;">
              <div class="product-badges" style="top: 14px; left: 14px; z-index: 2;">
                <span class="badge-tag {$badgeClass}">{$badge}</span>
              </div>
              <img class="product-card-thumb" src="{$img}" alt="{$title}" style="width: 100%; height: 100%; max-height: none; object-fit: cover; transition: transform 0.35s ease;">
            </div>
            <div class="product-card-body">
              <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-bottom: 6px;">
                <span class="product-category-title" style="margin-bottom: 0;">{$catLabel}</span>
                <span style="font-size: 12px; font-weight: 600; color: var(--ink-muted);">📅 {$date}</span>
              </div>
              <h3 class="product-name" style="font-size: 18px; line-height: 1.35; margin-bottom: 10px;">{$title}</h3>
              <p class="product-desc" style="margin-bottom: 18px;">{$summary}</p>
              <div class="product-card-footer">
                <button class="btn-card-details" type="button" data-read-news="{$id}" style="background:none;border:none;cursor:pointer;padding:0;font:inherit;font-weight:700;color:var(--lopal-green);">Читать полностью →</button>
                <a class="btn-card-order" href="service-points.html" data-open-dealers>Где купить</a>
              </div>
            </div>
          </article>

HTML;
    }

    $newsJsonEncoded = json_encode(array_values($newsList), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $navUlHtml = lopal_render_nav_ul('news.html');

    $html = <<<HTML
<!DOCTYPE html>
<html lang="ru" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="color-scheme" content="light">
  <meta name="theme-color" content="#FFFFFF">
  <title>Новости компании и отрасли — LOPAL Казахстан | {$company}</title>
  <meta name="description" content="Официальные новости представительства LOPAL в Казахстане ({$company}): поступление новых линеек моторных масел API SQ / ILSAC GF-7, жидкости для гибридов NEV, расширение дилерской сети и СТО.">
  <link rel="icon" type="image/png" sizes="32x32" href="assets/favicon-32.png">
  <link rel="icon" type="image/png" sizes="192x192" href="assets/favicon-192.png">
  <link rel="apple-touch-icon" sizes="180x180" href="assets/apple-touch-icon.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/styles.css?v=21">

  <!-- SEO, OpenGraph & Schema.org -->
  <meta name="robots" content="index, follow">
  <meta name="geo.region" content="KZ-ALA">
  <meta name="geo.placename" content="Алматы, Казахстан">
  <link rel="canonical" href="https://lopal.kz/news.html">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="ru_KZ">
  <meta property="og:site_name" content="LOPAL Казахстан · {$company}">
  <meta property="og:title" content="Новости LOPAL в Казахстане — {$company}">
  <meta property="og:description" content="Свежие новости официального дистрибьютора LOPAL в РК: новинки продукции, допуски автопроизводителей и развитие дилерской сети.">
  <meta property="og:url" content="https://lopal.kz/news.html">
  <meta property="og:image" content="https://lopal.kz/assets/branding/topmaq-hero-dark.jpg">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Новости LOPAL в Казахстане — {$company}">
  <meta name="twitter:description" content="Свежие новости официального дистрибьютора LOPAL в РК: новинки продукции, допуски автопроизводителей и развитие дилерской сети.">
  <meta name="twitter:image" content="https://lopal.kz/assets/branding/topmaq-hero-dark.jpg">
  <script type="application/ld+json">{"@context": "https://schema.org", "@type": "AutoPartsStore", "name": "LOPAL Казахстан — {$company}", "description": "Официальный эксклюзивный дистрибьютор смазочных материалов, моторных и трансмиссионных масел Jiangsu Lopal New Material Tech. Co., Ltd. в Республике Казахстан.", "url": "https://lopal.kz/", "logo": "https://lopal.kz/assets/branding/lopal-logo.png", "image": "https://lopal.kz/assets/branding/topmaq-hero-dark.jpg", "telephone": "+7-707-523-65-25", "email": "{$email}", "address": {"@type": "PostalAddress", "streetAddress": "ул. Сокпакбаева, 67а", "addressLocality": "Алматы", "addressCountry": "KZ"}, "geo": {"@type": "GeoCoordinates", "latitude": 43.2685, "longitude": 76.9125}, "openingHoursSpecification": [{"@type": "OpeningHoursSpecification", "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"], "opens": "09:00", "closes": "18:00"}], "sameAs": ["{$instaUrl}"]}</script>
</head>
<body>

  <header class="site-header" id="siteHeader">
    <div class="container header-inner">
      
      <a href="index.html" class="brand-combo" aria-label="Lopal Kazakhstan — На главную">
        <img class="brand-lopal-img" src="assets/branding/lopal-logo.png" alt="Lopal Tech 龙蟠科技" height="34">
        <span class="brand-divider"></span>
        <img class="brand-topmaq-img brand-topmaq-dark" src="assets/branding/topmaq-logo-dark.jpg" alt="ТОО Topmaq oil" height="32">
      </a>

      <nav class="site-nav" id="siteNav" aria-label="Главное меню">
{$navUlHtml}
      </nav>

      <div class="header-actions">
        <div class="lang-switch" id="langSwitch" title="Тілді таңдау / Выбор языка">
          <span class="lang-btn is-active">RU</span>
          <span class="lang-sep">|</span>
          <a href="kz/news.html" class="lang-btn" title="Қазақша нұсқа (KZ)">KZ</a>
        </div>
        <button class="nav-toggle" id="navToggle" type="button" aria-label="Открыть меню">
          <span></span><span></span><span></span>
        </button>
      </div>

    </div>
  </header>

  <main id="main">

    <section class="section" style="padding-top: 28px; padding-bottom: 56px;">
      <div class="container">
        
        <div class="section-head" style="margin-bottom: 28px;">
          <span class="kicker kicker-gold">Пресс-центр официального представительства</span>
          <h1 class="section-title">Новости LOPAL в Казахстане</h1>
          <p class="section-subtitle">
            Актуальные события ТОО «Topmaq oil» и корпорации Jiangsu Lopal New Material Tech. Co., Ltd.: поступление новых партий на склад в Алматы, 
            обзоры стандартов <strong>API SQ / ILSAC GF-7</strong>, решения для гибридов <strong>NEV</strong> и развитие сети партнерских ПЗМ.
          </p>
        </div>

        <!-- Фильтры категорий новостей -->
        <div class="category-tabs">
          <button class="cat-tab-btn is-active" data-cat="all" type="button">Все публикации</button>
          <button class="cat-tab-btn" data-cat="products" type="button">Продукция и стандарты</button>
          <button class="cat-tab-btn" data-cat="nev" type="button">Гибриды и EV (NEV)</button>
          <button class="cat-tab-btn" data-cat="dealers" type="button">Дилерская сеть КЗ</button>
          <button class="cat-tab-btn" data-cat="corporate" type="button">Технологии и OEM</button>
        </div>

        <!-- Сетка новостей -->
        <div class="products-grid" id="productsContainer">
{$cardsHtml}
        </div>

        <div id="productsEmptyState" style="display: none; text-align: center; padding: 60px 20px;">
          <h3>В выбранной категории пока нет публикаций</h3>
          <p style="color: var(--ink-secondary);">Выберите «Все публикации», чтобы просмотреть все материалы.</p>
        </div>

      </div>
    </section>

  </main>

  <!-- Модальное окно чтения полной новости -->
  <div id="newsArticleModal" class="news-modal-overlay" style="display: none;" aria-hidden="true">
    <div class="news-modal-window">
      <div class="selector-modal-header" style="border-bottom: 1px solid var(--border-light); background: #FFFFFF; padding: 16px 24px;">
        <div style="display: flex; align-items: center; gap: 10px;">
          <span id="newsModalBadge" class="badge-tag badge-sq">НОВОСТИ</span>
          <span id="newsModalDate" style="font-size: 13px; font-weight: 600; color: var(--ink-muted);"></span>
        </div>
        <button type="button" id="closeNewsModalBtn" class="selector-modal-close" aria-label="Закрыть" style="background:none; border:none; font-size:20px; cursor:pointer; color:var(--ink-primary); line-height:1;">✕</button>
      </div>
      <div style="padding: 28px 32px; overflow-y: auto; background: #FFFFFF;">
        <div id="newsModalImgWrap" style="margin-bottom: 22px; border-radius: 14px; overflow: hidden; max-height: 380px; background: #0F172A;">
          <img id="newsModalImg" src="" alt="" style="width: 100%; height: 100%; max-height: 380px; object-fit: cover; display: block;">
        </div>
        <h2 id="newsModalTitle" style="font-size: clamp(20px, 2.4vw, 24px); font-weight: 800; color: var(--ink-primary); margin-bottom: 16px; line-height: 1.35;"></h2>
        <div id="newsModalBody" style="font-size: 15.5px; line-height: 1.75; color: var(--ink-secondary); white-space: pre-line; margin-bottom: 28px;"></div>
        <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px; padding-top: 20px; border-top: 1px solid var(--border-light);">
          <a href="products.html" class="btn btn-primary btn-sm">Перейти в каталог продукции</a>
          <a href="https://wa.me/{$wa}?text=Здравствуйте,%20вопрос%20по%20продукции%20Lopal" target="_blank" rel="noopener" class="btn btn-outline btn-sm">Связаться в WhatsApp</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Подвал сайта -->
  <footer class="site-footer">
    <div class="container">
      <div class="footer-top">
        <div>
          <div class="brand-combo" style="margin-bottom: 16px;">
            <img class="brand-lopal-img" src="assets/branding/lopal-logo-white.png" alt="Lopal" height="34">
            <span class="brand-divider"></span>
            <img class="brand-topmaq-img brand-topmaq-dark" src="assets/branding/topmaq-logo-dark.jpg" alt="ТОО Topmaq oil" height="30">
          </div>
          <p class="footer-desc">
            {$company} — официальный дистрибьютор и генеральный представитель Jiangsu Lopal New Material Tech. Co., Ltd. в Республике Казахстан.
          </p>
          <div style="font-size: 13.5px; color: #CBD5E1; line-height: 1.8;">
            <div>🏢 <strong>Юр. лицо:</strong> {$company}</div>
            <div>📍 <strong>Адрес:</strong> {$address}</div>
            {$phoneHtml}
            <div>✉️ <strong>Email:</strong> <a href="mailto:{$email}" style="color:var(--topmaq-gold);">{$email}</a></div>
            <div>📸 <strong>Instagram:</strong> <a href="{$instaUrl}" target="_blank" rel="noopener" style="color:#38BDF8;">{$insta}</a></div>
          </div>
        </div>

        <div class="footer-col">
          <h4>Продукция</h4>
          <ul class="footer-links">
            <li><a href="products.html">Легковые масла API SQ / SP</a></li>
            <li><a href="products.html">Линейка для гибридов (NEV)</a></li>
            <li><a href="products.html">Редукторные жидкости EV</a></li>
            <li><a href="products.html">Дизельные масла CK-4</a></li>
            <li><a href="products.html">Трансмиссионные жидкости</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Разделы</h4>
          <ul class="footer-links">
            <li><a href="selector.html">Подбор масла онлайн</a></li>
            <li><a href="technologies.html">Технологии и R&D</a></li>
            <li><a href="certificates.html">Сертификаты и допуски</a></li>
            <li><a href="service-points.html">Точки продаж и СТО</a></li>
            <li><a href="news.html">Новости компании</a></li>
            <li><a href="partners.html">Партнёрам и дилерам</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Прямой контакт</h4>
          <p style="font-size: 13px; margin-bottom: 14px; color: #94A3B8;">
            Запросите оптовый прайс-лист или консультацию технического специалиста.
          </p>
          <a href="https://wa.me/{$wa}?text=Здравствуйте,%20интересует%20продукция%20Lopal" target="_blank" rel="noopener" class="btn btn-primary btn-sm" style="width: 100%; margin-bottom: 10px;">
            Написать в WhatsApp
          </a>
        </div>
      </div>

      <div class="footer-bottom">
        <div>© 2026 Lopal Kazakhstan · {$company}. Все права защищены.</div>
        <div class="footer-developer">
          Разработано в <a href="https://nuvix.link/" target="_blank" rel="noopener">AI-Studio-NUVIX</a>
        </div>
        <div style="display: flex; gap: 20px;">
          <a href="news.html">Новости</a>
          <a href="contacts.html">Контакты</a>
          <a href="partners.html">Сотрудничество</a>
          <a href="selector.html">Lopal Oil Selector</a>
        </div>
      </div>
    </div>
  </footer>

  <script id="lopalNewsData" type="application/json">{$newsJsonEncoded}</script>
  <script src="js/main.js?v=20"></script>
  <script>
  (function(){
    var dataEl = document.getElementById('lopalNewsData');
    var modal = document.getElementById('newsArticleModal');
    var closeBtn = document.getElementById('closeNewsModalBtn');
    if (!dataEl || !modal) return;
    var items = [];
    try { items = JSON.parse(dataEl.textContent || '[]'); } catch(e){}

    function openNews(id) {
      var art = items.find(function(x){ return x.id === id; });
      if (!art) return;
      document.getElementById('newsModalBadge').textContent = art.badge || art.category_label || 'НОВОСТИ';
      document.getElementById('newsModalDate').textContent = '📅 ' + (art.date || '');
      document.getElementById('newsModalTitle').textContent = art.title || '';
      document.getElementById('newsModalBody').textContent = art.content || art.summary || '';
      var imgEl = document.getElementById('newsModalImg');
      if (art.image) {
        imgEl.src = art.image;
        imgEl.alt = art.title || '';
        document.getElementById('newsModalImgWrap').style.display = 'block';
      } else {
        document.getElementById('newsModalImgWrap').style.display = 'none';
      }
      modal.style.display = 'flex';
      setTimeout(function() {
        modal.classList.add('is-active');
        modal.setAttribute('aria-hidden', 'false');
      }, 10);
      document.body.style.overflow = 'hidden';
    }

    function closeNews() {
      modal.classList.remove('is-active');
      modal.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
      setTimeout(function() {
        if (!modal.classList.contains('is-active')) {
          modal.style.display = 'none';
        }
      }, 250);
    }

    document.addEventListener('click', function(e){
      var btn = e.target.closest('[data-read-news]');
      if (btn) {
        e.preventDefault();
        openNews(btn.getAttribute('data-read-news'));
      } else if (e.target === modal || e.target === closeBtn) {
        closeNews();
      }
    });
    document.addEventListener('keydown', function(e){
      if (e.key === 'Escape' && modal.classList.contains('is-active')) closeNews();
    });
  })();
  </script>
</body>
</html>
HTML;

    return file_put_contents(LOPAL_ROOT_DIR . '/news.html', $html, LOCK_EX) !== false;
}

/**
 * Пересборка каталога товаров в products.html (с сохранением всей верстки страницы)
 */
function lopal_render_product_cards_html(array $products, bool $isKz = false): string {
    $prefix = $isKz ? '../' : '';
    $buyLabel = $isKz ? 'Қайдан сатып алу' : 'Где купить';
    $defaultDetailBtn = $isKz ? 'Толығырақ →' : 'Подробное описание →';
    $pdfLabel = $isKz ? '📄 PDF' : '📄 PDF';
    $catMapKz = [
        'passengers' => 'Жеңіл автокөліктер',
        'nev' => 'Электрокарлар мен гибридтер (NEV)',
        'commercial' => 'Коммерциялық көлік',
        'fluids' => 'Трансмиссия және техсұйықтықтар',
    ];

    $cardsHtml = "\n";
    foreach ($products as $idx => $p) {
        $cat = htmlspecialchars($p['category'] ?? 'passengers', ENT_QUOTES, 'UTF-8');
        $rawCatTitle = $isKz ? ($catMapKz[$p['category'] ?? 'passengers'] ?? ($p['category_title'] ?? '')) : ($p['category_title'] ?? 'Легковые автомобили');
        $catTitle = htmlspecialchars($rawCatTitle, ENT_QUOTES, 'UTF-8');
        $name = htmlspecialchars($p['name'] ?? '', ENT_QUOTES, 'UTF-8');

        $galleryItems = [];
        if (!empty($p['images']) && is_array($p['images'])) {
            foreach ($p['images'] as $im) {
                $im = trim((string)$im);
                if ($im !== '') $galleryItems[] = ['type' => 'image', 'src' => $prefix . ltrim($im, '/')];
            }
        }
        if (empty($galleryItems)) {
            $fallback = trim((string)($p['image'] ?? 'assets/products/lopal-1-advance-esf-fe-plus-0w20.jpg'));
            $galleryItems[] = ['type' => 'image', 'src' => $prefix . ltrim($fallback, '/')];
        }

        $rawPdfs = [];
        if (!empty($p['pdfs']) && is_array($p['pdfs'])) {
            foreach ($p['pdfs'] as $pd) {
                if (is_array($pd) && !empty($pd['url'])) {
                    $rawPdfs[] = [
                        'url' => trim((string)$pd['url']),
                        'name' => trim((string)($pd['name'] ?? basename((string)$pd['url']))),
                        'thumb' => trim((string)($pd['thumb'] ?? '')),
                    ];
                }
            }
        } elseif (!empty($p['pdf_url'])) {
            $rawPdfs[] = [
                'url' => trim((string)$p['pdf_url']),
                'name' => trim((string)($p['pdf_name'] ?? basename((string)$p['pdf_url']))),
                'thumb' => trim((string)($p['pdf_thumb'] ?? '')),
            ];
        }

        foreach ($rawPdfs as $pd) {
            $galleryItems[] = [
                'type' => 'pdf',
                'src' => $pd['thumb'] !== '' ? ($prefix . ltrim($pd['thumb'], '/')) : '',
                'pdfUrl' => $prefix . ltrim($pd['url'], '/'),
                'name' => $pd['name'],
            ];
        }

        $mainImg = htmlspecialchars($galleryItems[0]['src'], ENT_QUOTES, 'UTF-8');
        $galleryJson = htmlspecialchars(json_encode($galleryItems, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');

        $galleryControlsHtml = '';
        $cardThumbsHtml = '';
        if (count($galleryItems) > 1) {
            $totalCnt = count($galleryItems);
            $galleryControlsHtml = <<<HTML
              <button type="button" class="prod-gal-btn prod-gal-prev" data-gal-prev aria-label="Предыдущее">‹</button>
              <button type="button" class="prod-gal-btn prod-gal-next" data-gal-next aria-label="Следующее">›</button>
              <span class="prod-gal-count" data-gal-count>1 / {$totalCnt}</span>
              <div class="prod-gal-pdf-bar" data-gal-pdf-bar style="display:none;">
                <span class="prod-gal-pdf-name" data-gal-pdf-name></span>
                <a class="prod-gal-pdf-btn" data-gal-pdf-link href="#" target="_blank" rel="noopener">Открыть / скачать PDF ↗</a>
              </div>
HTML;
            $thumbsParts = [];
            foreach ($galleryItems as $gi => $gItem) {
                $act = $gi === 0 ? ' is-active' : '';
                if ($gItem['type'] === 'pdf') {
                    $tTitle = htmlspecialchars($gItem['name'], ENT_QUOTES, 'UTF-8');
                    $inner = $gItem['src'] !== ''
                        ? '<img src="' . htmlspecialchars($gItem['src'], ENT_QUOTES, 'UTF-8') . '" alt="' . $tTitle . '">'
                        : '<span class="prod-thumb-pdf-fallback">📄</span>';
                    $thumbsParts[] = "<button type=\"button\" class=\"prod-card-thumb-btn is-pdf{$act}\" data-gal-dot=\"{$gi}\" title=\"{$tTitle}\">{$inner}<span class=\"prod-thumb-pdf-tag\">PDF</span></button>";
                } else {
                    $tSrc = htmlspecialchars($gItem['src'], ENT_QUOTES, 'UTF-8');
                    $thumbsParts[] = "<button type=\"button\" class=\"prod-card-thumb-btn{$act}\" data-gal-dot=\"{$gi}\" title=\"Фото " . ($gi + 1) . "\"><img src=\"{$tSrc}\" alt=\"\"></button>";
                }
            }
            $cardThumbsHtml = "\n            <div class=\"prod-card-thumbs\">" . implode('', $thumbsParts) . "</div>";
        }

        $desc = htmlspecialchars($p['description'] ?? '', ENT_QUOTES, 'UTF-8');
        $detailUrl = htmlspecialchars($p['detail_url'] ?? 'products.html', ENT_QUOTES, 'UTF-8');
        $detailBtn = htmlspecialchars($isKz ? $defaultDetailBtn : ($p['detail_btn_text'] ?? $defaultDetailBtn), ENT_QUOTES, 'UTF-8');

        $pdfBtnHtml = '';
        if (!empty($rawPdfs)) {
            $pdfHref = htmlspecialchars($prefix . ltrim($rawPdfs[0]['url'], '/'), ENT_QUOTES, 'UTF-8');
            $pdfTitle = htmlspecialchars($rawPdfs[0]['name'], ENT_QUOTES, 'UTF-8');
            $pdfCountSuffix = count($rawPdfs) > 1 ? (' (' . count($rawPdfs) . ')') : '';
            $pdfBtnHtml = "\n                <a class=\"btn-card-pdf\" href=\"{$pdfHref}\" target=\"_blank\" rel=\"noopener\" title=\"{$pdfTitle}\">{$pdfLabel}{$pdfCountSuffix}</a>";
        }

        $badgesHtml = '';
        if (!empty($p['badges']) && is_array($p['badges'])) {
            foreach ($p['badges'] as $b) {
                $bClass = htmlspecialchars($b['class'] ?? 'badge-sq', ENT_QUOTES, 'UTF-8');
                $bText = htmlspecialchars($b['text'] ?? '', ENT_QUOTES, 'UTF-8');
                $badgesHtml .= "                <span class=\"badge-tag {$bClass}\">{$bText}</span>\n";
            }
        }

        $specsHtml = '';
        if (!empty($p['specs']) && is_array($p['specs'])) {
            foreach ($p['specs'] as $s) {
                $sText = htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
                $specsHtml .= "                <span class=\"spec-pill\">{$sText}</span>\n";
            }
        }

        $num = $idx + 1;
        $cardsHtml .= <<<HTML
          <!-- {$num}. {$name} -->
          <article class="product-card" data-category="{$cat}">
            <div class="product-card-top" data-gallery="{$galleryJson}" data-gallery-idx="0" data-gallery-title="{$name}">
              <div class="product-badges">
{$badgesHtml}              </div>
              <img class="product-card-thumb" src="{$mainImg}" alt="{$name}" data-gallery-open title="Нажмите для увеличения">
{$galleryControlsHtml}
            </div>{$cardThumbsHtml}
            <div class="product-card-body">
              <div class="product-category-title">{$catTitle}</div>
              <h3 class="product-name">{$name}</h3>
              <div class="product-specs-list">
{$specsHtml}              </div>
              <p class="product-desc">
                {$desc}
              </p>
              <div class="product-card-footer">
                <a class="btn-card-details" href="{$detailUrl}">{$detailBtn}</a>{$pdfBtnHtml}
                <a class="btn-card-order" href="service-points.html" data-open-dealers>{$buyLabel}</a>
              </div>
            </div>
          </article>

HTML;
    }
    return $cardsHtml;
}

function lopal_build_products_page(): bool {
    $products = lopal_read_json('products');
    if (empty($products)) {
        return false;
    }
    $ok = false;
    $pattern = '/(<div class="products-grid" id="productsContainer">)([\s\S]*?)(<\/div>\s*<div id="productsEmptyState")/';

    // 1. RU products.html
    $prodFile = LOPAL_ROOT_DIR . '/products.html';
    if (file_exists($prodFile)) {
        $raw = file_get_contents($prodFile);
        $cardsRu = lopal_render_product_cards_html($products, false);
        if (preg_match($pattern, $raw)) {
            $updated = preg_replace_callback($pattern, function($m) use ($cardsRu) {
                return $m[1] . $cardsRu . "        " . $m[3];
            }, $raw, 1);
            $ok = file_put_contents($prodFile, $updated, LOCK_EX) !== false;
        }
    }

    // 2. KZ kz/products.html
    $prodFileKz = LOPAL_ROOT_DIR . '/kz/products.html';
    if (file_exists($prodFileKz)) {
        $rawKz = file_get_contents($prodFileKz);
        $cardsKz = lopal_render_product_cards_html($products, true);
        if (preg_match($pattern, $rawKz)) {
            $updatedKz = preg_replace_callback($pattern, function($m) use ($cardsKz) {
                return $m[1] . $cardsKz . "        " . $m[3];
            }, $rawKz, 1);
            file_put_contents($prodFileKz, $updatedKz, LOCK_EX);
        }
    }

    return $ok;
}

function lopal_render_dc_cards_html(array $items, bool $isKz = false): string {
    $prefix = $isKz ? '../' : '';
    $askLabel = $isKz ? 'Баға мен TDS сұрату' : 'Запросить цену и TDS';
    $pdfLabel = '📄 PDF';
    $out = "\n";

    foreach ($items as $p) {
        $name = htmlspecialchars((string)($p['name'] ?? ''), ENT_QUOTES, 'UTF-8');
        $isImm = (($p['series'] ?? 'cold_plate') === 'immersion');
        $typeClass = $isImm ? 'dc-prod-type is-immersion' : 'dc-prod-type';
        $badge = htmlspecialchars((string)($isKz ? ($p['badge_kz'] ?? $p['badge_ru'] ?? '') : ($p['badge_ru'] ?? '')), ENT_QUOTES, 'UTF-8');
        $sub = htmlspecialchars((string)($isKz ? ($p['subtitle_kz'] ?? $p['subtitle_ru'] ?? '') : ($p['subtitle_ru'] ?? '')), ENT_QUOTES, 'UTF-8');
        $bullets = $isKz ? ($p['bullets_kz'] ?? $p['bullets_ru'] ?? []) : ($p['bullets_ru'] ?? []);

        $galleryItems = [];
        if (!empty($p['images']) && is_array($p['images'])) {
            foreach ($p['images'] as $im) {
                $im = trim((string)$im);
                if ($im !== '') $galleryItems[] = ['type' => 'image', 'src' => $prefix . ltrim($im, '/')];
            }
        }
        if (empty($galleryItems)) {
            $fb = trim((string)($p['image'] ?? 'assets/datacenter/d4082.png'));
            $galleryItems[] = ['type' => 'image', 'src' => $prefix . ltrim($fb, '/')];
        }

        $rawPdfs = [];
        if (!empty($p['pdfs']) && is_array($p['pdfs'])) {
            foreach ($p['pdfs'] as $pd) {
                if (is_array($pd) && !empty($pd['url'])) {
                    $rawPdfs[] = [
                        'url' => trim((string)$pd['url']),
                        'name' => trim((string)($pd['name'] ?? basename((string)$pd['url']))),
                        'thumb' => trim((string)($pd['thumb'] ?? '')),
                    ];
                }
            }
        }
        foreach ($rawPdfs as $pd) {
            $galleryItems[] = [
                'type' => 'pdf',
                'src' => $pd['thumb'] !== '' ? ($prefix . ltrim($pd['thumb'], '/')) : '',
                'pdfUrl' => $prefix . ltrim($pd['url'], '/'),
                'name' => $pd['name'],
            ];
        }

        $mainImg = htmlspecialchars($galleryItems[0]['src'], ENT_QUOTES, 'UTF-8');
        $galleryJson = htmlspecialchars(json_encode($galleryItems, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');

        $controlsHtml = '';
        $thumbsHtml = '';
        if (count($galleryItems) > 1) {
            $tot = count($galleryItems);
            $controlsHtml = <<<HTML
              <button type="button" class="prod-gal-btn prod-gal-prev" data-gal-prev aria-label="Предыдущее">‹</button>
              <button type="button" class="prod-gal-btn prod-gal-next" data-gal-next aria-label="Следующее">›</button>
              <span class="prod-gal-count" data-gal-count>1 / {$tot}</span>
              <div class="prod-gal-pdf-bar" data-gal-pdf-bar style="display:none;">
                <span class="prod-gal-pdf-name" data-gal-pdf-name></span>
                <a class="prod-gal-pdf-btn" data-gal-pdf-link href="#" target="_blank" rel="noopener">Открыть / скачать PDF ↗</a>
              </div>
HTML;
            $tParts = [];
            foreach ($galleryItems as $gi => $gItem) {
                $act = $gi === 0 ? ' is-active' : '';
                if ($gItem['type'] === 'pdf') {
                    $tTitle = htmlspecialchars($gItem['name'], ENT_QUOTES, 'UTF-8');
                    $inner = $gItem['src'] !== ''
                        ? '<img src="' . htmlspecialchars($gItem['src'], ENT_QUOTES, 'UTF-8') . '" alt="' . $tTitle . '">'
                        : '<span class="prod-thumb-pdf-fallback">📄</span>';
                    $tParts[] = "<button type=\"button\" class=\"prod-card-thumb-btn is-pdf{$act}\" data-gal-dot=\"{$gi}\" title=\"{$tTitle}\">{$inner}<span class=\"prod-thumb-pdf-tag\">PDF</span></button>";
                } else {
                    $tSrc = htmlspecialchars($gItem['src'], ENT_QUOTES, 'UTF-8');
                    $tParts[] = "<button type=\"button\" class=\"prod-card-thumb-btn{$act}\" data-gal-dot=\"{$gi}\" title=\"Фото " . ($gi + 1) . "\"><img src=\"{$tSrc}\" alt=\"\"></button>";
                }
            }
            $thumbsHtml = "\n            <div class=\"prod-card-thumbs\">" . implode('', $tParts) . "</div>";
        }

        $bulletsHtml = '';
        foreach ($bullets as $b) {
            $bulletsHtml .= "                <li>" . htmlspecialchars((string)$b, ENT_QUOTES, 'UTF-8') . "</li>\n";
        }

        $pdfBtnHtml = '';
        if (!empty($rawPdfs)) {
            $pHref = htmlspecialchars($prefix . ltrim($rawPdfs[0]['url'], '/'), ENT_QUOTES, 'UTF-8');
            $pTitle = htmlspecialchars($rawPdfs[0]['name'], ENT_QUOTES, 'UTF-8');
            $cntSuf = count($rawPdfs) > 1 ? (' (' . count($rawPdfs) . ')') : '';
            $pdfBtnHtml = "\n                <a href=\"{$pHref}\" target=\"_blank\" rel=\"noopener\" class=\"btn-card-pdf\" title=\"{$pTitle}\">{$pdfLabel}{$cntSuf}</a>";
        }

        $waText = rawurlencode(($isKz ? 'Сәлеметсіз бе, ' : 'Здравствуйте, интересует ') . ($p['name'] ?? '') . ($isKz ? ' бойынша баға мен TDS сұраймын' : ' для ЦОД'));
        $out .= <<<HTML
          <article class="dc-prod-card">
            <div class="dc-prod-visual" style="position:relative;" data-gallery="{$galleryJson}" data-gallery-idx="0" data-gallery-title="{$name}">
              <img class="product-card-thumb" src="{$mainImg}" alt="{$name}" data-gallery-open title="Нажмите для увеличения">
{$controlsHtml}
            </div>{$thumbsHtml}
            <div class="dc-prod-body">
              <span class="{$typeClass}">{$badge}</span>
              <h3>{$name}</h3>
              <p class="dc-prod-sub">{$sub}</p>
              <ul class="dc-prod-list">
{$bulletsHtml}              </ul>
              <div class="dc-prod-actions">
                <a href="https://wa.me/77075236525?text={$waText}" target="_blank" rel="noopener" class="btn btn-primary btn-sm">{$askLabel}</a>{$pdfBtnHtml}
              </div>
            </div>
          </article>

HTML;
    }
    return $out;
}

function lopal_build_datacenter_pages(): bool {
    $all = lopal_read_json('datacenter');
    if (empty($all)) return false;
    $cold = array_values(array_filter($all, fn($x) => ($x['series'] ?? 'cold_plate') !== 'immersion'));
    $imm = array_values(array_filter($all, fn($x) => ($x['series'] ?? '') === 'immersion'));

    $ok = false;
    foreach ([['datacenter.html', false], ['kz/datacenter.html', true]] as [$rel, $isKz]) {
        $path = LOPAL_ROOT_DIR . '/' . $rel;
        if (!file_exists($path)) continue;
        $raw = file_get_contents($path);
        $coldHtml = lopal_render_dc_cards_html($cold, $isKz);
        $immHtml = lopal_render_dc_cards_html($imm, $isKz);

        $pCold = '/(<!-- DC_COLDPLATE_START -->)([\s\S]*?)(<!-- DC_COLDPLATE_END -->)/';
        $pImm = '/(<!-- DC_IMMERSION_START -->)([\s\S]*?)(<!-- DC_IMMERSION_END -->)/';
        if (preg_match($pCold, $raw)) {
            $raw = preg_replace_callback($pCold, fn($m) => $m[1] . $coldHtml . "        " . $m[3], $raw, 1);
        }
        if (preg_match($pImm, $raw)) {
            $raw = preg_replace_callback($pImm, fn($m) => $m[1] . $immHtml . "        " . $m[3], $raw, 1);
        }
        $raw = preg_replace('/styles\.css\?v=\d+/', 'styles.css?v=37', $raw);
        $raw = preg_replace('/main\.js\?v=\d+/', 'main.js?v=27', $raw);
        if (file_put_contents($path, $raw, LOCK_EX) !== false) $ok = true;
    }
    return $ok;
}

/**
 * Обновление точек продаж (DEALERS_DATA в js/main.js и карточек в service-points.html)
 */
function lopal_extract_dealer_city(array $d): string {
    if (!empty($d['city'])) return trim($d['city']);
    $addr = $d['address'] ?? '';
    if (mb_stripos($addr, 'Алматы') !== false) return 'г. Алматы';
    if (mb_stripos($addr, 'Астана') !== false) return 'г. Астана';
    if (mb_stripos($addr, 'Шымкент') !== false) return 'г. Шымкент';
    if (mb_stripos($addr, 'Актау') !== false) return 'г. Актау';
    if (mb_stripos($addr, 'Талдыкорган') !== false) return 'г. Талдыкорган';
    if (mb_stripos($addr, 'Алтай') !== false) return 'г. Алтай (ВКО)';
    if (mb_stripos($addr, 'Арысь') !== false) return 'г. Арысь (Туркестанская обл.)';
    if (preg_match('/г\.\s*([А-Яа-яЁёA-Za-z\-]+)/u', $addr, $m)) {
        return 'г. ' . $m[1];
    }
    return 'Другие регионы';
}

function lopal_plural_points(int $n): string {
    $mod10 = $n % 10;
    $mod100 = $n % 100;
    if ($mod10 === 1 && $mod100 !== 11) return $n . ' точка';
    if ($mod10 >= 2 && $mod10 <= 4 && ($mod100 < 10 || $mod100 >= 20)) return $n . ' точки';
    return $n . ' точек';
}

function lopal_build_dealers(): bool {
    $dealers = lopal_read_json('dealers');
    if (empty($dealers)) return false;

    // 1. Обновляем DEALERS_DATA в js/main.js
    $jsFile = LOPAL_ROOT_DIR . '/js/main.js';
    if (file_exists($jsFile)) {
        $jsContent = file_get_contents($jsFile);
        $dealersJson = json_encode(array_values($dealers), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
        $pattern = '/var DEALERS_DATA = \[[\s\S]*?\];/';
        if (preg_match($pattern, $jsContent)) {
            $jsUpdated = preg_replace_callback($pattern, function() use ($dealersJson) {
                return "var DEALERS_DATA = " . $dealersJson . ";";
            }, $jsContent, 1);
            file_put_contents($jsFile, $jsUpdated, LOCK_EX);
        }
    }

    // 2. Обновляем сгруппированную по городам сетку карточек в service-points.html
    $spFile = LOPAL_ROOT_DIR . '/service-points.html';
    if (file_exists($spFile)) {
        $spContent = file_get_contents($spFile);
        $grouped = [];
        foreach ($dealers as $d) {
            $city = lopal_extract_dealer_city($d);
            if (!isset($grouped[$city])) $grouped[$city] = [];
            $grouped[$city][] = $d;
        }

        $sectionsHtml = "\n";
        foreach ($grouped as $city => $cityDealers) {
            $cityEsc = htmlspecialchars($city, ENT_QUOTES, 'UTF-8');
            $countLabel = lopal_plural_points(count($cityDealers));
            $sectionsHtml .= <<<HTML
          <div class="dealer-city-section" data-city-section="{$cityEsc}" style="margin-bottom: 42px;">
            <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; margin-bottom: 18px; padding-bottom: 12px; border-bottom: 2px solid var(--border-subtle);">
              <h3 style="font-size: 20px; font-weight: 800; color: var(--ink-primary); margin: 0; display:flex; align-items:center; gap:10px;">
                <span style="display:inline-flex; align-items:center; justify-content:center; width:34px; height:34px; border-radius:10px; background:rgba(0,132,61,0.1); color:var(--lopal-green); font-size:17px;">📍</span>
                <span>{$cityEsc}</span>
                <span style="font-size: 12.5px; font-weight: 700; background: var(--bg-secondary); color: var(--lopal-green); padding: 3px 11px; border-radius: 99px; border: 1px solid rgba(0,132,61,0.25);">{$countLabel}</span>
              </h3>
              <button type="button" data-zoom-city="{$cityEsc}" style="background:var(--bg-secondary); border:1px solid var(--border-medium); color:var(--ink-primary); border-radius:99px; padding:6px 14px; font-size:12.5px; font-weight:700; cursor:pointer;">Показать город на карте ↑</button>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(340px, 1fr)); gap: 24px;">

HTML;
            foreach ($cityDealers as $d) {
                $id = htmlspecialchars($d['id'] ?? '', ENT_QUOTES, 'UTF-8');
                $name = htmlspecialchars($d['name'] ?? '', ENT_QUOTES, 'UTF-8');
                $addr = htmlspecialchars($d['address'] ?? '', ENT_QUOTES, 'UTF-8');
                $phone = htmlspecialchars($d['phone'] ?? '', ENT_QUOTES, 'UTF-8');
                $phoneHref = htmlspecialchars($d['phoneHref'] ?? '', ENT_QUOTES, 'UTF-8');
                $badge = htmlspecialchars($d['badge'] ?? 'Точка продаж', ENT_QUOTES, 'UTF-8');
                $hqStyle = !empty($d['isHq']) ? 'border: 2px solid var(--topmaq-gold);' : '';

                $sectionsHtml .= <<<HTML
              <div class="tech-highlight-card" data-dealer-card="{$id}" style="{$hqStyle}">
                <h4 style="font-size: 17px; font-weight: 700; color: var(--ink-primary); margin-bottom: 8px;">{$name}</h4>
                <p style="font-size: 13.5px; color: var(--ink-secondary); margin-bottom: 12px;">📍 {$addr}</p>
                <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;flex-wrap:wrap;">
                  <span class="spec-pill" style="color:var(--lopal-green);">{$badge}</span>
                  <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                    <a href="tel:{$phoneHref}" style="font-size: 13.5px; font-weight: 600; color: var(--topmaq-gold);">📞 {$phone}</a>
                    <button type="button" data-focus-dealer="{$id}" style="background:rgba(0,132,61,0.08);border:1px solid rgba(0,132,61,0.25);color:var(--lopal-green);border-radius:99px;padding:3px 10px;font-size:12px;font-weight:700;cursor:pointer;">На карте ↑</button>
                  </div>
                </div>
              </div>

HTML;
            }
            $sectionsHtml .= "            </div>\n          </div>\n\n";
        }

        $patternSp = '/(<div id="dealersListContainer">)([\s\S]*?)(<\/div><!-- \/dealersListContainer -->)/';
        if (preg_match($patternSp, $spContent)) {
            $spUpdated = preg_replace_callback($patternSp, function($m) use ($sectionsHtml) {
                return $m[1] . $sectionsHtml . "        " . $m[3];
            }, $spContent, 1);
            file_put_contents($spFile, $spUpdated, LOCK_EX);
        }
    }

    return true;
}

/**
 * Обновление глобальных контактов во всех HTML-файлах при изменении settings.json
 */
function lopal_apply_global_settings(array $oldSettings, array $newSettings): int {
    $company = htmlspecialchars($newSettings['company_name'] ?? 'ТОО «Topmaq oil» (TOPMAQ OIL)', ENT_QUOTES, 'UTF-8');
    $address = htmlspecialchars($newSettings['address'] ?? 'Казахстан, г. Алматы, ул. Сокпакбаева, 67а', ENT_QUOTES, 'UTF-8');
    $phoneMain = htmlspecialchars($newSettings['phone_main'] ?? '+7 (707) 523-65-25', ENT_QUOTES, 'UTF-8');
    $phoneMainHref = htmlspecialchars($newSettings['phone_main_href'] ?? '+77075236525', ENT_QUOTES, 'UTF-8');
    $phoneService = htmlspecialchars($newSettings['phone_service'] ?? '', ENT_QUOTES, 'UTF-8');
    $phoneServiceHref = htmlspecialchars($newSettings['phone_service_href'] ?? '', ENT_QUOTES, 'UTF-8');
    $email = htmlspecialchars($newSettings['email'] ?? 'info@lopal.kz', ENT_QUOTES, 'UTF-8');
    $whatsapp = preg_replace('/\D+/', '', $newSettings['whatsapp'] ?? '77075236525');
    $insta = htmlspecialchars($newSettings['instagram'] ?? '@lopal.kz', ENT_QUOTES, 'UTF-8');
    $instaUrl = htmlspecialchars($newSettings['instagram_url'] ?? 'https://instagram.com/lopal.kz', ENT_QUOTES, 'UTF-8');
    $schedWeekdays = htmlspecialchars($newSettings['schedule_weekdays'] ?? '09:00 — 18:00', ENT_QUOTES, 'UTF-8');
    $schedSat = htmlspecialchars($newSettings['schedule_sat'] ?? 'Выходной', ENT_QUOTES, 'UTF-8');
    $schedSun = htmlspecialchars($newSettings['schedule_sun'] ?? 'Выходной', ENT_QUOTES, 'UTF-8');

    $phoneHtml = '<div>📞 <strong>Телефон:</strong> <a href="tel:' . $phoneMainHref . '" style="color:var(--topmaq-gold);">' . $phoneMain . '</a>';
    if (!empty($phoneService) && $phoneServiceHref !== '+' && $phoneServiceHref !== '') {
        $phoneHtml .= ', <a href="tel:' . $phoneServiceHref . '" style="color:var(--topmaq-gold);">' . $phoneService . '</a>';
    }
    $phoneHtml .= '</div>';

    $footerBlock = <<<HTML
<div style="font-size: 13.5px; color: #CBD5E1; line-height: 1.8;">
            <div>🏢 <strong>Юр. лицо:</strong> {$company}</div>
            <div>📍 <strong>Адрес:</strong> {$address}</div>
            {$phoneHtml}
            <div>✉️ <strong>Email:</strong> <a href="mailto:{$email}" style="color:var(--topmaq-gold);">{$email}</a></div>
            <div>📸 <strong>Instagram:</strong> <a href="{$instaUrl}" target="_blank" rel="noopener" style="color:#38BDF8;">{$insta}</a></div>
          </div>
HTML;

    $htmlFiles = glob(LOPAL_ROOT_DIR . '/*.html');
    $updatedCount = 0;

    foreach ($htmlFiles as $file) {
        $content = file_get_contents($file);
        $orig = $content;
        $fname = basename($file);

        // 1. Блок контактов в подвале
        $patternFb = '/<div style="font-size: 13\.5px; color: #CBD5E1; line-height: 1\.8;">[\s\S]*?<\/div>(?=\s*<\/div>\s*<div class="footer-col">)/';
        if (preg_match($patternFb, $content)) {
            $content = preg_replace($patternFb, $footerBlock, $content, 1);
        }

        // 2. Описание компании в подвале
        $patternDesc = '/<p class="footer-desc">\s*.*? — официальный дистрибьютор и генеральный представитель Jiangsu Lopal New Material Tech\. Co\., Ltd\. в Республике Казахстан\.\s*<\/p>/';
        $content = preg_replace(
            $patternDesc,
            "<p class=\"footer-desc\">\n            {$company} — официальный дистрибьютор и генеральный представитель Jiangsu Lopal New Material Tech. Co., Ltd. в Республике Казахстан.\n          </p>",
            $content
        );

        // 3. Копирайт в подвале
        $patternCopy = '/© 2026 Lopal Kazakhstan · .*?\. Все права защищены\./';
        $content = preg_replace($patternCopy, "© 2026 Lopal Kazakhstan · {$company}. Все права защищены.", $content);

        // 4. Ссылки на WhatsApp
        if (!empty($whatsapp)) {
            $content = preg_replace('/wa\.me\/7\d{10}/', 'wa.me/' . $whatsapp, $content);
        }

        // 5. Специальные карточки на странице контактов (contacts.html)
        if ($fname === 'contacts.html') {
            $content = preg_replace(
                '/(<h3>Юридическое лицо<\/h3>\s*<p style="[^"]*font-weight: 700;[^"]*">)(.*?)(<\/p>)/',
                '${1}' . $company . '${3}',
                $content
            );
            $content = preg_replace(
                '/(<h3>Адрес офиса и склада<\/h3>\s*<p style="[^"]*font-weight: 700;[^"]*">)(.*?)(<\/p>)/',
                '${1}' . $address . '${3}',
                $content
            );
            $content = preg_replace(
                '/<a href="mailto:[^"]*" style="[^"]*">✉️ [^<]*<\/a>/',
                '<a href="mailto:' . $email . '" style="font-size: 15px; font-weight: 700; color: var(--topmaq-gold);">✉️ ' . $email . '</a>',
                $content
            );

            // Обновление графика работы на странице contacts.html
            $schedUl = '<ul style="font-size: 14px; line-height: 2; color: var(--ink-secondary);">' . "\n" .
                       '                <li>🕒 <strong>Понедельник — Пятница:</strong> ' . $schedWeekdays . '</li>' . "\n" .
                       '                <li>🕒 <strong>Суббота:</strong> ' . $schedSat . '</li>' . "\n" .
                       '                <li>⛔ <strong>Воскресенье:</strong> ' . $schedSun . '</li>' . "\n" .
                       '              </ul>';
            $content = preg_replace(
                '/<h4 style="font-size: 16px; font-weight: 700; margin-bottom: 12px; color: var\(--ink-primary\);">График работы склада и офиса:<\/h4>\s*<ul[\s\S]*?<\/ul>/',
                '<h4 style="font-size: 16px; font-weight: 700; margin-bottom: 12px; color: var(--ink-primary);">График работы склада и офиса:</h4>' . "\n              " . $schedUl,
                $content
            );
        }

        // Обновление режима работы сервиса на service-points.html
        if ($fname === 'service-points.html') {
            $satSunText = ($schedSat === 'Выходной' && $schedSun === 'Выходной') ? ' (Сб–Вс: Выходной)' : " (Сб: {$schedSat}, Вс: {$schedSun})";
            $content = preg_replace(
                '/<div>🕒 <strong>Режим работы:<\/strong>[^<]*<\/div>/',
                "<div>🕒 <strong>Режим работы:</strong> Пн–Пт: {$schedWeekdays}{$satSunText}</div>",
                $content
            );
        }

        // 6. Микроразметка Schema.org JSON-LD
        $content = preg_replace('/"email":\s*"[^"]*"/', '"email": "' . $email . '"', $content);
        $content = preg_replace('/"streetAddress":\s*"[^"]*"/', '"streetAddress": "' . $address . '"', $content);
        $content = preg_replace('/"telephone":\s*"[^"]*"/', '"telephone": "' . $phoneMain . '"', $content);
        if ($schedSat === 'Выходной') {
            $content = str_replace(
                '"dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"]',
                '"dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"]',
                $content
            );
        } else {
            $content = str_replace(
                '"dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"]',
                '"dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"]',
                $content
            );
        }

        if ($content !== $orig) {
            file_put_contents($file, $content, LOCK_EX);
            $updatedCount++;
        }
    }

    return $updatedCount;
}

/**
 * Генерация актуального sitemap.xml
 */
function lopal_build_sitemap(): bool {
    $today = date('Y-m-d');
    $htmlFiles = glob(LOPAL_ROOT_DIR . '/*.html');
    $urls = [];
    foreach ($htmlFiles as $f) {
        $base = basename($f);
        if ($base === 'readme.html') continue;
        $loc = ($base === 'index.html') ? 'https://lopal.kz/' : 'https://lopal.kz/' . $base;
        $priority = ($base === 'index.html') ? '1.0' : (in_array($base, ['products.html', 'selector.html', 'news.html', 'service-points.html', 'contacts.html']) ? '0.9' : '0.8');
        $urls[] = "  <url>\n    <loc>{$loc}</loc>\n    <lastmod>{$today}</lastmod>\n    <changefreq>weekly</changefreq>\n    <priority>{$priority}</priority>\n  </url>";
    }
    $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n" . implode("\n", $urls) . "\n</urlset>\n";
    return file_put_contents(LOPAL_ROOT_DIR . '/sitemap.xml', $xml, LOCK_EX) !== false;
}

/**
 * 100% ОТКАТ САЙТА К ИСХОДНОМУ СОСТОЯНИЮ (initial_snapshot — до внедрения CMS)
 */
function lopal_rollback_to_initial(): array {
    $snapDir = LOPAL_BACKUPS_DIR . '/initial_snapshot';
    if (!is_dir($snapDir)) {
        return ['ok' => false, 'error' => 'Папка initial_snapshot не найдена'];
    }
    $restored = 0;
    foreach (glob($snapDir . '/*.html') as $f) {
        if (@copy($f, LOPAL_ROOT_DIR . '/' . basename($f))) {
            $restored++;
        }
    }
    if (file_exists($snapDir . '/css/styles.css')) {
        @copy($snapDir . '/css/styles.css', LOPAL_ROOT_DIR . '/css/styles.css');
    }
    if (file_exists($snapDir . '/js/main.js')) {
        @copy($snapDir . '/js/main.js', LOPAL_ROOT_DIR . '/js/main.js');
    }
    if (file_exists($snapDir . '/sitemap.xml')) {
        @copy($snapDir . '/sitemap.xml', LOPAL_ROOT_DIR . '/sitemap.xml');
    }
    // Если news.html не было в исходном снимке — удаляем его для чистоты отката
    if (!file_exists($snapDir . '/news.html') && file_exists(LOPAL_ROOT_DIR . '/news.html')) {
        @unlink(LOPAL_ROOT_DIR . '/news.html');
    }
    return ['ok' => true, 'restored_files' => $restored, 'message' => 'Сайт полностью возвращен в исходное состояние до внедрения CMS.'];
}

/**
 * Восстановление данных из конкретного снимка snap_YYYYMMDD_HHMMSS и пересборка
 */
function lopal_restore_data_snapshot(string $snapName): array {
    $snapName = basename($snapName);
    $dir = LOPAL_BACKUPS_DIR . '/' . $snapName;
    if (!is_dir($dir)) {
        return ['ok' => false, 'error' => 'Снимок не найден: ' . $snapName];
    }
    foreach (['settings', 'news', 'products', 'dealers', 'menu'] as $name) {
        if (file_exists($dir . '/' . $name . '.json')) {
            @copy($dir . '/' . $name . '.json', LOPAL_DATA_DIR . '/' . $name . '.json');
        }
    }
    lopal_rebuild_all();
    return ['ok' => true, 'snapshot' => $snapName];
}

/**
 * Получение структуры главного меню сайта
 */
function lopal_get_menu(): array {
    $menu = lopal_read_json('menu');
    if (!empty($menu) && is_array($menu)) {
        return $menu;
    }
    return [
        ['id' => 'nav-home', 'title' => 'Главная', 'url' => 'index.html', 'visible' => true],
        ['id' => 'nav-products', 'title' => 'Каталог', 'url' => 'products.html', 'visible' => true],
        ['id' => 'nav-selector', 'title' => 'Подбор масла', 'url' => 'selector.html', 'visible' => true],
        ['id' => 'nav-tech', 'title' => 'Технологии', 'url' => 'technologies.html', 'visible' => true],
        ['id' => 'nav-certs', 'title' => 'Допуски OEM', 'url' => 'certificates.html', 'visible' => true],
        ['id' => 'nav-dealers', 'title' => 'Точки продаж', 'url' => 'service-points.html', 'visible' => true],
        ['id' => 'nav-news', 'title' => 'Новости', 'url' => 'news.html', 'visible' => true],
        ['id' => 'nav-partners', 'title' => 'Партнёрам', 'url' => 'partners.html', 'visible' => true],
        ['id' => 'nav-contacts', 'title' => 'Контакты', 'url' => 'contacts.html', 'visible' => true],
    ];
}

/**
 * Генерация HTML-списка <ul> для верхнего меню сайта
 */
function lopal_render_nav_ul(string $activePage = ''): string {
    $menu = lopal_get_menu();
    $lines = ["        <ul>"];
    foreach ($menu as $item) {
        if (isset($item['visible']) && !$item['visible']) {
            continue;
        }
        $url = htmlspecialchars($item['url'] ?? 'index.html', ENT_QUOTES, 'UTF-8');
        $title = htmlspecialchars($item['title'] ?? 'Раздел', ENT_QUOTES, 'UTF-8');
        $activeAttr = ($activePage !== '' && basename($url) === basename($activePage)) ? ' class="is-active"' : '';
        $lines[] = "          <li><a href=\"{$url}\"{$activeAttr}>{$title}</a></li>";
    }
    $lines[] = "        </ul>";
    return implode("\n", $lines);
}

/**
 * Сквозное обновление главного меню шапки во всех HTML-страницах сайта
 */
function lopal_apply_global_menu(): int {
    $htmlFiles = glob(LOPAL_ROOT_DIR . '/*.html') ?: [];
    $updatedCount = 0;

    foreach ($htmlFiles as $file) {
        $fname = basename($file);
        if ($fname === 'readme.html') continue;
        $content = file_get_contents($file);
        $orig = $content;

        $navUl = lopal_render_nav_ul($fname);
        $newNav = "<nav class=\"site-nav\" id=\"siteNav\" aria-label=\"Главное меню\">\n{$navUl}\n      </nav>";

        $pattern = '/<nav\s+class="site-nav"\s+id="siteNav"[^>]*>\s*<ul>[\s\S]*?<\/ul>\s*<\/nav>/i';
        if (preg_match($pattern, $content)) {
            $content = preg_replace($pattern, $newNav, $content, 1);
        }

        if ($content !== $orig) {
            file_put_contents($file, $content, LOCK_EX);
            $updatedCount++;
        }
    }
    return $updatedCount;
}

/**
 * Резервное копирование отдельной HTML-страницы перед визуальным редактированием
 */
function lopal_backup_page_file(string $filename, string $reason = 'visual_edit'): string {
    $raw = str_replace('\\', '/', trim($filename));
    if (strpos($raw, 'kz/') === 0) {
        $b = basename(substr($raw, 3));
        $relPath = 'kz/' . $b;
        $safeSlug = 'kz__' . preg_replace('/[^a-zA-Z0-9._-]/', '', $b);
    } else {
        $b = basename($raw);
        $relPath = $b;
        $safeSlug = preg_replace('/[^a-zA-Z0-9._-]/', '', $b);
    }
    $src = LOPAL_ROOT_DIR . '/' . $relPath;
    if (!file_exists($src)) return '';

    $pagesBackupDir = LOPAL_BACKUPS_DIR . '/pages';
    if (!is_dir($pagesBackupDir)) {
        @mkdir($pagesBackupDir, 0755, true);
    }

    $stamp = date('Ymd_His') . '_' . $safeSlug;
    $dest = $pagesBackupDir . '/' . $stamp;
    @copy($src, $dest);

    // Храним последние 50 бэкапов страниц
    $files = glob($pagesBackupDir . '/*') ?: [];
    if (count($files) > 50) {
        sort($files);
        $toDel = array_slice($files, 0, count($files) - 50);
        foreach ($toDel as $f) @unlink($f);
    }
    return basename($dest);
}

/**
 * Создание новой страницы сайта с фирменной шапкой, подвалом и стартовыми секциями
 */
function lopal_create_new_page(string $slug, string $title, string $subtitle = '', string $kicker = 'Официальное представительство LOPAL в РК', bool $addToMenu = true, string $menuTitle = ''): array {
    $slug = strtolower(trim($slug));
    $slug = preg_replace('/\.html$/i', '', $slug);
    $slug = preg_replace('/[^a-z0-9\-]/', '-', $slug);
    $slug = trim(preg_replace('/-+/', '-', $slug), '-');

    if ($slug === '' || in_array($slug, ['admin', 'api', 'cms', 'css', 'js', 'assets'])) {
        return ['ok' => false, 'error' => 'Укажите корректное имя файла на латинице (например: promo, agro, faq)'];
    }

    $filename = $slug . '.html';
    $filepath = LOPAL_ROOT_DIR . '/' . $filename;
    if (file_exists($filepath)) {
        return ['ok' => false, 'error' => 'Страница ' . $filename . ' уже существует. Выберите другое имя или отредактируйте существующую страницу.'];
    }

    $settings = lopal_read_json('settings');
    $company = htmlspecialchars($settings['company_name'] ?? 'ТОО «Topmaq oil» (TOPMAQ OIL)', ENT_QUOTES, 'UTF-8');
    $address = htmlspecialchars($settings['address'] ?? 'Казахстан, г. Алматы, ул. Сокпакбаева, 67а', ENT_QUOTES, 'UTF-8');
    $phoneMain = htmlspecialchars($settings['phone_main'] ?? '+7 (707) 523-65-25', ENT_QUOTES, 'UTF-8');
    $phoneMainHref = htmlspecialchars($settings['phone_main_href'] ?? '+77075236525', ENT_QUOTES, 'UTF-8');
    $email = htmlspecialchars($settings['email'] ?? 'info@lopal.kz', ENT_QUOTES, 'UTF-8');
    $insta = htmlspecialchars($settings['instagram'] ?? '@lopal.kz', ENT_QUOTES, 'UTF-8');
    $instaUrl = htmlspecialchars($settings['instagram_url'] ?? 'https://instagram.com/lopal.kz', ENT_QUOTES, 'UTF-8');
    $wa = preg_replace('/\D+/', '', $settings['whatsapp'] ?? '77075236525');

    $titleEsc = htmlspecialchars($title !== '' ? $title : 'Новый раздел LOPAL', ENT_QUOTES, 'UTF-8');
    $subEsc = htmlspecialchars($subtitle !== '' ? $subtitle : 'Официальная продукция и технические решения Jiangsu Lopal New Material Tech. Co., Ltd. в Республике Казахстан от эксклюзивного дистрибьютора ' . ($settings['company_name'] ?? 'ТОО «Topmaq oil»'), ENT_QUOTES, 'UTF-8');
    $kickerEsc = htmlspecialchars($kicker !== '' ? $kicker : 'Официальное представительство LOPAL в РК', ENT_QUOTES, 'UTF-8');

    if ($addToMenu) {
        $menu = lopal_get_menu();
        $mLabel = trim($menuTitle) !== '' ? trim($menuTitle) : $title;
        $menu[] = [
            'id' => 'nav-' . $slug,
            'title' => $mLabel,
            'url' => $filename,
            'visible' => true
        ];
        lopal_write_json('menu', $menu, 'add_menu_' . $slug);
    }

    $navUlHtml = lopal_render_nav_ul($filename);

    $html = <<<HTML
<!DOCTYPE html>
<html lang="ru" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="color-scheme" content="light">
  <meta name="theme-color" content="#FFFFFF">
  <title>{$titleEsc} — LOPAL Казахстан | {$company}</title>
  <meta name="description" content="{$subEsc}">
  <link rel="icon" type="image/png" sizes="32x32" href="assets/favicon-32.png">
  <link rel="icon" type="image/png" sizes="192x192" href="assets/favicon-192.png">
  <link rel="apple-touch-icon" sizes="180x180" href="assets/apple-touch-icon.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/styles.css?v=22">
  <meta name="robots" content="index, follow">
  <link rel="canonical" href="https://lopal.kz/{$filename}">
</head>
<body>

  <header class="site-header" id="siteHeader">
    <div class="container header-inner">
      <a href="index.html" class="brand-combo" aria-label="Lopal Kazakhstan — На главную">
        <img class="brand-lopal-img" src="assets/branding/lopal-logo.png" alt="Lopal Tech 龙蟠科技" height="34">
        <span class="brand-divider"></span>
        <img class="brand-topmaq-img brand-topmaq-dark" src="assets/branding/topmaq-logo-dark.jpg" alt="ТОО Topmaq oil" height="32">
      </a>

      <nav class="site-nav" id="siteNav" aria-label="Главное меню">
{$navUlHtml}
      </nav>

      <div class="header-actions">
        <div class="lang-switch" id="langSwitch" title="Тілді таңдау / Выбор языка">
          <span class="lang-btn is-active">RU</span>
          <span class="lang-sep">|</span>
          <a href="kz/{$filename}" class="lang-btn" title="Қазақша нұсқа (KZ)">KZ</a>
        </div>
        <button class="nav-toggle" id="navToggle" type="button" aria-label="Открыть меню">
          <span></span><span></span><span></span>
        </button>
      </div>
    </div>
  </header>

  <main id="main">

    <!-- Главный баннер раздела -->
    <section class="hero" style="min-height: 360px; padding: 64px 0; background: linear-gradient(90deg, rgba(8, 14, 26, 0.78) 0%, rgba(8, 14, 26, 0.48) 60%, rgba(8, 14, 26, 0.25) 100%), url('assets/branding/catalog-hero-sunrise.jpg') center / cover no-repeat;">
      <div class="container">
        <div class="hero-text" style="max-width: 780px;">
          <div class="hero-tag">
            <span>{$kickerEsc}</span>
          </div>
          <h1>{$titleEsc}</h1>
          <p class="hero-lead">{$subEsc}</p>
          <div class="hero-buttons">
            <a href="products.html" class="btn btn-primary">Перейти в каталог</a>
            <a href="https://wa.me/{$wa}?text=Здравствуйте,%20вопрос%20по%20продукции%20Lopal" target="_blank" rel="noopener" class="btn btn-outline" style="color:#fff; border-color:rgba(255,255,255,0.4);">Консультация в WhatsApp</a>
          </div>
        </div>
      </div>
    </section>

    <!-- Основная контентная секция -->
    <section class="section">
      <div class="container">
        <div class="section-head">
          <span class="kicker kicker-gold">{$kickerEsc}</span>
          <h2 class="section-title">{$titleEsc}</h2>
          <p class="section-subtitle">Вы можете отредактировать этот текст, заменить изображения или добавить новые блоки (баннеры, таблицы характеристик, FAQ, видео YouTube) через визуальный редактор.</p>
        </div>

        <div class="tech-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px;">
          <div class="tech-highlight-card">
            <span class="badge-tag badge-sq" style="margin-bottom: 12px; display: inline-block;">ПРЕИМУЩЕСТВО 01</span>
            <h3 style="font-size: 20px; font-weight: 800; margin-bottom: 10px;">Оригинальное качество OEM</h3>
            <p style="color: var(--ink-secondary); line-height: 1.65;">Прямые поставки с заводов Jiangsu Lopal New Material Tech. Co., Ltd. с полным пакетом паспортов качества и сертификатов.</p>
          </div>
          <div class="tech-highlight-card">
            <span class="badge-tag badge-nev" style="margin-bottom: 12px; display: inline-block;">ПРЕИМУЩЕСТВО 02</span>
            <h3 style="font-size: 20px; font-weight: 800; margin-bottom: 10px;">Передовые технологии</h3>
            <p style="color: var(--ink-secondary); line-height: 1.65;">Новейшие допуски API SQ / ILSAC GF-7 и специализированные линейки для гибридных и электрических автомобилей (NEV).</p>
          </div>
          <div class="tech-highlight-card">
            <span class="badge-tag badge-gf7" style="margin-bottom: 12px; display: inline-block;">ПРЕИМУЩЕСТВО 03</span>
            <h3 style="font-size: 20px; font-weight: 800; margin-bottom: 10px;">Складская программа в РК</h3>
            <p style="color: var(--ink-secondary); line-height: 1.65;">Постоянное наличие полного ассортимента на центральном складе ТОО «Topmaq oil» в г. Алматы и у дилеров по Казахстану.</p>
          </div>
        </div>
      </div>
    </section>

  </main>

  <!-- Подвал сайта -->
  <footer class="site-footer">
    <div class="container">
      <div class="footer-top">
        <div>
          <div class="brand-combo" style="margin-bottom: 16px;">
            <img class="brand-lopal-img" src="assets/branding/lopal-logo-white.png" alt="Lopal" height="34">
            <span class="brand-divider"></span>
            <img class="brand-topmaq-img brand-topmaq-dark" src="assets/branding/topmaq-logo-dark.jpg" alt="ТОО Topmaq oil" height="30">
          </div>
          <p class="footer-desc">
            {$company} — официальный дистрибьютор и генеральный представитель Jiangsu Lopal New Material Tech. Co., Ltd. в Республике Казахстан.
          </p>
          <div style="font-size: 13.5px; color: #CBD5E1; line-height: 1.8;">
            <div>🏢 <strong>Юр. лицо:</strong> {$company}</div>
            <div>📍 <strong>Адрес:</strong> {$address}</div>
            <div>📞 <strong>Телефон:</strong> <a href="tel:{$phoneMainHref}" style="color:var(--topmaq-gold);">{$phoneMain}</a></div>
            <div>✉️ <strong>Email:</strong> <a href="mailto:{$email}" style="color:var(--topmaq-gold);">{$email}</a></div>
            <div>📸 <strong>Instagram:</strong> <a href="{$instaUrl}" target="_blank" rel="noopener" style="color:#38BDF8;">{$insta}</a></div>
          </div>
        </div>

        <div class="footer-col">
          <h4>Продукция</h4>
          <ul class="footer-links">
            <li><a href="products.html">Легковые масла API SQ / SP</a></li>
            <li><a href="products.html">Линейка для гибридов (NEV)</a></li>
            <li><a href="products.html">Редукторные жидкости EV</a></li>
            <li><a href="products.html">Дизельные масла CK-4</a></li>
            <li><a href="products.html">Трансмиссионные жидкости</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Разделы</h4>
          <ul class="footer-links">
            <li><a href="selector.html">Подбор масла онлайн</a></li>
            <li><a href="technologies.html">Технологии и R&amp;D</a></li>
            <li><a href="certificates.html">Сертификаты и допуски</a></li>
            <li><a href="service-points.html">Точки продаж и СТО</a></li>
            <li><a href="news.html">Новости компании</a></li>
            <li><a href="partners.html">Партнёрам и дилерам</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Прямой контакт</h4>
          <p style="font-size: 13px; margin-bottom: 14px; color: #94A3B8;">
            Запросите оптовый прайс-лист или консультацию технического специалиста.
          </p>
          <a href="https://wa.me/{$wa}?text=Здравствуйте,%20интересует%20продукция%20Lopal" target="_blank" rel="noopener" class="btn btn-primary btn-sm" style="width: 100%; margin-bottom: 10px;">
            Написать в WhatsApp
          </a>
        </div>
      </div>

      <div class="footer-bottom">
        <div>© 2026 Lopal Kazakhstan · {$company}. Все права защищены.</div>
        <div class="footer-developer">
          Разработано в <a href="https://nuvix.link/" target="_blank" rel="noopener">AI-Studio-NUVIX</a>
        </div>
        <div style="display: flex; gap: 20px;">
          <a href="news.html">Новости</a>
          <a href="contacts.html">Контакты</a>
          <a href="partners.html">Сотрудничество</a>
          <a href="selector.html">Lopal Oil Selector</a>
        </div>
      </div>
    </div>
  </footer>

  <script src="js/main.js?v=21"></script>
</body>
</html>
HTML;

    file_put_contents($filepath, $html, LOCK_EX);
    if ($addToMenu) {
        lopal_apply_global_menu();
    }
    lopal_build_sitemap();

    // Автоматическое обязательное дублирование новой страницы в казахскую версию (/kz/)
    $kzCreated = false;
    $kzBuilderPath = dirname(__DIR__) . '/cms/kz_builder.php';
    if (file_exists($kzBuilderPath)) {
        require_once $kzBuilderPath;
        if (function_exists('lopal_build_kz_page')) {
            lopal_build_kz_page($filename, $titleEsc, $subEsc);
            $kzCreated = true;
        }
    }

    return [
        'ok' => true,
        'filename' => $filename,
        'title' => $title,
        'kz_duplicated' => $kzCreated,
        'kz_url' => 'https://lopal.kz/kz/' . $filename,
        'kz_editor_url' => 'visual_editor.php?page=' . urlencode('kz/' . $filename)
    ];
}

