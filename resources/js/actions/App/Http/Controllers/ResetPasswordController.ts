import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\ResetPasswordController::show
* @see app/Http/Controllers/ResetPasswordController.php:17
* @route '/forgot-password'
*/
export const show = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/forgot-password',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\ResetPasswordController::show
* @see app/Http/Controllers/ResetPasswordController.php:17
* @route '/forgot-password'
*/
show.url = (options?: RouteQueryOptions) => {
    return show.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\ResetPasswordController::show
* @see app/Http/Controllers/ResetPasswordController.php:17
* @route '/forgot-password'
*/
show.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\ResetPasswordController::show
* @see app/Http/Controllers/ResetPasswordController.php:17
* @route '/forgot-password'
*/
show.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\ResetPasswordController::store
* @see app/Http/Controllers/ResetPasswordController.php:22
* @route '/forgot-password'
*/
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/forgot-password',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\ResetPasswordController::store
* @see app/Http/Controllers/ResetPasswordController.php:22
* @route '/forgot-password'
*/
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\ResetPasswordController::store
* @see app/Http/Controllers/ResetPasswordController.php:22
* @route '/forgot-password'
*/
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\ResetPasswordController::edit
* @see app/Http/Controllers/ResetPasswordController.php:37
* @route '/reset-password/{token}'
*/
export const edit = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

edit.definition = {
    methods: ["get","head"],
    url: '/reset-password/{token}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\ResetPasswordController::edit
* @see app/Http/Controllers/ResetPasswordController.php:37
* @route '/reset-password/{token}'
*/
edit.url = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { token: args }
    }

    if (Array.isArray(args)) {
        args = {
            token: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        token: args.token,
    }

    return edit.definition.url
            .replace('{token}', parsedArgs.token.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\ResetPasswordController::edit
* @see app/Http/Controllers/ResetPasswordController.php:37
* @route '/reset-password/{token}'
*/
edit.get = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\ResetPasswordController::edit
* @see app/Http/Controllers/ResetPasswordController.php:37
* @route '/reset-password/{token}'
*/
edit.head = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\ResetPasswordController::update
* @see app/Http/Controllers/ResetPasswordController.php:45
* @route '/reset-password'
*/
export const update = (options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(options),
    method: 'patch',
})

update.definition = {
    methods: ["patch"],
    url: '/reset-password',
} satisfies RouteDefinition<["patch"]>

/**
* @see \App\Http\Controllers\ResetPasswordController::update
* @see app/Http/Controllers/ResetPasswordController.php:45
* @route '/reset-password'
*/
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\ResetPasswordController::update
* @see app/Http/Controllers/ResetPasswordController.php:45
* @route '/reset-password'
*/
update.patch = (options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(options),
    method: 'patch',
})

const ResetPasswordController = { show, store, edit, update }

export default ResetPasswordController