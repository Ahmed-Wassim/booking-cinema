<?php

declare(strict_types=1);

namespace App\Http\Controllers\Tenant\Home;

use App\Http\Controllers\Controller;
use App\Http\Resources\Tenant\Shared\ThemeResource;
use App\Models\Tenant;

class ThemeController extends Controller
{
    public function show(): ThemeResource
    {
        /** @var Tenant $tenant */
        $tenant = tenant();
        $tenant->loadMissing(['template', 'palette']);

        return new ThemeResource($tenant);
    }
}
