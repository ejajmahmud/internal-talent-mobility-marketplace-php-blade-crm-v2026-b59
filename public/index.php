<?php
declare(strict_types=1);

header('Content-Type: application/json');
echo json_encode([
    'app' => 'internal-talent-mobility-marketplace-php-blade-crm-v2026-b59',
    'category' => 'Internal Job Board & Talent Mobility Marketplace',
    'tech' => 'PHP 8.3 / Native Blade Component CRM & Lead Scoring Portal',
    'source' => 'Bitbucket Open Repositories (bitbucket.org/blade-modular/crm-portal)',
    'status' => 'OPERATIONAL',
    'timestamp' => time()
]);
