<?php

namespace App\Models;

use Database\Factories\CommitteeMemberFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

/**
 * @property ?string $image_path
 * @property-read ?string $profile_picture_url
 */
#[Fillable([
    'name',
    'role',
    'pronouns',
    'sort_order',
    'is_active',
    'description',
    'image_path',
    'user_id',
])]
class CommitteeMember extends Model
{
    /** @use HasFactory<CommitteeMemberFactory> */
    use HasFactory;

    /**
     * @param  Builder<$this>  $query
     */
    #[Scope]
    protected function active(Builder $query): void
    {
        $query
            ->where('is_active', true)
            ->orderBy('sort_order', 'asc');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return Attribute<?string, never>
     */
    protected function profilePictureUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            if (! is_string($this->image_path) || $this->image_path === '') {
                return null;
            }

            return Storage::temporaryUrl(
                $this->image_path,
                now()->addMinutes(now()->addDay()),
            );
        });
    }
}
