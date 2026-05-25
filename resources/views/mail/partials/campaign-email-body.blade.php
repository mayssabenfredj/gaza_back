{{-- Inner HTML for new-campaign announcement (same branded shell as custom emails) --}}
<div style="margin-bottom:8px;">
    <p style="margin:0 0 12px;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.1em;color:#a16207;">New campaign</p>
    <h1 style="margin:0 0 8px;font-size:20px;font-weight:700;color:#18181b;line-height:1.35;">{{ $campaign->title_en }}</h1>
    @if($campaign->title_ar)
        <p dir="rtl" style="margin:0 0 16px;font-size:18px;font-weight:600;color:#27272a;">{{ $campaign->title_ar }}</p>
    @endif
</div>
@if($campaign->description_en)
    <p style="margin:0 0 8px;color:#3f3f46;">{{ \Illuminate\Support\Str::limit(strip_tags($campaign->description_en), 420) }}</p>
@endif
<p style="margin:28px 0 0;text-align:center;">
    <a href="{{ $url }}" style="display:inline-block;background:#eab308;color:#000000;text-decoration:none;padding:14px 28px;border-radius:10px;font-weight:700;font-size:15px;">
        View campaign
    </a>
</p>
