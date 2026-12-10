<h1 align="center">
  <b> MidnightPlay </b>
</h1>

<p align="center">
  A PHP (Laravel 10) based streaming OTT platform &mdash; production hardened version.
  See <strong>AUDIT_REPORT.md</strong> for the full security audit and cleanup log.
</p>

------


[![GitHub forks](https://img.shields.io/github/forks/draj48/midnight?style=social)](https://github.com/draj48/midnight/fork)
![GitHub Repo stars](https://img.shields.io/github/stars/draj48/midnight?style=social)

![Repo Size](https://img.shields.io/github/repo-size/draj48/midnight?&style=social&logo=github)
![Branch](https://img.shields.io/badge/Branch-Main-white?&style=social&logo=github)

<!-- ![Maintenance](https://img.shields.io/badge/Maintained%3F-Yes-white?&style=social&logo=hugo) -->
![GitHub license](https://img.shields.io/github/license/draj48/midnight?&style=social&logo=github)

<!-- ![Python](https://img.shields.io/badge/Python-v3.10-white?style=social&logo=python) -->
![GitHub language count](https://img.shields.io/github/languages/count/draj48/midnight?&style=social&logo=hyper)



**A php based streaming OTT platform.
If you like the project make sure to give a ⭐ __star__ ⭐ to this respository and feel free to updating and sending pull requests**



---------  

## Inspiration ✨
this code base on Wovie


## Stream Server

 /app/Livewire/WatchComponent.php

<h8/> $this->videos[] = [
 'label' => 'VidScr',
 'type' => 'embed',
 'link' => 'https://vidsrc.to/embed/movie/' . $listing->tmdb_id,
 ]; </h8>




## Requirements
  
* PHP Version >= 8.1
* PDO PHP Extension Enabled
* MySQL Database

## What's new in this build

* **Night mode only** — the whole site (main site, auth pages, admin panel, installer) uses the dark theme; the light/night toggle has been removed as requested.
* **Fully redesigned admin panel** — modern dark design system: new sidebar & topbar, redesigned dashboard with stat cards, redesigned listings (Movie, TV Show, Live broadcast, Episodes, Users, etc.) with status badges and icon actions, redesigned add/edit pages (tabbed forms, dark dropzones), fully responsive on mobile and desktop. Full details in **AUDIT_REPORT.md** (section 10).
* **No hardcoded play sources** — the watch page now loads ONLY the video sources added from the admin panel; the hardcoded third-party embeds (Dual, Flicky, Prime, 4K Ultra, FastPlay, VidScr, etc.) were removed.
* **Redesigned web installer** — 3-step installer (Requirements → Database → Complete) with Bootstrap Icons (self-hosted, no CDN), dark theme and full mobile responsiveness. See `public/assets/css/install.css`.
* **Bug fixes across the system** — 11 functional bugs found and fixed in this round (null-safe watch pages, episode season auto-create, migration fixes, boot guard, chart colors...). Full details in **AUDIT_REPORT.md**.
* Security hardened, malware-free, bulk import panel redesigned responsive — full details in **AUDIT_REPORT.md**.





*** Note: I have not created this code myself, it was created by Codelug, I have just modified it because the original developer has not been updating it for a long time. ***
  
***Can be found on discord as __[DRAJ](https://t.me/draj48)__***
  




