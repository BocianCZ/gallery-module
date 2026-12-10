<?php

namespace Modules\Gallery\Entities;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Media\Entities\File;
use Modules\Media\Support\Traits\MediaRelation;

/**
 * Class Gallery
 * @property string $snippet
 * @property string $name
 * @property string $system_name
 * @property int|null $folder_id
 * @property bool $include_subfolders
 * @property File|null $folder
 * @property File[] $files
 */
class Gallery extends Model
{
    use MediaRelation;

    protected $table = 'gallery__galleries';

    protected $fillable = [
        'name',
        'system_name',
        'description',
        'folder_id',
        'include_subfolders',
    ];

    protected $casts = [
        'folder_id' => 'integer',
        'include_subfolders' => 'boolean',
    ];

    public function getSnippetAttribute(): string
    {
        return sprintf('[[GALLERY(%s)]]', $this->system_name);
    }

    /**
     * The Media module folder the gallery takes its pictures from, if any
     */
    public function folder(): BelongsTo
    {
        return $this->belongsTo(File::class, 'folder_id')->where('is_folder', true);
    }

    public function usesFolder(): bool
    {
        return (bool) $this->folder_id;
    }

    /**
     * Pictures to display: the images in the gallery's folder (in natural order of their paths, so by file
     * name and, with subfolders, grouped by subfolder) when it has one, otherwise the hand-picked files.
     * A folder that no longer exists gives an empty gallery.
     */
    public function pictures(): Collection
    {
        if (! $this->usesFolder()) {
            return $this->files;
        }

        $folder = $this->folder;
        if ($folder === null) {
            return new Collection();
        }

        $query = File::query()
            ->with('translations')
            ->where('is_folder', false)
            ->where('mimetype', 'like', 'image/%');

        if ($this->include_subfolders) {
            $prefix = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $folder->path->getRelativeUrl());
            $query->where('path', 'like', $prefix . '/%');
        } else {
            $query->where('folder_id', $folder->id);
        }

        // natural order, as people number photos: img-2 before img-10
        return $query->get()
            ->sortBy(fn (File $file) => $file->path->getRelativeUrl(), SORT_NATURAL | SORT_FLAG_CASE)
            ->values();
    }
}
