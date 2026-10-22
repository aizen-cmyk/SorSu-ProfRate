<?php

namespace App\Console\Commands;

use App\Models\Person;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class ExportDirectory extends Command
{
    protected $signature = 'profrate:export-directory';

    protected $description = 'Export the campus directory to data/people.json for the static pages and offline preview';

    public function handle(): int
    {
        $payload = ['professor' => [], 'staff' => [], 'guard' => []];

        Person::orderBy('id')->get()->each(function (Person $person) use (&$payload): void {
            if (! array_key_exists($person->category, $payload)) {
                return;
            }

            $payload[$person->category][] = [
                'id' => $person->id,
                'name' => $person->name,
                'department_or_role' => $person->department_or_role,
                'group_label' => $person->group_label,
                'image_url' => $person->image_path
                    ? (str_starts_with($person->image_path, 'people/')
                        ? '/storage/'.$person->image_path
                        : '/'.$person->image_path)
                    : null,
                'is_placeholder' => $person->image_path === 'images/placeholder-person.png',
            ];
        });

        $json = json_encode(
            $payload,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        ).PHP_EOL;

        $targets = [
            public_path('data/people.json'),
            base_path('..').DIRECTORY_SEPARATOR.'data'.DIRECTORY_SEPARATOR.'people.json',
        ];

        foreach ($targets as $target) {
            File::ensureDirectoryExists(dirname($target));
            File::put($target, $json);
            $this->line('Wrote '.$target);
        }

        $this->info('Exported '.count($payload['professor']).' professors, '.count($payload['staff']).' staff and '.count($payload['guard']).' guards.');

        return self::SUCCESS;
    }
}
