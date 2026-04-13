<li class="mb-1">
    <span class="badge bg-secondary badge-level me-1">Level {{ $node['level'] }}</span>
    <a href="{{ route('members.show', $node['member']) }}">{{ $node['member']->full_name }}</a>
    <small class="text-muted">({{ $node['member']->email }})</small>
    <code class="ms-1">{{ $node['member']->referral_code }}</code>
    <span class="badge {{ $node['member']->getStatusBadgeClass() }} ms-1">{{ ucfirst($node['member']->status) }}</span>

    @if (count($node['children']) > 0)
        <ul class="mt-1">
            @foreach ($node['children'] as $child)
                @include('members._referral_tree', ['node' => $child])
            @endforeach
        </ul>
    @endif
</li>
