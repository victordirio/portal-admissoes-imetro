<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../config/bootstrap.php';

$days = max(30, (int) (getenv('DATA_RETENTION_DAYS') ?: 365));
$cutoff = (new DateTimeImmutable())->modify("-{$days} days")->format('Y-m-d H:i:s');
$statement = db()->prepare(
    "DELETE FROM applications
     WHERE created_at < :cutoff"
);
$statement->bindValue(':cutoff', $cutoff, PDO::PARAM_STR);
$statement->execute();

$count = $statement->rowCount();
fwrite(STDOUT, "Dados removidos pela retenção: {$count} pré-candidatura(s), período {$days} dias.\n");
