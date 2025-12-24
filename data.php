<?php

declare(strict_types=1);

date_default_timezone_set('Asia/Kuala_Lumpur');

const DB_HOST    = '127.0.0.1';
const DB_PORT    = '3306';
const DB_NAME    = 'campus_inventory';
const DB_USER    = 'root';
const DB_PASS    = '';
const DB_CHARSET = 'utf8mb4';

function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn  = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=%s', DB_HOST, DB_PORT, DB_NAME, DB_CHARSET);
        $opts = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        $pdo = new PDO($dsn, DB_USER, DB_PASS, $opts);
    }

    return $pdo;
}

function carrierLogos(): array
{
    return [
        'lalamove' => 'https://upload.wikimedia.org/wikipedia/commons/0/07/Lalamove_logo.png',
        'lazada'   => 'https://upload.wikimedia.org/wikipedia/commons/6/67/Lazada_%282019%29.png',
        'shopee'   => 'https://upload.wikimedia.org/wikipedia/commons/4/4b/Shopee_logo.svg',
        'pos laju' => 'https://upload.wikimedia.org/wikipedia/commons/3/3a/Pos_Laju_logo.png',
        'poslaju'  => 'https://upload.wikimedia.org/wikipedia/commons/3/3a/Pos_Laju_logo.png',
        'pos malaysia' => 'https://upload.wikimedia.org/wikipedia/commons/3/3a/Pos_Laju_logo.png',
    ];
}

function resolveCarrierLogo(string $carrier): string
{
    $logos = carrierLogos();
    $key   = strtolower($carrier);

    return $logos[$key] ?? 'https://images.unsplash.com/photo-1523475472560-d2df97ec485c?auto=format&fit=crop&w=200&q=60';
}

function fetchPackages(?string $studentId = null): array
{
    $pdo    = db();
    $params = [];
    $sql    = 'SELECT p.*, s.name AS recipient_name, s.student_id AS recipient_id
               FROM packages p
               INNER JOIN students s ON p.recipient_id = s.student_id';

    if ($studentId) {
        $sql .= ' WHERE s.student_id = :studentId';
        $params['studentId'] = $studentId;
    }

    $sql .= ' ORDER BY p.arrived_at DESC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();

    return array_map('normalizePackageRow', $rows);
}

function fetchPackageSummary(?string $studentId = null): array
{
    return summarizePackages(fetchPackages($studentId));
}

function normalizePackageRow(array $row): array
{
    $documents = [];
    if (!empty($row['documents_json'])) {
        $decoded = json_decode($row['documents_json'], true);
        if (is_array($decoded)) {
            $documents = $decoded;
        }
    }

    $row['documents'] = $documents;
    unset($row['documents_json']);

    $storedLogo = trim((string) ($row['logo_url'] ?? ''));
    $needsRefresh = $storedLogo === ''
        || str_contains($storedLogo, 'logo.clearbit.com')
        || str_contains($storedLogo, 'brandfetch.io');

    $row['logo_url'] = $needsRefresh ? resolveCarrierLogo((string) ($row['carrier'] ?? '')) : $storedLogo;

    return $row;
}

function fetchLostItems(): array
{
    $pdo  = db();
    $stmt = $pdo->query('SELECT * FROM lost_items ORDER BY found_at DESC');
    return $stmt->fetchAll();
}

function fetchLostSummary(): array
{
    return summarizeLost(fetchLostItems());
}

function fetchStudentProfile(string $studentId): ?array
{
    $pdo  = db();
    $stmt = $pdo->prepare('SELECT * FROM students WHERE student_id = :id LIMIT 1');
    $stmt->execute(['id' => $studentId]);

    return $stmt->fetch() ?: null;
}

function fetchAdminProfile(string $adminId): ?array
{
    $pdo  = db();
    $stmt = $pdo->prepare('SELECT * FROM admins WHERE admin_id = :id LIMIT 1');
    $stmt->execute(['id' => $adminId]);

    return $stmt->fetch() ?: null;
}

function fetchStudentHistory(string $studentId): array
{
    $pdo  = db();
    $stmt = $pdo->prepare('SELECT * FROM packages WHERE recipient_id = :id AND pickup_time IS NOT NULL ORDER BY pickup_time DESC');
    $stmt->execute(['id' => $studentId]);

    $rows = $stmt->fetchAll();
    return array_map('normalizePackageRow', $rows);
}

function createPackage(array $input): void
{
    foreach (['tracking_number', 'carrier', 'recipient_id', 'arrived_at'] as $field) {
        if (empty($input[$field])) {
            throw new InvalidArgumentException('Missing field: ' . $field);
        }
    }

    $pdo         = db();
    $arrivedAt   = new DateTime($input['arrived_at']);
    $expiresAt   = (clone $arrivedAt)->modify('+180 days');
    $documents   = isset($input['documents']) && is_array($input['documents']) ? $input['documents'] : ['Delivery Slip'];
    $logo        = resolveCarrierLogo($input['carrier']);
    $statusNote  = trim($input['notes'] ?? 'Ready for pickup');
    $storageArea = trim($input['storage_area'] ?? 'Parcel Hub');

    $stmt = $pdo->prepare('INSERT INTO packages (tracking_number, carrier, logo_url, arrived_at, status, status_note, recipient_id, storage_area, pickup_time, expires_at, received_by, shelf_life_days, documents_json)
        VALUES (:tracking, :carrier, :logo, :arrived, :status, :note, :recipient, :storage, NULL, :expires, NULL, :shelfLife, :documents)');

    $stmt->execute([
        'tracking'  => strtoupper(trim($input['tracking_number'] ?? '')),
        'carrier'   => trim($input['carrier'] ?? ''),
        'logo'      => $logo,
        'arrived'   => $arrivedAt->format('Y-m-d H:i:s'),
        'status'    => 'Awaiting Pickup',
        'note'      => $statusNote,
        'recipient' => trim($input['recipient_id'] ?? ''),
        'storage'   => $storageArea,
        'expires'   => $expiresAt->format('Y-m-d'),
        'shelfLife' => (int) $arrivedAt->diff($expiresAt)->format('%a'),
        'documents' => json_encode(array_values($documents), JSON_THROW_ON_ERROR),
    ]);
}

function markPackageCollected(int $packageId, string $receivedBy): void
{
    $pdo = db();
    $stmt = $pdo->prepare('UPDATE packages SET status = :status, pickup_time = :pickup, received_by = :receivedBy WHERE id = :id');
    $stmt->execute([
        'status'     => 'Collected',
        'pickup'     => (new DateTime())->format('Y-m-d H:i:s'),
        'receivedBy' => $receivedBy,
        'id'         => $packageId,
    ]);
}

function createLostItem(array $input): void
{
    foreach (['name', 'found_location', 'found_at'] as $field) {
        if (empty($input[$field])) {
            throw new InvalidArgumentException('Missing field: ' . $field);
        }
    }

    $pdo        = db();
    $foundAt    = new DateTime($input['found_at']);
    $expires    = (clone $foundAt)->modify('+90 days');
    $code       = $input['code'] ?? ('LF-' . random_int(1000, 9999));

    $stmt = $pdo->prepare('INSERT INTO lost_items (code, name, photo_url, found_location, found_at, status, expires_at, note)
        VALUES (:code, :name, :photo, :location, :foundAt, :status, :expires, :note)');

    $stmt->execute([
        'code'     => strtoupper($code),
        'name'     => trim($input['name'] ?? ''),
        'photo'    => trim($input['photo_url'] ?? ''),
        'location' => trim($input['found_location'] ?? ''),
        'foundAt'  => $foundAt->format('Y-m-d H:i:s'),
        'status'   => $input['status'] ?? 'Awaiting Claim',
        'expires'  => $expires->format('Y-m-d'),
        'note'     => trim($input['notes'] ?? ''),
    ]);
}

function formatDateTime(?string $value, string $format = 'd M Y, h:i A'): string
{
    if (!$value) {
        return '—';
    }

    $date = new DateTime($value);
    return $date->format($format);
}

function daysUntil(?string $value): ?int
{
    if (!$value) {
        return null;
    }

    $target = new DateTime($value);
    $today  = new DateTime('today');
    $diff   = (int) $today->diff($target)->format('%r%a');

    return $diff;
}

function summarizePackages(array $packages): array
{
    $summary = [
        'total'     => count($packages),
        'awaiting'  => 0,
        'collected' => 0,
        'overdue'   => 0,
        'expiring'  => 0,
    ];

    foreach ($packages as $pkg) {
        $status = strtolower($pkg['status']);

        if ($status === 'awaiting pickup') {
            $summary['awaiting']++;
        }

        if ($status === 'collected') {
            $summary['collected']++;
        }

        if ($status === 'overdue') {
            $summary['overdue']++;
        }

        $days = daysUntil($pkg['expires_at'] ?? null);
        if ($days !== null && $days <= 30 && $days >= 0) {
            $summary['expiring']++;
        }
    }

    return $summary;
}

function summarizeLost(array $lostItems): array
{
    $summary = [
        'total'   => count($lostItems),
        'open'    => 0,
        'claimed' => 0,
        'overdue' => 0,
    ];

    foreach ($lostItems as $item) {
        $status = strtolower($item['status'] ?? '');
        if ($status === 'awaiting claim') {
            $summary['open']++;
        }

        if ($status === 'claimed') {
            $summary['claimed']++;
        }

        if ($status === 'overdue') {
            $summary['overdue']++;
        }
    }

    return $summary;
}

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
