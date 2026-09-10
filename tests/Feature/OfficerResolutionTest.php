<?php

use App\Models\Department;
use App\Models\Report;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;

uses(RefreshDatabase::class);

test('officer resolution web form can be rendered', function () {
    $department = Department::create([
        'code' => 'SATPOLPP',
        'name' => 'Satuan Polisi Pamong Praja',
        'telegram_chat_id' => '123456789',
    ]);

    $report = Report::create([
        'ticket_number' => 'ADUAN-TEST01',
        'citizen_name' => 'Warga Test',
        'citizen_phone' => '08123456789',
        'description' => 'Ada gangguan ketertiban di pasar',
        'department_id' => $department->id,
        'status' => 'assigned',
    ]);

    $response = $this->get(route('reports.officer-resolution', $report->ticket_number));

    $response->assertStatus(200);
    $response->assertSee('ADUAN-TEST01');
    $response->assertSee('Satuan Polisi Pamong Praja');
});

test('officer can submit resolution note and photo successfully', function () {
    $department = Department::create([
        'code' => 'SATPOLPP',
        'name' => 'Satuan Polisi Pamong Praja',
        'telegram_chat_id' => '123456789',
    ]);

    $report = Report::create([
        'ticket_number' => 'ADUAN-TEST02',
        'citizen_name' => 'Warga Test 2',
        'citizen_phone' => '08123456789',
        'description' => 'Penanganan lokasi aduan keramaian',
        'department_id' => $department->id,
        'status' => 'in_progress',
    ]);

    $fakePhoto = UploadedFile::fake()->image('bukti_penanganan.jpg');

    $response = $this->post(route('reports.submit-resolution', $report->ticket_number), [
        'resolution_note' => 'Penanganan telah selesai dilaksanakan oleh tim Satpol PP di lapangan.',
        'resolution_image' => $fakePhoto,
    ]);

    $response->assertRedirect(route('reports.officer-resolution', $report->ticket_number));
    $response->assertSessionHas('success');

    $report->refresh();
    expect($report->status)->toBe('resolved');
    expect($report->resolution_note)->toBe('Penanganan telah selesai dilaksanakan oleh tim Satpol PP di lapangan.');
    expect($report->resolution_image)->not()->toBeNull();
    expect($report->resolved_at)->not()->toBeNull();

    $this->assertDatabaseHas('audit_logs', [
        'entity_id' => $report->id,
        'action' => 'OFFICER_RESOLUTION_SUBMITTED',
    ]);
});

test('officer resolution requires minimum 5 characters description', function () {
    $report = Report::create([
        'ticket_number' => 'ADUAN-TEST03',
        'citizen_name' => 'Warga Test 3',
        'citizen_phone' => '08123456789',
        'description' => 'Laporan tes validasi deskripsi',
        'status' => 'assigned',
    ]);

    $response = $this->post(route('reports.submit-resolution', $report->ticket_number), [
        'resolution_note' => 'OK',
    ]);

    $response->assertSessionHasErrors(['resolution_note']);
    $report->refresh();
    expect($report->status)->toBe('assigned');
});
