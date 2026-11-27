<?php

namespace App\Services;

use App\Models\Contract;
use App\Models\EmployeeSalaryHistory;
use App\Models\SalaryComponent;
use Illuminate\Support\Facades\DB;
use LogicException;

class SalaryHistoryService
{
    public function syncFromContract(Contract $contract, array $extraComponents = []): EmployeeSalaryHistory
    {
        return DB::transaction(function () use ($contract, $extraComponents) {
            $salary = $contract->salary()->first();

            if (! $salary) {
                throw new LogicException('Kontrak aktif harus memiliki data salary sebelum salary history dapat dibuat.');
            }

            // 1. Tutup record aktif lama
            EmployeeSalaryHistory::where('employee_id', $contract->employee_id)
                ->where('is_active', true)
                ->update([
                    'end_date' => $contract->start_date->copy()->subDay(),
                    'is_active' => false,
                ]);

            // 2. Buat record baru
            $history =  EmployeeSalaryHistory::updateOrCreate([
                'employee_id' => $contract->employee_id,
                'contract_id' => $contract->id,
                ], [
                'source' => 'contract',
                'effective_date' => $contract->start_date,
                'end_date' => null,
                'basic_salary' => $salary->basic_salary,
                'allowance_position' => $salary->allowance_position,
                'allowance_language' => $salary->allowance_language,
                'allowance_transport' => $salary->allowance_transport,
                'unfix_allowance' => $salary->unfix_allowance,
                'total_fixed' => $salary->total_fixed,
                'is_active' => true,
                'reason' => 'Kontrak baru: '.$contract->contract_number,
                ]);
                $this->saveComponentValues($history, $extraComponents);
            return $history;
        });
    }

    /**
     * Simpan banyak komponen sekaligus ke pivot.
     *
     * @param  array<string,float>  $components  ['CODE' => amount, ...]
     */
    public function saveComponentValues(EmployeeSalaryHistory $history, array $components): void
    {
        if (empty($components)) {
            return;
        }

        // Ambil mapping code => id sekali query
        $mapping = SalaryComponent::whereIn('code', array_keys($components))
            ->pluck('id', 'code');

        foreach ($components as $code => $amount) {
            $componentId = $mapping[$code] ?? null;
            if (!$componentId) {
                continue; // skip komponen yang tidak terdaftar
            }

            $history->componentValues()->updateOrCreate(
                ['salary_component_id' => $componentId],
                ['amount' => $amount ?? 0]
            );
        }
    }

    /**
     * Ambil semua komponen efektif (kolom tetap + pivot) untuk keperluan payroll.
     *
     * @return array<string,float> ['BASIC' => 5000000, 'ALLOW_KOMPUTASI' => 250000, ...]
     */
    public function getAllComponents(EmployeeSalaryHistory $history): array
    {
        // 1. Komponen dari kolom tetap (dipetakan ke kode standar)
        $fixed = [
            'BASIC'             => (float) $history->basic_salary,
            'ALLOW_POSITION'    => (float) $history->allowance_position,
            'ALLOW_LANGUAGE'    => (float) $history->allowance_language,
            'ALLOW_TRANSPORT'   => (float) $history->allowance_transport,
            'UNFIX_ALLOWANCE'   => (float) $history->unfix_allowance,
        ];

        // 2. Komponen fleksibel dari pivot
        $flexible = $history->componentValues()
            ->with('component:id,code')
            ->get()
            ->mapWithKeys(fn ($v) => [$v->component->code => (float) $v->amount])
            ->all();

        // Gabung; pivot menang jika ada kode sama (mis. override)
        return array_merge($fixed, $flexible);
    }
}
