<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\StudentProfile;
use App\Models\Role;
use App\Models\UserRole;
use App\Models\Organization;
use App\Models\Event;
use App\Models\Position;
use App\Models\Candidate;
use App\Models\ElectionVoterStatus;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class InitialElectionSeeder extends Seeder
{
     public function run(): void
    {
        // 1) Roles
        $roles = [
            'VOTER',
            'CANDIDATE',
            'ELECTION_OFFICER',
            'SYSTEM_ADMIN',
            'SUPERVISOR',
        ];

        $roleIds = [];
        foreach ($roles as $name) {
            $role = Role::firstOrCreate(['name' => $name], ['description' => $name]);
            $roleIds[$name] = $role->id;
        }

        // 2) Admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'password'          => Hash::make('password'),
                'wallet_address'    => null,
                'account_status'    => 'active',
                'email_verified_at' => now(),
                'remember_token'    => Str::random(10),
            ]
        );

        UserRole::firstOrCreate([
            'user_id' => $admin->id,
            'role_id' => $roleIds['SYSTEM_ADMIN'],
        ]);

        // 3) One voter user + student profile
        $voter = User::firstOrCreate(
            ['email' => 'voter@example.com'],
            [
                'password'          => Hash::make('password'),
                'wallet_address'    => null,
                'account_status'    => 'active',
                'email_verified_at' => now(),
                'remember_token'    => Str::random(10),
            ]
        );

        UserRole::firstOrCreate([
            'user_id' => $voter->id,
            'role_id' => $roleIds['VOTER'],
        ]);

        $studentProfile = StudentProfile::firstOrCreate(
            ['user_id' => $voter->id],
            [
                'student_number'       => '2026-0001',
                'first_name'           => 'Test',
                'middle_name'          => null,
                'last_name'            => 'Voter',
                'course'               => 'BSIT',
                'year_level'           => '3',
                'section'              => 'A',
                'campus'               => 'Main',
                'contact_number'       => '0917xxxxxxx',
                'profile_picture_path' => null,
            ]
        );

        // 4) Organizations
        $org = Organization::firstOrCreate(
            ['code' => 'JPCS'],
            [
                'name'        => 'Junior Philippine Computer Society',
                'description' => 'CS/IT org',
                'campus'      => 'Main',
            ]
        );

        // 5) One event (election)
        $event = Event::firstOrCreate(
            ['event_title' => 'JPCS General Election 2026'],
            [
                'event_description'  => 'Sample election for testing.',
                'event_type'         => 'org_election',
                'event_category'     => 'student_org',
                'event_status'       => 'open_for_voting',
                'start_date'         => Carbon::today(),
                'end_date'           => Carbon::today()->addDay(),
                'voting_start_time'  => Carbon::now()->subMinutes(5),
                'voting_end_time'    => Carbon::now()->addDay(),
                'is_active'          => true,
                'result_published'   => false,
                'created_by'         => $admin->id,
                'approved_by'        => $admin->id,
                'organization_id'    => $org->id,
            ]
        );

        // 6) Positions
        $president = Position::firstOrCreate(
            ['event_id' => $event->event_id, 'position_name' => 'President'],
            [
                'position_description' => 'JPCS President',
                'max_vote_allowed'     => 1,
                'display_order'        => 1,
                'is_active'            => true,
            ]
        );

        $vp = Position::firstOrCreate(
            ['event_id' => $event->event_id, 'position_name' => 'Vice President'],
            [
                'position_description' => 'JPCS VP',
                'max_vote_allowed'     => 1,
                'display_order'        => 2,
                'is_active'            => true,
            ]
        );

        // 7) Candidate user (can also vote)
        $candidateUser = User::firstOrCreate(
            ['email' => 'candidate@example.com'],
            [
                'password'          => Hash::make('password'),
                'wallet_address'    => null,
                'account_status'    => 'active',
                'email_verified_at' => now(),
                'remember_token'    => Str::random(10),
            ]
        );

        UserRole::firstOrCreate([
            'user_id' => $candidateUser->id,
            'role_id' => $roleIds['VOTER'],
        ]);

        UserRole::firstOrCreate([
            'user_id' => $candidateUser->id,
            'role_id' => $roleIds['CANDIDATE'],
        ]);

        StudentProfile::firstOrCreate(
            ['user_id' => $candidateUser->id],
            [
                'student_number'       => '2026-0002',
                'first_name'           => 'Test',
                'middle_name'          => null,
                'last_name'            => 'Candidate',
                'course'               => 'BSIT',
                'year_level'           => '3',
                'section'              => 'A',
                'campus'               => 'Main',
                'contact_number'       => '0917yyyyyyy',
                'profile_picture_path' => null,
            ]
        );

        // 8) Candidates for President
        Candidate::firstOrCreate(
            [
                'user_id'    => $candidateUser->id,
                'event_id'   => $event->event_id,
                'position_id'=> $president->position_id,
            ],
            [
                'candidate_name'      => 'Test Candidate',
                'candidate_partylist' => 'Party A',
                'candidate_biography' => 'Sample bio',
                'candidate_platform'  => 'Sample platform',
                'candidate_status'    => 'approved',
                'candidate_photo'     => null,
                'created_by'          => $admin->id,
            ]
        );

        // 9) Election voter status row for main voter
        ElectionVoterStatus::firstOrCreate(
            [
                'user_id'     => $voter->id,
                'election_id' => $event->event_id,
            ],
            [
                'status'   => 'eligible',
                'voted_at' => null,
                'tx_hash'  => null,
            ]
        );
    }
}
