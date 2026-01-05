<?php

namespace App\Modules\StaticPage\Http\Controllers;

use App\Enums\StaticPageTypeEnum;
use App\Helpers\QueryBuilderHelper;
use App\Http\Controllers\Controller;
use App\Modules\StaticPage\Http\Requests\StaticPageRequest;
use App\Modules\StaticPage\Repositories\StaticPageRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class StaticPageController extends Controller
{
    public function __construct(
        private readonly StaticPageRepository $pages
    ) {
    }

    public function index(Request $request): Response
    {
        $pages = $this->pages->paginate($request);

        return Inertia::render('staticpage/index', [
            'pages'   => $pages,
            'filters' => QueryBuilderHelper::filters($request),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('staticpage/create', [
            'pageOptions' => $this->pageOptions(),
        ]);
    }

    public function store(StaticPageRequest $request): RedirectResponse
    {
        $this->pages->create($request->validated());

        return success_route('static-page.index', 'Static page created successfully.');
    }

    public function edit(int $id): Response
    {
        $page = $this->pages->find($id);

        if (! $page) {
            abort(404);
        }

        return Inertia::render('staticpage/edit', [
            'page' => $page,
            'pageOptions' => $this->pageOptions($page->slug, $page->title),
        ]);
    }

    public function update(StaticPageRequest $request, int $id): RedirectResponse
    {
        $this->pages->update($request->validated(), $id);

        return success_route('static-page.index', 'Static page updated successfully.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->pages->delete($id);

        return success_route('static-page.index', 'Static page deleted successfully.');
    }

    protected function pageOptions(?string $currentSlug = null, ?string $currentTitle = null): array
    {
        $options = collect(StaticPageTypeEnum::options());

        if ($currentSlug && ! $options->firstWhere('value', $currentSlug)) {
            $options->push([
                'value' => $currentSlug,
                'label' => $currentTitle ?: Str::of($currentSlug)->headline(),
            ]);
        }

        return $options->values()->all();
    }
}

