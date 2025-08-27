<?php

namespace App\Services;


use App\Models\Attribute;
use App\Models\Category;
use App\Services\Base\BaseService;
use Illuminate\Support\Facades\DB;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Model;
use App\Repositories\CategoryRepository;


class CategoryService extends BaseService
{
    protected BaseRepository $repo;

    protected AttributeService $attributeService;

    public function __construct(CategoryRepository $repo, AttributeService $attributeService)
    {
        parent::__construct($repo);
        $this->repo = $repo;
        $this->attributeService = $attributeService;
    }

    public function create(array $input): Model
    {
        return DB::transaction(function () use ($input) {
            $category = $this->repo->create($this->extractCategoryFields($input));
            $this->syncAttributes($category, $input);
            return $category;
        });
    }

    public function updateModel($category, array $input): bool
    {
      return  DB::transaction(function () use ($category, $input) {
        $updated =    $category->update($this->extractCategoryFields($input));
            $category->attributes()->detach();
            $this->syncAttributes($category, $input);
            return $updated;
        });
    }

    protected function extractCategoryFields(array $input): array
    {
        return [
            'name' => $input['name'],
            'slug' => $input['slug'],
            'parent_id' => $input['parent_id'],
            'icon' => $input['icon'],
            'description' => $input['description'],
        ];
    }

    protected function syncAttributes(Category $category, array $input): void
    {
        foreach ($input['attribute_ids'] as $attributeId) {
            $category->attributes()->attach($attributeId, [
                'is_filter' => in_array($attributeId, $input['attribute_is_filter_ids'] ?? []) ? 1 : 0,
                'is_variation' => ($input['variation_id'] ?? null) == $attributeId ? 1 : 0,
            ]);
        }
    }

    public function getData(): array
    {

        return [
            'parentCategories' => Category::where('parent_id', 0)->get(),
            'attributes' => $this->attributeService->all(),
        ];
    }

    public function getCategoryAttributes(Category $category): array
    {
        return [
            'attributes' => $category->attributes()->wherePivot('is_variation', 0)->get(),
            'variation' => $category->attributes()->wherePivot('is_variation', 1)->first()
        ];
    }
}
