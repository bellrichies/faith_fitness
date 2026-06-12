<?php

declare(strict_types=1);

/**
 * Database seeder runner.
 * Usage: php database/seeders/seed.php
 */

define('BASE_PATH', dirname(__DIR__, 2));

require_once BASE_PATH . '/vendor/autoload.php';

use Dotenv\Dotenv;

if (is_file(BASE_PATH . '/.env')) {
    Dotenv::createImmutable(BASE_PATH)->safeLoad();
}

$host     = $_ENV['DB_HOST']     ?? '127.0.0.1';
$port     = $_ENV['DB_PORT']     ?? '3306';
$database = $_ENV['DB_DATABASE'] ?? 'faith_fitness';
$username = $_ENV['DB_USERNAME'] ?? 'root';
$password = $_ENV['DB_PASSWORD'] ?? '';

try {
    $pdo = new PDO(
        "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (\PDOException $e) {
    echo "ERROR: Cannot connect: " . $e->getMessage() . PHP_EOL;
    exit(1);
}

echo "Seeding database...\n";

// ── Event Settings ────────────────────────────────────────────
$existing = $pdo->query('SELECT COUNT(*) AS cnt FROM event_settings')->fetch();
if ((int) $existing['cnt'] === 0) {
    $pdo->prepare(
        'INSERT INTO event_settings (event_name, tagline, description, sales_status, created_at, updated_at)
         VALUES (?, ?, ?, ?, NOW(), NOW())'
    )->execute([
        'Faith & Fitness Rally Lagos',
        'Strengthen Your Body. Renew Your Spirit. Connect With Purpose.',
        'A life-changing community event combining fitness activities, faith, inspiration, networking, and wellness in Lagos, Nigeria.',
        'open',
    ]);
    echo "  [OK] event_settings seeded.\n";
} else {
    echo "  [SKIP] event_settings already exists.\n";
}

// ── Ticket Packages ───────────────────────────────────────────
$existing = $pdo->query('SELECT COUNT(*) AS cnt FROM ticket_packages')->fetch();
if ((int) $existing['cnt'] === 0) {
    $regularBenefits = json_encode([
        'Access to all fitness sessions',
        'Networking break included',
        'Inspirational session access',
        'Games and engagement activities',
        'Group photo participation',
    ]);
    $premiumBenefits = json_encode([
        'All Regular Pass benefits',
        'Priority seating and registration',
        'Premium event package & kit',
        'VIP networking session',
        'Exclusive community access',
    ]);

    $stmt = $pdo->prepare(
        'INSERT INTO ticket_packages (name, slug, price, currency, benefits, is_active, sort_order, created_at, updated_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), NOW())'
    );

    $stmt->execute(['Regular Pass', 'regular-pass', '3500.00', 'NGN', $regularBenefits, 1, 1]);
    $stmt->execute(['Premium Pass', 'premium-pass', '9500.00', 'NGN', $premiumBenefits, 1, 2]);

    echo "  [OK] ticket_packages seeded (Regular ₦3,500 + Premium ₦9,500).\n";
} else {
    echo "  [SKIP] ticket_packages already exist.\n";
}

// ── FAQs ──────────────────────────────────────────────────────
$existing = $pdo->query('SELECT COUNT(*) AS cnt FROM faqs')->fetch();
if ((int) $existing['cnt'] === 0) {
    $faqs = [
        [1, 'Who can attend Faith & Fitness Rally Lagos?', 'Anyone interested in fitness, faith, wellness, and community is welcome — regardless of fitness level or background.'],
        [2, 'What is included in the Regular Pass?', 'The Regular Pass (₦3,500) gives you full access to all fitness sessions, the inspirational session, networking break, games, and activities.'],
        [3, 'What additional benefits does the Premium Pass offer?', 'The Premium Pass (₦9,500) includes all Regular Pass benefits plus priority seating, a premium event kit, VIP networking session, and exclusive community access.'],
        [4, 'How do I receive my registration confirmation?', 'After successful payment, you will receive a confirmation email with your registration code. Bring this code to the event for check-in.'],
        [5, 'What should I wear?', 'Comfortable sportswear and trainers are recommended. Bring a water bottle and be ready to move!'],
        [6, 'Is there parking at the venue?', '[PENDING: Parking details to be confirmed by the event organizer.]'],
        [7, 'Can I get a refund if I cannot attend?', '[PENDING: Refund and cancellation policy to be confirmed by the event organizer.]'],
        [8, 'How do I contact the organizers?', 'Use the WhatsApp support button on this page or the contact details in the footer.'],
    ];

    $stmt = $pdo->prepare(
        'INSERT INTO faqs (question, answer, is_active, sort_order, created_at, updated_at) VALUES (?, ?, 1, ?, NOW(), NOW())'
    );

    foreach ($faqs as [$order, $question, $answer]) {
        $stmt->execute([$question, $answer, $order]);
    }

    echo "  [OK] faqs seeded (" . count($faqs) . " FAQs).\n";
} else {
    echo "  [SKIP] faqs already exist.\n";
}

// ── Selfie Frame Settings ─────────────────────────────────────
$existing = $pdo->query('SELECT COUNT(*) AS cnt FROM selfie_frame_settings')->fetch();
if ((int) $existing['cnt'] === 0) {
    $pdo->prepare(
        'INSERT INTO selfie_frame_settings
             (is_enabled, active_template_id, event_date, event_venue, website_url, default_campaign_text, allow_text_selection)
         VALUES (1, NULL, ?, ?, ?, ?, 1)'
    )->execute([
        'Saturday, July 18, 2026',
        '12/13 Phidel College Street, Isheri-Olofin, Idimu, Lagos State',
        'faithfitness.cardinapoints.com.ng',
        "I'M JOINING THE MOVEMENT",
    ]);
    echo "  [OK] selfie_frame_settings seeded.\n";
} else {
    echo "  [SKIP] selfie_frame_settings already exists.\n";
}

// ── Selfie Frame Campaign Texts ───────────────────────────────
$existing = $pdo->query('SELECT COUNT(*) AS cnt FROM selfie_frame_campaign_texts')->fetch();
if ((int) $existing['cnt'] === 0) {
    $stmt = $pdo->prepare(
        'INSERT INTO selfie_frame_campaign_texts (text, is_active, sort_order) VALUES (?, 1, ?)'
    );

    $texts = [
        [1, "I'M JOINING THE MOVEMENT"],
        [2, 'I WILL BE THERE'],
        [3, 'SEE YOU AT FAITH & FITNESS RALLY'],
        [4, 'FIT FOR PURPOSE'],
    ];

    foreach ($texts as [$order, $text]) {
        $stmt->execute([$text, $order]);
    }

    echo "  [OK] selfie_frame_campaign_texts seeded (" . count($texts) . " texts).\n";
} else {
    echo "  [SKIP] selfie_frame_campaign_texts already exist.\n";
}

echo "Seeding complete.\n";
