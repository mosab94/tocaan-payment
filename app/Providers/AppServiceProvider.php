<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use Dedoc\Scramble\Scramble;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\SecurityScheme;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Schema\ForeignIdColumnDefinition;
use Illuminate\Http\Resources\Json\JsonResource;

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
        Scramble::configure()
            ->withDocumentTransformers(function (OpenApi $openApi) {
                $openApi->secure(
                    SecurityScheme::http('bearer', 'JWT')
                );
            });

        Blueprint::macro('tinyForeignId', function ($column) {
            return $this->addColumnDefinition(new ForeignIdColumnDefinition($this, [
                'type' => 'tinyInteger',
                'name' => $column,
                'autoIncrement' => false,
                'unsigned' => true,
            ]));
        });
        Blueprint::macro('tinyId', function ($column = 'id') {
            return $this->tinyIncrements($column);
        });

        JsonResource::withoutWrapping();
    }
}
