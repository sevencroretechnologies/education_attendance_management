<?php

namespace App\Http\Controllers\Api;

use App\Services\BaseService;
use App\Support\ApiResponse;
use App\Support\QueryPipeline;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Provides the standard list/show/destroy/restore/force/activate/deactivate
 * actions shared by every CRUD module. Concrete controllers supply the service,
 * resource class, query configuration, and the store/update actions (which use
 * dedicated Form Requests for validation).
 */
abstract class CrudController extends BaseController
{
    abstract protected function service(): BaseService;

    /** @return class-string */
    abstract protected function resource(): string;

    /** @return array<int, string> */
    protected function searchable(): array
    {
        return [];
    }

    /** @return array<int, string> */
    protected function filterable(): array
    {
        return ['status', 'campus_id'];
    }

    /** @return array<int, string> */
    protected function sortable(): array
    {
        return ['id', 'created_at'];
    }

    protected function defaultSort(): string
    {
        return '-id';
    }

    /** Hook to eager-load relations / customise the list query. */
    protected function listQuery(Request $request): Builder
    {
        return $this->service()->query();
    }

    protected function singular(): string
    {
        return 'Record';
    }

    public function index(Request $request): JsonResponse
    {
        $paginator = QueryPipeline::for($this->listQuery($request), $request)
            ->search($this->searchable())
            ->filter($this->filterable())
            ->sort($this->sortable(), $this->defaultSort())
            ->paginate();

        $resource = $this->resource();

        return ApiResponse::paginated(
            $paginator,
            fn ($model) => (new $resource($model))->resolve(),
            $this->singular().'s retrieved successfully.'
        );
    }

    public function show(int $id): JsonResponse
    {
        $model = $this->service()->find($id);
        $resource = $this->resource();

        return $this->ok(new $resource($model), $this->singular().' retrieved successfully.');
    }

    public function destroy(int $id): JsonResponse
    {
        $model = $this->service()->find($id);
        $this->service()->delete($model);

        return $this->ok(null, $this->singular().' deleted successfully.');
    }

    public function restore(int $id): JsonResponse
    {
        $model = $this->service()->restore($id);
        $resource = $this->resource();

        return $this->ok(new $resource($model), $this->singular().' restored successfully.');
    }

    public function forceDelete(int $id): JsonResponse
    {
        $this->service()->forceDelete($id);

        return $this->ok(null, $this->singular().' permanently deleted.');
    }

    public function activate(int $id): JsonResponse
    {
        $model = $this->service()->setStatus($this->service()->find($id), true);
        $resource = $this->resource();

        return $this->ok(new $resource($model), $this->singular().' activated successfully.');
    }

    public function deactivate(int $id): JsonResponse
    {
        $model = $this->service()->setStatus($this->service()->find($id), false);
        $resource = $this->resource();

        return $this->ok(new $resource($model), $this->singular().' deactivated successfully.');
    }
}
