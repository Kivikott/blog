<?php

use App\Models\User;

test('breeze pages render with daisyUI layout', function () {
    $user = User::factory()->create();

    $this->get('/forgot-password')->assertOk()->assertSee('Email Password Reset Link');
    $this->get('/reset-password/token')->assertOk()->assertSee('Reset Password');
    $this->actingAs($user)->get('/confirm-password')->assertOk()->assertSee('Confirm');
    $this->actingAs($user)->get('/profile')->assertOk()->assertSee('confirm_user_deletion');
    $this->actingAs($user)->get('/dashboard')->assertOk()->assertSee("You're logged in!");

    $unverified = User::factory()->unverified()->create();
    $this->actingAs($unverified)->get('/verify-email')->assertOk()->assertSee('Resend Verification Email');
});
