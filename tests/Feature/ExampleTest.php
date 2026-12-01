<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_home_redirects_to_the_central_login(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/auth/login');
    }

    public function test_login_page_uses_service_neutral_copy_without_public_registration_link(): void
    {
        $response = $this->get('/auth/login');

        $response->assertOk()
            ->assertSee('Sign in once to securely access the Syazna services available to your account.')
            ->assertSee('Use your Syazna account to securely access the services available to you.')
            ->assertSee('Every Syazna service.')
            ->assertDontSee('Leave Management')
            ->assertDontSee('E-Leave')
            ->assertDontSee('Register');
    }

    public function test_oidc_discovery_uses_the_configured_issuer(): void
    {
        $response = $this->get('/.well-known/openid-configuration');

        $response->assertOk()
            ->assertJsonPath('issuer', 'http://localhost:7000');
    }
}
