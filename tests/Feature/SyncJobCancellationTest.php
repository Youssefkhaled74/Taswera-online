<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\SyncJob;
use Illuminate\Foundation\Testing\RefreshDatabase;

class SyncJobCancellationTest extends TestCase
{
    use RefreshDatabase;

    public function test_cancel_incoming_marks_existing_jobs_as_canceled()
    {
        // Create an initial synced job to represent already-received data
        $existing = SyncJob::create([
            'branch_id' => 1,
            'employee_id' => null,
            'employeeName' => 'Alice',
            'pay_amount' => 10.00,
            'orderprefixcode' => 'ORD123',
            'status' => 'synced',
            'shift_name' => 'Morning',
            'orderphone' => '0123456789',
            'number_of_photos' => 5,
        ]);

        $payload = [
            'branch_id' => 1,
            'employee_id' => null,
            'employeeName' => 'system',
            'pay_amount' => 0,
            'orderprefixcode' => 'ORD123',
            'status' => 'canceled',
            'canceled_by' => 'branch-42',
            'shift_name' => 'Morning',
            'orderphone' => '0123456789',
            'number_of_photos' => 0,
        ];

        $this->postJson('/api/sync-jobs', $payload)
            ->assertStatus(201)
            ->assertJson(['message' => 'SyncJob created successfully']);

        $this->assertDatabaseHas('sync_jobs', [
            'id' => $existing->id,
            'status' => 'canceled',
        ]);

        $this->assertDatabaseHas('sync_jobs', [
            'orderprefixcode' => 'ORD123',
            'status' => 'canceled',
            'canceled_by' => 'branch-42',
        ]);
    }
}
