<?php

namespace Templates\Tale\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class TaleTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Tale';

    protected string $moduleNameLower = 'tale';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
