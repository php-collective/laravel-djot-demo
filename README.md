# Laravel Djot Demo

A demo application showcasing all features of the [php-collective/laravel-djot](https://github.com/php-collective/laravel-djot) package.

![Blade Directive Demo](docs/screenshots/blade-directive.png)

## Requirements

- PHP 8.2+
- Composer

## Installation

```bash
# Clone the repository
git clone https://github.com/php-collective/laravel-djot-demo.git
cd laravel-djot-demo

# Install dependencies
composer install
```

The `post-create-project-cmd` scripts already generate an app key and create the SQLite database file; if you clone instead of using `composer create-project`, run these manually:

```bash
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --graceful
```

## Running the Demo

```bash
php artisan serve
```

Then open <http://127.0.0.1:8000> in your browser.

## Screenshots

**Home** — overview of all features:

![Home](docs/screenshots/home.png)

**Blade Directive** demo (shown at the top of this README) — `@djot`, `@djotRaw`, `@djotText` usage with side-by-side source/rendered output.

## Demo Pages

| Route | Description |
|-------|-------------|
| `/` | Home — overview of all features |
| `/blade-directive` | Using the `@djot` / `@djotRaw` / `@djotText` Blade directives |
| `/facade` | Using the `Djot` facade for inline rendering |
| `/service` | Injecting `DjotConverterInterface` and `DjotManager` into services |
| `/form` | Form validation with the `ValidDjot` rule |
| `/safe-mode` | XSS protection for untrusted content |
| `/plain-text` | Extracting plain text for search/excerpts |
| `/extensions` | Live demo of all configured Djot extensions |

## Features Demonstrated

### Blade Directives

```blade
{{-- Safe (XSS-protected) render --}}
@djot($article->body)

{{-- Trusted content, no safe mode --}}
@djotRaw($trustedContent)

{{-- Plain text, HTML-escaped --}}
@djotText($article->body)
```

### Facade

```blade
{!! Djot::toHtml($content) !!}
{!! Djot::toHtml($userContent, 'user_content') !!}
{{ Djot::toText($content) }}
```

### Service Injection

```php
use PhpCollective\LaravelDjot\Service\DjotConverterInterface;
use PhpCollective\LaravelDjot\Service\DjotManager;

class ArticleController
{
    public function __construct(
        private DjotConverterInterface $djot,
        private DjotManager $manager,
    ) {}

    public function show(Article $article): View
    {
        return view('articles.show', [
            'html' => $this->djot->toHtml($article->body),
            'comment_html' => $this->manager->toHtml($article->comment, 'user_content'),
        ]);
    }
}
```

### Validation

```php
use PhpCollective\LaravelDjot\Rules\ValidDjot;

$request->validate([
    'body' => ['required', 'string', new ValidDjot()],
    'comment' => ['nullable', 'string', new ValidDjot(strict: true)],
]);
```

### Multiple Converter Profiles

```php
// config/djot.php
return [
    'converters' => [
        'default' => [
            'safe_mode' => false,
            'extensions' => [
                ['type' => 'autolink'],
                ['type' => 'smart_quotes'],
                ['type' => 'heading_permalinks'],
            ],
        ],
        'user_content' => [
            'safe_mode' => true,
        ],
        'with_mentions' => [
            'extensions' => [
                [
                    'type' => 'mentions',
                    'user_url_template' => 'https://github.com/{username}',
                ],
            ],
        ],
    ],
];
```

## Extensions Showcased

The demo configures profiles for every Djot extension supported by the library:

- **Autolink** — Converts bare URLs to links
- **Admonition** — Styled note/tip/warning/danger blocks
- **Code Group** — Tabbed code blocks (`::: code-group`)
- **Default Attributes** — Auto-applied `loading="lazy"`, etc.
- **External Links** — `target="_blank"` + `rel` attributes
- **Frontmatter** — YAML/TOML/JSON frontmatter parsing
- **Heading Permalinks** — Anchor links on headings
- **Mentions** — `@username` → profile links
- **Semantic Spans** — `<kbd>`, `<dfn>`, `<abbr>` from span syntax
- **Smart Quotes** — Typographic (curly) quotes
- **Table of Contents** — `{toc}` placeholder expansion
- **Wikilinks** — `[[Page Name]]` wiki-style links

## Configuration

See `config/djot.php` for the full example configuration covering every profile used by the demo.

## License

MIT
