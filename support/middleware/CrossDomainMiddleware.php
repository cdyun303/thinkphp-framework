<?php
/**
 * CrossDomainMiddleware
 * @author cdyun(121625706@qq.com)
 * @date 2026/10/24 15:39
 */

declare (strict_types=1);

namespace support\middleware;

use Closure;
use think\Config;
use think\Request;
use think\Response;

/**
 * 跨域请求中间件，支持多应用配置，支持域名白名单
 * 只支持全局中间件，不支持路由中间件和控制器中间件
 */
class CrossDomainMiddleware
{
    /**
     * cookie 作用域域名
     */
    protected mixed $cookieDomain;

    /**
     * 是否支持多应用跨域配置
     */
    protected mixed $multiApp;

    public function __construct(Config $config)
    {
        $this->cookieDomain = $config->get('cookie.domain', '');
        $this->multiApp = $config->get('cdyun.cross.multi_app', false);
    }

    /**
     * 允许跨域请求
     * @access public
     * @param Request $request
     * @param Closure $next
     * @param array $header
     * @return Response
     */
    public function handle(Request $request, Closure $next, array $header = []): Response
    {
        $appName = $this->getAppName($request->pathinfo());
        $config = $this->getAppCross($appName);
        $appHeader = [
            'Access-Control-Allow-Origin' => $config['allow_origin'] ?? '*',
            'Access-Control-Allow-Credentials' => $config['allow_credentials'] ?? 'true',
            'Access-Control-Allow-Methods' => $config['allow_methods'] ?? 'GET, POST, PATCH, PUT, DELETE, OPTIONS',
            'Access-Control-Allow-Headers' => $config['allow_headers'] ?? 'Authorization, Content-Type, If-Match, If-Modified-Since, If-None-Match, If-Unmodified-Since, X-CSRF-TOKEN, X-Requested-With',
            'Access-Control-Max-Age' => $config['max_age'] ?? 1800,
        ];
        $header = !empty($header) ? array_merge($appHeader, $header) : $appHeader;
        $origin = $request->header('origin');

        if ($header['Access-Control-Allow-Origin'] == '*') {
            if ($origin && ('' == $this->cookieDomain || str_contains($origin, $this->cookieDomain))) {
                $header['Access-Control-Allow-Origin'] = $origin;
            }
        } else {
            $arrOrigin = explode(',', $appHeader['Access-Control-Allow-Origin']);
            if (
                $origin
                && ('' == $this->cookieDomain || str_contains($origin, $this->cookieDomain))
                && in_array($origin, $arrOrigin)
            ) {
                $header['Access-Control-Allow-Origin'] = $origin;
            } else {
                unset($header['Access-Control-Allow-Origin']);
            }
        }
        return $next($request)->header($header);
    }

    /**
     * 获取应用跨域配置
     * @param $appName
     * @return mixed
     */
    protected function getAppCross($appName): mixed
    {
        $name = !$this->multiApp || $appName === config('app.default_app') ? 'default' : $appName;
        return config('cdyun.cross.' . $name, []);
    }

    /**
     * 获取应用名称
     * @param $path
     * @return string
     */
    protected function getAppName($path): string
    {
        $url = trim($path, '/');
        if ($url === '') {
            $url = '/';
        }
        if ($url === '/') {
            return config('app.default_app');
        }

        $arr = explode('/', $url);
        return $arr[0];

    }
}
