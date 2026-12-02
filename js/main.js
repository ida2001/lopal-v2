/* ============================================================
   LOPAL KAZAKHSTAN & ТОО «Topmaq oil» (TOPMAQ OIL)
   Основной скрипт сайта: тема (светлая/тёмная), фильтрация каталога,
   модальное окно подбора масла, интерактивная карта дилеров ("Где купить")
   ============================================================ */

(function () {
  'use strict';

  /* ------------------------------------------------------------
     1. Светлая тема (Light Theme Only)
     ------------------------------------------------------------ */
  var root = document.documentElement;
  root.setAttribute('data-theme', 'light');
  localStorage.setItem('lopal_theme', 'light');

  /* ------------------------------------------------------------
     2. База дилеров и точек продаж LOPAL в Казахстане
     ------------------------------------------------------------ */
  var DEALERS_DATA = [
  {
    "id": "hq",
    "isHq": true,
    "city": "г. Алматы",
    "badge": "Центральный склад и клубный сервис GEELY",
    "name": "Topmaq oil service (@topmaqoil_service)",
    "address": "г. Алматы, ул. Сокпакбаева, 67а (по 2ГИС)",
    "phone": "+7 (707) 523-65-25",
    "phoneHref": "+77075236525",
    "coords": [
      43.2685,
      76.9125
    ],
    "dgis": "https://2gis.kz/almaty/search/%D0%A1%D0%BE%D0%BA%D0%BF%D0%B0%D0%BA%D0%B1%D0%B0%D0%B5%D0%B2%D0%B0%2067%D0%B0"
  },
  {
    "id": "almaty-azrem",
    "isHq": false,
    "city": "г. Алматы",
    "badge": "Автосервис, Магазин, оптовая и розничная торговля",
    "name": "ТОО AZ РемСервис (@AzRemService)",
    "address": "г. Алматы, ул. Казыбаева, 1/2",
    "phone": "+7 (747) 489-03-07",
    "phoneHref": "+77474890307",
    "coords": [
      43.279986,
      76.922394
    ],
    "dgis": "https://2gis.kz/almaty/search/%D0%9A%D0%B0%D0%B7%D1%8B%D0%B1%D0%B0%D0%B5%D0%B2%D0%B0%201%2F2"
  },
  {
    "id": "almaty-maslenka",
    "isHq": false,
    "city": "г. Алматы",
    "badge": "Магазин, оптовая и розничная торговля",
    "name": "ИП Maslenka (@Maslenka.kz)",
    "address": "г. Алматы, ул. Яссауи, 57а, ТЦ Car City, 4 ярус, 44 бутик",
    "phone": "+7 (777) 422-33-06",
    "phoneHref": "+77774223306",
    "coords": [
      43.238785,
      76.822319
    ],
    "dgis": "https://2gis.kz/almaty/search/Car%20City%20%D0%AF%D1%81%D1%81%D0%B0%D1%83%D0%B8%2057%D0%B0"
  },
  {
    "id": "almaty-suleon",
    "isHq": false,
    "city": "г. Алматы",
    "badge": "Автосервис, Магазин, оптовая и розничная торговля",
    "name": "ИП SULEON PARTS",
    "address": "г. Алматы, ул. Прокофьева, 244",
    "phone": "+7 (777) 801-12-49",
    "phoneHref": "+77778011249",
    "coords": [
      43.236009,
      76.876902
    ],
    "dgis": "https://2gis.kz/almaty/search/%D0%9F%D1%80%D0%BE%D0%BA%D0%BE%D1%84%D1%8C%D0%B5%D0%B2%D0%B0%20244"
  },
  {
    "id": "almaty-oilbt",
    "isHq": false,
    "city": "г. Алматы",
    "badge": "Автосервис, Магазин, оптовая и розничная торговля",
    "name": "ИП Oilbt.kz",
    "address": "г. Алматы, ул. Ораза Жандосова, 94а/1",
    "phone": "+7 (701) 218-26-75",
    "phoneHref": "+77012182675",
    "coords": [
      43.218883,
      76.878453
    ],
    "dgis": "https://2gis.kz/almaty/search/%D0%96%D0%B0%D0%BD%D0%B4%D0%BE%D1%81%D0%BE%D0%B2%D0%B0%2094%D0%B0%2F1"
  },
  {
    "id": "almaty-yerkin",
    "isHq": false,
    "city": "г. Алматы",
    "badge": "Магазин и автосервис",
    "name": "ПЗМ «Yerkin Oil Service»",
    "address": "г. Алматы, Медеуский район, ул. Халиуллина, 160/1, боксы 15 и 16",
    "phone": "+7 (708) 374-12-32, +7 (777) 799-99-84",
    "phoneHref": "+77083741232",
    "coords": [
      43.2795,
      76.9792
    ],
    "dgis": "https://2gis.kz/almaty/search/%D0%A5%D0%B0%D0%BB%D0%B8%D1%83%D0%BB%D0%BB%D0%B8%D0%BD%D0%B0%20160%2F1"
  },
  {
    "id": "almaty-remzona",
    "isHq": false,
    "city": "г. Алматы",
    "badge": "Магазин и автосервис",
    "name": "Ремзона такси",
    "address": "г. Алматы, ул. Толе би, 285/4",
    "phone": "+7 (747) 202-43-43",
    "phoneHref": "+77472024343",
    "coords": [
      43.2512,
      76.8615
    ],
    "dgis": "https://2gis.kz/almaty/search/%D0%A2%D0%BE%D0%BB%D0%B5%20%D0%B1%D0%B8%20285%2F4"
  },
  {
    "id": "almaty-erudit",
    "isHq": false,
    "city": "г. Алматы",
    "badge": "Интернет магазин",
    "name": "ИП Эрудит",
    "address": "г. Алматы, мкр. Тастыбулак, ул. Алмалы, 2/66",
    "phone": "+7 (701) 593-50-25",
    "phoneHref": "+77015935025",
    "coords": [
      43.1874,
      76.8123
    ],
    "dgis": "https://2gis.kz/almaty/search/%D0%A2%D0%B0%D1%81%D1%82%D1%8B%D0%B1%D1%83%D0%BB%D0%B0%D0%BA%20%D0%90%D0%BB%D0%BC%D0%B0%D0%BB%D1%8B%202%2F66"
  },
  {
    "id": "almaty-alex",
    "isHq": false,
    "city": "г. Алматы",
    "badge": "Магазин и автосервис",
    "name": "Автосервис ALEX (@CTO_alex_)",
    "address": "г. Алматы, ул. Островского, 23",
    "phone": "+7 (705) 169-10-10",
    "phoneHref": "+77051691010",
    "coords": [
      43.279116,
      76.935492
    ],
    "dgis": "https://2gis.kz/almaty/search/%D0%9E%D1%81%D1%82%D1%80%D0%BE%D0%B2%D1%81%D0%BA%D0%BE%D0%B3%D0%BE%2023"
  },
  {
    "id": "astana-oilbt-1",
    "isHq": false,
    "city": "г. Астана",
    "badge": "Автосервис, Магазин, оптовая и розничная торговля",
    "name": "ИП OILBT",
    "address": "г. Астана, Проспект Абылай хана, 50а",
    "phone": "+7 (701) 037-07-04",
    "phoneHref": "+77010370704",
    "coords": [
      51.152367,
      71.49176
    ],
    "dgis": "https://2gis.kz/astana/search/%D0%90%D0%B1%D1%8B%D0%BB%D0%B0%D0%B9%20%D1%85%D0%B0%D0%BD%D0%B0%2050%D0%B0"
  },
  {
    "id": "astana-oilbt-2",
    "isHq": false,
    "city": "г. Астана",
    "badge": "Автосервис, Магазин, оптовая и розничная торговля",
    "name": "ИП OILBT (WhatsApp)",
    "address": "г. Астана, Улица Динмухамеда Конаева, 12/1",
    "phone": "+7 701 707 00 72, +7 702 483 60 49, +7 701 037 07 05",
    "phoneHref": "+77017070072",
    "coords": [
      51.1278,
      71.4312
    ],
    "dgis": "https://2gis.kz/astana/search/%D0%9A%D0%BE%D0%BD%D0%B0%D0%B5%D0%B2%D0%B0%2012%2F1"
  },
  {
    "id": "astana-evgroup",
    "isHq": false,
    "city": "г. Астана",
    "badge": "Автосервис, Магазин, оптовая и розничная торговля",
    "name": "ТОО EVGROUP KAZAKHSTAN (@Dacarkz, @Dacar_astana01)",
    "address": "г. Астана",
    "phone": "+7 (707) 105-00-71",
    "phoneHref": "+77071050071",
    "coords": [
      51.1435,
      71.445
    ],
    "dgis": "https://2gis.kz/astana/search/EVGROUP"
  },
  {
    "id": "shymkent-ysoil",
    "isHq": false,
    "city": "г. Шымкент",
    "badge": "Автосервис, Магазин, оптовая и розничная торговля",
    "name": "Y.S.OIL service",
    "address": "г. Шымкент, район Туран, ул. Кожанова, 31",
    "phone": "+7 (701) 990-85-44",
    "phoneHref": "+77019908544",
    "coords": [
      42.33251,
      69.582119
    ],
    "dgis": "https://2gis.kz/shymkent/search/%D0%9A%D0%BE%D0%B6%D0%B0%D0%BD%D0%BE%D0%B2%D0%B0%2031"
  },
  {
    "id": "shymkent-china",
    "isHq": false,
    "city": "г. Шымкент",
    "badge": "Магазин и автосервис",
    "name": "Автосервис CHINA + (@china_plus_17)",
    "address": "г. Шымкент, ул. Сырым батыра, 173/1",
    "phone": "+7 (707) 722-01-03",
    "phoneHref": "+77077220103",
    "coords": [
      42.380752,
      69.611793
    ],
    "dgis": "https://2gis.kz/shymkent/search/%D0%A1%D1%8B%D1%80%D1%8B%D0%BC%20%D0%B1%D0%B0%D1%82%D1%8B%D1%80%D0%B0%20173%2F1"
  },
  {
    "id": "aktau-eneos",
    "isHq": false,
    "city": "г. Актау",
    "badge": "Магазин и автосервис",
    "name": "Eneos oil bar",
    "address": "г. Актау, Мангистауская область, мкр. 1, здание 1/7, 1/8 напротив теннисного корта",
    "phone": "+7 (701) 174-51-54",
    "phoneHref": "+77011745154",
    "coords": [
      43.6375,
      51.159
    ],
    "dgis": "https://2gis.kz/aktau/search/%D0%BC%D0%BA%D1%80%201%20%D0%B7%D0%B4%D0%B0%D0%BD%D0%B8%D0%B5%201%2F7"
  },
  {
    "id": "aktau-grm",
    "isHq": false,
    "city": "г. Актау",
    "badge": "Магазин и автосервис",
    "name": "Авто комплекс GRM",
    "address": "г. Актау, Мангистауская область, Промышленная зона 1, здание 67",
    "phone": "+7 (777) 200-77-78",
    "phoneHref": "+77772007778",
    "coords": [
      43.680101,
      51.195298
    ],
    "dgis": "https://2gis.kz/aktau/search/%D0%9F%D1%80%D0%BE%D0%BC%D1%8B%D1%88%D0%BB%D0%B5%D0%BD%D0%BD%D0%B0%D1%8F%20%D0%B7%D0%BE%D0%BD%D0%B0%201%20%D0%B7%D0%B4%D0%B0%D0%BD%D0%B8%D0%B5%2067"
  },
  {
    "id": "taldykorgan-west",
    "isHq": false,
    "city": "г. Талдыкорган",
    "badge": "Магазин и автосервис",
    "name": "West oil",
    "address": "г. Талдыкорган, ул. Гагарина, 103",
    "phone": "+7 (708) 070-24-24",
    "phoneHref": "+77080702424",
    "coords": [
      45.021577,
      78.426515
    ],
    "dgis": "https://2gis.kz/taldykorgan/search/%D0%93%D0%B0%D0%B3%D0%B0%D1%80%D0%B8%D0%BD%D0%B0%20103"
  },
  {
    "id": "altay-partner",
    "isHq": false,
    "city": "г. Алтай (ВКО)",
    "badge": "Магазин и автосервис",
    "name": "ИП Partner Auto",
    "address": "г. Алтай, ВКО, ул. Астана, 69",
    "phone": "+7 (776) 437-73-33",
    "phoneHref": "+77764377333",
    "coords": [
      49.73001,
      84.267875
    ],
    "dgis": "https://2gis.kz/search/%D0%90%D0%BB%D1%82%D0%B0%D0%B9%20%D0%90%D1%81%D1%82%D0%B0%D0%BD%D0%B0%2069"
  },
  {
    "id": "arys-china",
    "isHq": false,
    "city": "г. Арысь (Туркестанская обл.)",
    "badge": "Магазин и автосервис",
    "name": "Автосервис CHINA + (@china_plus_17)",
    "address": "г. Арысь, Туркестанская область, ул. Алаш, дом 20",
    "phone": "+7 (777) 577-03-13",
    "phoneHref": "+77775770313",
    "coords": [
      42.428,
      68.802
    ],
    "dgis": "https://2gis.kz/search/%D0%90%D1%80%D1%8B%D1%81%D1%8C%20%D0%90%D0%BB%D0%B0%D1%88%2020"
  }
];

  var leafletLoaded = false;
  var leafletLoadingCallbacks = [];

  function loadLeaflet(callback) {
    if (window.L) {
      callback();
      return;
    }
    leafletLoadingCallbacks.push(callback);
    if (leafletLoaded) return;
    leafletLoaded = true;

    var link = document.createElement('link');
    link.rel = 'stylesheet';
    link.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
    document.head.appendChild(link);

    var script = document.createElement('script');
    script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
    script.onload = function () {
      leafletLoadingCallbacks.forEach(function (cb) { cb(); });
      leafletLoadingCallbacks = [];
    };
    document.head.appendChild(script);
  }

  function getDealerCity(d) {
    if (d.city) return d.city;
    var addr = d.address || '';
    if (addr.indexOf('Алматы') !== -1) return 'г. Алматы';
    if (addr.indexOf('Астана') !== -1) return 'г. Астана';
    if (addr.indexOf('Шымкент') !== -1) return 'г. Шымкент';
    if (addr.indexOf('Актау') !== -1) return 'г. Актау';
    if (addr.indexOf('Талдыкорган') !== -1) return 'г. Талдыкорган';
    if (addr.indexOf('Алтай') !== -1) return 'г. Алтай (ВКО)';
    if (addr.indexOf('Арысь') !== -1) return 'г. Арысь (Туркестанская обл.)';
    var m = addr.match(/г\.\s*([А-Яа-яЁёA-Za-z\-]+)/);
    return m ? ('г. ' + m[1]) : 'Другие города';
  }

  function groupDealersByCity(dealers) {
    var groups = [];
    var map = {};
    dealers.forEach(function (d) {
      var city = getDealerCity(d);
      if (!map[city]) {
        map[city] = [];
        groups.push({ city: city, items: map[city] });
      }
      map[city].push(d);
    });
    return groups;
  }

  function fitMapToDealersList(mapInstance, list, markersMap) {
    if (!mapInstance) return;
    if (typeof mapInstance.closePopup === 'function') {
      mapInstance.closePopup();
    }
    var pts = [];
    list.forEach(function (d) {
      if (d.coords && d.coords.length >= 2) {
        var lat = parseFloat(d.coords[0]);
        var lng = parseFloat(d.coords[1]);
        if (!isNaN(lat) && !isNaN(lng)) {
          pts.push([lat, lng]);
        }
      }
    });
    if (pts.length === 1) {
      mapInstance.setView(pts[0], 15);
      if (markersMap && list[0] && markersMap[list[0].id]) {
        markersMap[list[0].id].openPopup();
      }
    } else if (pts.length > 1) {
      mapInstance.fitBounds(pts, { padding: [45, 45], maxZoom: 13 });
    } else {
      mapInstance.setView([48.0196, 66.9237], 5);
    }
  }

  function isKazakhPage() {
    try {
      return (document.documentElement.lang === 'kk' || window.location.pathname.indexOf('/kz/') !== -1);
    } catch (e) {
      return false;
    }
  }

  function getLocalizedBadge(badge) {
    if (!badge) return '';
    if (!isKazakhPage()) return badge;
    if (badge.indexOf('Центральный склад') !== -1) return 'Орталық қойма және GEELY клубтық сервисі';
    if (badge.indexOf('Автосервис, Магазин') !== -1) return 'Автосервис, дүкен, көтерме және бөлшек сауда';
    if (badge.indexOf('Магазин, оптовая') !== -1) return 'Дүкен, көтерме және бөлшек сауда';
    if (badge.indexOf('Магазин и автосервис') !== -1) return 'Дүкен және автосервис';
    return badge;
  }

  function getLocalizedAddress(addr) {
    if (!addr) return '';
    if (!isKazakhPage()) return addr;
    return addr
      .replace('г. Алматы', 'Алматы қ.')
      .replace('г. Астана', 'Астана қ.')
      .replace('г. Шымкент', 'Шымкент қ.')
      .replace('г. Актау', 'Ақтау қ.')
      .replace('г. Талдыкорган', 'Талдықорған қ.')
      .replace('г. Алтай', 'Алтай қ.')
      .replace('г. Арысь', 'Арыс қ.')
      .replace('ул. Сокпакбаева', 'Соқпақбаев к-сі')
      .replace('ул. Халиуллина', 'Халиуллин к-сі')
      .replace('ул. Каратал', 'Қаратал к-сі')
      .replace('ул. Казыбек би', 'Қазыбек би к-сі')
      .replace('по 2ГИС', '2GIS бойынша');
  }

  function createMapMarkers(mapInstance) {
    var markers = {};
    DEALERS_DATA.forEach(function (d) {
      if (!d.coords || d.coords.length < 2) return;
      var lat = parseFloat(d.coords[0]);
      var lng = parseFloat(d.coords[1]);
      if (isNaN(lat) || isNaN(lng)) return;

      var color = d.isHq ? '#C5A059' : '#00843D';
      var iconHtml = '<div style="width:28px;height:28px;border-radius:50%;background:' + color + ';border:3px solid #fff;box-shadow:0 3px 10px rgba(0,0,0,0.35);display:flex;align-items:center;justify-content:center;color:#fff;font-size:12px;font-weight:800;">L</div>';
      var icon = window.L.divIcon({
        html: iconHtml,
        className: 'lopal-map-pin',
        iconSize: [28, 28],
        iconAnchor: [14, 14],
        popupAnchor: [0, -14]
      });

      var popupContent =
        '<div style="font-family:Inter,sans-serif;min-width:210px;padding:4px 2px;">' +
          '<div style="font-size:10px;font-weight:700;text-transform:uppercase;color:' + color + ';margin-bottom:3px;">' + getLocalizedBadge(d.badge) + '</div>' +
          '<div style="font-size:14px;font-weight:800;color:#0F172A;margin-bottom:4px;">' + d.name + '</div>' +
          '<div style="font-size:12.5px;color:#475569;margin-bottom:8px;">' + getLocalizedAddress(d.address) + '</div>' +
          '<div style="display:flex;align-items:center;justify-content:space-between;gap:8px;padding-top:6px;border-top:1px solid #E2E8F0;">' +
            '<a href="tel:' + d.phoneHref + '" style="font-size:12.5px;font-weight:700;color:#00843D;text-decoration:none;">' + d.phone + '</a>' +
            '<a href="' + d.dgis + '" target="_blank" rel="noopener" style="font-size:11.5px;font-weight:700;background:#00843D;color:#fff;padding:4px 10px;border-radius:99px;text-decoration:none;">2ГИС ↗</a>' +
          '</div>' +
        '</div>';

      var marker = window.L.marker([lat, lng], { icon: icon }).addTo(mapInstance).bindPopup(popupContent);
      markers[d.id] = marker;
    });
    return markers;
  }

  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.theme-toggle-btn, .btn-oil-selector').forEach(function (el) {
      el.remove();
    });

    /* ------------------------------------------------------------
       3. Официальный подбор масла Lopal (открытие в новой вкладке)
       ------------------------------------------------------------ */
    var openBtns = document.querySelectorAll('[data-open-selector]');
    var SELECTOR_URL = 'selector.html';

    openBtns.forEach(function (btn) {
      if (btn.tagName === 'A') {
        btn.setAttribute('href', SELECTOR_URL);
        btn.setAttribute('target', '_blank');
        btn.setAttribute('rel', 'noopener noreferrer');
      } else {
        btn.addEventListener('click', function (e) {
          e.preventDefault();
          window.open(SELECTOR_URL, '_blank', 'noopener,noreferrer');
        });
      }
    });

    /* ------------------------------------------------------------
       4. Модальное окно с интерактивной картой дилеров ("Где купить")
       ------------------------------------------------------------ */
    var dealersModal = null;
    var dealersMap = null;
    var dealersMarkers = {};

    function ensureDealersModal() {
      if (dealersModal) return dealersModal;

      var overlay = document.createElement('div');
      overlay.className = 'selector-modal-overlay';
      overlay.id = 'dealersMapModal';
      overlay.setAttribute('role', 'dialog');
      overlay.setAttribute('aria-modal', 'true');

      var cityGroups = groupDealersByCity(DEALERS_DATA);

      var isKz = isKazakhPage();
      var allLabel = isKz ? ('🇰🇿 Барлығы (' + DEALERS_DATA.length + ')') : ('🇰🇿 Все (' + DEALERS_DATA.length + ')');
      var modalTitleText = isKz
        ? ('LOPAL өнімдерін қайдан сатып алуға болады — Дилерлер мен МАО картасы (' + DEALERS_DATA.length + ' нүкте)')
        : ('Где купить продукцию LOPAL — Карта дилеров и ПЗМ (' + DEALERS_DATA.length + ' точек в РК)');
      var allPointsBtnText = isKz ? 'Барлық сату нүктелері →' : 'Все точки продаж →';
      var closeBtnAria = isKz ? 'Картаны жабу' : 'Закрыть карту';
      var kaspiLogoSrc = (isKz ? '../' : '') + 'assets/branding/kaspi-logo.png';
      var kaspiTitle = isKz ? 'LOPAL Kaspi Дүкенде' : 'LOPAL на Kaspi.kz';
      var kaspiSub = isKz ? '0-0-12 бөліп төлеу · ҚР жеткізу' : 'Рассрочка 0-0-12 · Доставка по РК';
      var kaspiCta = isKz ? 'Сатып алу ↗' : 'Купить ↗';
      var kaspiBannerHtml =
        '<a href="https://kaspi.kz/shop/search/?text=lopal" target="_blank" rel="noopener noreferrer" class="kaspi-modal-banner">' +
          '<span class="kaspi-modal-logo"><img src="' + kaspiLogoSrc + '" alt="Kaspi.kz"></span>' +
          '<span class="kaspi-modal-copy">' +
            '<strong>' + kaspiTitle + '</strong>' +
            '<small>' + kaspiSub + '</small>' +
          '</span>' +
          '<span class="kaspi-modal-cta">' + kaspiCta + '</span>' +
        '</a>';

      var filterPillsHtml =
        '<div style="display:flex;flex-wrap:wrap;gap:6px;padding:10px 12px;background:#F8FAFC;border-bottom:1px solid #E2E8F0;position:sticky;top:0;z-index:5;">' +
          '<button type="button" data-modal-city="all" style="padding:5px 11px;border-radius:99px;font-size:11.5px;font-weight:700;cursor:pointer;border:1px solid #00843D;background:#00843D;color:#fff;">' + allLabel + '</button>' +
          cityGroups.map(function (g) {
            var shortCity = g.city.replace(/^г\.\s*/, '').replace(/\s*\(.*\)$/, '');
            return '<button type="button" data-modal-city="' + g.city + '" style="padding:5px 10px;border-radius:99px;font-size:11.5px;font-weight:600;cursor:pointer;border:1px solid #CBD5E1;background:#fff;color:#0F172A;">' + shortCity + ' (' + g.items.length + ')</button>';
          }).join('') +
        '</div>';

      var listHtml = cityGroups.map(function (g) {
        var itemsHtml = g.items.map(function (d) {
          return (
            '<button type="button" class="dealer-list-item' + (d.isHq ? ' is-hq' : '') + '" data-dealer-id="' + d.id + '">' +
              '<span class="dealer-list-badge">' + getLocalizedBadge(d.badge) + '</span>' +
              '<div class="dealer-list-title">' + d.name + '</div>' +
              '<div class="dealer-list-addr">' + getLocalizedAddress(d.address) + '</div>' +
              '<div class="dealer-list-phone">' + d.phone + '</div>' +
            '</button>'
          );
        }).join('');
        return (
          '<div class="modal-city-block" data-modal-city-block="' + g.city + '">' +
            '<div style="padding:8px 14px;background:#F1F5F9;font-size:12.5px;font-weight:800;color:#0F172A;border-bottom:1px solid #E2E8F0;display:flex;justify-content:space-between;align-items:center;">' +
              '<span>📍 ' + g.city + '</span>' +
              '<span style="font-size:11px;background:#fff;color:#00843D;padding:2px 8px;border-radius:99px;border:1px solid #CBD5E1;">' + g.items.length + '</span>' +
            '</div>' +
            itemsHtml +
          '</div>'
        );
      }).join('');

      overlay.innerHTML =
        '<div class="selector-modal" style="width: min(1140px, 100%); height: min(780px, 90vh);">' +
          '<div class="selector-modal-header dealers-modal-header">' +
            '<div class="selector-modal-title">' +
              '<span>' + modalTitleText + '</span>' +
            '</div>' +
            kaspiBannerHtml +
            '<div class="selector-modal-actions">' +
              '<a href="service-points.html" class="btn btn-sm btn-outline" style="font-size: 12.5px;">' + allPointsBtnText + '</a>' +
              '<button class="modal-close-btn" data-close-dealers type="button" aria-label="' + closeBtnAria + '">✕</button>' +
            '</div>' +
          '</div>' +
          '<div class="dealers-modal-body">' +
            '<div class="dealers-sidebar">' + filterPillsHtml + listHtml + '</div>' +
            '<div class="dealers-map-canvas" id="dealersModalMapCanvas"></div>' +
          '</div>' +
        '</div>';

      document.body.appendChild(overlay);
      dealersModal = overlay;

      overlay.querySelector('[data-close-dealers]').addEventListener('click', closeDealersModal);
      overlay.addEventListener('click', function (e) {
        if (e.target === overlay) closeDealersModal();
      });

      var cityBtns = overlay.querySelectorAll('[data-modal-city]');
      var cityBlocks = overlay.querySelectorAll('[data-modal-city-block]');
      cityBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
          var targetCity = btn.getAttribute('data-modal-city');
          cityBtns.forEach(function (b) {
            var active = (b === btn);
            b.style.background = active ? '#00843D' : '#fff';
            b.style.color = active ? '#fff' : '#0F172A';
            b.style.borderColor = active ? '#00843D' : '#CBD5E1';
          });
          cityBlocks.forEach(function (block) {
            var blockCity = block.getAttribute('data-modal-city-block');
            block.style.display = (targetCity === 'all' || blockCity === targetCity) ? '' : 'none';
          });
          if (dealersMap) {
            var subset = targetCity === 'all'
              ? DEALERS_DATA
              : DEALERS_DATA.filter(function (d) { return getDealerCity(d) === targetCity; });
            fitMapToDealersList(dealersMap, subset, dealersMarkers);
          }
        });
      });

      var items = overlay.querySelectorAll('.dealer-list-item');
      items.forEach(function (item) {
        item.addEventListener('click', function () {
          items.forEach(function (el) { el.classList.remove('is-active'); });
          item.classList.add('is-active');
          var id = item.getAttribute('data-dealer-id');
          var dealer = DEALERS_DATA.find(function (d) { return d.id === id; });
          if (dealer && dealersMap && dealersMarkers[id]) {
            dealersMap.flyTo(dealer.coords, 15, { duration: 0.6 });
            dealersMarkers[id].openPopup();
          }
        });
      });

      return overlay;
    }

    function openDealersModal(e) {
      if (e) e.preventDefault();
      var modal = ensureDealersModal();
      modal.classList.add('is-active');
      document.body.style.overflow = 'hidden';

      loadLeaflet(function () {
        if (!dealersMap) {
          dealersMap = window.L.map('dealersModalMapCanvas').setView([48.0196, 66.9237], 5);
          window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap'
          }).addTo(dealersMap);
          dealersMarkers = createMapMarkers(dealersMap);
          fitMapToDealersList(dealersMap, DEALERS_DATA, dealersMarkers);
        }
        setTimeout(function () {
          dealersMap.invalidateSize();
          fitMapToDealersList(dealersMap, DEALERS_DATA, dealersMarkers);
        }, 220);
      });
    }

    function closeDealersModal() {
      if (!dealersModal) return;
      dealersModal.classList.remove('is-active');
      document.body.style.overflow = '';
    }

    document.querySelectorAll('[data-open-dealers], .btn-card-order').forEach(function (btn) {
      btn.addEventListener('click', openDealersModal);
    });

    /* Открытие карты дилеров по клику на кнопку продукта внутри интерактивного каталога (postMessage) */
    window.addEventListener('message', function (event) {
      if (event && event.data && event.data.type === 'OPEN_DEALERS_MAP') {
        openDealersModal();
        if (event.data.productNo && dealersModal) {
          var titleSpan = dealersModal.querySelector('.selector-modal-title span');
          if (titleSpan) {
            var isKz = (document.documentElement.lang === 'kk' || window.location.pathname.indexOf('/kz/') !== -1);
            titleSpan.textContent = isKz
              ? (event.data.productNo + ' қайдан сатып алуға болады — Дилерлер мен МАО картасы')
              : ('Где купить ' + event.data.productNo + ' — Карта дилеров и ПЗМ');
          }
        }
      }
    });

    /* Если на странице service-points.html есть контейнер карты #dealersPageMap */
    var pageMapEl = document.getElementById('dealersPageMap');
    if (pageMapEl) {
      var pMapInstance = null;
      var pMarkersMap = {};

      // Создаем панель быстрого фильтра по городам над картой, если её ещё нет
      var cityFilterBar = document.getElementById('dealersCityFilter');
      if (!cityFilterBar) {
        cityFilterBar = document.createElement('div');
        cityFilterBar.id = 'dealersCityFilter';
        cityFilterBar.style.cssText = 'display:flex;flex-wrap:wrap;gap:8px;margin-bottom:16px;';
        pageMapEl.parentNode.insertBefore(cityFilterBar, pageMapEl);
      }

      var groups = groupDealersByCity(DEALERS_DATA);
      var isKzPage = (document.documentElement.lang === 'kk' || window.location.pathname.indexOf('/kz/') !== -1);
      var allKazakhstanLabel = isKzPage ? ('🇰🇿 Бүкіл Қазақстан (' + DEALERS_DATA.length + ')') : ('🇰🇿 Весь Казахстан (' + DEALERS_DATA.length + ')');
      var filterHtml =
        '<button type="button" data-page-city="all" style="padding:8px 16px;border-radius:99px;font-size:13px;font-weight:700;cursor:pointer;border:1px solid #00843D;background:#00843D;color:#fff;transition:all 0.2s;">' + allKazakhstanLabel + '</button>' +
        groups.map(function (g) {
          return '<button type="button" data-page-city="' + g.city + '" style="padding:8px 15px;border-radius:99px;font-size:13px;font-weight:700;cursor:pointer;border:1px solid #CBD5E1;background:#fff;color:#0F172A;transition:all 0.2s;">📍 ' + g.city + ' (' + g.items.length + ')</button>';
        }).join('');
      cityFilterBar.innerHTML = filterHtml;

      function selectPageCity(targetCity, scrollMap) {
        var btns = cityFilterBar.querySelectorAll('[data-page-city]');
        btns.forEach(function (b) {
          var isAct = b.getAttribute('data-page-city') === targetCity;
          b.style.background = isAct ? '#00843D' : '#fff';
          b.style.color = isAct ? '#fff' : '#0F172A';
          b.style.borderColor = isAct ? '#00843D' : '#CBD5E1';
        });

        var sections = document.querySelectorAll('[data-city-section]');
        sections.forEach(function (sec) {
          var secCity = sec.getAttribute('data-city-section');
          sec.style.display = (targetCity === 'all' || secCity === targetCity) ? '' : 'none';
        });

        if (pMapInstance) {
          var subset = targetCity === 'all'
            ? DEALERS_DATA
            : DEALERS_DATA.filter(function (d) { return getDealerCity(d) === targetCity; });
          fitMapToDealersList(pMapInstance, subset, pMarkersMap);
        }

        if (scrollMap) {
          pageMapEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
      }

      cityFilterBar.querySelectorAll('[data-page-city]').forEach(function (btn) {
        btn.addEventListener('click', function () {
          selectPageCity(btn.getAttribute('data-page-city'), false);
        });
      });

      document.querySelectorAll('[data-zoom-city]').forEach(function (btn) {
        btn.addEventListener('click', function () {
          selectPageCity(btn.getAttribute('data-zoom-city'), true);
        });
      });

      document.querySelectorAll('[data-focus-dealer]').forEach(function (btn) {
        btn.addEventListener('click', function () {
          var id = btn.getAttribute('data-focus-dealer');
          var dealer = DEALERS_DATA.find(function (d) { return d.id === id; });
          if (dealer && pMapInstance && pMarkersMap[id]) {
            pageMapEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
            setTimeout(function () {
              pMapInstance.flyTo(dealer.coords, 16, { duration: 0.7 });
              pMarkersMap[id].openPopup();
            }, 250);
          }
        });
      });

      loadLeaflet(function () {
        pageMapEl.innerHTML = '';
        pageMapEl.className = 'page-dealers-map-wrap';
        if (pageMapEl._leaflet_id) {
          try { delete pageMapEl._leaflet_id; } catch (e) { pageMapEl._leaflet_id = null; }
        }
        pMapInstance = window.L.map('dealersPageMap').setView([48.0196, 66.9237], 5);
        window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
          maxZoom: 19,
          attribution: '© OpenStreetMap'
        }).addTo(pMapInstance);
        pMarkersMap = createMapMarkers(pMapInstance);
        fitMapToDealersList(pMapInstance, DEALERS_DATA, pMarkersMap);
        setTimeout(function () {
          pMapInstance.invalidateSize();
          fitMapToDealersList(pMapInstance, DEALERS_DATA, pMarkersMap);
        }, 250);
      });
    }

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        if (dealersModal && dealersModal.classList.contains('is-active')) closeDealersModal();
      }
    });

    /* ------------------------------------------------------------
       5. Тень шапки при скролле и мобильное меню
       ------------------------------------------------------------ */
    var header = document.getElementById('siteHeader');
    if (header) {
      var checkScroll = function () {
        header.classList.toggle('is-scrolled', window.scrollY > 15);
      };
      checkScroll();
      window.addEventListener('scroll', checkScroll, { passive: true });
    }

    var navToggle = document.getElementById('navToggle');
    if (navToggle) {
      navToggle.addEventListener('click', function () {
        var open = document.body.classList.toggle('nav-open');
        navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      });
      document.querySelectorAll('.site-nav a').forEach(function (a) {
        a.addEventListener('click', function () {
          document.body.classList.remove('nav-open');
          if (navToggle) navToggle.setAttribute('aria-expanded', 'false');
        });
      });
    }

    /* ------------------------------------------------------------
       6. Интерактивная фильтрация каталога по категориям
       ------------------------------------------------------------ */
    var catTabs = document.querySelectorAll('.cat-tab-btn');
    var productCards = document.querySelectorAll('.product-card');
    var emptyMessage = document.getElementById('productsEmptyState');

    if (catTabs.length && productCards.length) {
      catTabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
          var targetCat = tab.getAttribute('data-cat');
          catTabs.forEach(function (t) { t.classList.remove('is-active'); });
          tab.classList.add('is-active');

          var visibleCount = 0;
          productCards.forEach(function (card) {
            var cardCat = card.getAttribute('data-category');
            var isMatch = targetCat === 'all' || cardCat === targetCat;
            if (isMatch) {
              card.style.display = '';
              visibleCount++;
            } else {
              card.style.display = 'none';
            }
          });

          if (emptyMessage) {
            emptyMessage.style.display = visibleCount === 0 ? 'block' : 'none';
          }
        });
      });
    }

    /* ------------------------------------------------------------
       7. Тост-уведомления и демо-формы
       ------------------------------------------------------------ */
    var toastTimer;
    function showToast(msg) {
      var toastEl = document.querySelector('.site-toast');
      if (!toastEl) {
        toastEl = document.createElement('div');
        toastEl.className = 'site-toast';
        toastEl.style.cssText = 'position:fixed;bottom:90px;left:50%;transform:translateX(-50%);background:#12171E;color:#fff;padding:12px 24px;border-radius:30px;box-shadow:0 8px 30px rgba(0,0,0,0.5);z-index:999;font-size:14px;border:1px solid rgba(255,255,255,0.1);transition:opacity 0.25s ease;';
        document.body.appendChild(toastEl);
      }
      toastEl.textContent = msg;
      toastEl.style.opacity = '1';
      clearTimeout(toastTimer);
      toastTimer = setTimeout(function () {
        toastEl.style.opacity = '0';
      }, 3500);
    }

    document.querySelectorAll('[data-stub]').forEach(function (el) {
      el.addEventListener('click', function (e) {
        e.preventDefault();
        showToast(el.getAttribute('data-stub'));
      });
    });

    document.querySelectorAll('form[data-demo-form]').forEach(function (form) {
      form.addEventListener('submit', function (e) {
        e.preventDefault();
        var isKz = (document.documentElement.lang === 'kk' || window.location.pathname.indexOf('/kz/') !== -1);
        var toastMsg = isKz
          ? 'Өтінішіңіз үшін рақмет! «Topmaq oil» ЖШС өкілі сізбен жақын арада хабарласады.'
          : 'Спасибо за обращение! Представитель ТОО «Topmaq oil» свяжется с вами в ближайшее время.';
        showToast(toastMsg);
        form.reset();
      });
    });

    /* ------------------------------------------------------------
       8. Интерактивные аккордеоны FAQ (.lopal-faq-item)
       ------------------------------------------------------------ */
    document.addEventListener('click', function (e) {
      if (window.__LOPAL_VISUAL_EDITOR_ACTIVE) return;
      var qBtn = e.target.closest('.lopal-faq-question');
      if (!qBtn) return;
      var item = qBtn.closest('.lopal-faq-item');
      if (item) {
        item.classList.toggle('is-open');
      }
    });

    /* ------------------------------------------------------------
       9. Языковой переключатель RU | KZ (проверка и авто-монтаж)
       ------------------------------------------------------------ */
    (function ensureLanguageSwitcher() {
      var langSwitch = document.getElementById('langSwitch');
      var headerActions = document.querySelector('.header-actions, .selector-topbar-actions');
      if (!langSwitch && headerActions) {
        var isKz = isKazakhPage();
        var page = window.location.pathname.split('/').pop() || 'index.html';
        if (page.indexOf('.html') === -1) page = 'index.html';
        
        var sw = document.createElement('div');
        sw.className = 'lang-switch';
        sw.id = 'langSwitch';
        sw.title = 'Тілді таңдау / Выбор языка';
        if (isKz) {
          sw.innerHTML = '<a href="../' + page + '" class="lang-btn" title="Орысша нұсқа (RU)">RU</a>' +
                         '<span class="lang-sep">|</span>' +
                         '<span class="lang-btn is-active">KZ</span>';
        } else {
          sw.innerHTML = '<span class="lang-btn is-active">RU</span>' +
                         '<span class="lang-sep">|</span>' +
                         '<a href="kz/' + page + '" class="lang-btn" title="Қазақша нұсқа (KZ)">KZ</a>';
        }
        headerActions.insertBefore(sw, headerActions.firstChild);
      }
    })();

    /* ------------------------------------------------------------
       10. Галерея фото + превью PDF на карточках товаров (Вариант А + лайтбокс)
       ------------------------------------------------------------ */
    (function initProductGalleries() {
      var lb = null;
      var lbItems = [];
      var lbIdx = 0;

      function normalizeItems(raw) {
        if (!Array.isArray(raw)) return [];
        return raw.map(function (it) {
          if (typeof it === 'string') return { type: 'image', src: it };
          return it;
        });
      }

      function ensureLightbox() {
        if (lb) return lb;
        lb = document.createElement('div');
        lb.className = 'lopal-lightbox';
        lb.innerHTML =
          '<div class="lopal-lb-backdrop" data-lb-close></div>' +
          '<div class="lopal-lb-dialog" role="dialog" aria-modal="true">' +
            '<div class="lopal-lb-header">' +
              '<span class="lopal-lb-title" id="lopalLbTitle"></span>' +
              '<span class="lopal-lb-counter" id="lopalLbCounter"></span>' +
              '<button type="button" class="lopal-lb-close" data-lb-close aria-label="Закрыть">✕</button>' +
            '</div>' +
            '<div class="lopal-lb-stage">' +
              '<button type="button" class="lopal-lb-nav lopal-lb-prev" id="lopalLbPrev" aria-label="Предыдущее">‹</button>' +
              '<div class="lopal-lb-media-wrap" id="lopalLbMediaWrap">' +
                '<img id="lopalLbImg" src="" alt="">' +
                '<div class="lopal-lb-pdf-fallback" id="lopalLbPdfFallback" style="display:none;">📄</div>' +
              '</div>' +
              '<button type="button" class="lopal-lb-nav lopal-lb-next" id="lopalLbNext" aria-label="Следующее">›</button>' +
            '</div>' +
            '<div class="lopal-lb-pdf-bar" id="lopalLbPdfBar" style="display:none;">' +
              '<span class="lopal-lb-pdf-name" id="lopalLbPdfName"></span>' +
              '<a class="lopal-lb-pdf-open" id="lopalLbPdfOpen" href="#" target="_blank" rel="noopener">Открыть / скачать PDF ↗</a>' +
            '</div>' +
            '<div class="lopal-lb-thumbs" id="lopalLbThumbs"></div>' +
          '</div>';
        document.body.appendChild(lb);

        lb.addEventListener('click', function (e) {
          if (e.target.hasAttribute('data-lb-close')) closeLightbox();
        });
        document.getElementById('lopalLbMediaWrap').addEventListener('click', function () {
          var cur = lbItems[lbIdx];
          if (cur && cur.type === 'pdf' && cur.pdfUrl) {
            window.open(cur.pdfUrl, '_blank', 'noopener');
          }
        });
        document.getElementById('lopalLbPrev').addEventListener('click', function () { setLbIndex(lbIdx - 1); });
        document.getElementById('lopalLbNext').addEventListener('click', function () { setLbIndex(lbIdx + 1); });
        document.addEventListener('keydown', function (e) {
          if (!lb || !lb.classList.contains('is-open')) return;
          if (e.key === 'Escape') closeLightbox();
          else if (e.key === 'ArrowLeft') setLbIndex(lbIdx - 1);
          else if (e.key === 'ArrowRight') setLbIndex(lbIdx + 1);
        });
        return lb;
      }

      function setLbIndex(idx) {
        if (!lbItems.length) return;
        lbIdx = (idx + lbItems.length) % lbItems.length;
        var item = lbItems[lbIdx];
        var imgEl = document.getElementById('lopalLbImg');
        var fbEl = document.getElementById('lopalLbPdfFallback');
        var pdfBar = document.getElementById('lopalLbPdfBar');
        var mediaWrap = document.getElementById('lopalLbMediaWrap');

        if (item.type === 'pdf') {
          if (item.src) {
            imgEl.src = item.src;
            imgEl.style.display = '';
            fbEl.style.display = 'none';
          } else {
            imgEl.style.display = 'none';
            fbEl.style.display = 'flex';
          }
          mediaWrap.classList.add('is-pdf-clickable');
          mediaWrap.title = 'Нажмите, чтобы открыть PDF целиком';
          document.getElementById('lopalLbPdfName').textContent = '📄 ' + (item.name || 'Документ PDF');
          document.getElementById('lopalLbPdfOpen').href = item.pdfUrl || '#';
          pdfBar.style.display = 'flex';
        } else {
          imgEl.src = item.src || '';
          imgEl.style.display = '';
          fbEl.style.display = 'none';
          mediaWrap.classList.remove('is-pdf-clickable');
          mediaWrap.title = '';
          pdfBar.style.display = 'none';
        }

        document.getElementById('lopalLbCounter').textContent = lbItems.length > 1 ? ((lbIdx + 1) + ' / ' + lbItems.length) : '';
        document.getElementById('lopalLbPrev').style.display = lbItems.length > 1 ? '' : 'none';
        document.getElementById('lopalLbNext').style.display = lbItems.length > 1 ? '' : 'none';

        var thumbs = document.getElementById('lopalLbThumbs');
        if (lbItems.length > 1) {
          thumbs.style.display = 'flex';
          thumbs.innerHTML = lbItems.map(function (it, i) {
            var isPdf = it.type === 'pdf';
            var inner = it.src
              ? '<img src="' + it.src + '" alt="">'
              : '<span class="prod-thumb-pdf-fallback">📄</span>';
            var badge = isPdf ? '<span class="prod-thumb-pdf-tag">PDF</span>' : '';
            return '<button type="button" class="lopal-lb-thumb' + (i === lbIdx ? ' is-active' : '') + (isPdf ? ' is-pdf' : '') + '" data-lb-thumb="' + i + '" title="' + (it.name || '') + '">' + inner + badge + '</button>';
          }).join('');
          thumbs.querySelectorAll('[data-lb-thumb]').forEach(function (b) {
            b.addEventListener('click', function () { setLbIndex(parseInt(b.getAttribute('data-lb-thumb'), 10)); });
          });
        } else {
          thumbs.style.display = 'none';
        }
      }

      function openLightbox(items, startIdx, title) {
        ensureLightbox();
        lbItems = normalizeItems(items);
        document.getElementById('lopalLbTitle').textContent = title || '';
        setLbIndex(startIdx || 0);
        lb.classList.add('is-open');
        document.body.style.overflow = 'hidden';
      }

      function closeLightbox() {
        if (!lb) return;
        lb.classList.remove('is-open');
        document.body.style.overflow = '';
      }

      function updateCardGallery(card, newIdx) {
        var box = card.querySelector('[data-gallery]');
        if (!box) return;
        var items = [];
        try { items = normalizeItems(JSON.parse(box.getAttribute('data-gallery') || '[]')); } catch (e) {}
        if (!items.length) return;
        var idx = (newIdx + items.length) % items.length;
        var cur = items[idx];
        box.setAttribute('data-gallery-idx', String(idx));

        var imgEl = box.querySelector('.product-card-thumb');
        var pdfBar = box.querySelector('[data-gal-pdf-bar]');
        if (imgEl) {
          if (cur.type === 'pdf') {
            imgEl.src = cur.src || imgEl.src;
            imgEl.title = 'Нажмите, чтобы открыть PDF целиком';
            box.classList.add('is-showing-pdf');
          } else {
            imgEl.src = cur.src;
            imgEl.title = 'Нажмите для увеличения';
            box.classList.remove('is-showing-pdf');
          }
        }
        if (pdfBar) {
          if (cur.type === 'pdf') {
            var nameEl = pdfBar.querySelector('[data-gal-pdf-name]');
            var linkEl = pdfBar.querySelector('[data-gal-pdf-link]');
            if (nameEl) nameEl.textContent = cur.name || 'Документ PDF';
            if (linkEl) linkEl.href = cur.pdfUrl || '#';
            pdfBar.style.display = 'flex';
          } else {
            pdfBar.style.display = 'none';
          }
        }
        var cntEl = box.querySelector('[data-gal-count]');
        if (cntEl) cntEl.textContent = (idx + 1) + ' / ' + items.length;
        card.querySelectorAll('[data-gal-dot]').forEach(function (d, i) {
          d.classList.toggle('is-active', i === idx);
        });
      }

      document.addEventListener('click', function (e) {
        var prev = e.target.closest('[data-gal-prev]');
        if (prev) {
          e.preventDefault();
          e.stopPropagation();
          var cardP = prev.closest('.product-card, .dc-prod-card');
          var boxP = cardP && cardP.querySelector('[data-gallery]');
          if (cardP && boxP) updateCardGallery(cardP, parseInt(boxP.getAttribute('data-gallery-idx') || '0', 10) - 1);
          return;
        }
        var next = e.target.closest('[data-gal-next]');
        if (next) {
          e.preventDefault();
          e.stopPropagation();
          var cardN = next.closest('.product-card, .dc-prod-card');
          var boxN = cardN && cardN.querySelector('[data-gallery]');
          if (cardN && boxN) updateCardGallery(cardN, parseInt(boxN.getAttribute('data-gallery-idx') || '0', 10) + 1);
          return;
        }
        var dot = e.target.closest('[data-gal-dot]');
        if (dot) {
          e.preventDefault();
          e.stopPropagation();
          var cardD = dot.closest('.product-card, .dc-prod-card');
          if (cardD) updateCardGallery(cardD, parseInt(dot.getAttribute('data-gal-dot') || '0', 10));
          return;
        }
        var thumb = e.target.closest('[data-gallery-open]');
        if (thumb) {
          var boxO = thumb.closest('[data-gallery]');
          if (!boxO) return;
          var items = [];
          try { items = normalizeItems(JSON.parse(boxO.getAttribute('data-gallery') || '[]')); } catch (err) {}
          if (!items.length && thumb.src) items = [{ type: 'image', src: thumb.src }];
          var curIdx = parseInt(boxO.getAttribute('data-gallery-idx') || '0', 10);
          var cur = items[curIdx];
          if (cur && cur.type === 'pdf' && cur.pdfUrl) {
            window.open(cur.pdfUrl, '_blank', 'noopener');
          } else {
            openLightbox(items, curIdx, boxO.getAttribute('data-gallery-title') || thumb.alt || '');
          }
        }
      });
    })();

  });
})();
