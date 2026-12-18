<nav class="mb-toc" aria-label="Table of contents">
    <ul>
        @foreach($toc as $item)
            <li class="{{ $item['level'] > 2 ? 'mb-toc-sub' : '' }}"><a href="#{{ $item['id'] }}">{{ $item['label'] }}</a></li>
        @endforeach
    </ul>
</nav>
