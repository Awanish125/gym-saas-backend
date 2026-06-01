<?php

it('shows the API documentation page', function (): void {
    $this->get('/docs/api')
        ->assertOk()
        ->assertSee('Gym SaaS API Docs')
        ->assertSee('/api/auth/setup-super-admin')
        ->assertSee('/api/tenants');
});
