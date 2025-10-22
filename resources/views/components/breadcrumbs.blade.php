@props(['breadcrumbs'])

<ol class="breadcrumb mb-0">
    @foreach ($breadcrumbs as $breadcrumb)
        <li class="breadcrumb-item {{ $loop->last ? 'active' : '' }}">
            @if (!$loop->last)
                <a href="{{ $breadcrumb['url'] }}" class="text-muted">
                    @if ($loop->first)
                        <i class="fas fa-home"></i>
                    @endif
                    {{ $breadcrumb['title'] }}
                </a>
            @else
                {{ $breadcrumb['title'] }}
            @endif
        </li>
    @endforeach
</ol>
