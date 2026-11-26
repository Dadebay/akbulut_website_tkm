<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Spatie\MediaLibrary\Conversions\Conversion;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\File;
use Spatie\MediaLibrary\MediaCollections\FileAdder;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Image\Exceptions\InvalidManipulation;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class Category extends Model implements HasMedia
{
    use HasTranslations, InteractsWithMedia;
    public $translatable = ['name'];
    protected $table = 'categories';

    protected $guarded = [];

    /**
     * Auto-generate slug from English name when creating/updating.
     */
    protected static function booted(): void
    {
        static::saving(function (Category $category) {
            if (empty($category->slug)) {
                $base = Str::slug($category->name_en ?? 'category');
                $slug = $base;
                $i = 1;
                while (static::where('slug', $slug)->where('id', '!=', $category->id ?? 0)->exists()) {
                    $slug = $base . '-' . $i++;
                }
                $category->slug = $slug;
            }
        });
    }

    /**
     * Get category by slug, falling back to ID for legacy URLs.
     */
    public static function findBySlugOrId(string $slugOrId): ?self
    {
        return static::where('slug', $slugOrId)->first()
            ?? static::find($slugOrId);
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id', 'id');
    }

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function getCategoryImage()
    {
        return !is_null($this->getFirstMedia('categories')) ? $this->getFirstMedia('categories')->getUrl() : asset('images/placeholder_category_1x1.png');
    }

    public function getCategoryCardImage()
    {
        return !is_null($this->getFirstMedia('categories')) ? $this->getFirstMedia('categories')->getUrl('card') : asset('images/placeholders/category-wide.webp');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('categories')
            ->useDisk('categories')
            ->acceptsFile(function (File $file) {
                return in_array($file->mimeType, ['image/jpeg', 'image/png']);
            })->singleFile();
    }

    public function registerMediaConversions(Media $media = null): void
    {
        try {
            // $this->addMediaConversion('thumb')
            //     ->width(500)->height(500 * 0.6)
            //     ->nonQueued();

            $this->addMediaConversion('thumb')
                ->format('webp')
                ->width(367)->height(367)
                ->sharpen(5)
                ->optimize()
                // ->crop('crop-center', 367, 367)
                ->performOnCollections('categories');

            $this->addMediaConversion('card')
                ->format('webp')
                ->width(800)->height(800*0.7)
                ->sharpen(5)
                ->optimize()
                // ->crop('crop-center',800,800*0.7)
                ->performOnCollections('categories');

        } catch (InvalidManipulation $e) {

            Log::error($e->getMessage());

        }
    }

    public function getNameTranslationAttr($locale)
    {
        switch ($locale) {
            case 'ru':
                return $this->name_ru;
                break;
            case 'tk':
                return $this->name_tk;
                break;
            case 'en':
                return $this->name_en;
                break;

            default:
                break;
        }
    }

}
