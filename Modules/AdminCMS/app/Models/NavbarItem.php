<?php
namespace Modules\AdminCMS\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Route;
class NavbarItem extends Model {
    protected $table = 'cms_navbar_items';
    protected $fillable = ['parent_id','title','url','route_name','icon','sort_order','is_active','new_tab'];
    protected function casts(): array { return ['is_active'=>'boolean','new_tab'=>'boolean','sort_order'=>'integer']; }
    public function parent(): BelongsTo { return $this->belongsTo(self::class,'parent_id'); }
    public function children(): HasMany { return $this->hasMany(self::class,'parent_id')->orderBy('sort_order')->orderBy('id'); }
    public function href(): string {
        if ($this->route_name && Route::has($this->route_name)) {
            try { return route($this->route_name); } catch (\Illuminate\Routing\Exceptions\UrlGenerationException $e) { return '#'; }
        }
        $url = $this->url ?? '#';
        return preg_match('~^(https?://|/(?!/)|#)~i', $url) && !preg_match('/[\\\\\x00-\x20]/', $url) ? $url : '#';
    }
}
