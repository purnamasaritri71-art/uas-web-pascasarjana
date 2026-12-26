<?php

namespace App\Http\Controllers\Admin;

use App\Support\AdminModules;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class KelolaDataController extends BaseModuleController
{
    public function __invoke(Request $request): View
    {
        $modul = $request->query('modul', 'berita');
        if (! array_key_exists($modul, AdminModules::all())) {
            $modul = 'berita';
        }

        Gate::authorize('viewAny', AdminModules::get($modul)['model']);

        return $this->indexView($modul, $request);
    }
}
