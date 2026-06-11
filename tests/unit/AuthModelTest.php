<?php

use CodeIgniter\Test\CIUnitTestCase;
use App\Models\AuthModel;

/**
 * @internal
 */
final class AuthModelTest extends CIUnitTestCase
{
    private AuthModel $model;

    protected function setUp(): void
    {
        parent::setUp();
        $this->model = new AuthModel();
    }

    // ---------------------------------------------------------------
    //  Helper: invoke private/protected method via reflection
    // ---------------------------------------------------------------

    private function invokeMethod(string $method, array $args = []): mixed
    {
        $ref = new \ReflectionMethod(AuthModel::class, $method);
        $ref->setAccessible(true);

        return $ref->invoke($this->model, ...$args);
    }

    // ---------------------------------------------------------------
    //  isStrongPassword
    // ---------------------------------------------------------------

    public function testStrongPasswordValid(): void
    {
        $this->assertTrue($this->invokeMethod('isStrongPassword', ['Abcdef1!']));
    }

    public function testStrongPasswordValidComplex(): void
    {
        $this->assertTrue($this->invokeMethod('isStrongPassword', ['MyP@ssw0rd!']));
    }

    public function testStrongPasswordTooShort(): void
    {
        $this->assertFalse($this->invokeMethod('isStrongPassword', ['Ab1!xyz']));
    }

    public function testStrongPasswordNoUppercase(): void
    {
        $this->assertFalse($this->invokeMethod('isStrongPassword', ['abcdef1!']));
    }

    public function testStrongPasswordNoLowercase(): void
    {
        $this->assertFalse($this->invokeMethod('isStrongPassword', ['ABCDEF1!']));
    }

    public function testStrongPasswordNoNumber(): void
    {
        $this->assertFalse($this->invokeMethod('isStrongPassword', ['Abcdefg!']));
    }

    public function testStrongPasswordNoSpecialChar(): void
    {
        $this->assertFalse($this->invokeMethod('isStrongPassword', ['Abcdef12']));
    }

    public function testStrongPasswordExactly8Chars(): void
    {
        $this->assertTrue($this->invokeMethod('isStrongPassword', ['Aa1!xxxx']));
    }

    public function testStrongPasswordEmpty(): void
    {
        $this->assertFalse($this->invokeMethod('isStrongPassword', ['']));
    }

    // ---------------------------------------------------------------
    //  hashPassword / verifyPassword
    // ---------------------------------------------------------------

    public function testHashPasswordReturnsNonEmpty(): void
    {
        $hash = $this->invokeMethod('hashPassword', ['TestPassword1!']);
        $this->assertNotEmpty($hash);
        $this->assertNotSame('TestPassword1!', $hash);
    }

    public function testVerifyPasswordCorrect(): void
    {
        $hash = $this->invokeMethod('hashPassword', ['TestPassword1!']);
        $this->assertTrue($this->invokeMethod('verifyPassword', ['TestPassword1!', $hash]));
    }

    public function testVerifyPasswordIncorrect(): void
    {
        $hash = $this->invokeMethod('hashPassword', ['TestPassword1!']);
        $this->assertFalse($this->invokeMethod('verifyPassword', ['WrongPassword1!', $hash]));
    }

    public function testHashPasswordUsesArgon2idOrBcrypt(): void
    {
        $hash = $this->invokeMethod('hashPassword', ['SecurePass1!']);
        $info = password_get_info($hash);
        $this->assertContains($info['algoName'], ['argon2id', 'bcrypt']);
    }

    // ---------------------------------------------------------------
    //  getPasswordRequirements (static)
    // ---------------------------------------------------------------

    public function testGetPasswordRequirementsStructure(): void
    {
        $reqs = AuthModel::getPasswordRequirements();
        $this->assertArrayHasKey('min_length', $reqs);
        $this->assertArrayHasKey('requires_uppercase', $reqs);
        $this->assertArrayHasKey('requires_lowercase', $reqs);
        $this->assertArrayHasKey('requires_number', $reqs);
        $this->assertArrayHasKey('requires_special_char', $reqs);
        $this->assertArrayHasKey('message', $reqs);
    }

    public function testGetPasswordRequirementsValues(): void
    {
        $reqs = AuthModel::getPasswordRequirements();
        $this->assertSame(8, $reqs['min_length']);
        $this->assertTrue($reqs['requires_uppercase']);
        $this->assertTrue($reqs['requires_lowercase']);
        $this->assertTrue($reqs['requires_number']);
        $this->assertTrue($reqs['requires_special_char']);
    }

    // ---------------------------------------------------------------
    //  defaultDashboardPreferences (private)
    // ---------------------------------------------------------------

    public function testDefaultDashboardPreferences(): void
    {
        $prefs = $this->invokeMethod('defaultDashboardPreferences', []);
        $this->assertIsArray($prefs);
        $this->assertSame('default', $prefs['layout']);
        $this->assertTrue($prefs['show_sales_overview']);
        $this->assertTrue($prefs['show_recent_orders']);
        $this->assertSame('light', $prefs['theme']);
    }

    // ---------------------------------------------------------------
    //  defaultStoreProfile (private)
    // ---------------------------------------------------------------

    public function testDefaultStoreProfileWithName(): void
    {
        $profile = $this->invokeMethod('defaultStoreProfile', ['John Doe']);
        $this->assertIsArray($profile);
        $this->assertSame('John Doe', $profile['display_name']);
        $this->assertSame('Digital creator on ByteMarket', $profile['tagline']);
        $this->assertSame('', $profile['description']);
    }

    public function testDefaultStoreProfileEmpty(): void
    {
        $profile = $this->invokeMethod('defaultStoreProfile', ['']);
        $this->assertSame('New Seller', $profile['display_name']);
    }

    public function testDefaultStoreProfileWhitespaceOnly(): void
    {
        $profile = $this->invokeMethod('defaultStoreProfile', ['   ']);
        $this->assertSame('New Seller', $profile['display_name']);
    }
}
