<?php

use App\Models\BlogPost;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts.blog')] class extends Component {
    public array $article = [];

    public function mount(BlogPost $post): void
    {
        abort_unless($post->is_published, 404);

        $paragraphs = $this->paragraphs($post->summary);
        $callout = count($paragraphs) > 2 ? array_pop($paragraphs) : $post->summary;

        $this->article = [
            'title' => $post->title,
            'date' => $post->created_at?->format('M j, Y') ?? 'Field note',
            'read_time' => $this->readTime($post->summary),
            'summary' => Str::limit($paragraphs[0] ?? $post->summary, 180),
            'body' => $paragraphs,
            'callout' => $callout,
        ];
    }

    private function paragraphs(string $body): array
    {
        return array_values(array_filter(
            preg_split('/\R{2,}/', trim($body)) ?: [],
            fn (string $paragraph): bool => trim($paragraph) !== '',
        ));
    }

    private function readTime(string $body): string
    {
        $minutes = max(1, (int) ceil(str_word_count(strip_tags($body)) / 200));

        return $minutes.' min read';
    }
};
?>

<livewire:blog.article :article="$article" />
