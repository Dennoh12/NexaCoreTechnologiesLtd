<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Replaces long dashes (—) and range dashes (–) in website content.
 * Only touches content managed by the site owner, never client messages or quotes.
 */
class RemoveDashes extends Command
{
    protected $signature = 'content:remove-dashes {--dry-run : Show what would change without saving}';

    protected $description = 'Remove long and range dashes from website content';

    private const TABLES = [
        'blog_categories' => ['name', 'description'],
        'blog_posts'      => ['title', 'excerpt', 'content', 'meta_title', 'meta_description'],
        'portfolio_items' => ['title', 'client_name', 'description', 'technologies'],
        'services'        => ['title', 'short_description', 'description', 'features'],
        'team_members'    => ['name', 'position', 'bio'],
        'settings'        => ['value'],
    ];

    public static function clean(string $text): string
    {
        // JSON columns may store the dashes escaped.
        $text = str_replace(['\\u2014', '\\u2013'], ['—', '–'], $text);
        $text = str_replace(' — ', ', ', $text);
        $text = str_replace('—', ', ', $text);
        $text = str_replace(' – ', ' to ', $text);
        $text = preg_replace('/(\w)–(\w)/u', '$1 to $2', $text);

        return str_replace('–', '-', $text);
    }

    public function handle(): int
    {
        $total = 0;

        foreach (self::TABLES as $table => $columns) {
            if (! Schema::hasTable($table)) {
                continue;
            }
            $columns = array_values(array_filter($columns, fn ($c) => Schema::hasColumn($table, $c)));

            foreach (DB::table($table)->get() as $row) {
                $changes = [];
                foreach ($columns as $col) {
                    $value = $row->$col;
                    if (is_string($value) && preg_match('/[—–]|\\\\u201[34]/u', $value)) {
                        $changes[$col] = self::clean($value);
                    }
                }
                if ($changes) {
                    $total++;
                    $this->line("{$table} #{$row->id}: " . implode(', ', array_keys($changes)));
                    if (! $this->option('dry-run')) {
                        DB::table($table)->where('id', $row->id)->update($changes);
                    }
                }
            }
        }

        if (! $this->option('dry-run')) {
            Cache::flush();
        }

        $this->info(($this->option('dry-run') ? 'Would update' : 'Updated') . " {$total} record(s).");

        return self::SUCCESS;
    }
}
