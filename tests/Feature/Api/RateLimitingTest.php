<?php

namespace Tests\Feature\Api;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RateLimitingTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Login API blocks requests after the IP rate limit.
     */
    public function test_login_api_blocks_requests_after_ip_rate_limit(): void
    {
        $this->withServerVariables([
            'REMOTE_ADDR' => '192.0.2.10',
        ]);

        // First five requests should not be rate limited.
        for ($i = 1; $i <= 5; $i++) {
            $response = $this->postJson('/api/login', [
                'email' => 'ip-test@example.com',
                'password' => 'password',
            ]);

            $this->assertNotEquals(429, $response->status());
        }

        // Sixth request should be rejected.
        $this->postJson('/api/login', [
            'email' => 'ip-test@example.com',
            'password' => 'password',
        ])->assertStatus(429);
    }

    /**
     * Login API blocks repeated attempts for the same email
     * even when requests originate from different IP addresses.
     */
    public function test_login_api_blocks_requests_for_same_email_across_different_ips(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            $this->withServerVariables([
                'REMOTE_ADDR' => '192.0.2.' . ($i + 10),
            ]);

            $response = $this->postJson('/api/login', [
                'email' => 'shared-email@example.com',
                'password' => 'password',
            ]);

            $this->assertNotEquals(429, $response->status());
        }

        // Eleventh request should exceed the email limit.
        $this->withServerVariables([
            'REMOTE_ADDR' => '192.0.2.100',
        ]);

        $this->postJson('/api/login', [
            'email' => 'shared-email@example.com',
            'password' => 'password',
        ])->assertStatus(429);
    }

    /**
     * Different email addresses from different IPs
     * should have independent rate-limit counters.
     */
    public function test_login_api_allows_different_emails_from_different_ips(): void
    {
        $this->withServerVariables([
            'REMOTE_ADDR' => '192.0.2.20',
        ]);

        $this->postJson('/api/login', [
            'email' => 'user-one@example.com',
            'password' => 'password',
        ])->assertStatus(401);

        $this->withServerVariables([
            'REMOTE_ADDR' => '192.0.2.21',
        ]);

        $this->postJson('/api/login', [
            'email' => 'user-two@example.com',
            'password' => 'password',
        ])->assertStatus(401);
    }

    /**
     * Registration API blocks requests after the IP rate limit.
     */
    public function test_register_api_blocks_requests_after_ip_rate_limit(): void
    {
        $this->withServerVariables([
            'REMOTE_ADDR' => '192.0.2.30',
        ]);

        // First five requests should not be rate limited.
        for ($i = 1; $i <= 5; $i++) {
            $response = $this->postJson('/api/register', []);

            $this->assertNotEquals(429, $response->status());
        }

        // Sixth request should be rejected.
        $this->postJson('/api/register', [])
            ->assertStatus(429);
    }

    /**
     * Forgot password API blocks requests after IP rate limit.
     */
    public function test_forgot_password_api_blocks_requests_after_ip_rate_limit(): void
    {
        $this->withServerVariables([
            'REMOTE_ADDR' => '192.0.2.40',
        ]);

        // First three requests should not be rate limited.
        for ($i = 1; $i <= 3; $i++) {
            $response = $this->postJson('/api/forgot-password', [
                'email' => 'ip-reset@example.com',
            ]);

            $this->assertNotEquals(429, $response->status());
        }

        // Fourth request should be rejected.
        $this->postJson('/api/forgot-password', [
            'email' => 'ip-reset@example.com',
        ])->assertStatus(429);
    }

    /**
     * Forgot password API blocks repeated requests for the same email
     * across different IP addresses.
     */
    public function test_forgot_password_api_blocks_same_email_across_different_ips(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            $this->withServerVariables([
                'REMOTE_ADDR' => '192.0.2.' . (50 + $i),
            ]);

            $response = $this->postJson('/api/forgot-password', [
                'email' => 'shared-reset@example.com',
            ]);

            $this->assertNotEquals(429, $response->status());
        }

        // Sixth request should exceed the email limit.
        $this->withServerVariables([
            'REMOTE_ADDR' => '192.0.2.100',
        ]);

        $this->postJson('/api/forgot-password', [
            'email' => 'shared-reset@example.com',
        ])->assertStatus(429);
    }

    /**
     * Reset password API blocks requests after IP rate limit.
     */
    public function test_reset_password_api_blocks_requests_after_ip_rate_limit(): void
    {
        $this->withServerVariables([
            'REMOTE_ADDR' => '192.0.2.60',
        ]);

        // First five requests should not be rate limited.
        for ($i = 1; $i <= 5; $i++) {
            $response = $this->postJson('/api/reset-password', [
                'email' => 'reset-ip@example.com',
                'token' => 'invalid-token',
                'password' => 'NewPassword123!',
                'password_confirmation' => 'NewPassword123!',
            ]);

            $this->assertNotEquals(429, $response->status());
        }

        // Sixth request should be rejected.
        $this->postJson('/api/reset-password', [
            'email' => 'reset-ip@example.com',
            'token' => 'invalid-token',
            'password' => 'NewPassword123!',
            'password_confirmation' => 'NewPassword123!',
        ])->assertStatus(429);
    }

    /**
     * Reset password API blocks repeated requests for the same email
     * across different IP addresses.
     */
    public function test_reset_password_api_blocks_same_email_across_different_ips(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            $this->withServerVariables([
                'REMOTE_ADDR' => '192.0.2.' . (70 + $i),
            ]);

            $response = $this->postJson('/api/reset-password', [
                'email' => 'shared-reset-password@example.com',
                'token' => 'invalid-token',
                'password' => 'NewPassword123!',
                'password_confirmation' => 'NewPassword123!',
            ]);

            $this->assertNotEquals(429, $response->status());
        }

        // Sixth request should exceed the email limit.
        $this->withServerVariables([
            'REMOTE_ADDR' => '192.0.2.100',
        ]);

        $this->postJson('/api/reset-password', [
            'email' => 'shared-reset-password@example.com',
            'token' => 'invalid-token',
            'password' => 'NewPassword123!',
            'password_confirmation' => 'NewPassword123!',
        ])->assertStatus(429);
    }
}
