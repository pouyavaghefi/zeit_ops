<?php
namespace Modules\AdminCMS\Services;
use Modules\AdminCMS\Models\NavbarItem;
use Illuminate\Database\Eloquent\Collection;
class NavbarService {
    public function tree(bool $activeOnly = false): Collection {
        return NavbarItem::query()->whereNull('parent_id')
            ->when($activeOnly, fn($q)=>$q->where('is_active',true))
            ->with(['children'=>fn($q)=>$q->when($activeOnly,fn($q)=>$q->where('is_active',true))])
            ->orderBy('sort_order')->orderBy('id')->get();
    }
}
