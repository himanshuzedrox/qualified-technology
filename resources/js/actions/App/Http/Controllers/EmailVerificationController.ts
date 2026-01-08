import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\EmailVerificationController::show
* @see app/Http/Controllers/EmailVerificationController.php:10
* @route '/account/verify'
*/
export const show = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/account/verify',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\EmailVerificationController::show
* @see app/Http/Controllers/EmailVerificationController.php:10
* @route '/account/verify'
*/
show.url = (options?: RouteQueryOptions) => {
    return show.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\EmailVerificationController::show
* @see app/Http/Controllers/EmailVerificationController.php:10
* @route '/account/verify'
*/
show.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\EmailVerificationController::show
* @see app/Http/Controllers/EmailVerificationController.php:10
* @route '/account/verify'
*/
show.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\EmailVerificationController::store
* @see app/Http/Controllers/EmailVerificationController.php:15
* @route '/account/verify/{id}/{hash}'
*/
export const store = (args: { id: string | number, hash: string | number } | [id: string | number, hash: string | number ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: store.url(args, options),
    method: 'get',
})

store.definition = {
    methods: ["get","head"],
    url: '/account/verify/{id}/{hash}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\EmailVerificationController::store
* @see app/Http/Controllers/EmailVerificationController.php:15
* @route '/account/verify/{id}/{hash}'
*/
store.url = (args: { id: string | number, hash: string | number } | [id: string | number, hash: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
            id: args[0],
            hash: args[1],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        id: args.id,
        hash: args.hash,
    }

    return store.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace('{hash}', parsedArgs.hash.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\EmailVerificationController::store
* @see app/Http/Controllers/EmailVerificationController.php:15
* @route '/account/verify/{id}/{hash}'
*/
store.get = (args: { id: string | number, hash: string | number } | [id: string | number, hash: string | number ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: store.url(args, options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\EmailVerificationController::store
* @see app/Http/Controllers/EmailVerificationController.php:15
* @route '/account/verify/{id}/{hash}'
*/
store.head = (args: { id: string | number, hash: string | number } | [id: string | number, hash: string | number ], options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: store.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\EmailVerificationController::update
* @see app/Http/Controllers/EmailVerificationController.php:22
* @route '/account/verify/resend'
*/
export const update = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(options),
    method: 'post',
})

update.definition = {
    methods: ["post"],
    url: '/account/verify/resend',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\EmailVerificationController::update
* @see app/Http/Controllers/EmailVerificationController.php:22
* @route '/account/verify/resend'
*/
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\EmailVerificationController::update
* @see app/Http/Controllers/EmailVerificationController.php:22
* @route '/account/verify/resend'
*/
update.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(options),
    method: 'post',
})

const EmailVerificationController = { show, store, update }

export default EmailVerificationController