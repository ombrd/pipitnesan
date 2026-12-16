<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Member;
use App\Models\Promotion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberNumberGenerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_number_is_generated_as_a_numeric_sequence(): void
    {
        $branch = Branch::create([
            'code' => '100',
            'name' => 'Test Branch',
        ]);

        $firstMember = Member::create([
            'name' => 'First Member',
            'password' => 'password',
            'branch_id' => $branch->id,
        ]);
        $secondMember = Member::create([
            'name' => 'Second Member',
            'password' => 'password',
            'branch_id' => $branch->id,
        ]);

        $this->assertMatchesRegularExpression('/^\d+$/', $firstMember->member_number);
        $this->assertSame('10011110000001', $firstMember->member_number);
        $this->assertSame('10011110000002', $secondMember->member_number);
    }

    public function test_active_until_is_calculated_from_the_selected_promotion(): void
    {
        $branch = Branch::create([
            'code' => '100',
            'name' => 'Test Branch',
        ]);
        $promotion = Promotion::create([
            'branch_id' => $branch->id,
            'name' => '30 Day Membership',
            'price' => 100,
            'duration_days' => 30,
        ]);

        $member = Member::create([
            'name' => 'Test Member',
            'password' => 'password',
            'branch_id' => $branch->id,
            'promotion_id' => $promotion->id,
        ]);

        $this->assertSame(now()->addDays(30)->toDateString(), $member->active_until->toDateString());
    }
}
