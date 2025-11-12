@if(isset($items))
  <nav class="tp-nav__links">
    @foreach($items as $item)
      <a href="{{ url($item->link()) }}" target="{{ $item->target }}">
        {{ $item->title }}
      </a>
    @endforeach
  </nav>
@endif
