<?php

namespace App\Modules\StaticPage\Repositories;

use App\Helpers\QueryBuilderHelper;
use App\Modules\StaticPage\Models\StaticPage;
use App\Modules\Cache\Services\SmartCacheService;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class StaticPageRepository extends BaseRepository
{
    public function __construct(StaticPage $model)
    {
        parent::__construct($model);
    }

    protected function getSearchableFields(): array
    {
        return ['title', 'slug', 'summary', 'content', 'meta_title', 'meta_description', 'meta_keywords', 'created_at'];
    }

    protected function getSortableFields(): array
    {
        return ['title', 'slug', 'meta_title', 'is_active', 'created_at', 'updated_at'];
    }

    public function paginate(Request $request, array $columns = ['*']): LengthAwarePaginator
    {
        $params          = $request->isMethod('post') ? $request->all() : $request->query();
        $combinedRequest = new Request($params);
        $query           = $this->model->newQuery();

        $query = QueryBuilderHelper::apply(
            $combinedRequest,
            $query,
            $this->getSearchableFields(),
            $this->getSortableFields()
        );

        return QueryBuilderHelper::paginate($combinedRequest, $query, $columns);
    }

    public function create(array $data): Model
    {
        $page = parent::create($data);
        $this->flushCache($page->slug);

        return $page;
    }

    public function update(array $data, int $id): Model
    {
        $page = parent::update($data, $id);
        $this->flushCache($page->slug);

        return $page;
    }

    public function delete(int $id): bool
    {
        $page    = $this->find($id);
        $deleted = parent::delete($id);

        if ($deleted && $page) {
            $this->flushCache($page->slug);
        }

        return $deleted;
    }

    public function findBySlug(string $slug): ?Model
    {
        return SmartCacheService::remember('static', "page:{$slug}", function () use ($slug) {
            return $this->model->where('slug', $slug)->where('is_active', true)->first();
        });
    }

    protected function flushCache(string $slug): void
    {
        SmartCacheService::forget('static', "page:{$slug}");
    }
}

