<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class News extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'thumbnail_url',
        'excerpt',
        'content',
        'is_published',
        'published_at',
        'author_id',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    public static function boot(): void
    {
        parent::boot();

        static::creating(function (News $news): void {
            if (empty($news->slug)) {
                $news->slug = $news->generateSlug();
            }
        });

        static::updating(function (News $news): void {
            if (empty($news->slug)) {
                $news->slug = $news->generateSlug();
            }
        });
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function generateSlug()
    {
        $title = Str::limit($this->title, 60, '');
        
        // Try to create a slug from the title
        $slug = Str::slug($title);
        
        // If slug is empty (e.g., for non-Latin characters), create a fallback
        if (empty($slug)) {
            $slug = 'news-' . $this->id;
        }
        
        // Ensure uniqueness
        $originalSlug = $slug;
        $counter = 1;
        while (static::where('slug', $slug)->where('id', '!=', $this->id)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }
        
        return $slug;
    }
}


