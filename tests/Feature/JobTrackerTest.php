<?php

namespace Tests\Feature;

use App\Models\Job;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JobTrackerTest extends TestCase
{
    use RefreshDatabase;

    public function test_jobs_index_displays_job_tracker_header(): void
    {
        Job::factory()->count(3)->create();

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Job tracker');
    }
}
