<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'content',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function likedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'post_user_likes')->withTimestamps();
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class)->oldest();
    }

    public function commentTree(): Collection
    {
        $comments = $this->relationLoaded('comments')
            ? $this->comments
            : $this->comments()->with('user')->oldest()->get();

        $commentsByParentId = $comments
            ->groupBy(fn (Comment $comment) => $comment->parent_id ?? 0);

        $attachReplies = function (Comment $comment) use (&$attachReplies, $commentsByParentId): void {
            $replies = $commentsByParentId->get($comment->id, collect())->values();

            foreach ($replies as $reply) {
                $attachReplies($reply);
            }

            $comment->setRelation('replies', $replies);
        };

        $roots = $commentsByParentId->get(0, collect())->values();

        foreach ($roots as $root) {
            $attachReplies($root);
        }

        return $roots;
    }
}
