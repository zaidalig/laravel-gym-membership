<div class="row g-3">
<div class="col-md-6"><label class="form-label">Plan Name</label><input name="name" class="form-control" value="{{ old('name', $plan->name ?? '') }}" required></div>
<div class="col-md-3"><label class="form-label">Duration (days)</label><input type="number" min="1" name="duration_days" class="form-control" value="{{ old('duration_days', $plan->duration_days ?? 30) }}" required></div>
<div class="col-md-3"><label class="form-label">Price</label><input type="number" step="0.01" min="0" name="price" class="form-control" value="{{ old('price', $plan->price ?? '') }}" required></div>
<div class="col-md-4"><label class="form-label">Status</label><select name="status" class="form-select">@foreach(['active','inactive'] as $s)<option value="{{ $s }}" @selected(old('status', $plan->status ?? 'active')===$s)>{{ ucfirst($s) }}</option>@endforeach</select></div>
<div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3">{{ old('description', $plan->description ?? '') }}</textarea></div>
</div>
