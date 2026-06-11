<?php

namespace Tests\Support;

use App\Models\BaseModel;

/**
 * Thin wrapper that exposes protected BaseModel helpers for unit testing.
 */
class TestableBaseModel extends BaseModel
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['id'];

    public function exposeMaskAccountNumber(string $accountNumber, int $showLast = 4): string
    {
        return $this->maskAccountNumber($accountNumber, $showLast);
    }

    public function exposeGenerateReference(string $prefix = 'REF'): string
    {
        return $this->generateReference($prefix);
    }

    public function exposeFormatCurrency(float $amount, string $currency = 'PHP', int $decimals = 2): string
    {
        return $this->formatCurrency($amount, $currency, $decimals);
    }

    public function exposeCalculateTax(float $subtotal, float $taxRate = 12.00): float
    {
        return $this->calculateTax($subtotal, $taxRate);
    }

    public function exposeIsValidEmail(string $email): bool
    {
        return $this->isValidEmail($email);
    }

    public function exposeIsValidPhoneNumber(string $phone): bool
    {
        return $this->isValidPhoneNumber($phone);
    }

    public function exposeIsValidAccountNumber(string $accountNumber): bool
    {
        return $this->isValidAccountNumber($accountNumber);
    }

    public function exposeGetClientIp(): string
    {
        return $this->getClientIp();
    }
}
