<?php

use App\Models\Report;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
});

test('telegram inline button process updates report status in database', function () {
    $report = Report::create([
        'ticket_number' => 'ADUAN-BTN001',
        'citizen_name' => 'Warga Test',
        'description' => 'Jalan rusak berlubang di Mojokerto',
        'status' => 'assigned',
    ]);

    $payload = [
        'callback_query' => [
            'id' => '1234567890',
            'from' => [
                'id' => 8774558178,
                'first_name' => 'Komandan',
                'last_name' => 'Agus',
            ],
            'data' => 'process_ADUAN-BTN001',
        ],
    ];

    $response = $this->postJson('/api/telegram/webhook', $payload);
    $response->assertStatus(200);

    $report->refresh();
    expect($report->status)->toBe('in_progress');
});

test('telegram inline button complete updates report status to resolved in database', function () {
    $report = Report::create([
        'ticket_number' => 'ADUAN-BTN002',
        'citizen_name' => 'Warga Test 2',
        'description' => 'Ada pengamen di perempatan Empunala',
        'status' => 'in_progress',
    ]);

    $payload = [
        'callback_query' => [
            'id' => '1234567891',
            'from' => [
                'id' => 8774558178,
                'first_name' => 'Komandan',
                'last_name' => 'Agus',
            ],
            'data' => 'complete_ADUAN-BTN002',
        ],
    ];

    $response = $this->postJson('/api/telegram/webhook', $payload);
    $response->assertStatus(200);

    $report->refresh();
    expect($report->status)->toBe('resolved')
        ->and($report->resolved_at)->not->toBeNull();
});
