<?php
namespace Modules\AdminCMS\Http\Controllers;
use App\Http\Controllers\Controller;
use Modules\AdminCMS\Models\NavbarItem;
use Modules\AdminCMS\Http\Requests\NavbarRequest;
use Modules\AdminCMS\Services\NavbarService;
class NavbarController extends Controller {
    public function index(NavbarService $service) { return view('admincms::navbar.index',['items'=>$service->tree()]); }
    public function create() { return view('admincms::navbar.create',['item'=>new NavbarItem(['is_active'=>true,'sort_order'=>0,'new_tab'=>false]),'parents'=>NavbarItem::whereNull('parent_id')->orderBy('sort_order')->get()]); }
    public function store(NavbarRequest $request) { NavbarItem::create($request->validated()); return redirect()->route('admin.cms.navbar.index')->with('success','Menu item created.'); }
    public function edit(NavbarItem $navbar) { return view('admincms::navbar.edit',['item'=>$navbar,'parents'=>NavbarItem::whereNull('parent_id')->where('id','!=',$navbar->id)->orderBy('sort_order')->get()]); }
    public function update(NavbarRequest $request, NavbarItem $navbar) { $navbar->update($request->validated()); return redirect()->route('admin.cms.navbar.index')->with('success','Menu item updated.'); }
    public function destroy(NavbarItem $navbar) {
        if ($navbar->children()->exists()) return back()->withErrors(['delete'=>'Move or delete child items first.']);
        $navbar->delete(); return redirect()->route('admin.cms.navbar.index')->with('success','Menu item deleted.');
    }
}
