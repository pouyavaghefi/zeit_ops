<?php
namespace Modules\AdminCMS\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Route;
use Modules\AdminCMS\Models\NavbarItem;
class NavbarRequest extends FormRequest {
    public function authorize(): bool { return auth('admin')->check(); }
    public function rules(): array {
        $item = $this->route('navbar');
        return [
            'title'=>['required','string','max:255'],
            'parent_id'=>['nullable','integer',Rule::exists('cms_navbar_items','id')->whereNull('parent_id'), function($attribute,$value,$fail) use ($item) {
                if ($item && ($item->id == $value || $item->children()->exists())) $fail('An item cannot be its own parent or become a child while it has children.');
            }],
            'url'=>['nullable','string','max:2048','prohibits:route_name', function($attribute,$value,$fail) {
                if (!preg_match('~^(https?://|/(?!/)|#)~i',$value) || preg_match('/[\\\\\x00-\x20]/',$value)) $fail('Use an HTTP(S) URL, a local path starting with /, or an anchor.');
            }],
            'route_name'=>['nullable','string','max:255','prohibits:url',function($attribute,$value,$fail) {
                if (!Route::has($value)) { $fail('The named route does not exist.'); return; }
                try { route($value); } catch (\Illuminate\Routing\Exceptions\UrlGenerationException $e) { $fail('Choose a route that requires no parameters.'); }
            }],
            'icon'=>['nullable','string','max:255','regex:/^[a-zA-Z0-9_ -]+$/'],
            'sort_order'=>['required','integer','min:0','max:1000000'],
            'is_active'=>['required','boolean'], 'new_tab'=>['required','boolean'],
        ];
    }
}
