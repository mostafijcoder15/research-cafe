<?php

namespace Tests\Feature;

use App\Models\CafeWallet;
use App\Models\ResearchCafe;
use Tests\TestCase;

class CafeWalletTopupTest extends TestCase
{
    public function test_guest_cannot_post_topup(): void
    {
        $this->postJson('/my-wallet/topup', [
            'amount' => 25,
            'stripeToken' => 'tok_visa',
        ])->assertStatus(302);
    }

    public function test_amount_below_minimum_is_rejected(): void
    {
        $member = ResearchCafe::find(42);

        $this->actingAs($member, 'researchcafe')
            ->postJson('/my-wallet/topup', [
                'amount' => 4.99,
                'stripeToken' => 'tok_visa',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('amount');
    }

    public function test_amount_above_maximum_is_rejected(): void
    {
        $member = ResearchCafe::find(42);

        $this->actingAs($member, 'researchcafe')
            ->postJson('/my-wallet/topup', [
                'amount' => 500.01,
                'stripeToken' => 'tok_visa',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('amount');
    }

    public function test_failed_topup_response_is_not_marked_success(): void
    {
        $member = ResearchCafe::find(42);

        $this->actingAs($member, 'researchcafe')
            ->postJson('/my-wallet/topup', [
                'amount' => 4.99,
                'stripeToken' => 'tok_visa',
            ])
            ->assertStatus(422)
            ->assertJsonMissing(['success' => true]);
    }

    public function test_stripe_token_is_required(): void
    {
        $member = ResearchCafe::find(42);

        $this->actingAs($member, 'researchcafe')
            ->postJson('/my-wallet/topup', [
                'amount' => 25,
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('stripeToken');
    }

    public function test_member_without_wallet_access_is_rejected(): void
    {
        $member = ResearchCafe::where(function ($q) {
            $q->where('has_cafe_wallet_access', '!=', 1)->orWhereNull('has_cafe_wallet_access');
        })->where('account_status', '!=', 2)->first();

        if (!$member) {
            $this->markTestSkipped('No active member without wallet access in local DB.');
        }

        $this->actingAs($member, 'researchcafe')
            ->postJson('/my-wallet/topup', [
                'amount' => 25,
                'stripeToken' => 'tok_visa',
            ])
            ->assertStatus(422)
            ->assertJson(['msg' => 'Café Wallet access is disabled for your account.']);
    }

    public function test_inactive_wallet_is_rejected(): void
    {
        $wallet = CafeWallet::where('status', '!=', 'active')->first();

        if (!$wallet) {
            $this->markTestSkipped('No inactive wallet in local DB.');
        }

        $member = ResearchCafe::find($wallet->member_id);
        if (!$member || (int) $member->has_cafe_wallet_access !== 1) {
            $this->markTestSkipped('Inactive wallet member has no wallet access.');
        }

        $this->actingAs($member, 'researchcafe')
            ->postJson('/my-wallet/topup', [
                'amount' => 25,
                'stripeToken' => 'tok_visa',
            ])
            ->assertStatus(422)
            ->assertJson(['msg' => 'Your Café Wallet is not active and cannot be topped up.']);
    }

    public function test_wallet_page_mounts_stripe_elements_and_hides_raw_card_inputs(): void
    {
        $member = ResearchCafe::find(42);
        $wallet = CafeWallet::where('member_id', 42)->first();

        if (!$member || !$wallet || $wallet->status !== 'active' || !$wallet->allow_card_topups) {
            $this->markTestSkipped('Member 42 wallet is not eligible for card top-up.');
        }

        $response = $this->actingAs($member, 'researchcafe')->get('/my-wallet');
        $body = $response->getContent();

        $response->assertStatus(200);
        $this->assertStringContainsString('https://js.stripe.com/v3/', $body);
        $this->assertStringContainsString('id="card-number-element"', $body);
        $this->assertStringContainsString('id="card-expiry-element"', $body);
        $this->assertStringContainsString('id="card-cvc-element"', $body);
        $this->assertStringNotContainsString('placeholder="1234 5678 9012 3456"', $body);
        $this->assertStringContainsString('id="topup-summary-balance"', $body);
        $this->assertStringNotContainsString('£138.50', $body);
    }
}
