# Context

Shared domain language for this repo. Keep terms here stable; code should match.

## Glossary

### Blog: "post" vs "article"

The blog uses two nouns for what looks like one thing. The split is intentional —
don't try to collapse it.

- **post** — the identity/data noun. The `BlogPost` model, the `{post}` route
  parameter, `$post`/`$posts` variables sourced from the model, and the
  `blog.post-card` / `blog.post-grid` components.
- **article** — the reader-facing view-model noun. The assembled, render-ready
  array a page hands to the presentation component, the `blog.article` component
  itself, and all human-visible copy ("Back to articles", "Read article",
  "Latest articles").

### Blog detail routing

`pages/blog/show.blade.php` is bound by **route-model binding**, not a manual
lookup:

- The route is `/blog/{post}` and `BlogPost::getRouteKeyName()` returns `slug`,
  so Laravel resolves the `{post}` segment against the `slug` column.
- `mount(BlogPost $post)` receives the already-resolved model (a missing slug
  404s before `mount` runs). An explicit `abort_unless($post->is_published, 404)`
  keeps unpublished posts hidden, since binding does not apply the `published`
  scope.
- The page assembles `public array $article` from that model and renders
  `<livewire:blog.article :article="$article" />`.

**Why the view-model isn't also called `$post`:** Livewire binds a route
parameter to any public property of the same name
(`setParametersToMatchingProperties`). A `public array $post` alongside the
`{post}` route param would make Livewire assign the slug string into the array
property — a `TypeError` and a 500 (covered by
`Tests\Feature\ExampleTest::test_blog_article_route_renders_seeded_content_model_post`).
`post` is the bound identity; `article` is the rendered view-model.

Rule of thumb: a slug, route, or model is a **post**; a rendered view-model or
anything a visitor reads is an **article**.
