<?php

namespace App\Http\Livewire\Site;

use App\Models\Contact;
use App\Models\Social;
use Livewire\Component;

class Header extends Component
{
    public $contact, $socials;

    public function render()
    {
        $this->contact = Contact::getCache(function () {
            return Contact::with('translation')->orderBy('id', 'desc')->main()->first();
        });

//        $this->socials = Social::getCache(function () {
//            return Social::active()->where('isMain', 1)->orderBy('order', 'ASC')->paginate(20);
//        });
        $this->socials= Social::orderBy('order', 'ASC')->main()->get();

        return view('livewire.site.header');
    }
}
