<?php

namespace App\Http\Composers;

use Illuminate\View\View;
use App\Models\Pasar;

class HeaderComposer
{
    public function compose(View $view)
    {
        $pasars = Pasar::all(); // Mengambil semua data pasar
        $view->with('pasars', $pasars);
    }
}
