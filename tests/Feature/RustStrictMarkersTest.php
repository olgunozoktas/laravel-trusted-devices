<?php

declare(strict_types=1);

use Illuminate\Routing\Route;

/**
 * The rust-strict audit (olgunozoktas/laravel-rust-strict) asks each write
 * action how it guards its input. This package does not depend on rust-strict:
 * the markers are read by class name, so the test reads them by name too and
 * never instantiates them.
 */
const RUST_STRICT_MARKERS = [
    'Olgun\RustStrict\Attributes\NoValidationRequired',
    'Olgun\RustStrict\Attributes\ValidatedInput',
];

/**
 * @return list<Route>
 */
function packageWriteRoutes(): array
{
    $routes = [];

    foreach (app('router')->getRoutes()->getRoutes() as $route) {
        $action = $route->getActionName();

        if (! str_starts_with($action, 'Olgun\\TrustedDevices\\')) {
            continue;
        }

        if (array_intersect($route->methods(), ['POST', 'PUT', 'PATCH', 'DELETE']) === []) {
            continue;
        }

        $routes[] = $route;
    }

    return $routes;
}

it('finds every write route of the package', function (): void {
    $names = array_map(fn (Route $route): ?string => $route->getName(), packageWriteRoutes());
    sort($names);

    expect($names)->toBe([
        'trusted-devices.destroy',
        'trusted-devices.store',
    ]);
});

it('gives every write action a rust-strict input marker with a reason', function (): void {
    foreach (packageWriteRoutes() as $route) {
        [$class, $method] = explode('@', $route->getActionName()) + [1 => '__invoke'];
        $markers = array_values(array_filter(
            (new ReflectionMethod($class, $method))->getAttributes(),
            fn (ReflectionAttribute $attribute): bool => in_array($attribute->getName(), RUST_STRICT_MARKERS, true),
        ));

        expect($markers)->toHaveCount(1, "{$route->getActionName()} carries no single rust-strict input marker");

        $reason = $markers[0]->getArguments()['reason'] ?? null;

        expect($reason)->toBeString()->not->toBe('', "{$route->getActionName()} gives no reason");
    }
});
