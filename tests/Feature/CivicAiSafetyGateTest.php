<?php

use App\Models\Report;
use App\Services\RoutingService;
use App\Services\SafetyService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
});

test('demo 1 normal flow routes to correct department', function () {
    $report = Report::create([
        'ticket_number' => 'ADUAN-TEST01',
        'citizen_name' => 'Budi Santoso',
        'description' => 'Jalan di depan sekolah berlubang dan banyak motor hampir jatuh.',
        'status' => 'new',
    ]);

    $routingService = app(RoutingService::class);
    $processed = $routingService->processReport($report);

    expect($processed->department?->code)->toBe('DPU')
        ->and($processed->ai_confidence)->toBeGreaterThanOrEqual(85.0)
        ->and($processed->status)->toBe('assigned');
});

test('demo 2 emergency flow triggers bpbd override', function () {
    $report = Report::create([
        'ticket_number' => 'ADUAN-TEST02',
        'citizen_name' => 'Siti Rahma',
        'description' => 'Ada kebakaran besar di rumah dekat pasar Mojokerto.',
        'status' => 'new',
    ]);

    $routingService = app(RoutingService::class);
    $processed = $routingService->processReport($report);

    expect($processed->department?->code)->toBe('BPBD')
        ->and($processed->is_emergency)->toBeTrue()
        ->and($processed->priority)->toBe('critical');
});

test('demo 3 uncertainty flow triggers clarification', function () {
    $report = Report::create([
        'ticket_number' => 'ADUAN-TEST03',
        'citizen_name' => 'Rian Hidayat',
        'description' => 'Ada sesuatu yang mencurigakan di pasar.',
        'status' => 'new',
    ]);

    $routingService = app(RoutingService::class);
    $processed = $routingService->processReport($report);

    expect($processed->needs_clarification)->toBeTrue()
        ->and($processed->ai_confidence)->toBeLessThan(65.0)
        ->and($processed->clarification_question)->not->toBeNull();
});

test('demo 4 privacy flow masks pii data', function () {
    $safetyService = app(SafetyService::class);
    $result = $safetyService->detectAndMaskPii('Nama saya Budi, NIK saya 3514123456789012, no hp 081234567890');

    expect($result['has_pii'])->toBeTrue()
        ->and($result['masked_text'])->toContain('3514************')
        ->and($result['masked_text'])->not->toContain('3514123456789012');
});
