{!! '<' . '?xml version="1.0" encoding="UTF-8"?>' !!}
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom" xmlns:dc="http://purl.org/dc/elements/1.1/">
    <channel>
        <title>NexaCore Technologies Blog</title>
        <link>{{ route('blog') }}</link>
        <atom:link href="{{ route('blog.feed') }}" rel="self" type="application/rss+xml"/>
        <description>Tech tips, industry news and company updates from the NexaCore Technologies team.</description>
        <language>en-ke</language>
@if($posts->isNotEmpty())
        <lastBuildDate>{{ $posts->first()->published_at?->toRssString() }}</lastBuildDate>
@endif
@foreach($posts as $post)
        <item>
            <title>{{ $post->title }}</title>
            <link>{{ route('blog.show', $post->slug) }}</link>
            <guid isPermaLink="true">{{ route('blog.show', $post->slug) }}</guid>
            <description>{{ \Illuminate\Support\Str::limit($post->excerpt ?: strip_tags($post->content), 300) }}</description>
            <dc:creator>{{ $post->author?->name }}</dc:creator>
@if($post->category)
            <category>{{ $post->category->name }}</category>
@endif
@if($post->published_at)
            <pubDate>{{ $post->published_at->toRssString() }}</pubDate>
@endif
        </item>
@endforeach
    </channel>
</rss>
