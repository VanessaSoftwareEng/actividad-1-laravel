<?php

namespace App\Livewire;

use Livewire\Component;
use OwenIt\Auditing\Models\Audit;
use Livewire\Attributes\Layout;

#[Layout('layouts.materialize')]
class Audits extends Component
{
    public function render()
    {
        // Check if user is admin
        if (!auth()->user()->isAdmin()) {
            abort(403, 'No autorizado.');
        }

        $audits = Audit::with('user')->latest()->get();
        return view('livewire.audits', compact('audits'));
    }
}
