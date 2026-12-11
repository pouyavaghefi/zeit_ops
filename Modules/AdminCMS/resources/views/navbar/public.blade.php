@inject('navbarService','Modules\AdminCMS\Services\NavbarService')
<ul>
@foreach($navbarService->tree(true) as $menu)
<li><a href="{{ $menu->href() }}" @if($menu->new_tab) target="_blank" rel="noopener noreferrer" @endif>@if($menu->icon)<i class="{{ $menu->icon }}"></i>@endif {{ $menu->title }}</a>
@if($menu->children->isNotEmpty())<ul>@foreach($menu->children as $child)<li><a href="{{ $child->href() }}" @if($child->new_tab) target="_blank" rel="noopener noreferrer" @endif>@if($child->icon)<i class="{{ $child->icon }}"></i>@endif {{ $child->title }}</a></li>@endforeach</ul>@endif
</li>
@endforeach
</ul>
