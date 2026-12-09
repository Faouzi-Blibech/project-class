<?php
// Flat-file storage: one JSON object per line in data/<name>.txt

function data_file(string $name): string {
    $dir = getenv('DATA_DIR') ?: __DIR__ . '/../data';
    return $dir . '/' . $name . '.txt';
}

function read_all(string $name): array {
    $f = data_file($name);
    if (!is_file($f)) return [];
    $h = fopen($f, 'r');
    flock($h, LOCK_SH);
    $rows = [];
    while (($line = fgets($h)) !== false) {
        $row = json_decode(trim($line), true);
        if (is_array($row)) $rows[] = $row;
    }
    flock($h, LOCK_UN);
    fclose($h);
    return $rows;
}

function write_all(string $name, array $rows): void {
    $h = fopen(data_file($name), 'c');
    flock($h, LOCK_EX);
    ftruncate($h, 0);
    foreach ($rows as $r) fwrite($h, json_encode($r, JSON_UNESCAPED_UNICODE) . "\n");
    fflush($h);
    flock($h, LOCK_UN);
    fclose($h);
}

// Read-modify-write under one lock so concurrent requests do not lose updates.
function mutate(string $name, callable $fn): void {
    $f = data_file($name);
    $h = fopen($f, 'c+');
    flock($h, LOCK_EX);
    $rows = [];
    while (($line = fgets($h)) !== false) {
        $row = json_decode(trim($line), true);
        if (is_array($row)) $rows[] = $row;
    }
    $rows = $fn($rows);
    ftruncate($h, 0);
    rewind($h);
    foreach ($rows as $r) fwrite($h, json_encode($r, JSON_UNESCAPED_UNICODE) . "\n");
    fflush($h);
    flock($h, LOCK_UN);
    fclose($h);
}

function insert(string $name, array $row): array {
    mutate($name, function ($rows) use (&$row) {
        $max = 0;
        foreach ($rows as $r) $max = max($max, (int)($r['id'] ?? 0));
        $row = ['id' => $max + 1] + $row;
        $rows[] = $row;
        return $rows;
    });
    return $row;
}

function find_by(string $name, string $key, $value): ?array {
    foreach (read_all($name) as $r) if (($r[$key] ?? null) == $value) return $r;
    return null;
}

function update_by_id(string $name, int $id, array $changes): void {
    mutate($name, function ($rows) use ($id, $changes) {
        foreach ($rows as &$r) if ((int)$r['id'] === $id) $r = $changes + $r;
        return $rows;
    });
}

function delete_by_id(string $name, int $id): void {
    mutate($name, fn($rows) => array_values(array_filter($rows, fn($r) => (int)$r['id'] !== $id)));
}

function seed_data(): void {
    if (!is_dir(dirname(data_file('x')))) mkdir(dirname(data_file('x')), 0775, true);
    foreach (['users', 'rides', 'requests', 'transport'] as $n) {
        if (!is_file(data_file($n))) touch(data_file($n));
    }
    if (!read_all('users')) {
        insert('users', [
            'name' => 'Admin',
            'email' => getenv('ADMIN_EMAIL') ?: 'admin@uniride.local',
            'password' => password_hash(getenv('ADMIN_PASSWORD') ?: 'admin123', PASSWORD_DEFAULT),
            'university' => '',
            'role' => 'admin',
        ]);
    }
    if (!read_all('transport')) {
        $seed = [
            ['Campus', 'Centre-ville', 'Bus', 1.5, 35],
            ['Campus', 'Centre-ville', 'Taxi', 12, 20],
            ['Campus', 'Gare', 'Metro', 1.2, 25],
            ['Campus', 'Gare', 'Taxi', 9, 15],
            ['Centre-ville', 'Campus', 'Bus', 1.5, 35],
        ];
        foreach ($seed as [$f, $t, $m, $p, $d]) {
            insert('transport', ['from' => $f, 'to' => $t, 'mode' => $m, 'price' => $p, 'duration' => $d]);
        }
    }
}
