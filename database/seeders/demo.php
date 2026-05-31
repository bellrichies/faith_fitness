<?php

declare(strict_types=1);

/**
 * Comprehensive demo data seeder.
 * Populates every table with realistic, testable demo data.
 *
 * Usage:  php database/seeders/demo.php
 *
 * Idempotent-ish: it clears demo-generated rows from transactional tables
 * before re-seeding so it can be run repeatedly. Base config (event_settings,
 * ticket_packages, faqs) is upserted via the core seeder first.
 *
 * Demo admin credentials (created here):
 *   super_admin    : admin@faithfitness.test     / Password123!
 *   event_manager  : manager@faithfitness.test   / Password123!
 *   checkin_staff  : checkin@faithfitness.test    / Password123!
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
        $username, $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (\PDOException $e) {
    echo "ERROR: Cannot connect: " . $e->getMessage() . PHP_EOL;
    exit(1);
}

echo "════════════════════════════════════════════\n";
echo "  Faith & Fitness Rally Lagos — Demo Seeder\n";
echo "════════════════════════════════════════════\n\n";

/** Helper: random datetime within the last N days */
function randDate(int $daysBack, int $daysOffset = 0): string {
    $start = strtotime("-{$daysBack} days");
    $end   = strtotime("-{$daysOffset} days");
    return date('Y-m-d H:i:s', random_int($start, $end));
}
function pick(array $arr) { return $arr[array_rand($arr)]; }

// ════════════════════════════════════════════════════════════════
//  1. EVENT SETTINGS (configured for launch)
// ════════════════════════════════════════════════════════════════
$count = (int) $pdo->query('SELECT COUNT(*) c FROM event_settings')->fetch()['c'];
if ($count === 0) {
    $pdo->prepare(
        'INSERT INTO event_settings (event_name, tagline, description, event_date, event_time, venue, contact_phone, contact_email, whatsapp_group_url, capacity, sales_status, created_at, updated_at)
         VALUES (?,?,?,?,?,?,?,?,?,?,?,NOW(),NOW())'
    )->execute([
        'Faith & Fitness Rally Lagos',
        'Strengthen Your Body. Renew Your Spirit. Connect With Purpose.',
        'A life-changing community event combining fitness activities, faith, inspiration, networking, and wellness in Lagos, Nigeria.',
        date('Y-m-d', strtotime('+45 days')),
        '08:00:00',
        'Teslim Balogun Stadium, Surulere, Lagos',
        '+234 801 234 5678',
        'hello@faithfitnesslagos.ng',
        'https://chat.whatsapp.com/DEMOGROUPINVITELINK1234',
        500,
        'open',
    ]);
    echo "✓ event_settings configured (date, venue, contacts, WhatsApp group)\n";
} else {
    $pdo->prepare(
        'UPDATE event_settings SET event_date=?, event_time=?, venue=?, contact_phone=?, contact_email=?, whatsapp_group_url=?, capacity=?, sales_status=?, updated_at=NOW()'
    )->execute([
        date('Y-m-d', strtotime('+45 days')), '08:00:00',
        'Teslim Balogun Stadium, Surulere, Lagos',
        '+234 801 234 5678', 'hello@faithfitnesslagos.ng',
        'https://chat.whatsapp.com/DEMOGROUPINVITELINK1234', 500, 'open',
    ]);
    echo "✓ event_settings updated\n";
}

// ════════════════════════════════════════════════════════════════
//  2. TICKET PACKAGES
// ════════════════════════════════════════════════════════════════
$count = (int) $pdo->query('SELECT COUNT(*) c FROM ticket_packages')->fetch()['c'];
if ($count === 0) {
    $stmt = $pdo->prepare('INSERT INTO ticket_packages (name, slug, price, currency, benefits, is_active, sort_order, created_at, updated_at) VALUES (?,?,?,?,?,?,?,NOW(),NOW())');
    $stmt->execute(['Regular Pass','regular-pass','3500.00','NGN', json_encode(['Access to all fitness sessions','Networking break included','Inspirational session access','Games & engagement activities','Group photo participation']), 1, 1]);
    $stmt->execute(['Premium Pass','premium-pass','9500.00','NGN', json_encode(['All Regular Pass benefits','Priority seating & registration','Premium event package & kit','VIP networking session','Exclusive community access']), 1, 2]);
    echo "✓ ticket_packages seeded (Regular ₦3,500 + Premium ₦9,500)\n";
} else {
    echo "• ticket_packages already present\n";
}
$packages = $pdo->query('SELECT id, slug, price, currency FROM ticket_packages')->fetchAll();
$pkgBySlug = [];
foreach ($packages as $p) { $pkgBySlug[$p['slug']] = $p; }

// ════════════════════════════════════════════════════════════════
//  3. FAQs
// ════════════════════════════════════════════════════════════════
$count = (int) $pdo->query('SELECT COUNT(*) c FROM faqs')->fetch()['c'];
if ($count === 0) {
    $faqs = [
        ['Who can attend Faith & Fitness Rally Lagos?','Anyone interested in fitness, faith, wellness, and community is welcome — regardless of fitness level or background.'],
        ['What is included in the Regular Pass?','The Regular Pass (₦3,500) gives you full access to all fitness sessions, the inspirational session, networking break, games, and activities.'],
        ['What additional benefits does the Premium Pass offer?','The Premium Pass (₦9,500) includes all Regular Pass benefits plus priority seating, a premium event kit, VIP networking session, and exclusive community access.'],
        ['How do I receive my registration confirmation?','After successful payment you will receive a confirmation email with your registration code. Bring this code to the event for check-in.'],
        ['What should I wear?','Comfortable sportswear and trainers are recommended. Bring a water bottle and be ready to move!'],
        ['Is there parking at the venue?','Yes — secure parking is available at Teslim Balogun Stadium. Arrive early as spaces fill up quickly.'],
        ['Can I get a refund if I cannot attend?','Tickets are transferable up to 48 hours before the event. Contact our support team via WhatsApp for assistance.'],
        ['How do I contact the organizers?','Use the WhatsApp support button on this page or the contact details in the footer.'],
    ];
    $stmt = $pdo->prepare('INSERT INTO faqs (question, answer, is_active, sort_order, created_at, updated_at) VALUES (?,?,1,?,NOW(),NOW())');
    foreach ($faqs as $i => [$q,$a]) { $stmt->execute([$q,$a,$i+1]); }
    echo "✓ faqs seeded (" . count($faqs) . ")\n";
} else {
    echo "• faqs already present\n";
}

// ════════════════════════════════════════════════════════════════
//  4. ADMIN USERS (one per role)
// ════════════════════════════════════════════════════════════════
$admins = [
    ['System Administrator', 'admin@faithfitness.test',   'super_admin'],
    ['Event Manager',        'manager@faithfitness.test', 'event_manager'],
    ['Check-In Staff',       'checkin@faithfitness.test', 'checkin_staff'],
];
$hash = password_hash('Password123!', PASSWORD_BCRYPT, ['cost' => 10]);
$stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, role, status, last_login_at, created_at, updated_at) VALUES (?,?,?,?,?,?,NOW(),NOW())');
$created = 0;
foreach ($admins as [$name,$email,$role]) {
    $exists = $pdo->prepare('SELECT id FROM users WHERE email = ?'); $exists->execute([$email]);
    if (! $exists->fetch()) {
        $stmt->execute([$name,$email,$hash,$role,'active', randDate(30,1)]);
        $created++;
    }
}
echo "✓ users seeded ({$created} admin accounts; pwd: Password123!)\n";
$superAdminId = (int) ($pdo->query("SELECT id FROM users WHERE role='super_admin' LIMIT 1")->fetch()['id'] ?? 0);
$checkinId    = (int) ($pdo->query("SELECT id FROM users WHERE role='checkin_staff' LIMIT 1")->fetch()['id'] ?? 0);

// ════════════════════════════════════════════════════════════════
//  5. Clear prior demo transactional rows (clean re-seed)
// ════════════════════════════════════════════════════════════════
echo "\nClearing previous demo transactional data...\n";
$pdo->exec('SET FOREIGN_KEY_CHECKS=0');
foreach (['check_in_logs','payments','registrations','sponsor_enquiries','contact_messages','lead_captures','media_items','testimonials','email_jobs','admin_audit_logs'] as $t) {
    $pdo->exec("DELETE FROM {$t}");
    $pdo->exec("ALTER TABLE {$t} AUTO_INCREMENT = 1");
}
$pdo->exec('SET FOREIGN_KEY_CHECKS=1');
echo "✓ cleared\n\n";

// ════════════════════════════════════════════════════════════════
//  6. REGISTRATIONS + PAYMENTS (realistic mix of statuses)
// ════════════════════════════════════════════════════════════════
$firstNames = ['Tunde','Chioma','Emeka','Aisha','Bola','Ngozi','Yusuf','Funke','Ibrahim','Adaeze','Segun','Zainab','Kunle','Ifeoma','Musa','Temitope','Obinna','Halima','Femi','Blessing','David','Grace','Samuel','Esther','Daniel','Patience','Joshua','Mary','Peter','Ruth'];
$lastNames  = ['Adeyemi','Okafor','Bello','Eze','Mohammed','Okonkwo','Abubakar','Oluwaseun','Nwosu','Balogun','Yakubu','Chukwu','Lawal','Onyeka','Suleiman','Adebayo','Ogu','Ibrahim','Akinwale','Uche'];
$genders    = ['male','female','other',''];
$ageRanges  = ['18–24','25–34','35–44','45–54','55+',''];
$fitness    = ['beginner','intermediate','advanced',''];
$medical    = ['','','Mild asthma — carry inhaler','Knee injury, low-impact only','None','Lactose intolerant'];

// Status distribution for ~50 registrations
$statusPlan = array_merge(
    array_fill(0, 28, 'paid'),
    array_fill(0, 4,  'checked_in'),
    array_fill(0, 9,  'pending_payment'),
    array_fill(0, 4,  'payment_processing'),
    array_fill(0, 3,  'failed'),
    array_fill(0, 2,  'cancelled'),
);
shuffle($statusPlan);

$regStmt = $pdo->prepare(
    'INSERT INTO registrations (ticket_package_id, registration_code, full_name, phone, email, gender, age_range, emergency_contact, fitness_level, medical_note, waiver_accepted_at, consent_accepted_at, privacy_consent_at, status, amount, currency, paid_at, checked_in_at, created_at, updated_at)
     VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)'
);
$payStmt = $pdo->prepare(
    'INSERT INTO payments (registration_id, gateway, reference, amount, currency, status, authorization_url, gateway_response, paid_at, failed_at, created_at, updated_at)
     VALUES (?,?,?,?,?,?,?,?,?,?,?,?)'
);
$checkinStmt = $pdo->prepare(
    'INSERT INTO check_in_logs (registration_id, checked_in_by, checked_in_at, method, notes) VALUES (?,?,?,?,?)'
);

$usedEmails = [];
$regCount = 0; $payCount = 0; $checkinCount = 0;
$year = date('Y');

foreach ($statusPlan as $idx => $status) {
    $fn = pick($firstNames); $ln = pick($lastNames);
    $name = "{$fn} {$ln}";
    $emailBase = strtolower($fn . '.' . $ln);
    $email = $emailBase . '@example.com';
    $n = 1;
    while (isset($usedEmails[$email])) { $email = $emailBase . (++$n) . '@example.com'; }
    $usedEmails[$email] = true;

    $phone = '+23480' . str_pad((string) random_int(10000000, 99999999), 8, '0', STR_PAD_LEFT);
    $isPremium = random_int(1, 100) <= 35;
    $pkg = $isPremium ? $pkgBySlug['premium-pass'] : $pkgBySlug['regular-pass'];
    $amount = $pkg['price'];
    $code = sprintf('FFRL-%s-%s', $year, strtoupper(substr(bin2hex(random_bytes(4)), 0, 6)));

    $createdAt = randDate(40, 0);
    $paidAt    = null; $checkedInAt = null;
    if (in_array($status, ['paid','checked_in'], true)) {
        $paidAt = date('Y-m-d H:i:s', strtotime($createdAt) + random_int(120, 3600));
    }
    if ($status === 'checked_in') {
        $checkedInAt = date('Y-m-d H:i:s', strtotime($paidAt) + random_int(3600, 86400));
    }

    $regStmt->execute([
        $pkg['id'], $code, $name, $phone, $email,
        pick($genders), pick($ageRanges),
        random_int(0,1) ? pick($firstNames).' '.pick($lastNames).' (+23480'.random_int(10000000,99999999).')' : null,
        pick($fitness), pick($medical),
        $createdAt, random_int(0,1) ? $createdAt : null, $createdAt,
        $status, $amount, $pkg['currency'], $paidAt, $checkedInAt, $createdAt, $paidAt ?? $createdAt,
    ]);
    $regId = (int) $pdo->lastInsertId();
    $regCount++;

    // Payments
    $ref = 'FFRL-' . strtoupper(bin2hex(random_bytes(8)));
    if (in_array($status, ['paid','checked_in'], true)) {
        // Some have a prior failed attempt then success
        if (random_int(1, 100) <= 20) {
            $payStmt->execute([$regId,'paystack','FFRL-'.strtoupper(bin2hex(random_bytes(8))),$amount,'NGN','failed',null,json_encode(['status'=>'failed','channel'=>'card']),null,$createdAt,$createdAt,$createdAt]);
            $payCount++;
        }
        $payStmt->execute([$regId,'paystack',$ref,$amount,'NGN','success','https://checkout.paystack.com/'.bin2hex(random_bytes(6)),json_encode(['status'=>'success','channel'=>pick(['card','bank','ussd','transfer']),'paid_at'=>$paidAt]),$paidAt,null,$createdAt,$paidAt]);
        $payCount++;
    } elseif ($status === 'payment_processing') {
        $payStmt->execute([$regId,'paystack',$ref,$amount,'NGN','pending','https://checkout.paystack.com/'.bin2hex(random_bytes(6)),null,null,null,$createdAt,$createdAt]);
        $payCount++;
    } elseif ($status === 'failed') {
        $payStmt->execute([$regId,'paystack',$ref,$amount,'NGN','failed',null,json_encode(['status'=>'failed','message'=>'Declined by bank']),null,$createdAt,$createdAt,$createdAt]);
        $payCount++;
    }
    // pending_payment & cancelled: no completed payment record (cancelled may have abandoned)
    elseif ($status === 'cancelled') {
        $payStmt->execute([$regId,'paystack',$ref,$amount,'NGN','abandoned',null,null,null,null,$createdAt,$createdAt]);
        $payCount++;
    }

    // Check-in logs
    if ($status === 'checked_in') {
        $checkinStmt->execute([$regId, $checkinId ?: null, $checkedInAt, 'manual', null]);
        $checkinCount++;
    }
}
echo "✓ registrations seeded ({$regCount})\n";
echo "✓ payments seeded ({$payCount})\n";
echo "✓ check_in_logs seeded ({$checkinCount})\n";

// ════════════════════════════════════════════════════════════════
//  7. SPONSOR ENQUIRIES
// ════════════════════════════════════════════════════════════════
$sponsors = [
    ['GymPro Nigeria','Daniel Okeke','partnerships@gympro.ng','+2348030001111','We would love to provide fitness equipment for the event.','product_sponsor','new'],
    ['FitLife Media','Sandra Adeyemi','sandra@fitlifemedia.ng','+2348030002222','Interested in covering the event across our channels.','media_partner','contacted'],
    ['Wellness Bank PLC','Chuka Obi','csr@wellnessbank.com','+2348030003333','Our CSR arm wants to be the headline financial sponsor.','financial_sponsor','converted'],
    ['PowerHouse Gym','Amaka Nwankwo','hello@powerhouse.ng','+2348030004444','We can lead the warm-up and fitness sessions.','fitness_partner','new'],
    ['Pure Hydration Co','Tobi Bello','tobi@purehydration.ng','+2348030005555','We would like to supply water and drinks.','product_sponsor','closed'],
    ['Naija Sports TV','Funmi Lawal','funmi@naijasports.tv','+2348030006666','Live broadcast partnership proposal.','media_partner','contacted'],
];
$stmt = $pdo->prepare('INSERT INTO sponsor_enquiries (organization_name, contact_name, email, phone, message, interest_type, status, created_at, updated_at) VALUES (?,?,?,?,?,?,?,?,?)');
foreach ($sponsors as [$org,$cn,$em,$ph,$msg,$type,$st]) {
    $d = randDate(35,1);
    $stmt->execute([$org,$cn,$em,$ph,$msg,$type,$st,$d,$d]);
}
echo "✓ sponsor_enquiries seeded (" . count($sponsors) . ")\n";

// ════════════════════════════════════════════════════════════════
//  8. CONTACT MESSAGES
// ════════════════════════════════════════════════════════════════
$contacts = [
    ['Grace Eze','grace.eze@example.com','+2348031110001','Group registration','Can we register a group of 10 at a discount?','new'],
    ['Yusuf Bello','yusuf.b@example.com','+2348031110002','Accessibility','Is the venue wheelchair accessible?','read'],
    ['Linda Obi','linda.obi@example.com',null,'Volunteering','I would love to volunteer at the event.','read'],
    ['Paul Adamu','paul.adamu@example.com','+2348031110004','Parking','Will there be parking for cars?','closed'],
];
$stmt = $pdo->prepare('INSERT INTO contact_messages (name, email, phone, subject, message, status, created_at, updated_at) VALUES (?,?,?,?,?,?,?,?)');
foreach ($contacts as [$n,$em,$ph,$subj,$msg,$st]) {
    $d = randDate(20,0);
    $stmt->execute([$n,$em,$ph,$subj,$msg,$st,$d,$d]);
}
echo "✓ contact_messages seeded (" . count($contacts) . ")\n";

// ════════════════════════════════════════════════════════════════
//  9. TESTIMONIALS
// ════════════════════════════════════════════════════════════════
$testimonials = [
    ['Adaeze Okonkwo','Fitness Enthusiast','The rally last year completely changed how I see fitness and faith. The energy was unmatched — I left feeling renewed in body and spirit!'],
    ['Pastor Emmanuel Udo','Community Leader','A beautiful blend of physical wellness and spiritual encouragement. My whole congregation is coming this year.'],
    ['Bisi Adewale','Wellness Coach','The networking alone was worth it. I met incredible people who share my passion for healthy, purposeful living.'],
    ['Ibrahim Sanni','First-time Attendee','I came skeptical and left inspired. The trainers were world-class and the community was so welcoming.'],
    ['Chinwe Eze','Returning Participant','Three years running and it gets better every time. This is the highlight of my year, every year.'],
];
$stmt = $pdo->prepare('INSERT INTO testimonials (name, role_label, quote, is_active, sort_order, created_at, updated_at) VALUES (?,?,?,?,?,NOW(),NOW())');
foreach ($testimonials as $i => [$n,$rl,$q]) { $stmt->execute([$n,$rl,$q,1,$i+1]); }
echo "✓ testimonials seeded (" . count($testimonials) . ")\n";

// ════════════════════════════════════════════════════════════════
//  10. MEDIA ITEMS
// ════════════════════════════════════════════════════════════════
$media = [
    ['Rally 2025 Highlights','Relive the energy of the rally last year.','video','https://www.youtube.com/embed/dQw4w9WgXcQ','event_highlights',1,1],
    ['Warm-Up With The Pros','A taste of our high-energy warm-up sessions.','video','https://www.youtube.com/embed/dQw4w9WgXcQ','fitness_clip',1,2],
    ['A Message From Our Founder','Why we created Faith & Fitness Rally Lagos.','video','https://www.youtube.com/embed/dQw4w9WgXcQ','founder_message',1,3],
    ['Community In Action','Moments from our growing community.','image','https://images.unsplash.com/photo-1517836357463-d25dfeac3438?w=800','promotional',1,4],
    ['Group Fitness Session','Hundreds moving together as one.','image','https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=800','fitness_clip',1,5],
    ['Inspirational Moments','Faith and purpose at the heart of it all.','image','https://images.unsplash.com/photo-1438232992991-995b7058bbb3?w=800','event_highlights',0,6],
];
$stmt = $pdo->prepare('INSERT INTO media_items (title, description, media_type, url, category, is_active, sort_order, created_at, updated_at) VALUES (?,?,?,?,?,?,?,NOW(),NOW())');
foreach ($media as [$t,$d,$mt,$u,$cat,$act,$so]) { $stmt->execute([$t,$d,$mt,$u,$cat,$act,$so]); }
echo "✓ media_items seeded (" . count($media) . ")\n";

// ════════════════════════════════════════════════════════════════
//  11. LEAD CAPTURES
// ════════════════════════════════════════════════════════════════
$stmt = $pdo->prepare('INSERT INTO lead_captures (email, whatsapp_number, created_at) VALUES (?,?,?)');
$leadCount = 0;
for ($i = 0; $i < 24; $i++) {
    $fn = strtolower(pick($firstNames)); $ln = strtolower(pick($lastNames));
    $stmt->execute([$fn.'.'.$ln.$i.'@gmail.com', '+23480'.str_pad((string)random_int(10000000,99999999),8,'0'), randDate(50,5)]);
    $leadCount++;
}
echo "✓ lead_captures seeded ({$leadCount})\n";

// ════════════════════════════════════════════════════════════════
//  12. EMAIL JOBS (mixed statuses)
// ════════════════════════════════════════════════════════════════
$stmt = $pdo->prepare('INSERT INTO email_jobs (queue, job_type, payload, attempts, max_attempts, status, scheduled_at, attempted_at, failed_at, error_message, created_at, updated_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)');
$emailJobs = [
    ['registration_confirmation', 'sent',       0, null, null],
    ['registration_confirmation', 'sent',       0, null, null],
    ['admin_new_registration',    'sent',       0, null, null],
    ['registration_confirmation', 'pending',    0, null, null],
    ['sponsor_enquiry_notification','sent',     1, null, null],
    ['registration_confirmation', 'failed',     3, 'SMTP connection timed out', 'failed'],
    ['payment_failure_alert',     'failed',     3, 'Invalid recipient address', 'failed'],
    ['registration_confirmation', 'processing', 1, null, null],
];
$ejCount = 0;
foreach ($emailJobs as [$type,$status,$attempts,$err]) {
    $d = randDate(15,0);
    $attemptedAt = $status !== 'pending' ? $d : null;
    $failedAt    = $status === 'failed' ? $d : null;
    $stmt->execute(['default',$type,json_encode(['registration_id'=>random_int(1,$regCount),'email'=>'attendee@example.com','full_name'=>'Demo Attendee']),$attempts,3,$status,$d,$attemptedAt,$failedAt,$err,$d,$d]);
    $ejCount++;
}
echo "✓ email_jobs seeded ({$ejCount}, incl. 2 failed for dashboard testing)\n";

// ════════════════════════════════════════════════════════════════
//  13. AUDIT LOGS
// ════════════════════════════════════════════════════════════════
$stmt = $pdo->prepare('INSERT INTO admin_audit_logs (user_id, action, entity_type, entity_id, ip_address, user_agent, metadata, created_at) VALUES (?,?,?,?,?,?,?,?)');
$actions = [
    ['admin.login.success','user',$superAdminId,null],
    ['settings.updated','event_settings',1,['fields'=>['event_date','venue']]],
    ['ticket_package.updated','ticket_package',2,['price'=>'9500']],
    ['registration.checked_in','registration',1,null],
    ['export.registrations','registration',null,['count'=>50,'role'=>'super_admin']],
    ['sponsor_enquiry.status_updated','sponsor_enquiry',3,['status'=>'converted']],
    ['media_item.created','media_item',1,null],
    ['admin.login.failed','user',null,['email'=>'attacker@example.com']],
    ['registration.status_updated','registration',5,['status'=>'cancelled']],
    ['export.leads','lead_capture',null,['count'=>24]],
];
$alCount = 0;
foreach ($actions as [$action,$etype,$eid,$meta]) {
    $stmt->execute([$superAdminId ?: null,$action,$etype,$eid,'102.89.'.random_int(0,255).'.'.random_int(0,255),'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/120.0',$meta?json_encode($meta):null,randDate(30,0)]);
    $alCount++;
}
echo "✓ admin_audit_logs seeded ({$alCount})\n";

// ════════════════════════════════════════════════════════════════
//  Summary
// ════════════════════════════════════════════════════════════════
echo "\n════════════════════════════════════════════\n";
echo "  Demo data seeding complete!\n";
echo "════════════════════════════════════════════\n\n";
echo "Admin logins (password: Password123!):\n";
echo "  • admin@faithfitness.test     (super_admin)\n";
echo "  • manager@faithfitness.test   (event_manager)\n";
echo "  • checkin@faithfitness.test   (checkin_staff)\n\n";
echo "Visit /admin/login to explore the dashboard.\n";
