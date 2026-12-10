<?php

namespace App\Livewire;

use Livewire\Component;

class WatchComponent extends Component
{
    public $cover;
    public $listing;
    public $videos = [];
    public $isPreloader = true;

    public function mount($listing)
    {
        if ($listing->type == 'movie') {
            $this->cover = $listing->coverurl;
        } elseif (isset($listing->post->type) AND $listing->post->type == 'tv') {
            $this->cover = $listing->post->coverurl;
        } else {
            $this->cover = $listing->coverurl;
        }

        /*
         * Only the video sources added from the admin panel are loaded here.
         * Every entry comes from the post_videos table (managed in the admin
         * Movie / TV Show / Episode "Video" tab) and is served through the
         * internal embed route so the original link stays hidden.
         */
        foreach ($listing->videos as $video) {
            $this->videos[] = [
                'label' => $video->label ?? ('Stream #' . (count($this->videos) + 1)),
                'type' => $video->type,
                'link' => route('embed', $video->id),
            ];
        }
    }

    public function watching()
    {
        $this->isPreloader = false;
    }

    public function render()
    {
        return view('livewire.watch');
    }
}
