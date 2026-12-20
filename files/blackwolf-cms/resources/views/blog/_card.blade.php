<a class="post rv" href="{{ route('blog.show', $post) }}">
  <div class="thumb">
    @if ($post->cover_url)<img src="{{ $post->cover_url }}" alt="{{ $post->title }}" loading="lazy">@else<span class="ph">BW</span>@endif
  </div>
  <div class="pbody">
    <span class="meta">{{ $post->published_at?->format('M d, Y') }} · {{ $post->reading_time }} min read</span>
    <h3>{{ $post->title }}</h3>
    <p>{{ $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->html), 140) }}</p>
    <span class="more">Read article &rarr;</span>
  </div>
</a>
