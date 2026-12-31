<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\GalleryImage;
use App\Models\Post;
use App\Models\Project;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        $featuredProjects = Project::query()
            ->published()
            ->orderByDesc('is_featured')
            ->latest()
            ->take(3)
            ->get();

        $activeCampaigns = Campaign::query()
            ->published()
            ->active()
            ->with('verifiedDonations')
            ->orderByDesc('is_featured')
            ->latest()
            ->take(3)
            ->get();

        $latestPosts = Post::query()
            ->published()
            ->with(['category', 'user'])
            ->orderByDesc('is_featured')
            ->latest('published_at')
            ->latest('id')
            ->take(3)
            ->get();

        $galleryPreview = GalleryImage::query()
            ->published()
            ->latest()
            ->take(6)
            ->get();

        $heroTitle = SiteSetting::get('hero_title', 'Transforming Lives with');
        $heroTitleHighlight = SiteSetting::get('hero_title_highlight', 'Dignity, Care & Hope');
        $heroDescription = SiteSetting::get('hero_description', 'Abhedya Foundation builds long-term community resilience through digital classrooms for remote schools, mobile medical camps, emergency flood response, and women-led vocational empowerment.');

        return view('pages.home', compact(
            'featuredProjects',
            'activeCampaigns',
            'latestPosts',
            'galleryPreview',
            'heroTitle',
            'heroTitleHighlight',
            'heroDescription'
        ));
    }

    public function about(): View
    {
        $stats = [
            'projects' => SiteSetting::get('stat_projects', '48'),
            'beneficiaries' => SiteSetting::get('stat_beneficiaries', '35,000+'),
            'districts' => SiteSetting::get('stat_districts', '14'),
        ];

        $aboutBannerSubtitle = SiteSetting::get('about_banner_subtitle', 'A grassroots non-profit dedicated to uplifting marginalized communities, expanding educational opportunity, and providing rapid humanitarian aid.');
        $aboutStoryTitle = SiteSetting::get('about_story_title', 'Built from Compassion, Sustained by Dedicated Action');
        $aboutStoryBody = SiteSetting::get('about_story_body', "Abhedya Foundation began with a small group of committed volunteers responding to severe seasonal flooding in remote riverine communities. Seeing first-hand how isolation trapped families in repeated cycles of hardship, we recognized that relief was merely the first step: lasting change requires durable educational infrastructure, preventative healthcare, and self-sustaining livelihood support.\n\nToday, our initiatives span 14 districts across Bangladesh, touching over 35,000 lives through dedicated grassroots networks, volunteer coordinators, and community partnerships.");
        $mission = SiteSetting::get('mission', 'To uplift marginalized communities by delivering high-impact educational initiatives, essential healthcare access, emergency relief, and sustainable livelihood opportunities.');
        $vision = SiteSetting::get('vision', 'A just, compassionate society where every individual has equal opportunities to thrive with self-reliance, security, and human dignity.');
        $coreValues = SiteSetting::get('core_values', 'Integrity, rigorous transparency, respect for human dignity, gender inclusion, and unwavering community ownership in every project we undertake.');
        $aboutCtaTitle = SiteSetting::get('about_cta_title', 'Partner with Abhedya Foundation');
        $aboutCtaDescription = SiteSetting::get('about_cta_description', 'Whether you want to sponsor an educational project, volunteer your professional skills, or support emergency relief, your involvement creates lasting change.');

        return view('pages.about', compact(
            'stats',
            'aboutBannerSubtitle',
            'aboutStoryTitle',
            'aboutStoryBody',
            'mission',
            'vision',
            'coreValues',
            'aboutCtaTitle',
            'aboutCtaDescription'
        ));
    }
}
