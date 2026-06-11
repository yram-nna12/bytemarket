<?php

use CodeIgniter\Test\CIUnitTestCase;
use App\Filters\GuestFilter;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\Response;
use CodeIgniter\HTTP\SiteURI;
use CodeIgniter\HTTP\UserAgent;
use Config\App;

/**
 * @internal
 */
final class GuestFilterTest extends CIUnitTestCase
{
    private GuestFilter $filter;

    protected function setUp(): void
    {
        parent::setUp();
        $this->filter = new GuestFilter();
    }

    private function makeRequest(): IncomingRequest
    {
        $app = new App();
        $uri = new SiteURI($app);

        return new IncomingRequest($app, $uri, null, new UserAgent());
    }

    // ---------------------------------------------------------------
    //  before() — guest (not logged in) should pass through
    // ---------------------------------------------------------------

    public function testBeforeAllowsGuestUser(): void
    {
        $session = service('session');
        $session->remove('isLoggedIn');

        $result = $this->filter->before($this->makeRequest());

        $this->assertNull($result);
    }

    // ---------------------------------------------------------------
    //  before() — authenticated user should be redirected
    // ---------------------------------------------------------------

    public function testBeforeRedirectsAuthenticatedUser(): void
    {
        $session = service('session');
        $session->set('isLoggedIn', true);
        $session->set('role', 'buyer');

        $result = $this->filter->before($this->makeRequest());

        $this->assertInstanceOf(\CodeIgniter\HTTP\RedirectResponse::class, $result);

        $session->remove('isLoggedIn');
        $session->remove('role');
    }

    public function testBeforeRedirectsSellerToDashboard(): void
    {
        $session = service('session');
        $session->set('isLoggedIn', true);
        $session->set('role', 'seller');

        $result = $this->filter->before($this->makeRequest());

        $this->assertInstanceOf(\CodeIgniter\HTTP\RedirectResponse::class, $result);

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
