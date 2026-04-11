@extends('layouts.app')

@section('title', 'Laravel Djot Demo')

@section('body')
<div class="card">
    <h1>Laravel Djot Demo</h1>
    <p>This demo application showcases all features of the <code>php-collective/laravel-djot</code> package.</p>
    <p>
        <a href="https://github.com/php-collective/laravel-djot" target="_blank">GitHub</a>
        ·
        <a href="https://djot.net" target="_blank">Djot</a>
        ·
        Laravel {{ app()->version() }}
    </p>
</div>

<div class="columns">
    <div class="card">
        <h2>@@djot Directive</h2>
        <p>Convert Djot to HTML using the <code>@@djot</code> Blade directive.</p>
        <pre><code>@@djot($article->body)</code></pre>
        <p><a href="{{ route('blade_directive') }}">View Demo &rarr;</a></p>
    </div>

    <div class="card">
        <h2>Djot Facade</h2>
        <p>Use <code>Djot::toHtml()</code> for inline strings.</p>
        <pre><code>&#123;!! Djot::toHtml($content) !!&#125;</code></pre>
        <p><a href="{{ route('facade') }}">View Demo &rarr;</a></p>
    </div>

    <div class="card">
        <h2>Service Injection</h2>
        <p>Inject <code>DjotConverterInterface</code> or <code>DjotManager</code>.</p>
        <pre><code>$html = $djot->toHtml($content);</code></pre>
        <p><a href="{{ route('service') }}">View Demo &rarr;</a></p>
    </div>

    <div class="card">
        <h2>Form Integration</h2>
        <p>Use <code>ValidDjot</code> rule in Form Requests.</p>
        <pre><code>'body' => [new ValidDjot()]</code></pre>
        <p><a href="{{ route('form') }}">View Demo &rarr;</a></p>
    </div>

    <div class="card">
        <h2>Safe Mode</h2>
        <p>XSS protection for untrusted user content.</p>
        <pre><code>'safe_mode' => true</code></pre>
        <p><a href="{{ route('safe_mode') }}">View Demo &rarr;</a></p>
    </div>

    <div class="card">
        <h2>Plain Text</h2>
        <p>Extract plain text for indexing or previews.</p>
        <pre><code>@@djotText($article->body)</code></pre>
        <p><a href="{{ route('plain_text') }}">View Demo &rarr;</a></p>
    </div>

    <div class="card">
        <h2>Extensions</h2>
        <p>All 17 extensions: autolinks, mentions, TOC, wikilinks, admonitions, tabs, code groups &amp; more.</p>
        <pre><code>'extensions' => [
    ['type' => 'mentions'],
    ['type' => 'table_of_contents'],
]</code></pre>
        <p><a href="{{ route('extensions') }}">View Demo &rarr;</a></p>
    </div>
</div>
@endsection
