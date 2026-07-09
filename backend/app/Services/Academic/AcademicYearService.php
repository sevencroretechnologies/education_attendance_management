<?php

namespace App\Services\Academic;

use App\Models\AcademicYear;
use App\Services\BaseService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class AcademicYearService extends BaseService
{
    protected function model(): string
    {
        return AcademicYear::class;
    }

    public function create(array $data): Model
    {
        return DB::transaction(function () use ($data) {
            /** @var AcademicYear $year */
            $year = AcademicYear::create($data);
            $this->syncCurrent($year);

            return $year->refresh();
        });
    }

    public function update(Model $model, array $data): Model
    {
        return DB::transaction(function () use ($model, $data) {
            $model->update($data);
            $this->syncCurrent($model->refresh());

            return $model;
        });
    }

    /** Ensure only one academic year per campus is flagged current. */
    private function syncCurrent(AcademicYear $year): void
    {
        if ($year->is_current) {
            AcademicYear::where('campus_id', $year->campus_id)
                ->where('id', '!=', $year->id)
                ->update(['is_current' => false]);
        }
    }
}
