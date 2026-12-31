<?php

use App\Models\SiteSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;

return new class extends Migration
{
    /**
     * Add essential editable site settings without overwriting existing admin edits.
     */
    public function up(): void
    {
        $essentialSettings = [
            // Home Page
            [
                'key' => 'hero_title',
                'label' => 'Home Hero Headline (Main)',
                'group' => 'home',
                'type' => 'text',
                'value' => 'Transforming Lives with',
                'value_bn' => 'জীবন পরিবর্তনের অঙ্গীকার -',
            ],
            [
                'key' => 'hero_title_highlight',
                'label' => 'Home Hero Headline (Highlighted)',
                'group' => 'home',
                'type' => 'text',
                'value' => 'Dignity, Care & Hope',
                'value_bn' => 'মর্যাদা, সেবা ও আশার আলো',
            ],
            [
                'key' => 'hero_description',
                'label' => 'Home Hero Subtitle / Description',
                'group' => 'home',
                'type' => 'textarea',
                'value' => 'Abhedya Foundation builds long-term community resilience through digital classrooms for remote schools, mobile medical camps, emergency flood response, and women-led vocational empowerment.',
                'value_bn' => 'অভেদ্য ফাউন্ডেশন দুর্গম অঞ্চলে ডিজিটাল ক্লাসরুম, ভ্রাম্যমাণ স্বাস্থ্যসেবা ক্যাম্প, জরুরি বন্যা মোকাবিলা এবং নারীদের বৃত্তিমূলক প্রশিক্ষণের মাধ্যমে সমাজে দীর্ঘমেয়াদী স্বাবলম্বিতা গড়ে তোলে।',
            ],

            // General & Footer
            [
                'key' => 'footer_about',
                'label' => 'Footer About Description',
                'group' => 'general',
                'type' => 'textarea',
                'value' => 'A non-profit foundation dedicated to education, healthcare, disaster response, and community resilience in Bangladesh. Building long-term human dignity through sustainable action.',
                'value_bn' => 'বাংলাদেশে শিক্ষা, স্বাস্থ্যসেবা, দুর্যোগ মোকাবিলা এবং তৃণমূল জনগোষ্ঠীর সক্ষমতা বৃদ্ধিতে নিবেদিত একটি অলাভজনক মানবকল্যাণ সংস্থা। টেকসই কাজের মাধ্যমে দীর্ঘমেয়াদী মানবিক মর্যাদা প্রতিষ্ঠাই আমাদের অঙ্গীকার।',
            ],

            // About Page
            [
                'key' => 'about_banner_subtitle',
                'label' => 'About Page Banner Subtitle',
                'group' => 'about',
                'type' => 'textarea',
                'value' => 'A grassroots non-profit dedicated to uplifting marginalized communities, expanding educational opportunity, and providing rapid humanitarian aid.',
                'value_bn' => 'প্রান্তিক জনগোষ্ঠীর উন্নয়ন, শিক্ষার সুযোগ বিস্তার এবং দ্রুত মানবিক সহায়তা প্রদানে নিবেদিত একটি তৃণমূল অলাভজনক সংস্থা।',
            ],
            [
                'key' => 'about_story_title',
                'label' => 'Foundation Story Heading',
                'group' => 'about',
                'type' => 'text',
                'value' => 'Built from Compassion, Sustained by Dedicated Action',
                'value_bn' => 'সহমর্মিতা থেকে জন্ম, নিষ্ঠাবান কর্মে অবিচল',
            ],
            [
                'key' => 'about_story_body',
                'label' => 'Foundation Story Content',
                'group' => 'about',
                'type' => 'textarea',
                'value' => "Abhedya Foundation began with a small group of committed volunteers responding to severe seasonal flooding in remote riverine communities. Seeing first-hand how isolation trapped families in repeated cycles of hardship, we recognized that relief was merely the first step: lasting change requires durable educational infrastructure, preventative healthcare, and self-sustaining livelihood support.\n\nToday, our initiatives span 14 districts across Bangladesh, touching over 35,000 lives through dedicated grassroots networks, volunteer coordinators, and community partnerships.",
                'value_bn' => "অভেদ্য ফাউন্ডেশনের যাত্রা শুরু হয়েছিল কয়েকজন নিবেদিতপ্রাণ তরুণ স্বেচ্ছাসেবীর মাধ্যমে, যারা দুর্গম চরাঞ্চলের তীব্র মৌসুমি বন্যায় ত্রাণ নিয়ে এগিয়ে এসেছিলেন। পরিবারের পর পরিবারকে দুর্যোগের কবলে নিঃস্ব হতে দেখে আমরা বুঝতে পারি যে শুধু তাৎক্ষণিক ত্রাণ যথেষ্ট নয়; স্থায়ী পরিবর্তনের জন্য প্রয়োজন মজবুত শিক্ষাব্যবস্থা, প্রাথমিক চিকিৎসাসেবা এবং আত্মনির্ভরশীল জীবিকা।\n\nআজ আমাদের কার্যক্রম বাংলাদেশের ১৪টি জেলায় বিস্তৃত, যেখানে নিবেদিত স্বেচ্ছাসেবী ও স্থানীয় অংশীদারিত্বের মাধ্যমে ৩৫,০০০-এর বেশি মানুষের জীবন আলোকিত হয়েছে।",
            ],
            [
                'key' => 'core_values',
                'label' => 'Core Values',
                'group' => 'about',
                'type' => 'textarea',
                'value' => 'Integrity, rigorous transparency, respect for human dignity, gender inclusion, and unwavering community ownership in every project we undertake.',
                'value_bn' => 'সততা, কঠোর আর্থিক স্বচ্ছতা, মানবিক মর্যাদার প্রতি শ্রদ্ধা, নারীর ক্ষমতায়ন এবং প্রতিটি প্রকল্পে স্থানীয় মানুষের সক্রিয় অংশীদারিত্ব।',
            ],
            [
                'key' => 'about_cta_title',
                'label' => 'About CTA Banner Title',
                'group' => 'about',
                'type' => 'text',
                'value' => 'Partner with Abhedya Foundation',
                'value_bn' => 'অভেদ্য ফাউন্ডেশনের সাথে যুক্ত হোন',
            ],
            [
                'key' => 'about_cta_description',
                'label' => 'About CTA Banner Description',
                'group' => 'about',
                'type' => 'textarea',
                'value' => 'Whether you want to sponsor an educational project, volunteer your professional skills, or support emergency relief, your involvement creates lasting change.',
                'value_bn' => 'আপনি শিক্ষার কোনো প্রকল্পে অর্থায়ন করতে চান, স্বেচ্ছাসেবী হতে চান কিংবা জরুরি ত্রাণে অংশ নিতে চান—আপনার প্রতিটি উদ্যোগই স্থায়ী পরিবর্তন এনে দেয়।',
            ],

            // Impact Statistics
            [
                'key' => 'stat_projects',
                'label' => 'Completed & Active Projects',
                'group' => 'stats',
                'type' => 'text',
                'value' => '48',
                'value_bn' => null,
            ],
            [
                'key' => 'stat_beneficiaries',
                'label' => 'Verified Beneficiaries',
                'group' => 'stats',
                'type' => 'text',
                'value' => '35,000+',
                'value_bn' => null,
            ],
            [
                'key' => 'stat_districts',
                'label' => 'Districts Covered',
                'group' => 'stats',
                'type' => 'text',
                'value' => '14',
                'value_bn' => null,
            ],
        ];

        foreach ($essentialSettings as $setting) {
            SiteSetting::withoutEvents(function () use ($setting) {
                SiteSetting::firstOrCreate(
                    ['key' => $setting['key']],
                    $setting
                );
            });
            Cache::forget("site_setting_{$setting['key']}");
            Cache::forget("site_setting_{$setting['key']}_bn");
        }

        // Organize existing keys into their matching groups cleanly
        SiteSetting::where('key', 'hero_description')->update(['group' => 'home']);
        SiteSetting::whereIn('key', ['mission', 'vision'])->update(['group' => 'about']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $addedKeys = [
            'hero_title',
            'hero_title_highlight',
            'footer_about',
            'about_banner_subtitle',
            'about_story_title',
            'about_story_body',
            'core_values',
            'about_cta_title',
            'about_cta_description',
            'stat_projects',
            'stat_beneficiaries',
            'stat_districts',
        ];

        SiteSetting::whereIn('key', $addedKeys)->delete();
    }
};
