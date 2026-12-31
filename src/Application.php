<?php
declare(strict_types=1);

/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link      https://cakephp.org CakePHP(tm) Project
 * @since     3.3.0
 * @license   https://opensource.org/licenses/mit-license.php MIT License
 */
namespace App;

use Cake\Core\Configure;
use Cake\Core\ContainerInterface;
use Cake\Datasource\FactoryLocator;
use Cake\Error\Middleware\ErrorHandlerMiddleware;
use Cake\Http\BaseApplication;
use Cake\Http\Middleware\EncryptedCookieMiddleware;
use Cake\Http\Middleware\BodyParserMiddleware;
use Cake\Http\Middleware\CsrfProtectionMiddleware;
use Cake\Http\MiddlewareQueue;
use Cake\ORM\Locator\TableLocator;
use Cake\Routing\Middleware\AssetMiddleware;
use Cake\Routing\Middleware\RoutingMiddleware;

use Authentication\AuthenticationService;
use Authentication\AuthenticationServiceInterface;
use Authentication\AuthenticationServiceProviderInterface;
use Authentication\Middleware\AuthenticationMiddleware;
use Cake\Routing\Router;
use Psr\Http\Message\ServerRequestInterface;

/**
 * Application setup class.
 *
 * This defines the bootstrapping logic and middleware layers you
 * want to use in your application.
 *
 * @extends \Cake\Http\BaseApplication<\App\Application>
 */

class Application extends BaseApplication implements AuthenticationServiceProviderInterface 
{
    /**
     * Load all the application configuration and bootstrap logic.
     *
     * @return void
     */
    public function bootstrap(): void
    {
        // Call parent to load bootstrap from files.
        parent::bootstrap();

        if (PHP_SAPI === 'cli') {
            $this->bootstrapCli();
        } else {
            FactoryLocator::add(
                'Table',
                (new TableLocator())->allowFallbackClass(false)
            );
        }

        /*
         * Only try to load DebugKit in development mode
         * Debug Kit should not be installed on a production system
         */
        if (Configure::read('debug')) {
            $this->addPlugin('DebugKit');
        }

        // Load more plugins here
    }


    /**
     * Setup the middleware queue your application will use.
     *
     * @param \Cake\Http\MiddlewareQueue $middlewareQueue The middleware queue to setup.
     * @return \Cake\Http\MiddlewareQueue The updated middleware queue.
     */
    public function middleware(MiddlewareQueue $middlewareQueue): MiddlewareQueue
    {
        $middlewareQueue
            // Catch any exceptions in the lower layers,
            // and make an error page/response
            ->add(new ErrorHandlerMiddleware(Configure::read('Error'), $this))

            // Handle plugin/theme assets like CakePHP normally does.
            ->add(new AssetMiddleware([
                'cacheTime' => Configure::read('Asset.cacheTime'),
            ]))

            // Add routing middleware.
            // If you have a large number of routes connected, turning on routes
            // caching in production could improve performance.
            // See https://github.com/CakeDC/cakephp-cached-routing
            ->add(new RoutingMiddleware($this))

            // Parse various types of encoded request bodies so that they are
            // available as array through $request->getData()
            // https://book.cakephp.org/4/en/controllers/middleware.html#body-parser-middleware
            ->add(new BodyParserMiddleware())

            // Cross Site Request Forgery (CSRF) Protection Middleware
            // https://book.cakephp.org/4/en/security/csrf.html#cross-site-request-forgery-csrf-middleware
            ->add(new CsrfProtectionMiddleware([
                'httponly' => true,
            ]))
            //最後に指定
            ->add(new AuthenticationMiddleware($this))

            // ... other middleware
            ->add(new EncryptedCookieMiddleware(
            ['RememberMe'],
            Configure::read('Security.cookieKey')
            ))
            ;

        return $middlewareQueue;
    }

    /**
     * Register application container services.
     *
     * @param \Cake\Core\ContainerInterface $container The Container to update.
     * @return void
     * @link https://book.cakephp.org/4/en/development/dependency-injection.html#dependency-injection
     */
    public function services(ContainerInterface $container): void
    {
    }

    /**
     * Bootstrapping for CLI application.
     *
     * That is when running commands.
     *
     * @return void
     */
    protected function bootstrapCli(): void
    {
        $this->addOptionalPlugin('Bake');

        $this->addPlugin('Migrations');

        // Load more plugins here
    }


    public function getAuthenticationService(ServerRequestInterface $request): AuthenticationServiceInterface
    {
        $service = new AuthenticationService([
            'unauthenticatedRedirect' => Router::url(['controller' => 'Kaiins', 'action' => 'login']), // controllerに修正
            'queryParam' => 'redirect',
        ]);

        // 1. Define where to redirect if not logged in
        $service->setConfig([
            'unauthenticatedRedirect' => Router::url(['controller' => 'Kaiins', 'action' => 'login']),
            'queryParam' => 'redirect',
        ]);

        // 2. Load Identifiers (★ここでテーブルを指定します)
        $service->loadIdentifier('Authentication.Password', [
            'fields' => ['username' => 'kaiin_no', 'password' => 'password'],
            'resolver' => [
                'className' => 'Authentication.Orm',
                'userModel' => 'Kaiins', // 必須設定
            ],
        ]);

        // 3. Load Authenticators
        // Session
        $service->loadAuthenticator('Authentication.Session', [
            'userModel' => 'Kaiins',
        ]);

        // Cookie
        $service->loadAuthenticator('Authentication.Cookie', [
            'fields' => [
                'username' => 'kaiin_no',
                'password' => 'password',
            ],
            'key' => '12345678901234567890123456789012', // ちょうど32文字の例
            'resolver' => [
                'className' => 'Authentication.Orm',
                'userModel' => 'Kaiins',
            ],
            'rememberMeField' => 'remember_me',
            'cookie' => [
                'name' => 'RememberMe',
                'expires' => '+30 day',
            ],
            'loginUrl' => Router::url(['controller' => 'Kaiins', 'action' => 'login']), // controllerに修正
        ]);

        // Form
        $service->loadAuthenticator('Authentication.Form', [
            'fields' => [
                'username' => 'kaiin_no',
                'password' => 'password'
            ],
            'loginUrl' => Router::url(['controller' => 'Kaiins', 'action' => 'login']), // URLを合わせるのが安全
            'userModel' => 'Kaiins',
        ]);

        return $service;
    }
    

}
