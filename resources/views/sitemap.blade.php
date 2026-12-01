<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach ($urls as [$loc, $lastmod])
    <url>
        <loc>{{ e($loc) }}</loc>
        <lastmod>{{ $lastmod->toAtomString() }}</lastmod>
    </url>
@endforeach
</urlset>
