<?php

namespace App\Providers;

use App\View\Composers\FooterComposer;
use App\View\Composers\NavbarComposer;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Spatie\Image\Image;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->addSuperAdminGate();
        $this->addMacros();
        $this->addViewComposers();
    }

    protected function addViewComposers(): void
    {
        View::composer('shared.navbar', NavbarComposer::class);
        View::composer('shared.footer', FooterComposer::class);
    }

    protected function addMacros(): void
    {
        UploadedFile::macro('storeImage', function (
            string $path,
            bool $optimize = true,
            ?callable $callback = null
        ) {
            /** @var UploadedFile $file */
            $file = $this;
            $image = Image::load($file->path());

            if ($optimize) {
                $image->optimize();
            }

            if (is_callable($callback)) {
                $callback($image, $file);
            }

            $directory = sprintf('%s/%s', Storage::path($path), date('Y/m/d'));

            if (!is_dir($directory)) {
                mkdir($directory, 0777, true);
            }

            $storagePath = sprintf('%s/%s', $directory, $file->hashName());
            $image->save($storagePath);

            return sprintf('%s/%s/%s', $path, date('Y/m/d'), $file->hashName());
        });
    }

    protected function addSuperAdminGate(): void
    {
        Gate::before(function ($user) {
            return $user->hasRole('Super Admin') ? true : null;
        });
    }
}
