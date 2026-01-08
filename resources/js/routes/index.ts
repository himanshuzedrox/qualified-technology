import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../wayfinder'
/**
* @see routes/web.php:8
* @route '/elements'
*/
export const elements = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: elements.url(options),
    method: 'get',
})

elements.definition = {
    methods: ["get","head"],
    url: '/elements',
} satisfies RouteDefinition<["get","head"]>

/**
* @see routes/web.php:8
* @route '/elements'
*/
elements.url = (options?: RouteQueryOptions) => {
    return elements.definition.url + queryParams(options)
}

/**
* @see routes/web.php:8
* @route '/elements'
*/
elements.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: elements.url(options),
    method: 'get',
})

/**
* @see routes/web.php:8
* @route '/elements'
*/
elements.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: elements.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\RegisterController::register
* @see app/Http/Controllers/RegisterController.php:14
* @route '/register'
*/
export const register = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: register.url(options),
    method: 'get',
})

register.definition = {
    methods: ["get","head"],
    url: '/register',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RegisterController::register
* @see app/Http/Controllers/RegisterController.php:14
* @route '/register'
*/
register.url = (options?: RouteQueryOptions) => {
    return register.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\RegisterController::register
* @see app/Http/Controllers/RegisterController.php:14
* @route '/register'
*/
register.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: register.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\RegisterController::register
* @see app/Http/Controllers/RegisterController.php:14
* @route '/register'
*/
register.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: register.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\LoginController::login
* @see app/Http/Controllers/LoginController.php:12
* @route '/login'
*/
export const login = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: login.url(options),
    method: 'get',
})

login.definition = {
    methods: ["get","head"],
    url: '/login',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\LoginController::login
* @see app/Http/Controllers/LoginController.php:12
* @route '/login'
*/
login.url = (options?: RouteQueryOptions) => {
    return login.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\LoginController::login
* @see app/Http/Controllers/LoginController.php:12
* @route '/login'
*/
login.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: login.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\LoginController::login
* @see app/Http/Controllers/LoginController.php:12
* @route '/login'
*/
login.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: login.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\ResetPasswordController::password
* @see app/Http/Controllers/ResetPasswordController.php:17
* @route '/forgot-password'
*/
export const password = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: password.url(options),
    method: 'get',
})

password.definition = {
    methods: ["get","head"],
    url: '/forgot-password',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\ResetPasswordController::password
* @see app/Http/Controllers/ResetPasswordController.php:17
* @route '/forgot-password'
*/
password.url = (options?: RouteQueryOptions) => {
    return password.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\ResetPasswordController::password
* @see app/Http/Controllers/ResetPasswordController.php:17
* @route '/forgot-password'
*/
password.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: password.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\ResetPasswordController::password
* @see app/Http/Controllers/ResetPasswordController.php:17
* @route '/forgot-password'
*/
password.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: password.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\LogoutController::__invoke
* @see app/Http/Controllers/LogoutController.php:9
* @route '/logout'
*/
export const logout = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: logout.url(options),
    method: 'post',
})

logout.definition = {
    methods: ["post"],
    url: '/logout',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\LogoutController::__invoke
* @see app/Http/Controllers/LogoutController.php:9
* @route '/logout'
*/
logout.url = (options?: RouteQueryOptions) => {
    return logout.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\LogoutController::__invoke
* @see app/Http/Controllers/LogoutController.php:9
* @route '/logout'
*/
logout.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: logout.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\DashboardController::home
* @see app/Http/Controllers/DashboardController.php:7
* @route '/'
*/
export const home = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: home.url(options),
    method: 'get',
})

home.definition = {
    methods: ["get","head"],
    url: '/',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\DashboardController::home
* @see app/Http/Controllers/DashboardController.php:7
* @route '/'
*/
home.url = (options?: RouteQueryOptions) => {
    return home.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DashboardController::home
* @see app/Http/Controllers/DashboardController.php:7
* @route '/'
*/
home.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: home.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\DashboardController::home
* @see app/Http/Controllers/DashboardController.php:7
* @route '/'
*/
home.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: home.url(options),
    method: 'head',
})

