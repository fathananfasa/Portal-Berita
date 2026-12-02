<?php

namespace App\Models;

use Database\Factories\ArticleFactory;
use DOMComment;
use DOMDocument;
use DOMElement;
use DOMNode;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Fillable(['title', 'slug', 'category_id', 'user_id', 'image_path', 'body', 'status', 'published_at'])]
class Article extends Model
{
    /** @use HasFactory<ArticleFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('status', 'published');
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function rootComments(): HasMany
    {
        return $this->comments()->whereNull('parent_id');
    }

    public function articleViews(): HasMany
    {
        return $this->hasMany(ArticleView::class);
    }

    public function imageUrl(): ?string
    {
        if (blank($this->image_path)) {
            return null;
        }

        if (Str::startsWith($this->image_path, ['http://', 'https://', '/'])) {
            return $this->image_path;
        }

        return Storage::disk('public')->url($this->image_path);
    }

    public function excerpt(int $limit = 180): string
    {
        $text = preg_replace('/<(script|style)\b[^>]*>.*?<\/\1>/is', ' ', (string) $this->body) ?? '';

        return Str::limit(
            Str::squish(strip_tags($text)),
            $limit
        );
    }

    public function readingMinutes(): int
    {
        $words = Str::wordCount(strip_tags((string) $this->body));

        return max(1, (int) ceil($words / 200));
    }

    public function sanitizedBody(): string
    {
        $html = (string) ($this->body ?? '');

        if (trim($html) === '') {
            return '';
        }

        if (! preg_match('/<[a-z][^>]*>/i', $html)) {
            $paragraphs = preg_split('/\R{2,}/u', trim($html)) ?: [];

            return collect($paragraphs)
                ->filter(fn (string $paragraph) => trim($paragraph) !== '')
                ->map(fn (string $paragraph) => '<p>'.nl2br(e(trim($paragraph)), false).'</p>')
                ->implode("\n");
        }

        $allowedTags = ['p', 'br', 'strong', 'em', 'ul', 'ol', 'li', 'a'];
        $dom = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $dom->loadHTML('<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body><div id="sanitized-root">'.$html.'</div></body></html>');
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $dom->getElementById('sanitized-root');

        if (! $root instanceof DOMElement) {
            return '';
        }

        $sanitizeNode = function (DOMNode $node) use (&$sanitizeNode, $allowedTags): void {
            $children = [];

            foreach ($node->childNodes as $child) {
                $children[] = $child;
            }

            foreach ($children as $child) {
                if ($child instanceof DOMComment) {
                    $node->removeChild($child);

                    continue;
                }

                if ($child instanceof DOMElement) {
                    $tag = strtolower($child->tagName);

                    if (in_array($tag, ['script', 'style'], true)) {
                        $node->removeChild($child);

                        continue;
                    }

                    $sanitizeNode($child);

                    if (! in_array($tag, $allowedTags, true)) {
                        while ($child->firstChild !== null) {
                            $node->insertBefore($child->firstChild, $child);
                        }

                        $node->removeChild($child);

                        continue;
                    }

                    while ($child->attributes->length > 0) {
                        $attribute = $child->attributes->item(0);

                        if ($attribute !== null) {
                            $child->removeAttributeNode($attribute);
                        }
                    }
                }
            }
        };

        $sanitizeNode($root);

        $output = '';

        foreach ($root->childNodes as $child) {
            $output .= $dom->saveHTML($child);
        }

        return $output;
    }
}
