<?php

namespace App\Traits;

use Exception;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

trait SyncsEntities
{
    public static function syncEntities(
        array $entitiesData,
        array $files = [],
        ?callable $beforeSave = null
    ): void {
        try {
            $newFiles = [];
            $existingFiles = [];
            $processedEntityIds = [];

            DB::beginTransaction();

            foreach ($entitiesData as $entityData) {
                if ($beforeSave) {
                    $entityData = $beforeSave($entityData);
                }

                if (isset($entityData['id']) && filled($entityData['id'])) {
                    $processedEntityIds[] = $entityData['id'];
                    $existingEntity = static::findOrFail($entityData['id']);

                    foreach ($files as $name => $storageDirectory) {
                        if (isset($entityData[$name]) && $entityData[$name] instanceof UploadedFile) {
                            $uploadedFile = $entityData[$name];
                            $entityData[$name] = $uploadedFile->storeImage($storageDirectory);
                            $newFiles[] = $entityData[$name];
                            push_non_empty($existingFiles, $existingEntity->getRawOriginal($name));
                        } else {
                            unset($entityData[$name]);
                        }
                    }

                    $existingEntity->update($entityData);
                } else {
                    foreach ($files as $name => $storageDirectory) {
                        if (isset($entityData[$name]) && $entityData[$name] instanceof UploadedFile) {
                            $uploadedFile = $entityData[$name];
                            $entityData[$name] = $uploadedFile->storeImage($storageDirectory);
                            $newFiles[] = $entityData[$name];
                        }
                    }

                    $newEntity = static::create($entityData);
                    $processedEntityIds[] = $newEntity->id;
                }
            }

            $fileNames = array_keys($files);

            $existingFiles += static::whereNotIn('id', $processedEntityIds)
                ->get(array_merge(['id'], $fileNames))
                ->map(function (Model $entity) use ($fileNames) {
                    $filePaths = [];
                    foreach ($fileNames as $name) {
                        $filePaths[] = $entity->getRawOriginal($name);
                    }
                    return $filePaths;
                })
                ->flatten()
                ->toArray();

            static::whereNotIn('id', $processedEntityIds)
                ->get()
                ->each(fn($item) => $item->delete());

            DB::commit();
            Storage::delete($existingFiles);
        } catch (Exception $e) {
            DB::rollBack();
            Storage::delete($newFiles);
            throw $e;
        }
    }
}
