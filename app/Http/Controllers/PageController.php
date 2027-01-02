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
            ->with('album')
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
        $aboutBannerTitle = SiteSetting::get('about_banner_title', 'About Abhedya Foundation');
        $aboutBannerSubtitle = SiteSetting::get('about_banner_subtitle', 'A grassroots non-profit dedicated to uplifting marginalized communities, expanding educational opportunity, and providing rapid humanitarian aid.');
        $aboutStoryTitle = SiteSetting::get('about_story_title', 'Built from Compassion, Sustained by Dedicated Action');
        $aboutStoryBody = SiteSetting::get('about_story_body', "Abhedya Foundation began with a small group of committed volunteers responding to severe seasonal flooding in remote riverine communities. Seeing first-hand how isolation trapped families in repeated cycles of hardship, we recognized that relief was merely the first step: lasting change requires durable educational infrastructure, preventative healthcare, and self-sustaining livelihood support.\n\nToday, our initiatives span 14 districts across Bangladesh, touching over 35,000 lives through dedicated grassroots networks, volunteer coordinators, and community partnerships.");
        $aboutMilestonesTitle = SiteSetting::get('about_milestones_title', 'Key Milestones at a Glance');
        $aboutMilestones = [
            SiteSetting::get('about_milestone_1', '48 Completed & Active Projects — targeting rural education, water safety, and maternal health.'),
            SiteSetting::get('about_milestone_2', '35,000+ Verified Beneficiaries — directly supported through transparent aid channels.'),
            SiteSetting::get('about_milestone_3', '14 Districts Reached — across Bangladesh with grassroots volunteer networks.'),
            SiteSetting::get('about_milestone_4', '100% Accountable Record-keeping — with verified receipts and field audit logs.'),
        ];
        $mission = SiteSetting::get('mission', 'To uplift marginalized communities by delivering high-impact educational initiatives, essential healthcare access, emergency relief, and sustainable livelihood opportunities.');
        $vision = SiteSetting::get('vision', 'A just, compassionate society where every individual has equal opportunities to thrive with self-reliance, security, and human dignity.');
        $coreValues = SiteSetting::get('core_values', 'Integrity, rigorous transparency, respect for human dignity, gender inclusion, and unwavering community ownership in every project we undertake.');
        $aboutPillarsTitle = SiteSetting::get('about_pillars_title', 'Key Pillars of Action');
        $aboutPillars = [
            ['icon' => '📚', 'text' => SiteSetting::get('about_pillar_1', 'Education & Digital Literacy — Modernizing rural classrooms, solar power integration, and merit-based secondary scholarships.')],
            ['icon' => '🩺', 'text' => SiteSetting::get('about_pillar_2', 'Healthcare & Hygiene — Mobile diagnostic camps, free doctor visits, maternal healthcare counseling, and clean drinking water tubewells.')],
            ['icon' => '🌊', 'text' => SiteSetting::get('about_pillar_3', 'Disaster & Winter Relief — Rapid emergency distribution of dry rations, water purifiers, shelter kits, and winter thermal clothing.')],
            ['icon' => '🧵', 'text' => SiteSetting::get('about_pillar_4', 'Livelihood & Skills — Tailoring and vocational trade boot camps equipping widows and low-income families with tools to earn independently.')],
        ];
        $aboutCtaTitle = SiteSetting::get('about_cta_title', 'Partner with Abhedya Foundation');
        $aboutCtaDescription = SiteSetting::get('about_cta_description', 'Whether you want to sponsor an educational project, volunteer your professional skills, or support emergency relief, your involvement creates lasting change.');

        return view('pages.about', compact(
            'aboutBannerTitle',
            'aboutBannerSubtitle',
            'aboutStoryTitle',
            'aboutStoryBody',
            'aboutMilestonesTitle',
            'aboutMilestones',
            'mission',
            'vision',
            'coreValues',
            'aboutPillarsTitle',
            'aboutPillars',
            'aboutCtaTitle',
            'aboutCtaDescription'
        ));
    }
}
