<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $page->title }}</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 0; background: #f9fafb; color: #111827; }
        .hero-section { padding: 120px 20px; text-align: center; color: white; background-size: cover; background-position: center; background-color: #1e3a8a; }
        .hero-section h2 { font-size: 3.5rem; margin: 0 0 10px 0; text-shadow: 2px 2px 4px rgba(0,0,0,0.5); font-weight: 800; }
        .hero-section p { font-size: 1.5rem; text-shadow: 1px 1px 3px rgba(0,0,0,0.5); margin: 0; opacity: 0.9; }
        .wysiwyg-content { max-width: 800px; margin: 60px auto; padding: 0 20px; line-height: 1.8; font-size: 1.1rem; }
        .statistics-grid { display: flex; justify-content: center; gap: 40px; flex-wrap: wrap; background: white; padding: 60px 20px; text-align: center; box-shadow: 0 -4px 6px -1px rgba(0,0,0,0.05); }
        .stat-item { flex: 0 1 200px; }
        .counter { display: block; font-size: 3rem; font-weight: 900; color: #2563eb; margin-bottom: 5px; }
        .label { font-size: 1.1rem; color: #6b7280; font-weight: 500; text-transform: uppercase; letter-spacing: 1px; }
    </style>
</head>
<body>

    @foreach($page->content ?? [] as $block)
        @if(data_get($block, 'data.is_active', true))
            
            @if($block['type'] === 'hero')
                <div class="hero-section" style="{{ !empty($block['data']['background_image']) ? 'background-image: url(' . asset('storage/' . $block['data']['background_image']) . ');' : '' }}">
                    <h2>{{ $block['data']['heading'] }}</h2>
                    <p>{{ $block['data']['subheading'] }}</p>
                </div>
            @endif

            @if($block['type'] === 'rich_text')
                <div class="wysiwyg-content">
                    {!! $block['data']['text_content'] !!}
                </div>
            @endif

            @if($block['type'] === 'stats')
                <div class="statistics-grid">
                    @foreach($block['data']['statistics_list'] ?? [] as $stat)
                        <div class="stat-item">
                            <span class="counter">{{ $stat['number'] }}</span>
                            <span class="label">{{ $stat['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            @endif

        @endif
    @endforeach

</body>
</html>
