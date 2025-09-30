<?php

declare (strict_types=1);
/**
 * This file is part of Hyperf.
 *
 * @link     https://www.hyperf.io
 * @document https://hyperf.wiki
 * @contact  group@hyperf.io
 * @license  https://github.com/hyperf/hyperf/blob/master/LICENSE
 */
namespace App\Controller;

class IndexController extends AbstractController
{
    use \Hyperf\Di\Aop\ProxyTrait;
    use \Hyperf\Di\Aop\PropertyHandlerTrait;
    function __construct()
    {
        if (method_exists(parent::class, '__construct')) {
            parent::__construct(...func_get_args());
        }
        $this->__handlePropertyHandler(__CLASS__);
    }
    public function index()
    {
        $userId = $this->request->header('id');
        $userData = json_decode(file_get_contents("https://642f83b9b289b1dec4b45cf1.mockapi.io/api/v1/users/{$userId}"), true);
        $emailData = json_decode(file_get_contents("https://642f83b9b289b1dec4b45cf1.mockapi.io/api/v1/emails/{$userId}"), true);
        $transactionsData = json_decode(file_get_contents("https://642f83b9b289b1dec4b45cf1.mockapi.io/api/v1/transactions/{$userId}"), true);
        return ['name' => $userData['first_name'] . ' ' . $userData['last_name'], 'email' => strtolower($emailData['email']), 'transactions' => $transactionsData['transactions']];
    }
}