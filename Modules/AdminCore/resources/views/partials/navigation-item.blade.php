@php
    $level = $level ?? 0;
    $children = $item['children'] ?? [];

    $hasChildren = !empty($children);

    $routeName = $item['route'] ?? null;

    $routeExists = $routeName
        && \Illuminate\Support\Facades\Route::has($routeName);

    $url = $routeExists
        ? route($routeName, $item['params'] ?? [])
        : '#';

    $checkActive = function ($entry) use (&$checkActive) {
        if (isset($entry['route'])
            && request()->routeIs($entry['route'])) {

            foreach ($entry['params'] ?? [] as $key => $value) {
                $current = request()->route($key);

                if ($current instanceof \Illuminate\Database\Eloquent\Model) {
                    $current = $current->getRouteKey();
                }

                if ((string) $current !== (string) $value) {
                    return false;
                }
            }

            return true;
        }

        foreach ($entry['children'] ?? [] as $child) {
            if ($checkActive($child)) {
                return true;
            }
        }

        return false;
    };

    $isActive = $checkActive($item);
@endphp

<li class="{{ $level === 0 ? 'nav-item' : '' }}
           {{ $hasChildren && $level === 0 ? 'dropdown' : '' }}">

    @if($hasChildren)

        <a href="#"
           id="{{ $menuId }}"
           class="{{ $level === 0
                    ? 'nav-link dropdown-toggle'
                    : 'dropdown-toggle sub-nav-link' }}
                  {{ $isActive ? 'active-page' : '' }}"
           role="button"
           data-toggle="dropdown"
           aria-haspopup="true"
           aria-expanded="false">

            @if(isset($item['icon']))
                <i class="{{ $item['icon'] }} nav-icon"></i>
            @endif

            {{ $item['title'] }}

        </a>

        <ul class="dropdown-menu
                   {{ $level > 0 ? 'dropdown-menu-right' : '' }}"
            aria-labelledby="{{ $menuId }}">

            @foreach($children as $child)

                @include('admincore::partials.navigation-item', [
                    'item' => $child,
                    'level' => $level + 1,
                    'menuId' => $menuId . '-' . $loop->index,
                ])

            @endforeach

        </ul>

    @else

        <a href="{{ $url }}"
           class="{{ $level === 0 ? 'nav-link' : 'dropdown-item' }}
                  {{ $isActive ? 'active-page' : '' }}
                  {{ !$routeExists ? 'text-muted' : '' }}"

           @if(!$routeExists)
               aria-disabled="true"
           onclick="return false;"
            @endif>

            @if(isset($item['icon']))
                <i class="{{ $item['icon'] }} nav-icon"></i>
            @endif

            {{ $item['title'] }}

        </a>

    @endif

</li>
