    @foreach ($menu->children()->orderBy('display_order', 'asc')->get() as $child)
    <div class="column-1-4">
        <ul>
            <li>
            <a href="{!! $child->link ? $child->link : 'javascript:;' !!}">{{ $child->name }}</a>
            @if (iterator_count($child->children))
                <ul>
                    @foreach ($child->children()->orderBy('display_order', 'asc')->get() as $child_2)
                    <li>
                        <a href="{!! $child_2->link ? $child_2->link : 'javascript:;' !!}">{{ $child_2->name }}</a>
                    </li>
                    @endforeach
                </ul>
                @endif
            </li>
        </ul>
    </div>
    @endforeach
