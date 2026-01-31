
@if($status == 'Active')
<span class="badge bg-label-primary me-1">Active</span>
@endif
@if($status == 'Inactive')
<span class="badge bg-label-secondary me-1">Inactive</span>
@endif
@if($status == 'Pending')
<span class="badge bg-label-warning me-1">Active</span>
@endif
@if($status == 'Running')
<span class="badge bg-label-success me-1">Running</span>
@endif
@if($status == 'Rejected')
<span class="badge bg-label-danger me-1">Rejected</span>
@endif
@if($status == 'Cancelled')
<span class="badge bg-label-danger me-1">Cancelled</span>
@endif