<?php

namespace Modules\Core\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Core\Models\ShowcaseProject;

class ShowcaseSeeder extends Seeder
{
    public function run(): void
    {
        if (ShowcaseProject::exists()) {
            return;
        }

        $soft = 'The interface shown is illustrative and is not a client project. Real client work is shown only with the client\'s written approval.';

        $rows = [
            ['Mobile apps', 'software', 'app', 'iOS and Android apps built around one clear job per screen, with the backend built to match.', 'Illustrative interface', $soft, ['iOS', 'Android', 'API'], true],
            ['ERP systems', 'software', 'erp', 'Finance, inventory, sales and HR in one system, shaped around how your teams already work.', 'Illustrative interface', $soft, ['Finance', 'Inventory', 'HR'], true],
            ['Web platforms and portals', 'software', 'web', 'Customer portals, marketplaces and internal tools with clear roles, permissions and workflows.', 'Illustrative interface', $soft, ['Portals', 'Roles', 'Workflows'], true],
            ['Wassabii Studios', 'studio', 'studio', 'A podcast set with the room, crew, sound and finish handled in the Wassabii studio.', 'Existing public work', 'A frame from the Wassabii podcast set. Wider reuse of recordings needs written approval from everyone featured.', ['Podcast', 'Filming', 'Post-production'], false],
        ];

        foreach ($rows as $i => [$title, $cat, $scene, $summary, $client, $disclaimer, $tags, $featured]) {
            ShowcaseProject::create([
                'title' => $title, 'category' => $cat, 'scene' => $scene, 'summary' => $summary,
                'client_name' => $client, 'disclaimer' => $disclaimer, 'tags' => $tags,
                'is_featured' => $featured || $cat === 'studio', 'is_published' => true, 'position' => $i + 1,
            ]);
        }
    }
}
