<?php

namespace App\Observers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class AuditObserver
{
    private const DIKECUALIKAN = ['id', 'created_at', 'updated_at', 'deleted_at'];

    public function created(Model $model): void
    {
        $this->catat($model, 'created', $this->semuaKolom($model, baru: true));
    }

    public function updated(Model $model): void
    {
        $changes = [];

        foreach (array_keys($this->saring($model->getChanges())) as $kolom) {
            $changes[$kolom] = [
                'old' => $model->getOriginal($kolom),
                'new' => $model->getAttribute($kolom),
            ];
        }

        // Saat restore hanya deleted_at yang berubah, jadi tidak ada yang ditulis.
        if ($changes !== []) {
            $this->catat($model, 'updated', $changes);
        }
    }

    public function deleted(Model $model): void
    {
        $this->catat($model, 'deleted', $this->semuaKolom($model, baru: false));
    }

    public function restored(Model $model): void
    {
        $this->catat($model, 'restored', $this->semuaKolom($model, baru: true));
    }

    private function semuaKolom(Model $model, bool $baru): array
    {
        $changes = [];

        foreach (array_keys($this->saring($model->getAttributes())) as $kolom) {
            $nilai = $model->getAttribute($kolom);
            $changes[$kolom] = [
                'old' => $baru ? null : $nilai,
                'new' => $baru ? $nilai : null,
            ];
        }

        return $changes;
    }

    private function saring(array $atribut): array
    {
        return array_diff_key($atribut, array_flip(self::DIKECUALIKAN));
    }

    private function catat(Model $model, string $aksi, array $changes): void
    {
        $entitas = strtolower(class_basename($model));

        Log::channel('audit')->info("{$entitas}.{$aksi}", [
            'user_id' => auth('api')->id(),
            'id' => $model->getKey(),
            'changes' => $changes,
        ]);
    }
}