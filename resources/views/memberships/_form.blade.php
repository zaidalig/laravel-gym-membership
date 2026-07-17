<div class="row g-3">
<div class="col-md-6"><label class="form-label">Member</label><select name="member_id" class="form-select" required><option value="">Select member</option>@foreach($members as $mem)<option value="{{ $mem->id }}" @selected(old('member_id', $membership->member_id ?? '')==$mem->id)>{{ $mem->name }} ({{ $mem->member_code }})</option>@endforeach</select></div>
<div class="col-md-6"><label class="form-label">Plan</label><select name="plan_id" class="form-select" required><option value="">Select plan</option>@foreach($plans as $plan)<option value="{{ $plan->id }}" data-duration="{{ $plan->duration_days }}" @selected(old('plan_id', $membership->plan_id ?? '')==$plan->id)>{{ $plan->name }} (${{ number_format($plan->price,2) }} / {{ $plan->duration_days }}d)</option>@endforeach</select></div>
<div class="col-md-4"><label class="form-label">Start Date</label><input type="date" id="start_date" name="start_date" class="form-control" value="{{ old('start_date', isset($membership) ? $membership->start_date->format('Y-m-d') : date('Y-m-d')) }}" required></div>
<div class="col-md-4"><label class="form-label">End Date</label><input type="date" id="end_date" name="end_date" class="form-control" value="{{ old('end_date', isset($membership) ? $membership->end_date->format('Y-m-d') : '') }}" required></div>
<div class="col-md-4"><label class="form-label">Status</label><select name="status" class="form-select">@foreach(['active','expired','cancelled'] as $s)<option value="{{ $s }}" @selected(old('status', $membership->status ?? 'active')===$s)>{{ ucfirst($s) }}</option>@endforeach</select></div>
</div>
<script>
(function(){
    const planSelect = document.querySelector('select[name="plan_id"]');
    const startInput = document.getElementById('start_date');
    const endInput = document.getElementById('end_date');
    function recalc() {
        const opt = planSelect.options[planSelect.selectedIndex];
        const days = parseInt(opt?.getAttribute('data-duration') || '0', 10);
        if (!days || !startInput.value || endInput.dataset.touched === '1') return;
        const d = new Date(startInput.value);
        d.setDate(d.getDate() + days);
        endInput.value = d.toISOString().slice(0, 10);
    }
    endInput.addEventListener('input', () => endInput.dataset.touched = '1');
    planSelect?.addEventListener('change', recalc);
    startInput?.addEventListener('change', recalc);
})();
</script>
