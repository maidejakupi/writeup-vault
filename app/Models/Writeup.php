<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Writeup extends Model
{
    use HasFactory;
    public const CATEGORIES = ['Web', 'Crypto', 'Forensics', 'Pwn', 'Reverse Engineering', 'OSINT', 'Misc'];
    public const DIFFICULTIES = ['Easy', 'Medium', 'Hard'];

    public const PLATFORMS = ['TryHackMe', 'HackTheBox', 'picoCTF', 'CTFtime', 'Other'];

    protected $fillable = [
        'title',
        'category',
        'difficulty',
        'platform',
        'body',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }
    public function bookmarkedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'bookmarks')->withTimestamps();
    }

    public function getReadingTimeAttribute(): int
    {
        return max(1, (int) ceil(str_word_count($this->body) / 200));
    }
    public function teaser(int $length = 350): string
    {
        // remove flags first, so a flag can never leak into the free preview
        $clean = preg_replace('/[A-Za-z0-9_]{2,12}\{[^}\s]+\}/', '[flag hidden]', $this->body);

        return str($clean)->limit($length)->toString();
    }
}
