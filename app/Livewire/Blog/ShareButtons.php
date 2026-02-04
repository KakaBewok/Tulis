<?php

namespace App\Livewire\Blog;

use Livewire\Component;

class ShareButtons extends Component
{
    public string $url;
    public string $title;

    public function mount(string $url, string $title)
    {
        $this->url = $url;
        $this->title = $title;
    }

    public function render()
    {
        return view('livewire.blog.share-buttons');
    }
}
