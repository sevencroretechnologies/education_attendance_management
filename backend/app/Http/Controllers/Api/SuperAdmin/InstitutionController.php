<?php

namespace App\Http\Controllers\Api\SuperAdmin;

use App\Enums\Role;
use App\Http\Controllers\Api\CrudController;
use App\Http\Requests\Institution\StoreInstitutionRequest;
use App\Http\Requests\Institution\UpdateInstitutionRequest;
use App\Http\Resources\InstitutionResource;
use App\Models\User;
use App\Services\Auth\AuthService;
use App\Services\BaseService;
use App\Services\Institution\InstitutionService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InstitutionController extends CrudController
{
    public function __construct(
        private readonly InstitutionService $institutionService,
        private readonly AuthService $authService,
    ) {}

    protected function service(): BaseService
    {
        return $this->institutionService;
    }

    protected function resource(): string
    {
        return InstitutionResource::class;
    }

    protected function singular(): string
    {
        return 'Institution';
    }

    protected function searchable(): array
    {
        return ['name', 'code', 'email'];
    }

    protected function sortable(): array
    {
        return ['id', 'name', 'code', 'created_at'];
    }

    protected function filterable(): array
    {
        return ['status', 'institution_type_id'];
    }

    protected function listQuery(Request $request): Builder
    {
        return $this->institutionService->query()->with('type')->withCount('campuses');
    }

    public function store(StoreInstitutionRequest $request): JsonResponse
    {
        $model = $this->institutionService->create($request->validated());

        return $this->ok(new InstitutionResource($model->load('type')), 'Institution created successfully.', 201);
    }

    public function update(UpdateInstitutionRequest $request, int $id): JsonResponse
    {
        $model = $this->institutionService->update($this->institutionService->find($id), $request->validated());

        return $this->ok(new InstitutionResource($model->load('type')), 'Institution updated successfully.');
    }

    /** Super Admin resets an institution admin's password. */
    public function resetPassword(int $id): JsonResponse
    {
        $institution = $this->institutionService->find($id);

        $admin = User::where('institution_id', $institution->id)
            ->where('role', Role::InstitutionAdmin->value)
            ->orderBy('id')
            ->first();

        if ($admin === null) {
            return $this->fail('This institution has no admin account to reset.', 404);
        }

        $temp = $this->authService->resetInstitutionPassword($admin);

        return $this->ok([
            'email' => $admin->email,
            'temporary_password' => $temp,
        ], 'Institution admin password reset successfully.');
    }
}
