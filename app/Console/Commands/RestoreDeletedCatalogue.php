<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

#[Signature('catalogue:restore-deleted')]
#[Description('Restore soft-deleted products and variants to their archived state (demo environment only)')]
class RestoreDeletedCatalogue extends Command
{
    public static function restorationAllowed(): bool
    {
        return app()->environment('demo') && config('demo.auto_restore');
    }

    public function handle(): int
    {
        if (! self::restorationAllowed()) {
            $this->components->warn('Nothing restored. This needs APP_ENV=demo and DEMO_AUTO_RESTORE=true.');

            return self::SUCCESS;
        }

        // Only trashed rows are touched, so running this again changes nothing.
        [$products, $variants] = DB::transaction(fn (): array => [
            Product::onlyTrashed()->update(['deleted_at' => null, 'is_active' => false]),
            ProductVariant::onlyTrashed()->update(['deleted_at' => null, 'is_active' => false]),
        ]);

        $this->components->info("Restored {$products} product(s) and {$variants} variant(s) as archived.");

        return self::SUCCESS;
    }
}
