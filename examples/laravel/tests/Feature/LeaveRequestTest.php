<?php

namespace Tests\Feature;

use App\Enums\LeaveStatus;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeaveRequestTest extends TestCase
{
    use RefreshDatabase;

    private User $staff;

    private User $admin;

    private LeaveRequest $leave;

    protected function setUp(): void
    {
        parent::setUp();

        $this->staff = User::factory()->create(['name' => 'Budi', 'role' => 'staff']);
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->leave = $this->staff->leaveRequests()->create(['start_date' => '2030-01-30', 'end_date' => '2030-02-01', 'reason' => 'Acara keluarga']);
    }

    public function test_submitting(): void
    {
        $input = ['start_date' => now()->addDay()->toDateString(), 'end_date' => now()->toDateString(), 'reason' => 'Sakit', 'status' => 'approved'];
        $this->actingAs($this->staff)->post('/leave-requests', $input)->assertSessionHasErrors('end_date');
        $this->post('/leave-requests', ['end_date' => $input['start_date']] + $input)->assertSessionHasNoErrors();

        $leave = LeaveRequest::latest('id')->first();
        $this->assertSame(LeaveStatus::Pending, $leave->status); // status dari form diabaikan
        $this->assertSame(1, $leave->days);
        $this->assertSame(3, $this->leave->days);
        $this->get('/leave-requests')->assertSee('Menunggu')->assertSee('Batalkan');
    }

    public function test_only_the_owner_and_admin_can_see_it(): void
    {
        $other = User::factory()->create(['role' => 'staff']);

        $this->actingAs($other)->get("/leave-requests/{$this->leave->id}")->assertForbidden();
        $this->actingAs($other)->delete("/leave-requests/{$this->leave->id}")->assertForbidden();
        $this->actingAs($other)->get('/leave-requests')->assertDontSee('Budi');
        $this->actingAs($this->staff)->get("/leave-requests/{$this->leave->id}")->assertOk()->assertDontSee('Setujui');
        $this->actingAs($this->admin)->get("/leave-requests/{$this->leave->id}")->assertOk()->assertSee('Setujui');
        $this->actingAs($this->admin)->get('/leave-requests')->assertSee('Budi')->assertDontSee('Batalkan');
    }

    public function test_reviewing(): void
    {
        $url = "/leave-requests/{$this->leave->id}/review";

        $this->actingAs($this->staff)->put($url, ['status' => 'approved'])->assertForbidden();
        $this->actingAs($this->admin)->put($url, ['status' => 'rejected'])->assertSessionHasErrors('review_note');
        $this->put($url, ['status' => 'approved'])->assertSessionHasNoErrors();
        $this->put($url, ['status' => 'rejected', 'review_note' => 'Berubah'])->assertSessionHasErrors('status');

        $leave = $this->leave->fresh();
        $this->assertSame(LeaveStatus::Approved, $leave->status);
        $this->assertTrue($leave->reviewer->is($this->admin));
        $this->get("/leave-requests/{$leave->id}")->assertSee('Disetujui')->assertDontSee('Setujui</button>', false);
        $this->actingAs($this->staff)->delete("/leave-requests/{$leave->id}")->assertForbidden();

        $own = $this->admin->leaveRequests()->create(['start_date' => '2030-01-30', 'end_date' => '2030-01-30', 'reason' => 'x']);
        $this->actingAs($this->admin)->put("/leave-requests/{$own->id}/review", ['status' => 'approved'])->assertForbidden();
        $this->delete("/leave-requests/{$own->id}")->assertRedirect();
        $this->assertDatabaseCount('leave_requests', 1);
    }
}
