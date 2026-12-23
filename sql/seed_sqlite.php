<?php
// One-off helper: builds sql/event_registration.sqlite from schema_sqlite.sql
// and seeds sample users/events/registrations. Local-testing only.

// Event dates are relative to today, so a fresh demo always has upcoming events.
function seed_date(int $daysFromNow, string $time): string
{
    return date('Y-m-d', strtotime("+$daysFromNow days")) . " $time:00";
}

$dbPath = getenv('DB_SQLITE_PATH') ?: __DIR__ . '/event_registration.sqlite';
if (file_exists($dbPath)) {
    unlink($dbPath);
}

$pdo = new PDO('sqlite:' . $dbPath);
$pdo->exec('PRAGMA foreign_keys = ON');

$schema = file_get_contents(__DIR__ . '/schema_sqlite.sql');
$pdo->exec($schema);

$insertUser = $pdo->prepare('INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)');

$insertUser->execute(['System Admin', 'admin@example.com', password_hash('Admin@1234', PASSWORD_BCRYPT), 'admin']);
$insertUser->execute(['Jane Student', 'jane@example.com', password_hash('Passw0rd!', PASSWORD_BCRYPT), 'user']);
$insertUser->execute(['Brian Otieno', 'brian@example.com', password_hash('Passw0rd!', PASSWORD_BCRYPT), 'user']);
$insertUser->execute(['Mercy Wanjiru', 'mercy@example.com', password_hash('Passw0rd!', PASSWORD_BCRYPT), 'user']);
$insertUser->execute(['Kevin Mwangi', 'kevin@example.com', password_hash('Passw0rd!', PASSWORD_BCRYPT), 'user']);
$insertUser->execute(['Amina Yusuf', 'amina@example.com', password_hash('Passw0rd!', PASSWORD_BCRYPT), 'user']);

$insertEvent = $pdo->prepare('INSERT INTO events (title, description, location, category, event_date, total_slots, created_by) VALUES (?, ?, ?, ?, ?, ?, ?)');

$events = [
    ['Annual Tech Symposium', 'A community symposium on emerging technology.', 'Main Auditorium', 'Technology', seed_date(21, '09:00'), 5],
    ['Career Fair', 'Meet employers from academia and industry.', 'Sports Hall', 'Careers', seed_date(38, '10:00'), 2],
    ['Freshers Orientation', 'Welcome session for new students.', 'Main Hall', 'Community', seed_date(11, '08:30'), 100],
    ['AI & Robotics Workshop', 'Hands-on workshop on AI and robotics basics.', 'Lab 3', 'Technology', seed_date(26, '13:00'), 20],
    ['Community Blood Drive', 'Donate blood and save lives.', 'Health Center', 'Health', seed_date(16, '09:00'), 40],
    ['Entrepreneurship Bootcamp', 'A two-day bootcamp on starting a business.', 'Innovation Hub', 'Business', seed_date(47, '09:00'), 15],
    ['Cultural Night', 'Celebrating community diversity through music and food.', 'Open Grounds', 'Culture', seed_date(57, '18:00'), 200],
    ['Cybersecurity Awareness Talk', 'Guest lecture on staying safe online.', 'Lecture Theatre 2', 'Technology', seed_date(31, '11:00'), 60],
    ['Environmental Clean-up Drive', 'Community clean-up and tree planting.', 'Riverside Park', 'Community', seed_date(42, '07:00'), 50],
    ['Alumni Networking Mixer', 'Reconnect with alumni across industries.', 'Conference Hall', 'Careers', seed_date(52, '17:00'), 30],
    ['Public Speaking Masterclass', 'Improve confidence and communication skills.', 'Room 204', 'Business', seed_date(34, '14:00'), 25],
    ['Sports Gala', 'Inter-department sports competitions.', 'Sports Complex', 'Sports', seed_date(62, '08:00'), 150],
];
foreach ($events as $e) {
    $insertEvent->execute([$e[0], $e[1], $e[2], $e[3], $e[4], $e[5], 1]);
}

$insertReg = $pdo->prepare('INSERT INTO registrations (user_id, event_id, checkin_code) VALUES (?, ?, ?)');
// user_id 2 = Jane, 3 = Brian, 4 = Mercy, 5 = Kevin, 6 = Amina
$registrations = [
    [2, 1], [3, 1],           // Annual Tech Symposium: 2 taken
    [4, 2],                    // Career Fair: 1 taken
    [2, 3], [3, 3], [4, 3], [5, 3], [6, 3], // Freshers Orientation: 5 taken
    [3, 4], [5, 4],            // AI & Robotics Workshop: 2 taken
    [2, 6],                    // Entrepreneurship Bootcamp: 1 taken
];
foreach ($registrations as $r) {
    $insertReg->execute([$r[0], $r[1], strtoupper(bin2hex(random_bytes(4)))]);
}

echo "Seeded SQLite DB at $dbPath\n";
echo "Users: " . $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn() . "\n";
echo "Events: " . $pdo->query('SELECT COUNT(*) FROM events')->fetchColumn() . "\n";
echo "Registrations: " . $pdo->query('SELECT COUNT(*) FROM registrations')->fetchColumn() . "\n";
