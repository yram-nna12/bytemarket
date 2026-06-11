<?php

use CodeIgniter\Test\CIUnitTestCase;
use App\Filters\AuthFilter;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\Response;
use CodeIgniter\HTTP\SiteURI;
use CodeIgniter\HTTP\UserAgent;
use Config\App;

/**
 * @internal
 */
final class AuthFilterTest extends CIUnitTestCase
{
    private AuthFilter $filter;

    protected function setUp(): void
    {
        parent::setUp();
        $this->filter = new AuthFilter();
    }

    private function makeRequest(): IncomingRequest
    {
        $app = new App();
        $uri = new SiteURI($app);

        return new IncomingRequest($app, $uri, null, new UserAgent());
    }

    // ---------------------------------------------------------------
    //  before() — unauthenticated
    // ---------------------------------------------------------------

    public function testBeforeRedirectsWhenNotLoggedIn(): void
    {
        $session = service('session');
        $session->remove('isLoggedIn');

        $result = $this->filter->before($this->makeRequest());

        $this->assertInstanceOf(\CodeIgniter\HTTP\RedirectResponse::class, $result);
    }

    // ---------------------------------------------------------------
    //  before() — authenticated, no role restriction
    // ---------------------------------------------------------------

    public function testBeforeAllowsLoggedInUserWithoutRoleRestriction(): void
    {
        $session = service('session');
        $session->set('isLoggedIn', true);
        $session->set('role', 'buyer');

        $result = $this->filter->before($this->makeRequest());

        $this->assertNull($result);

        $session->remove('isLoggedIn');
        $session->remove('role');
    }

    // ---------------------------------------------------------------
    //  before() — authenticated, matching role
    // ---------------------------------------------------------------

    public function testBeforeAllowsMatchingRole(): void
    {
        $session = service('session');
        $session->set('isLoggedIn', true);
        $session->set('role', 'admin');

        $result = $this->filter->before($this->makeRequest(), ['admin', 'seller']);

        $this->assertNull($result);

        $session->remove('isLoggedIn');
        $session->remove('role');
    }

    // ---------------------------------------------------------------
    //  before() — authenticated, wrong role
    // ---------------------------------------------------------------

    public function testBeforeRedirectsWhenRoleMismatch(): void
    {
        $session = service('session');
        $session->set('isLoggedIn', true);
        $session->set('role', 'buyer');

        $result = $this->filter->before($this->makeRequest(), ['admin']);

        $this->assertInstanceOf(\CodeIgniter\HTTP\RedirectResponse::class, $result);

        $session->remove('isLoggedIn');
        $session->remove('role');
    }

    // ---------------------------------------------------------------
    //  before() — role comparison is case-insensitive
    // ---------------------------------------------------------------

    public function testBeforeRoleCheckIsCaseInsensitive(): void
    {
        $session = service('session');
        $session->set('isLoggedIn', true);
        $session->set('role', 'Admin');

        $result = $this->filter->before($this->makeRequest(), ['admin']);

        $this->assertNull($result);

        $session->remove('isLoggedIn');
        $session->remove('role');
    }

    // ---------------------------------------------------------------
    //  after() — no-op
    // ---------------------------------------------------------------

    public function testAfterReturnsNothing(): void
    {
        $response = new Response(new App());
        $result = $this->filter->after($this->makeRequest(), $response);

        $this->assertNull($result);
    }
}
