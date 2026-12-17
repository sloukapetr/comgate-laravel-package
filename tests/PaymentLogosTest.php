<?php

declare(strict_types=1);

namespace Sloukapetr\ComgateLaravelPackage\Tests;

use Illuminate\Support\Facades\Blade;
use InvalidArgumentException;
use Sloukapetr\ComgateLaravelPackage\Support\Logo;

class PaymentLogosTest extends TestCase
{
    public function test_each_logo_uses_the_tone_file(): void
    {
        $visa = file_get_contents(dirname(__DIR__).'/resources/svg/visa.svg');
        $this->assertIsString($visa);
        $this->assertStringContainsString('<metadata', $visa);

        $light = Logo::svg('visa');
        $dark = Logo::svg('visa', 'dark', 32);

        $this->assertStringContainsString('aria-label="Visa"', $light);
        $this->assertStringContainsString('role="img"', $light);
        $this->assertStringContainsString('height="24"', $light);
        $this->assertStringContainsString('style="width: auto"', $light);
        $this->assertStringContainsString('#1434cb', $light);
        $this->assertStringNotContainsString('c2pa', $light);

        $this->assertStringContainsString('height="32"', $dark);
        $this->assertStringContainsString('fill:#fff', $dark);
        $this->assertStringNotContainsString('#1434cb', $dark);

        $this->assertStringContainsString('#eb001b', Logo::svg('mastercard'));
        $this->assertStringContainsString('#eb001b', Logo::svg('mastercard', 'dark'));

        $this->assertStringNotContainsString('fill="#fff"', Logo::svg('apple-pay'));
        $this->assertStringContainsString('fill="#fff"', Logo::svg('apple-pay', 'dark'));
        $this->assertStringContainsString('aria-label="Apple Pay"', Logo::svg('apple-pay', 'dark'));

        $this->assertStringContainsString('#5f6368', Logo::svg('google-pay'));
        $this->assertStringContainsString('#4285f4', Logo::svg('google-pay', 'dark'));
        $this->assertStringNotContainsString('#5f6368', Logo::svg('google-pay', 'dark'));
        $this->assertStringContainsString('aria-label="Google Pay"', Logo::svg('google-pay'));

        $this->assertStringContainsString('fill="#fff" d="M1 1h55v55H1Z"', Logo::svg('comgate-horizontal'));
        $this->assertStringContainsString('fill="#ff1616" d="M1 1h55v55H1Z"', Logo::svg('comgate-horizontal', 'dark'));
        $this->assertStringContainsString('viewBox="0 0 200 200"', Logo::svg('comgate-square'));
        $this->assertStringContainsString('fill="#ff1616" d="M11 8h180v180H11Z"', Logo::svg('comgate-square', 'dark'));
    }

    public function test_unknown_logo_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Logo::svg('paypal');
    }

    public function test_logos_component_links_comgate_and_keeps_attributes(): void
    {
        $html = Blade::render('<x-comgate::logos class="pay-logos" tone="dark" :comgate="true" :height="28">Pod logy</x-comgate::logos>');

        $this->assertStringContainsString('class="pay-logos"', $html);
        $this->assertStringContainsString('display: flex', $html);
        $this->assertStringContainsString('gap: 12px', $html);
        $this->assertStringContainsString('aria-label="Visa"', $html);
        $this->assertStringContainsString('aria-label="Mastercard"', $html);
        $this->assertStringContainsString('href="https://www.comgate.eu"', $html);
        $this->assertStringContainsString('target="_blank"', $html);
        $this->assertStringContainsString('rel="noopener"', $html);
        $this->assertStringContainsString('fill="#ff1616" d="M1 1h55v55H1Z"', $html);
        $this->assertStringContainsString('height="28"', $html);
        $this->assertStringContainsString('Pod logy', $html);
        $this->assertStringNotContainsString('aria-label="Apple Pay"', $html);
        $this->assertStringNotContainsString('tailwind', strtolower($html));
    }

    public function test_logos_without_comgate_show_only_the_required_cards(): void
    {
        $html = Blade::render('<x-comgate::logos />');

        $this->assertStringContainsString('aria-label="Visa"', $html);
        $this->assertStringContainsString('aria-label="Mastercard"', $html);
        $this->assertStringNotContainsString('comgate.eu', $html);
        $this->assertStringNotContainsString('aria-label="Apple Pay"', $html);
        $this->assertStringNotContainsString('aria-label="Google Pay"', $html);
    }

    public function test_optional_wallet_logos_can_be_added(): void
    {
        $html = Blade::render('<x-comgate::logos :methods="[\'visa\', \'mastercard\', \'apple-pay\', \'google-pay\']" tone="dark" />');

        $this->assertStringContainsString('aria-label="Apple Pay"', $html);
        $this->assertStringContainsString('aria-label="Google Pay"', $html);
        $this->assertStringContainsString('fill="#fff"', $html);
        $this->assertStringNotContainsString('#5f6368', $html);
    }
}
