@extends('layouts.app')

@section('title', 'Service Demo')

@section('body')
<div class="card">
    <h1>Service Injection Demo</h1>
    <p>Inject <code>DjotConverterInterface</code> or <code>DjotManager</code> directly into your controllers and services.</p>
</div>

<div class="card">
    <h2>Default Converter</h2>
    <pre><code>use PhpCollective\LaravelDjot\Service\DjotConverterInterface;

public function show(DjotConverterInterface $djot): View
{
    $html = $djot->toHtml($content);
    $text = $djot->toText($content);
}</code></pre>

    <div class="columns">
        <div>
            <h3>Source</h3>
            <pre><code>{{ $djot_source }}</code></pre>
        </div>
        <div>
            <h3>toHtml() Output</h3>
            <div class="rendered">
                {!! $html !!}
            </div>
        </div>
    </div>

    <h3>toText() Output</h3>
    <pre><code>{{ $text }}</code></pre>
</div>

<div class="card">
    <h2>Named Converter via DjotManager (Safe Mode)</h2>
    <pre><code>use PhpCollective\LaravelDjot\Service\DjotManager;

public function show(DjotManager $manager): View
{
    $html = $manager->toHtml($userContent, 'user_content');
}</code></pre>

    <div class="columns">
        <div>
            <h3>Source (User Content)</h3>
            <pre><code>{{ $user_source }}</code></pre>
        </div>
        <div>
            <h3>Safe Mode Output</h3>
            <div class="rendered safe">
                <span class="badge badge-safe">XSS Protected</span>
                {!! $safe_html !!}
            </div>
        </div>
    </div>
</div>

<div class="card">
    <h2>Configuration</h2>
    <pre><code>// config/djot.php
return [
    'converters' => [
        'default' => [
            'safe_mode' => false,
        ],
        'user_content' => [
            'safe_mode' => true,
        ],
    ],
    'cache' => [
        'enabled' => true,
        'store' => null,
    ],
];</code></pre>
</div>
@endsection
