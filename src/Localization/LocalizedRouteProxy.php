<?php

namespace Laravext\Localization;

use Laravext\Router;

class LocalizedRouteProxy
{
    protected $base_route;
    protected $localized_routes;
    protected $localizer;
    protected $cache_content;

    public function __construct($base_route, $localized_routes, $localizer, $cache_content = [])
    {
        $this->base_route = $base_route;
        $this->localized_routes = $localized_routes;
        $this->localizer = $localizer;
        $this->cache_content = $cache_content;
    }

    /**
     * Registers the nexus conventions on all routes.
     */
    public function registerConventions($conventions)
    {
        Router::registerConventions($this->base_route, $conventions);

        foreach ($this->localized_routes as $route) {
            Router::registerConventions($route, $conventions);
        }

        return $this;
    }

    /**
     * Intercepts ->name() to apply localized names.
     */
    public function name($name)
    {
        $this->base_route->name($name);

        foreach ($this->localized_routes as $locale => $route) {
            $localized_name = $this->localizer->generateRouteName($locale, $route->uri(), $name, $this->cache_content);
            
            if ($localized_name) {
                $route->name($localized_name);
            }
        }

        return $this;
    }

    /**
     * Forwards all other route chaining methods (middleware, where, etc.) to ALL routes.
     */
    public function __call($method, $parameters)
    {
        $this->base_route->{$method}(...$parameters);

        foreach ($this->localized_routes as $route) {
            $route->{$method}(...$parameters);
        }

        return $this;
    }
}