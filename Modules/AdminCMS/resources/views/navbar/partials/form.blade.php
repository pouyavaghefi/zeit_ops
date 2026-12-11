@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<div class="form-group"><label for="title">Title</label><input id="title" name="title" class="form-control" required maxlength="255" value="{{ old('title',$item->title) }}"></div>
<div class="form-group"><label for="parent_id">Parent menu</label><select class="form-control" id="parent_id" name="parent_id"><option value="">Top-level menu</option>@foreach($parents as $parent)<option value="{{ $parent->id }}" @selected((string)old('parent_id',$item->parent_id)===(string)$parent->id)>{{ $parent->title }}</option>@endforeach</select></div>
<div class="form-group"><label for="url">Custom URL</label><input id="url" name="url" class="form-control" placeholder="/about or https://example.com" value="{{ old('url',$item->url) }}"></div>
<div class="form-group"><label for="route_name">Laravel route name (instead of URL)</label><input id="route_name" name="route_name" class="form-control" value="{{ old('route_name',$item->route_name) }}"><small class="form-text text-muted">Leave both destinations blank for a dropdown heading.</small></div>
<div class="form-group"><label for="icon">Icon class</label><input id="icon" name="icon" class="form-control" value="{{ old('icon',$item->icon) }}"></div>
<div class="form-group"><label for="sort_order">Sort order</label><input type="number" min="0" max="1000000" required class="form-control" id="sort_order" name="sort_order" value="{{ old('sort_order',$item->sort_order) }}"></div>
@foreach(['is_active'=>'Active','new_tab'=>'Open in new tab'] as $field=>$label)
<input type="hidden" name="{{ $field }}" value="0"><div class="form-check mb-3"><input type="checkbox" class="form-check-input" id="{{ $field }}" name="{{ $field }}" value="1" @checked(old($field,$item->$field))><label class="form-check-label" for="{{ $field }}">{{ $label }}</label></div>
@endforeach
