<div class="row g-3">
<div class="col-md-6"><label class="form-label">Class Title</label><input name="title" class="form-control" value="{{ old('title', $class->title ?? '') }}" required></div>
<div class="col-md-6"><label class="form-label">Trainer</label><select name="trainer_id" class="form-select"><option value="">Unassigned</option>@foreach($trainers as $t)<option value="{{ $t->id }}" @selected(old('trainer_id', $class->trainer_id ?? '')==$t->id)>{{ $t->name }}</option>@endforeach</select></div>
<div class="col-md-4"><label class="form-label">Schedule</label><input type="datetime-local" name="schedule_at" class="form-control" value="{{ old('schedule_at', isset($class) ? $class->schedule_at->format('Y-m-d\TH:i') : '') }}" required></div>
<div class="col-md-4"><label class="form-label">Capacity</label><input type="number" min="1" name="capacity" class="form-control" value="{{ old('capacity', $class->capacity ?? 10) }}" required></div>
<div class="col-md-4"><label class="form-label">Status</label><select name="status" class="form-select">@foreach(['scheduled','cancelled','completed'] as $s)<option value="{{ $s }}" @selected(old('status', $class->status ?? 'scheduled')===$s)>{{ ucfirst($s) }}</option>@endforeach</select></div>
</div>
