@props([
    'description',
    'group',
    'title',
])

<div class="content">
    <h3 class="title mb-4 font-weight-bold">{{ $title }}</h3>
    <p>{{ $description }}</p>

    <ul>
        @foreach($group as $supportDetail)
            <li>
                <a href="{{ $supportDetail->link }}" target="_blank">
                    {{ $supportDetail->label }} {{ $supportDetail->suffix }}
                </a>
            </li>
        @endforeach
    </ul>
</div>
