<div class="d-flex">
    <x-avatar :src="$user->avatar" />
    <div class="ms-2">
        {{ $user->name }} <br>
        @if($user->user_type == 'Publisher')
        @<a href="{{ route('admin.users.show', $user->username) }}" class="fw-bold link-primary small">{{ $user->username }}</a>
        @else
        @<a href="#" class="fw-bold link-primary small">{{ $user->username }}</a>
        @endif
    </div>
</div>