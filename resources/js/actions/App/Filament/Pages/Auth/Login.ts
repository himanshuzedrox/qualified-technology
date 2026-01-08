import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../wayfinder'
/**
* @see \App\Filament\Pages\Auth\Login::__invoke
* @see app/Filament/Pages/Auth/Login.php:7
* @route '/admin/login'
*/
const Login = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: Login.url(options),
    method: 'get',
})

Login.definition = {
    methods: ["get","head"],
    url: '/admin/login',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Filament\Pages\Auth\Login::__invoke
* @see app/Filament/Pages/Auth/Login.php:7
* @route '/admin/login'
*/
Login.url = (options?: RouteQueryOptions) => {
    return Login.definition.url + queryParams(options)
}

/**
* @see \App\Filament\Pages\Auth\Login::__invoke
* @see app/Filament/Pages/Auth/Login.php:7
* @route '/admin/login'
*/
Login.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: Login.url(options),
    method: 'get',
})

/**
* @see \App\Filament\Pages\Auth\Login::__invoke
* @see app/Filament/Pages/Auth/Login.php:7
* @route '/admin/login'
*/
Login.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: Login.url(options),
    method: 'head',
})

export default Login