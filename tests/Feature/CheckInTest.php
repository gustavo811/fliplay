<?php

namespace Tests\Feature;

use App\Models\CheckIn;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckInTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    protected function tearDown(): void
    {
        CarbonImmutable::setTestNow();
        parent::tearDown();
    }

    private function jwtHeaderFor(User $user): array
    {
        $token = auth('api')->login($user);

        return ['Authorization' => 'Bearer ' . $token];
    }

    public function test_unauthenticated_user_cannot_access_check_in_endpoints(): void
    {
        $this->getJson('/api/check-in')->assertStatus(401);
        $this->postJson('/api/check-in')->assertStatus(401);
    }

    public function test_initial_check_in_status_has_zero_streak(): void
    {
        CarbonImmutable::setTestNow(CarbonImmutable::parse('2027-01-04 10:00:00', 'Asia/Jakarta'));

        $user = User::where('email', 'ahmad.fadillah@flipplay.id')->firstOrFail();

        $this->withHeaders($this->jwtHeaderFor($user))
            ->getJson('/api/check-in')
            ->assertStatus(200)
            ->assertJson([
                'data' => [
                    'today_date' => '2027-01-04',
                    'timezone' => 'Asia/Jakarta',
                    'checked_in_today' => false,
                    'streak' => 0,
                    'last_check_in_date' => null,
                ],
            ]);
    }

    public function test_check_in_uses_backend_wib_date_and_ignores_client_date_payload(): void
    {
        // 2027-01-01 18:00 UTC = 2027-01-02 01:00 WIB (sudah berganti hari di WIB)
        CarbonImmutable::setTestNow(CarbonImmutable::parse('2027-01-01 18:00:00', 'UTC'));

        $user = User::where('email', 'ahmad.fadillah@flipplay.id')->firstOrFail();

        $response = $this->withHeaders($this->jwtHeaderFor($user))
            ->postJson('/api/check-in', [
                'check_in_date' => '1999-12-31', // Harus diabaikan oleh backend
            ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.today_date', '2027-01-02')
            ->assertJsonPath('data.checked_in_today', true)
            ->assertJsonPath('data.streak', 1);

        $this->assertDatabaseHas('check_ins', [
            'user_id' => $user->id,
            'check_in_date' => '2027-01-02',
        ]);
    }

    public function test_duplicate_check_in_on_same_day_is_rejected(): void
    {
        CarbonImmutable::setTestNow(CarbonImmutable::parse('2027-01-04 09:00:00', 'Asia/Jakarta'));

        $user = User::where('email', 'ahmad.fadillah@flipplay.id')->firstOrFail();
        $headers = $this->jwtHeaderFor($user);

        // Check-in pertama berhasil
        $this->withHeaders($headers)
            ->postJson('/api/check-in')
            ->assertStatus(201)
            ->assertJsonPath('data.streak', 1);

        // Check-in kedua pada hari yang sama (jam berbeda) wajib ditolak
        CarbonImmutable::setTestNow(CarbonImmutable::parse('2027-01-04 23:55:00', 'Asia/Jakarta'));

        $this->withHeaders($headers)
            ->postJson('/api/check-in')
            ->assertStatus(422)
            ->assertJsonFragment([
                'message' => 'Anda sudah melakukan check-in hari ini. Check-in hanya dapat dilakukan satu kali per hari.',
            ])
            ->assertJsonPath('data.checked_in_today', true)
            ->assertJsonPath('data.streak', 1);
    }

    public function test_streak_lifecycle_matches_business_rules_table(): void
    {
        $user = User::where('email', 'ahmad.fadillah@flipplay.id')->firstOrFail();
        $headers = $this->jwtHeaderFor($user);

        // Senin (2027-01-04): Check-in -> Streak = 1
        CarbonImmutable::setTestNow(CarbonImmutable::parse('2027-01-04 10:00:00', 'Asia/Jakarta'));
        $this->withHeaders($headers)
            ->postJson('/api/check-in')
            ->assertStatus(201)
            ->assertJsonPath('data.checked_in_today', true)
            ->assertJsonPath('data.streak', 1);

        // Selasa (2027-01-05): Check-in -> Streak = 2
        CarbonImmutable::setTestNow(CarbonImmutable::parse('2027-01-05 10:00:00', 'Asia/Jakarta'));
        $this->withHeaders($headers)
            ->postJson('/api/check-in')
            ->assertStatus(201)
            ->assertJsonPath('data.checked_in_today', true)
            ->assertJsonPath('data.streak', 2);

        // Rabu (2027-01-06): Tidak check-in -> Kemarin (Selasa) ada check-in, tampilkan streak terakhir = 2
        CarbonImmutable::setTestNow(CarbonImmutable::parse('2027-01-06 15:00:00', 'Asia/Jakarta'));
        $this->withHeaders($headers)
            ->getJson('/api/check-in')
            ->assertStatus(200)
            ->assertJsonPath('data.checked_in_today', false)
            ->assertJsonPath('data.streak', 2);

        // Kamis (2027-01-07) sebelum check-in -> Kemarin (Rabu) & hari ini tidak ada -> Streak = 0
        CarbonImmutable::setTestNow(CarbonImmutable::parse('2027-01-07 08:00:00', 'Asia/Jakarta'));
        $this->withHeaders($headers)
            ->getJson('/api/check-in')
            ->assertStatus(200)
            ->assertJsonPath('data.checked_in_today', false)
            ->assertJsonPath('data.streak', 0);

        // Kamis (2027-01-07) setelah check-in -> Streak dimulai kembali dari 1
        $this->withHeaders($headers)
            ->postJson('/api/check-in')
            ->assertStatus(201)
            ->assertJsonPath('data.checked_in_today', true)
            ->assertJsonPath('data.streak', 1);
    }

    public function test_users_only_see_their_own_check_in_data(): void
    {
        CarbonImmutable::setTestNow(CarbonImmutable::parse('2027-01-04 12:00:00', 'Asia/Jakarta'));

        $userA = User::where('email', 'ahmad.fadillah@flipplay.id')->firstOrFail();
        $userB = User::where('email', 'rian.pratama@flipplay.id')->firstOrFail();

        // Tambahkan data check-in kemarin & hari ini khusus milik User A
        CheckIn::create(['user_id' => $userA->id, 'check_in_date' => '2027-01-03']);
        CheckIn::create(['user_id' => $userA->id, 'check_in_date' => '2027-01-04']);

        $this->withHeaders($this->jwtHeaderFor($userA))
            ->getJson('/api/check-in')
            ->assertStatus(200)
            ->assertJsonPath('data.checked_in_today', true)
            ->assertJsonPath('data.streak', 2);

        // User B tetap 0 dan belum check-in
        auth('api')->forgetUser();
        $this->withHeaders($this->jwtHeaderFor($userB))
            ->getJson('/api/check-in')
            ->assertStatus(200)
            ->assertJsonPath('data.checked_in_today', false)
            ->assertJsonPath('data.streak', 0);
    }
}
