<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Service;
use App\Models\Portfolio;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\Setting;

class HomePage extends Component
{
    public function render()
    {
        $services = Service::where('is_active', true)
            ->orderBy('order')
            ->get();

        $portfolios = Portfolio::where('is_active', true)
            ->orderBy('order')
            ->get();

        $teamMembers = TeamMember::where('is_active', true)
            ->orderBy('order')
            ->get();

        $testimonials = Testimonial::where('is_active', true)
            ->orderBy('order')
            ->get();

        $settings = Setting::all()->pluck('value', 'key');

        return view('livewire.home-page', [
            'services' => $services,
            'portfolios' => $portfolios,
            'teamMembers' => $teamMembers,
            'testimonials' => $testimonials,
            'settings' => $settings,
        ])->layout('components.layouts.landing');
    }
}
