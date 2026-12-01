<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class MfaConfigurationTest extends TestCase
{
    public function test_never_disables_privileged_user_mfa_requirement(): void
    {
        config(['oidc.authentication.mfa' => 'never']);

        $user = new User();
        $user->setAttribute('is_super_admin', true);

        $this->assertFalse($user->requiresCentralMfa());
    }

    public function test_enabled_mfa_keeps_privileged_user_requirement(): void
    {
        config(['oidc.authentication.mfa' => 'if_enrolled']);

        $user = new User();
        $user->setAttribute('is_super_admin', true);

        $this->assertTrue($user->requiresCentralMfa());
    }
}
