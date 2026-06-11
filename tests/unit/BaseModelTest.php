<?php

use CodeIgniter\Test\CIUnitTestCase;
use Tests\Support\TestableBaseModel;

/**
 * @internal
 */
final class BaseModelTest extends CIUnitTestCase
{
    private TestableBaseModel $model;

    protected function setUp(): void
    {
        parent::setUp();
        $this->model = new TestableBaseModel();
    }

    // ---------------------------------------------------------------
    //  maskAccountNumber
    // ---------------------------------------------------------------

    public function testMaskAccountNumberDefaultShowLast4(): void
    {
        $result = $this->model->exposeMaskAccountNumber('09551234567');
        // After removing dashes, last 4 digits should be preserved
        $stripped = str_replace('-', '', $result);
        $this->assertStringEndsWith('4567', $stripped);
        $this->assertStringContainsString('X', $result);
    }

    public function testMaskAccountNumberShortInput(): void
    {
        $result = $this->model->exposeMaskAccountNumber('1234', 4);
        $this->assertSame('1234', $result);
    }

    public function testMaskAccountNumberShorterThanShowLast(): void
    {
        $result = $this->model->exposeMaskAccountNumber('12', 4);
        $this->assertSame('12', $result);
    }

    public function testMaskAccountNumberCustomShowLast(): void
    {
        $result = $this->model->exposeMaskAccountNumber('09551234567', 6);
        $this->assertStringEndsWith('234567', str_replace('-', '', $result));
    }

    public function testMaskAccountNumberFormattedWithDashes(): void
    {
        $result = $this->model->exposeMaskAccountNumber('09551234567');
        $this->assertStringContainsString('-', $result);
    }

    // ---------------------------------------------------------------
    //  generateReference
    // ---------------------------------------------------------------

    public function testGenerateReferenceStartsWithPrefix(): void
    {
        $ref = $this->model->exposeGenerateReference('ORD');
        $this->assertStringStartsWith('ORD-', $ref);
    }

    public function testGenerateReferenceDefaultPrefix(): void
    {
        $ref = $this->model->exposeGenerateReference();
        $this->assertStringStartsWith('REF-', $ref);
    }

    public function testGenerateReferenceFormat(): void
    {
        $ref = $this->model->exposeGenerateReference('TXN');
        $parts = explode('-', $ref);
        $this->assertCount(3, $parts);
        $this->assertSame('TXN', $parts[0]);
        $this->assertTrue(is_numeric($parts[1]));
        $this->assertSame(4, strlen($parts[2]));
    }

    public function testGenerateReferenceUppercasesPrefix(): void
    {
        $ref = $this->model->exposeGenerateReference('abc');
        $this->assertStringStartsWith('ABC-', $ref);
    }

    public function testGenerateReferenceUniqueness(): void
    {
        $refs = [];
        for ($i = 0; $i < 50; $i++) {
            $refs[] = $this->model->exposeGenerateReference('REF');
        }
        $unique = array_unique($refs);
        $this->assertGreaterThan(1, count($unique));
    }

    // ---------------------------------------------------------------
    //  formatCurrency
    // ---------------------------------------------------------------

    public function testFormatCurrencyDefault(): void
    {
        $this->assertSame('PHP 1,234.56', $this->model->exposeFormatCurrency(1234.56));
    }

    public function testFormatCurrencyZero(): void
    {
        $this->assertSame('PHP 0.00', $this->model->exposeFormatCurrency(0));
    }

    public function testFormatCurrencyCustomCurrency(): void
    {
        $this->assertSame('USD 99.99', $this->model->exposeFormatCurrency(99.99, 'USD'));
    }

    public function testFormatCurrencyCustomDecimals(): void
    {
        $this->assertSame('PHP 100.000', $this->model->exposeFormatCurrency(100, 'PHP', 3));
    }

    public function testFormatCurrencyNegativeAmount(): void
    {
        $this->assertSame('PHP -50.00', $this->model->exposeFormatCurrency(-50));
    }

    public function testFormatCurrencyLargeAmount(): void
    {
        $this->assertSame('PHP 1,000,000.00', $this->model->exposeFormatCurrency(1000000));
    }

    // ---------------------------------------------------------------
    //  calculateTax
    // ---------------------------------------------------------------

    public function testCalculateTaxDefault12Percent(): void
    {
        $this->assertSame(12.00, $this->model->exposeCalculateTax(100.00));
    }

    public function testCalculateTaxZeroSubtotal(): void
    {
        $this->assertSame(0.00, $this->model->exposeCalculateTax(0));
    }

    public function testCalculateTaxCustomRate(): void
    {
        $this->assertSame(25.00, $this->model->exposeCalculateTax(100.00, 25.00));
    }

    public function testCalculateTaxRoundsTo2Decimals(): void
    {
        $result = $this->model->exposeCalculateTax(33.33, 12.00);
        $this->assertSame(4.00, $result);
    }

    public function testCalculateTaxSmallAmount(): void
    {
        $this->assertSame(0.01, $this->model->exposeCalculateTax(0.10, 12.00));
    }

    // ---------------------------------------------------------------
    //  isValidEmail
    // ---------------------------------------------------------------

    public function testIsValidEmailValid(): void
    {
        $this->assertTrue($this->model->exposeIsValidEmail('user@example.com'));
    }

    public function testIsValidEmailSubdomain(): void
    {
        $this->assertTrue($this->model->exposeIsValidEmail('user@mail.example.co.uk'));
    }

    public function testIsValidEmailInvalidMissingAt(): void
    {
        $this->assertFalse($this->model->exposeIsValidEmail('userexample.com'));
    }

    public function testIsValidEmailInvalidMissingDomain(): void
    {
        $this->assertFalse($this->model->exposeIsValidEmail('user@'));
    }

    public function testIsValidEmailEmpty(): void
    {
        $this->assertFalse($this->model->exposeIsValidEmail(''));
    }

    public function testIsValidEmailSpaces(): void
    {
        $this->assertFalse($this->model->exposeIsValidEmail('user @example.com'));
    }

    // ---------------------------------------------------------------
    //  isValidPhoneNumber
    // ---------------------------------------------------------------

    public function testIsValidPhoneNumberPHFormat09(): void
    {
        $this->assertTrue((bool) $this->model->exposeIsValidPhoneNumber('09551234567'));
    }

    public function testIsValidPhoneNumberPHFormatPlus63(): void
    {
        $this->assertTrue((bool) $this->model->exposeIsValidPhoneNumber('+639551234567'));
    }

    public function testIsValidPhoneNumberTooShort(): void
    {
        $this->assertFalse((bool) $this->model->exposeIsValidPhoneNumber('0955123'));
    }

    public function testIsValidPhoneNumberInvalidPrefix(): void
    {
        $this->assertFalse((bool) $this->model->exposeIsValidPhoneNumber('08551234567'));
    }

    public function testIsValidPhoneNumberWithDashesStripped(): void
    {
        $this->assertTrue((bool) $this->model->exposeIsValidPhoneNumber('0955-123-4567'));
    }

    // ---------------------------------------------------------------
    //  isValidAccountNumber
    // ---------------------------------------------------------------

    public function testIsValidAccountNumber10Digits(): void
    {
        $this->assertTrue($this->model->exposeIsValidAccountNumber('1234567890'));
    }

    public function testIsValidAccountNumber20Digits(): void
    {
        $this->assertTrue($this->model->exposeIsValidAccountNumber('12345678901234567890'));
    }

    public function testIsValidAccountNumberTooShort(): void
    {
        $this->assertFalse($this->model->exposeIsValidAccountNumber('123456789'));
    }

    public function testIsValidAccountNumberTooLong(): void
    {
        $this->assertFalse($this->model->exposeIsValidAccountNumber('123456789012345678901'));
    }

    public function testIsValidAccountNumberWithDashes(): void
    {
        $this->assertTrue($this->model->exposeIsValidAccountNumber('1234-5678-90'));
    }

    // ---------------------------------------------------------------
    //  getClientIp
    // ---------------------------------------------------------------

    public function testGetClientIpFallsBackToRemoteAddr(): void
    {
        $backup = $_SERVER['REMOTE_ADDR'] ?? null;
        $_SERVER['REMOTE_ADDR'] = '192.168.1.1';
        unset($_SERVER['HTTP_X_FORWARDED_FOR']);

        $ip = $this->model->exposeGetClientIp();
        $this->assertSame('192.168.1.1', $ip);

        if ($backup !== null) {
            $_SERVER['REMOTE_ADDR'] = $backup;
        } else {
            unset($_SERVER['REMOTE_ADDR']);
        }
    }

    public function testGetClientIpReturnsDefaultWhenNoRemoteAddr(): void
    {
        $backup = $_SERVER['REMOTE_ADDR'] ?? null;
        unset($_SERVER['REMOTE_ADDR']);

        $ip = $this->model->exposeGetClientIp();
        $this->assertSame('0.0.0.0', $ip);

        if ($backup !== null) {
            $_SERVER['REMOTE_ADDR'] = $backup;
        }
    }

    public function testGetClientIpIgnoresForwardedForWithoutTrustedProxy(): void
    {
        $backupRemote = $_SERVER['REMOTE_ADDR'] ?? null;
        $backupForwarded = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? null;

        $_SERVER['REMOTE_ADDR'] = '10.0.0.1';
        $_SERVER['HTTP_X_FORWARDED_FOR'] = '203.0.113.50';

        $ip = $this->model->exposeGetClientIp();
        $this->assertSame('10.0.0.1', $ip);

        if ($backupRemote !== null) {
            $_SERVER['REMOTE_ADDR'] = $backupRemote;
        } else {
            unset($_SERVER['REMOTE_ADDR']);
        }
        if ($backupForwarded !== null) {
            $_SERVER['HTTP_X_FORWARDED_FOR'] = $backupForwarded;
        } else {
            unset($_SERVER['HTTP_X_FORWARDED_FOR']);
        }
    }

    public function testGetClientIpReturnsZeroForInvalidRemoteAddr(): void
    {
        $backup = $_SERVER['REMOTE_ADDR'] ?? null;
        $_SERVER['REMOTE_ADDR'] = 'not-an-ip';

        $ip = $this->model->exposeGetClientIp();
        $this->assertSame('0.0.0.0', $ip);

        if ($backup !== null) {
            $_SERVER['REMOTE_ADDR'] = $backup;
        } else {
            unset($_SERVER['REMOTE_ADDR']);
        }
    }
}
