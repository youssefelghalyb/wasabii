<?php

namespace Modules\Core\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\Core\Models\ShowcaseProject;

class ShowcaseService extends Service
{
    public function create(array $data, ?UploadedFile $image = null): ShowcaseProject
    {
        $data['tags'] = $this->parseTags($data['tags'] ?? null);
        $data['image_path'] = $image?->store('showcase', 'public');
        $data['position'] = $data['position'] ?? (ShowcaseProject::max('position') + 1);

        return ShowcaseProject::create($data);
    }

    public function update(ShowcaseProject $project, array $data, ?UploadedFile $image = null): ShowcaseProject
    {
        $data['tags'] = $this->parseTags($data['tags'] ?? null);

        if ($image) {
            $this->deleteImage($project);
            $data['image_path'] = $image->store('showcase', 'public');
        }

        $project->update($data);

        return $project;
    }

    public function delete(ShowcaseProject $project): void
    {
        $this->deleteImage($project);
        $project->delete();
    }

    private function deleteImage(ShowcaseProject $project): void
    {
        if ($project->image_path) {
            Storage::disk('public')->delete($project->image_path);
        }
    }

    /** @return string[] */
    private function parseTags(array|string|null $tags): array
    {
        if (is_array($tags)) {
            return $tags;
        }

        return collect(explode(',', (string) $tags))->map(fn ($t) => trim($t))->filter()->values()->all();
    }
}
