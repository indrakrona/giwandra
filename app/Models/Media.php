<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    protected $table = 'media';

    protected $guarded = [];

    /** Public URL for any stored path: bundled files live in public/images, uploads on the public disk. */
    public static function urlFor(?string $path): ?string
    {
        if (! $path) {
            return null;
        }
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }
        if (str_starts_with($path, 'images/')) {
            return asset($path);
        }

        return Storage::disk('public')->url($path);
    }

    public function url(): ?string
    {
        return static::urlFor($this->path);
    }

    public function isImage(): bool
    {
        return str_starts_with((string) $this->mime, 'image/');
    }

    /** Fill name, type, size and dimensions from the stored file. */
    public function fillFileDetails(): static
    {
        $full = str_starts_with($this->path, 'images/') ? public_path($this->path) : Storage::disk('public')->path($this->path);
        if (is_file($full)) {
            $this->name = $this->name ?: basename($this->path);
            $this->size = filesize($full);
            $this->mime = mime_content_type($full) ?: null;
            if ($this->mime === 'image/svg+xml' || str_ends_with($this->path, '.svg')) {
                $this->mime = 'image/svg+xml';
            } elseif ($dims = @getimagesize($full)) {
                [$this->width, $this->height] = $dims;
            }
        }

        return $this;
    }

    /** Options for media pickers: path => label with a thumbnail. */
    public static function pickerOptions(): array
    {
        return static::query()->orderByDesc('id')->get()->mapWithKeys(fn (Media $m) => [
            $m->path => '<span style="display:flex;align-items:center;gap:10px"><img src="'.e($m->url()).'" style="width:40px;height:30px;object-fit:cover;border-radius:4px;background:#0E2240" alt=""> '.e($m->name).'</span>',
        ])->all();
    }
}
