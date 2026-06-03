<?php
declare(strict_types=1);

date_default_timezone_set('Europe/Moscow');

$business = [
    'name' => 'Русич авто',
    'rating' => '4,8',
    'ratingValue' => '4.8',
    'ratingCount' => 40,
    'reviewCount' => 26,
    'phoneDisplay' => '+7 (916) 968-52-31',
    'phoneHref' => '+79169685231',
    'address' => 'Московская область, городской округ Домодедово, Каширское шоссе, 61-й километр',
    'shortAddress' => 'Домодедово, 61-й км Каширского шоссе',
    'mapUrl' => 'https://yandex.ru/maps/-/CPXUvZjv',
    'hoursShort' => 'Пн-Сб 07:00-22:00, Вс выходной',
];

$vehicleLabels = [
    'tractor' => 'Трактор / сельхозтехника',
    'loader' => 'Фронтальный погрузчик',
    'truck' => 'Грузовая техника',
    'car' => 'Легковой автомобиль',
    'moto' => 'Мото',
    'fleet' => 'Парк техники / юрлицо',
    'other' => 'Другое',
];

$services = [
    [
        'icon' => 'wheel',
        'title' => 'Ремонт больших колес',
        'for' => 'Тракторы, сельхозтехника, фронтальные погрузчики.',
        'problem' => 'Проколы, боковые порезы, колесо сильно спускает, старый жгут не держит.',
        'result' => 'Мастер оценивает повреждение и предлагает ремонт, если шину можно сохранить.',
        'price' => 'В карточке указано: 100 ₽ за 1 шт. Итоговая стоимость зависит от повреждения.',
        'preset' => 'Нужен ремонт большого колеса: прокол, боковой порез или сильная потеря давления.',
    ],
    [
        'icon' => 'truck',
        'title' => 'Грузовой шиномонтаж',
        'for' => 'Грузовые автомобили и техника, где простой стоит дорого.',
        'problem' => 'Нужны снятие, установка, ремонт или обслуживание грузовой шины.',
        'result' => 'Работу согласуют по месту, диаметру и состоянию колеса до начала ремонта.',
        'price' => 'Цена зависит от размера, типа шины и сложности работ.',
        'preset' => 'Нужен грузовой шиномонтаж. Хочу уточнить стоимость и время заезда.',
    ],
    [
        'icon' => 'wrench',
        'title' => 'Вулканизация',
        'for' => 'Легковые, грузовые и крупные колеса при ремонтопригодных повреждениях.',
        'problem' => 'Прокол или порез нужно закрыть надежнее, чем временным решением.',
        'result' => 'Подбирается способ ремонта по месту повреждения и состоянию резины.',
        'price' => 'Точную цену называют после осмотра.',
        'preset' => 'Нужна вулканизация. Есть прокол или порез, хочу понять можно ли восстановить шину.',
    ],
    [
        'icon' => 'gauge',
        'title' => 'Балансировка',
        'for' => 'Легковые и грузовые колеса после ремонта, замены или сезонной переобувки.',
        'problem' => 'Есть вибрация, неравномерный износ или требуется корректная установка комплекта.',
        'result' => 'Колесо балансируют, чтобы снизить вибрации и нагрузку на подвеску.',
        'price' => 'Стоимость зависит от типа и размера колеса.',
        'preset' => 'Нужна балансировка колес. Подскажите стоимость по моему размеру.',
    ],
    [
        'icon' => 'disc',
        'title' => 'Прокатка дисков',
        'for' => 'Диски после удара, ямы или заметного биения.',
        'problem' => 'Колесо бьет, резина плохо садится, диск мог быть деформирован.',
        'result' => 'Диск осматривают и восстанавливают геометрию, если это возможно.',
        'price' => 'Цена зависит от повреждения диска.',
        'preset' => 'Нужна прокатка диска. Есть биение или подозрение на деформацию.',
    ],
    [
        'icon' => 'bike',
        'title' => 'Легковой и мотошиномонтаж',
        'for' => 'Легковые автомобили и мотоциклы.',
        'problem' => 'Сезонная замена, ремонт прокола, установка или обслуживание колес.',
        'result' => 'В отзывах отмечают быстрый шиномонтаж и рекомендации по резине и дискам.',
        'price' => 'Стоимость лучше уточнить по телефону перед визитом.',
        'preset' => 'Нужен легковой или мотошиномонтаж. Хочу записаться и уточнить цену.',
    ],
];

$problems = [
    [
        'title' => 'Колесо быстро спускает',
        'text' => 'Подходит для прокола, старого жгута, утечки по диску или повреждения вентиля.',
        'preset' => 'Колесо быстро спускает. Нужно найти причину и отремонтировать.',
    ],
    [
        'title' => 'Большой прокол или боковой порез',
        'text' => 'Сервис заявляет ремонт больших колес любой сложности, включая боковые порезы.',
        'preset' => 'Есть большой прокол или боковой порез. Нужно понять, можно ли сохранить шину.',
    ],
    [
        'title' => 'Нужна работа с крупной техникой',
        'text' => 'Тракторы, сельхозтехника, фронтальные погрузчики и грузовые колеса вынесены в первый приоритет.',
        'preset' => 'Нужен ремонт колеса на тракторе, сельхозтехнике, погрузчике или грузовой машине.',
    ],
    [
        'title' => 'Сезонная замена без лишнего ожидания',
        'text' => 'В отзывах отмечают, что ажиотажа как в Москве нет, а работы выполняют быстро.',
        'preset' => 'Нужна сезонная замена колес. Хочу уточнить ближайшее время заезда.',
    ],
];

$reviews = [
    [
        'author' => 'Татьяна П.',
        'date' => '17 мая 2025',
        'text' => 'Персонал приятный, очень вежливый. Сделали быстро. Буду рекомендовать вас друзьям.',
    ],
    [
        'author' => 'Petr Korobitsyn',
        'date' => '25 ноября 2024',
        'text' => 'Качественно поменял резину на двух комплектах и дал несколько рекомендаций.',
    ],
    [
        'author' => 'Никсон',
        'date' => '26 декабря 2024',
        'text' => 'Делают быстро и качественно. Цены прозрачные, без лишних наценок.',
    ],
    [
        'author' => 'Артур Евсеев',
        'date' => '6 мая 2024',
        'text' => 'Сразу говорили, что сколько проживет. Цена адекватная, делают хорошо.',
    ],
];

$features = [
    ['icon' => 'card', 'title' => 'Оплата картой', 'text' => 'Можно оплатить без наличных.'],
    ['icon' => 'wifi', 'title' => 'Wi-Fi', 'text' => 'Удобно, если ждете на месте.'],
    ['icon' => 'shield', 'title' => 'Гарантия', 'text' => 'Условия зависят от вида работы, уточняйте до ремонта.'],
    ['icon' => 'access', 'title' => 'Доступная среда', 'text' => 'Указаны парковка, кнопка вызова персонала, пандус и доступный вход.'],
    ['icon' => 'paw', 'title' => 'Можно с животными', 'text' => 'В карточке отмечено, что посещение с животными разрешено.'],
    ['icon' => 'coffee', 'title' => 'Комфорт ожидания', 'text' => 'В отзывах клиенты отмечают чай или кофе и возможность наблюдать за процессом.'],
];

$faqs = [
    [
        'q' => 'Можно ли починить боковой порез?',
        'a' => 'Да, в услугах указан ремонт проколов и боковых порезов на больших колесах. Окончательное решение мастер принимает после осмотра повреждения.',
    ],
    [
        'q' => 'Сколько стоит ремонт?',
        'a' => 'Подтвержденный ориентир из карточки: ремонт больших колес 100 ₽ за 1 шт. Для грузового шиномонтажа, вулканизации, балансировки и прокатки дисков цена зависит от размера и сложности.',
    ],
    [
        'q' => 'Можно ли сразу приехать без записи?',
        'a' => 'Сервис работает с понедельника по субботу с 07:00 до 22:00. Чтобы не ждать и сразу понять стоимость, лучше позвонить перед выездом.',
    ],
    [
        'q' => 'Работаете с автопарками и дорожными обращениями?',
        'a' => 'В отзывах есть опыт постоянного обслуживания транспорта, но условия для юрлиц и дорожной сети лучше уточнить по телефону до отправки водителя.',
    ],
    [
        'q' => 'Можно наблюдать за работой?',
        'a' => 'Один из клиентов отмечал, что ему разрешили наблюдать за процессом. Перед визитом лучше уточнить это у мастера, особенно если в ремзоне высокая загрузка.',
    ],
];

$formErrors = [];
$formData = [
    'name' => '',
    'phone' => '',
    'vehicle' => 'tractor',
    'problem' => '',
];

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function compact_text(string $value): string
{
    $value = trim($value);
    return preg_replace('/\s+/u', ' ', $value) ?? $value;
}

function work_status(): array
{
    $now = new DateTimeImmutable('now', new DateTimeZone('Europe/Moscow'));
    $day = (int) $now->format('N');
    $minutes = ((int) $now->format('H')) * 60 + (int) $now->format('i');
    $open = 7 * 60;
    $close = 22 * 60;

    if ($day === 7) {
        return ['Сегодня выходной', 'Ближайший рабочий день: понедельник с 07:00', false];
    }

    if ($minutes < $open) {
        return ['Сейчас закрыто', 'Откроемся сегодня в 07:00', false];
    }

    if ($minutes < $close) {
        return ['Сейчас открыто до 22:00', 'Можно позвонить и уточнить заезд', true];
    }

    if ($day === 6) {
        return ['Сейчас закрыто', 'Следующий рабочий день: понедельник с 07:00', false];
    }

    return ['Сейчас закрыто', 'Откроемся завтра в 07:00', false];
}

function icon(string $name): string
{
    $common = 'width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"';

    $icons = [
        'phone' => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1A19.5 19.5 0 0 1 5.2 12 19.8 19.8 0 0 1 2.1 3.4 2 2 0 0 1 4.1 1.3h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.4 2.1L8.1 9.2a16 16 0 0 0 6.7 6.7l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/>',
        'calendar' => '<path d="M8 2v4"/><path d="M16 2v4"/><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M3 10h18"/>',
        'map' => '<path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0z"/><circle cx="12" cy="10" r="3"/>',
        'star' => '<path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21 7 14.2 2 9.3l6.9-1L12 2z"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'wheel' => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3"/><path d="M12 3v6"/><path d="M12 15v6"/><path d="m4.2 7.5 5.2 3"/><path d="m14.6 13.5 5.2 3"/><path d="m19.8 7.5-5.2 3"/><path d="m9.4 13.5-5.2 3"/>',
        'truck' => '<path d="M3 6h12v10H3z"/><path d="M15 9h4l2 3v4h-6z"/><circle cx="7" cy="18" r="2"/><circle cx="18" cy="18" r="2"/>',
        'wrench' => '<path d="M14.7 6.3a4 4 0 0 0-5 5L3 18l3 3 6.7-6.7a4 4 0 0 0 5-5l-2.6 2.6-2.8-.7-.7-2.8 3.1-2.1z"/>',
        'gauge' => '<path d="M21 14a9 9 0 1 0-18 0"/><path d="M12 14l4-4"/><path d="M7 14h10"/>',
        'disc' => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="2"/><path d="M12 5v3"/><path d="M12 16v3"/><path d="M5 12h3"/><path d="M16 12h3"/>',
        'bike' => '<circle cx="6" cy="17" r="3"/><circle cx="18" cy="17" r="3"/><path d="M8 17l4-7 3 7"/><path d="M12 10h4l2 7"/><path d="M10 7h3"/>',
        'card' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18"/><path d="M7 15h3"/>',
        'wifi' => '<path d="M5 13a10 10 0 0 1 14 0"/><path d="M8.5 16.5a5 5 0 0 1 7 0"/><path d="M12 20h.01"/>',
        'shield' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>',
        'access' => '<circle cx="12" cy="4" r="2"/><path d="M12 6v8"/><path d="M8 10h8"/><path d="M9 22l3-8 3 8"/>',
        'paw' => '<circle cx="7" cy="8" r="2"/><circle cx="12" cy="6" r="2"/><circle cx="17" cy="8" r="2"/><path d="M7.5 15.5c0-2.2 2-4 4.5-4s4.5 1.8 4.5 4c0 1.7-1.2 2.5-2.6 2.5-.8 0-1.2-.4-1.9-.4s-1.1.4-1.9.4c-1.4 0-2.6-.8-2.6-2.5z"/>',
        'coffee' => '<path d="M4 8h12v6a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4z"/><path d="M16 10h2a2 2 0 0 1 0 4h-2"/><path d="M6 2v2"/><path d="M10 2v2"/><path d="M14 2v2"/>',
        'send' => '<path d="m22 2-7 20-4-9-9-4 20-7z"/><path d="M22 2 11 13"/>',
        'arrow' => '<path d="M5 12h14"/><path d="m13 6 6 6-6 6"/>',
        'check' => '<path d="m20 6-11 11-5-5"/>',
    ];

    return '<svg ' . $common . '>' . ($icons[$name] ?? $icons['check']) . '</svg>';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_type'] ?? '') === 'lead') {
    $formData['name'] = compact_text((string) ($_POST['name'] ?? ''));
    $formData['phone'] = compact_text((string) ($_POST['phone'] ?? ''));
    $formData['vehicle'] = (string) ($_POST['vehicle'] ?? 'tractor');
    $formData['problem'] = compact_text((string) ($_POST['problem'] ?? ''));
    $trap = trim((string) ($_POST['website'] ?? ''));

    if ($trap !== '') {
        header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?') . '?sent=1#lead');
        exit;
    }

    if ($formData['name'] === '') {
        $formErrors[] = 'Укажите имя, чтобы мастер понимал, как к вам обратиться.';
    }

    $digits = preg_replace('/\D+/', '', $formData['phone']) ?? '';
    if (strlen($digits) < 10 || strlen($digits) > 15) {
        $formErrors[] = 'Укажите телефон в понятном формате.';
    }

    if (!isset($vehicleLabels[$formData['vehicle']])) {
        $formData['vehicle'] = 'other';
    }

    if ($formData['problem'] === '') {
        $formErrors[] = 'Коротко опишите проблему с колесом или нужную услугу.';
    }

    if ($formErrors === []) {
        $storageDir = __DIR__ . DIRECTORY_SEPARATOR . 'storage';
        if (!is_dir($storageDir)) {
            mkdir($storageDir, 0775, true);
        }

        $leadFile = $storageDir . DIRECTORY_SEPARATOR . 'leads.csv';
        $isNewFile = !file_exists($leadFile) || filesize($leadFile) === 0;
        $handle = fopen($leadFile, 'ab');

        if ($handle === false) {
            $formErrors[] = 'Не удалось сохранить заявку. Пожалуйста, позвоните в сервис напрямую.';
        } else {
            flock($handle, LOCK_EX);
            if ($isNewFile) {
                fputcsv($handle, ['created_at', 'name', 'phone', 'vehicle', 'problem', 'source'], ';');
            }
            fputcsv($handle, [
                (new DateTimeImmutable('now', new DateTimeZone('Europe/Moscow')))->format('Y-m-d H:i:s'),
                $formData['name'],
                $formData['phone'],
                $vehicleLabels[$formData['vehicle']],
                $formData['problem'],
                'landing',
            ], ';');
            flock($handle, LOCK_UN);
            fclose($handle);

            header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?') . '?sent=1#lead');
            exit;
        }
    }
}

[$statusTitle, $statusNote, $isOpen] = work_status();
$sent = isset($_GET['sent']);

$jsonLd = [
    '@context' => 'https://schema.org',
    '@type' => 'AutoRepair',
    'name' => $business['name'],
    'telephone' => $business['phoneHref'],
    'url' => $business['mapUrl'],
    'sameAs' => [$business['mapUrl']],
    'image' => 'assets/industrial-hero.webp',
    'priceRange' => 'от 100 ₽',
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => 'Каширское шоссе, 61-й километр',
        'addressLocality' => 'городской округ Домодедово',
        'addressRegion' => 'Московская область',
        'addressCountry' => 'RU',
    ],
    'aggregateRating' => [
        '@type' => 'AggregateRating',
        'ratingValue' => $business['ratingValue'],
        'ratingCount' => $business['ratingCount'],
        'reviewCount' => $business['reviewCount'],
        'bestRating' => '5',
    ],
    'openingHoursSpecification' => [[
        '@type' => 'OpeningHoursSpecification',
        'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
        'opens' => '07:00',
        'closes' => '22:00',
    ]],
    'areaServed' => ['Домодедово', 'Каширское шоссе', 'Московская область'],
];
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Русич авто - ремонт больших колес и шиномонтаж в Домодедово</title>
    <meta name="description" content="Русич авто: ремонт больших колес тракторов, сельхозтехники и фронтальных погрузчиков, грузовой и легковой шиномонтаж на 61-м км Каширского шоссе. Рейтинг 4,8, запись по телефону.">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#12202a">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Русич авто - ремонт больших колес и шиномонтаж">
    <meta property="og:description" content="Проколы, боковые порезы, вулканизация, балансировка, грузовой шиномонтаж и прокатка дисков. Домодедово, 61-й км Каширского шоссе.">
    <meta property="og:image" content="assets/industrial-hero.webp">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="preload" href="assets/industrial-hero.webp" as="image" type="image/webp" fetchpriority="high">
    <link rel="stylesheet" href="assets/styles.css">
    <script type="application/ld+json"><?= json_encode($jsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT); ?></script>
</head>
<body id="top">
<a class="skip-link" href="#main">К содержанию</a>

<header class="site-header" aria-label="Шапка сайта">
    <div class="container header-grid">
        <a class="brand" href="#top" aria-label="Русич авто, перейти в начало">
            <span class="brand-mark"><?= icon('wheel'); ?></span>
            <span>
                <strong>Русич авто</strong>
                <small>шиномонтаж и ремонт колес</small>
            </span>
        </a>

        <nav class="main-nav" aria-label="Основные разделы">
            <a href="#services">Услуги</a>
            <a href="#price">Стоимость</a>
            <a href="#reviews">Отзывы</a>
            <a href="#contacts">Контакты</a>
        </nav>

        <div class="header-actions">
            <span class="status-pill <?= $isOpen ? 'is-open' : 'is-closed'; ?>">
                <span class="status-dot" aria-hidden="true"></span>
                <?= e($statusTitle); ?>
            </span>
            <a class="header-phone" href="tel:<?= e($business['phoneHref']); ?>">
                <?= icon('phone'); ?>
                <span><?= e($business['phoneDisplay']); ?></span>
            </a>
        </div>
    </div>
</header>

<main id="main">
    <section class="hero section-band" aria-labelledby="hero-title">
        <div class="hero-visual" aria-label="Ремонт большого колеса">
            <picture>
                <source srcset="assets/industrial-hero.webp" type="image/webp">
                <img src="assets/industrial-hero.png" alt="Мастер ремонтирует большое колесо спецтехники в индустриальном шиномонтажном боксе" width="1800" height="1013" fetchpriority="high">
            </picture>
        </div>

        <div class="container hero-grid">
            <div class="hero-copy">
                <p class="eyebrow"><?= e($business['shortAddress']); ?></p>
                <h1 id="hero-title"><span>Ремонт больших</span><span>колес в Домодедово</span></h1>
                <p class="hero-lead">Тракторы, сельхозтехника, фронтальные погрузчики, грузовые, легковые и мото колеса. Проколы, боковые порезы, вулканизация, балансировка и прокатка дисков.</p>

                <div class="hero-actions">
                    <a class="button button-primary" href="tel:<?= e($business['phoneHref']); ?>">
                        <?= icon('phone'); ?>
                        Позвонить в сервис
                    </a>
                    <a class="button button-secondary" href="#lead" data-scroll>
                        <?= icon('calendar'); ?>
                        Оставить заявку
                    </a>
                </div>

                <ul class="proof-list" aria-label="Ключевые факты">
                    <li><?= icon('star'); ?><span><strong><?= e($business['rating']); ?>/5</strong> по <?= (int) $business['ratingCount']; ?> оценкам</span></li>
                    <li><?= icon('clock'); ?><span><strong><?= e($business['hoursShort']); ?></strong><small><?= e($statusNote); ?></small></span></li>
                    <li><?= icon('wrench'); ?><span><strong>Большие колеса от 100 ₽</strong><small>точно после осмотра</small></span></li>
                </ul>
            </div>

            <aside class="lead-card" id="lead" aria-labelledby="lead-title">
                <div class="lead-card-head">
                    <p class="eyebrow">Запись без лишних вопросов</p>
                    <h2 id="lead-title">Опишите колесо - мастер уточнит заезд и цену</h2>
                </div>

                <?php if ($sent): ?>
                    <div class="form-message is-success" role="status">
                        <?= icon('check'); ?>
                        Заявка отправлена. Если ремонт срочный, лучше сразу позвонить.
                    </div>
                <?php endif; ?>

                <?php if ($formErrors !== []): ?>
                    <div class="form-message is-error" role="alert">
                        <strong>Проверьте форму:</strong>
                        <ul>
                            <?php foreach ($formErrors as $error): ?>
                                <li><?= e($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form class="lead-form" method="post" action="#lead">
                    <input type="hidden" name="form_type" value="lead">
                    <label class="trap">Сайт <input type="text" name="website" tabindex="-1" autocomplete="off"></label>

                    <div class="field">
                        <label for="name">Имя</label>
                        <input id="name" name="name" type="text" autocomplete="name" value="<?= e($formData['name']); ?>" required placeholder="Например, Алексей">
                    </div>

                    <div class="field">
                        <label for="phone">Телефон</label>
                        <input id="phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" value="<?= e($formData['phone']); ?>" required placeholder="+7 916 968-52-31">
                    </div>

                    <div class="field">
                        <label for="vehicle">Тип техники</label>
                        <select id="vehicle" name="vehicle" required>
                            <?php foreach ($vehicleLabels as $value => $label): ?>
                                <option value="<?= e($value); ?>" <?= $formData['vehicle'] === $value ? 'selected' : ''; ?>><?= e($label); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="field">
                        <label for="problem">Что случилось</label>
                        <textarea id="problem" name="problem" rows="4" required placeholder="Например: большой прокол, жгут не держит, колесо спускает"><?= e($formData['problem']); ?></textarea>
                    </div>

                    <button class="button button-primary button-full" type="submit">
                        <?= icon('send'); ?>
                        Отправить заявку
                    </button>
                    <p class="form-note">Для срочного ремонта звонок быстрее: мастер сразу уточнит тип колеса и загрузку.</p>
                </form>
            </aside>
        </div>
    </section>

    <section class="section" id="problems" aria-labelledby="problems-title">
        <div class="container">
            <div class="section-head">
                <p class="eyebrow">Быстрый выбор</p>
                <h2 id="problems-title">Когда стоит звонить в Русич авто</h2>
                <p>Блок помогает не разбираться в терминах шиномонтажа. Выберите ситуацию, а форма сама подставит понятное описание для мастера.</p>
            </div>

            <div class="problem-grid">
                <?php foreach ($problems as $problem): ?>
                    <article class="problem-card">
                        <h3><?= e($problem['title']); ?></h3>
                        <p><?= e($problem['text']); ?></p>
                        <button class="text-action" type="button" data-problem="<?= e($problem['preset']); ?>">
                            <?= icon('arrow'); ?>
                            Уточнить по этой проблеме
                        </button>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section section-muted" id="services" aria-labelledby="services-title">
        <div class="container">
            <div class="section-head">
                <p class="eyebrow">Услуги без сложных терминов</p>
                <h2 id="services-title">Что делают и в какой ситуации это нужно</h2>
                <p>Каждая услуга описана через тип техники, проблему и ожидаемый результат, чтобы клиенту было проще выбрать нужное и не переплачивать за лишнее.</p>
            </div>

            <div class="service-grid">
                <?php foreach ($services as $service): ?>
                    <article class="service-card">
                        <div class="service-icon"><?= icon($service['icon']); ?></div>
                        <h3><?= e($service['title']); ?></h3>
                        <dl>
                            <div>
                                <dt>Для кого</dt>
                                <dd><?= e($service['for']); ?></dd>
                            </div>
                            <div>
                                <dt>Когда поможет</dt>
                                <dd><?= e($service['problem']); ?></dd>
                            </div>
                            <div>
                                <dt>Что получите</dt>
                                <dd><?= e($service['result']); ?></dd>
                            </div>
                        </dl>
                        <p class="service-price"><?= e($service['price']); ?></p>
                        <button class="text-action" type="button" data-problem="<?= e($service['preset']); ?>">
                            <?= icon('arrow'); ?>
                            Спросить про услугу
                        </button>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="service-media-grid" aria-label="Рабочие направления сервиса">
                <figure class="media-panel media-panel-large">
                    <picture>
                        <source srcset="assets/industrial-vulcanization.webp" type="image/webp">
                        <img src="assets/industrial-vulcanization.png" alt="Крупный план ремонта и вулканизации тяжелой шины" loading="lazy" width="1200" height="900">
                    </picture>
                    <figcaption>
                        <span>Вулканизация и ремонт</span>
                        <strong>Сначала осмотр повреждения, затем согласование способа ремонта.</strong>
                    </figcaption>
                </figure>

                <figure class="media-panel">
                    <picture>
                        <source srcset="assets/industrial-fleet.webp" type="image/webp">
                        <img src="assets/industrial-fleet.png" alt="Сервисная зона с грузовыми и сельскохозяйственными колесами" loading="lazy" width="1200" height="900">
                    </picture>
                    <figcaption>
                        <span>Грузовые и крупные колеса</span>
                        <strong>Подходит для техники, где важно быстро понять заезд и стоимость.</strong>
                    </figcaption>
                </figure>
            </div>
        </div>
    </section>

    <section class="section" id="price" aria-labelledby="price-title">
        <div class="container clarity-grid">
            <div class="clarity-copy">
                <p class="eyebrow">Против переплаты</p>
                <h2 id="price-title">Стоимость согласуют до ремонта, а не после него</h2>
                <p>На странице указан только подтвержденный ценовой ориентир из карточки. Остальные работы зависят от диаметра, типа техники, состояния диска и сложности повреждения, поэтому точная цена появляется после осмотра.</p>
                <ul class="check-list">
                    <li><?= icon('check'); ?>Сначала осмотр повреждения и типа колеса.</li>
                    <li><?= icon('check'); ?>Затем объяснение варианта ремонта и стоимости.</li>
                    <li><?= icon('check'); ?>После согласования мастер выполняет работу.</li>
                    <li><?= icon('check'); ?>Если шину лучше не ремонтировать, это нужно понять до оплаты лишней работы.</li>
                </ul>
            </div>

            <div class="price-box" aria-label="Подтвержденный ценовой ориентир">
                <span>Факт из карточки</span>
                <strong>100 ₽ / 1 шт.</strong>
                <p>Ремонт больших колес. Для проколов, боковых порезов, грузового шиномонтажа, балансировки и прокатки дисков точную стоимость уточняйте по телефону или после осмотра.</p>
                <a class="button button-secondary" href="tel:<?= e($business['phoneHref']); ?>">
                    <?= icon('phone'); ?>
                    Уточнить цену
                </a>
            </div>
        </div>
    </section>

    <section class="section section-muted" aria-labelledby="process-title">
        <div class="container">
            <div class="section-head">
                <p class="eyebrow">Как проходит обращение</p>
                <h2 id="process-title">Понятный сценарий от звонка до готового колеса</h2>
            </div>

            <ol class="process-list">
                <li>
                    <span>1</span>
                    <div>
                        <h3>Вы называете технику и проблему</h3>
                        <p>Например: тракторное колесо, боковой порез, грузовая шина, сезонная замена или диск с биением.</p>
                    </div>
                </li>
                <li>
                    <span>2</span>
                    <div>
                        <h3>Мастер уточняет заезд и осматривает колесо</h3>
                        <p>Это нужно, чтобы не обещать цену без понимания размера, повреждения и ремонтопригодности.</p>
                    </div>
                </li>
                <li>
                    <span>3</span>
                    <div>
                        <h3>Согласовывается работа</h3>
                        <p>По отзывам клиенты отмечают, что им рассказывают и показывают, что происходит с резиной и дисками.</p>
                    </div>
                </li>
                <li>
                    <span>4</span>
                    <div>
                        <h3>Ремонт, балансировка или рекомендации</h3>
                        <p>После работы мастер может подсказать, как обслуживать диск и резину дальше.</p>
                    </div>
                </li>
            </ol>
        </div>
    </section>

    <section class="section" id="reviews" aria-labelledby="reviews-title">
        <div class="container reviews-layout">
            <div class="reviews-summary">
                <p class="eyebrow">Доверие по фактам</p>
                <h2 id="reviews-title">Рейтинг 4,8 и 40 оценок на Яндекс.Картах</h2>
                <p>В отзывах чаще всего повторяются три мотива: быстро делают, объясняют по работе и держат адекватные цены. Ниже короткие фрагменты отзывов, без длинной простыни.</p>
                <a class="button button-secondary" href="<?= e($business['mapUrl']); ?>" target="_blank" rel="noopener">
                    <?= icon('map'); ?>
                    Открыть карточку на Яндекс.Картах
                </a>
            </div>

            <div class="review-grid">
                <?php foreach ($reviews as $review): ?>
                    <article class="review-card">
                        <div class="review-rating" aria-label="Положительный отзыв">
                            <?= icon('star'); ?> <?= icon('star'); ?> <?= icon('star'); ?> <?= icon('star'); ?> <?= icon('star'); ?>
                        </div>
                        <blockquote>«<?= e($review['text']); ?>»</blockquote>
                        <footer>
                            <strong><?= e($review['author']); ?></strong>
                            <span><?= e($review['date']); ?></span>
                        </footer>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="honesty-note">
                <strong>Что честно уточнить заранее</strong>
                <p>В отзывах встречаются замечания по коммуникации и обращениям через дорожную сеть. Если вы отправляете водителя по корпоративному договору или через сторонний сервис, лучше заранее проговорить условия по телефону.</p>
            </div>
        </div>
    </section>

    <section class="section section-muted" aria-labelledby="features-title">
        <div class="container">
            <div class="section-head">
                <p class="eyebrow">Удобство на месте</p>
                <h2 id="features-title">Что важно для визита</h2>
                <p>Не только ремонт, но и бытовые детали, которые влияют на решение приехать именно сюда.</p>
            </div>

            <div class="feature-grid">
                <?php foreach ($features as $feature): ?>
                    <article class="feature-card">
                        <span><?= icon($feature['icon']); ?></span>
                        <h3><?= e($feature['title']); ?></h3>
                        <p><?= e($feature['text']); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section cta-band" aria-labelledby="cta-title">
        <div class="container cta-grid">
            <div>
                <p class="eyebrow">Самый быстрый путь</p>
                <h2 id="cta-title">Если колесо уже спускает, звоните сразу</h2>
                <p>По телефону проще назвать размер, технику, тип повреждения и понять, когда лучше подъехать.</p>
            </div>
            <div class="cta-actions">
                <a class="button button-primary" href="tel:<?= e($business['phoneHref']); ?>">
                    <?= icon('phone'); ?>
                    <?= e($business['phoneDisplay']); ?>
                </a>
                <a class="button button-light" href="#lead" data-scroll>
                    <?= icon('calendar'); ?>
                    Оставить заявку
                </a>
            </div>
        </div>
    </section>

    <section class="section" aria-labelledby="faq-title">
        <div class="container faq-layout">
            <div class="section-head compact">
                <p class="eyebrow">Вопросы перед визитом</p>
                <h2 id="faq-title">Короткие ответы без ожидания звонка</h2>
            </div>

            <div class="faq-list">
                <?php foreach ($faqs as $faq): ?>
                    <details>
                        <summary><?= e($faq['q']); ?></summary>
                        <p><?= e($faq['a']); ?></p>
                    </details>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section section-muted contacts" id="contacts" aria-labelledby="contacts-title">
        <div class="container contacts-grid">
            <div>
                <p class="eyebrow">Контакты</p>
                <h2 id="contacts-title">Русич авто на Каширском шоссе</h2>
                <p class="contact-address"><?= e($business['address']); ?></p>
                <div class="contact-actions">
                    <a class="button button-primary" href="tel:<?= e($business['phoneHref']); ?>">
                        <?= icon('phone'); ?>
                        Позвонить
                    </a>
                    <a class="button button-secondary" href="<?= e($business['mapUrl']); ?>" target="_blank" rel="noopener">
                        <?= icon('map'); ?>
                        Построить маршрут
                    </a>
                </div>
            </div>

            <div class="contact-panel">
                <h3>Режим работы</h3>
                <dl class="hours-list">
                    <div><dt>Понедельник</dt><dd>07:00-22:00</dd></div>
                    <div><dt>Вторник</dt><dd>07:00-22:00</dd></div>
                    <div><dt>Среда</dt><dd>07:00-22:00</dd></div>
                    <div><dt>Четверг</dt><dd>07:00-22:00</dd></div>
                    <div><dt>Пятница</dt><dd>07:00-22:00</dd></div>
                    <div><dt>Суббота</dt><dd>07:00-22:00</dd></div>
                    <div><dt>Воскресенье</dt><dd>Выходной</dd></div>
                </dl>
                <p class="status-line <?= $isOpen ? 'is-open' : 'is-closed'; ?>">
                    <span class="status-dot" aria-hidden="true"></span>
                    <?= e($statusTitle); ?>. <?= e($statusNote); ?>.
                </p>
            </div>
        </div>
    </section>
</main>

<footer class="site-footer">
    <div class="container footer-grid">
        <p><strong>Русич авто</strong> - шиномонтаж, вулканизация, балансировка, прокатка дисков и ремонт больших колес.</p>
        <a href="<?= e($business['mapUrl']); ?>" target="_blank" rel="noopener">Карточка на Яндекс.Картах</a>
    </div>
</footer>

<div class="sticky-actions" aria-label="Быстрые действия">
    <a href="tel:<?= e($business['phoneHref']); ?>"><?= icon('phone'); ?> Позвонить</a>
    <a href="#lead" data-scroll><?= icon('calendar'); ?> Заявка</a>
</div>

<script src="assets/app.js" defer></script>
</body>
</html>
