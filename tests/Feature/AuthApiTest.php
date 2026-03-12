<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Company;
use App\Models\Plan;
use App\Models\Currency;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Créer les données de base nécessaires pour l'inscription
        Plan::create([
            'name' => 'Free',
            'slug' => 'free',
            'description' => 'Test Free Plan',
            'price_monthly' => 0,
            'price_yearly' => 0,
            'is_active' => true,
            'features' => []
        ]);

        Currency::create([
            'name' => 'Dirham marocain',
            'code' => 'MAD',
            'symbol' => 'DH',
            'symbol_position' => 'after',
            'decimal_places' => 2,
            'exchange_rate' => 1,
            'is_default' => true
        ]);
    }

    public function test_user_can_register_and_creates_company()
    {
        $this->withoutExceptionHandling();
        $response = $this->postJson('/api/auth/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'company_name' => 'My Test Company'
        ]);

        $response->assertStatus(201)
                 ->assertJsonStructure([
                     'message',
                     'user',
                     'access_token',
                     'token_type'
                 ]);

        // Verify User was created
        $this->assertDatabaseHas('users', ['email' => 'test@example.com']);
        $user = User::where('email', 'test@example.com')->first();

        // Verify Company was created and linked to the User
        $this->assertDatabaseHas('companies', ['name' => 'My Test Company', 'owner_id' => $user->id]);
        $company = Company::where('owner_id', $user->id)->first();

        // Verify Pivot table association
        $this->assertTrue($company->users->contains($user->id));
        $this->assertEquals('owner', $company->users->first()->pivot->role);
        
        // Verify current_company_id is set
        $this->assertEquals($company->id, $user->current_company_id);
    }

    public function test_user_can_login()
    {
        $user = User::factory()->create([
            'password' => bcrypt('password123'),
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => $user->email,
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'message',
                     'user',
                     'access_token',
                     'token_type'
                 ]);
    }

    public function test_user_can_access_protected_route_with_token()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/auth/user');

        $response->assertStatus(200)
                 ->assertJsonFragment([
                     'email' => $user->email,
                 ]);
    }

    public function test_unauthenticated_user_cannot_access_protected_routes()
    {
        $response = $this->getJson('/api/auth/user');

        $response->assertStatus(401);
    }
}
