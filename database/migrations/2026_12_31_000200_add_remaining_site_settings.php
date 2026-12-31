<?php

use App\Models\SiteSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;

return new class extends Migration
{
    /**
     * Add remaining editable content blocks:
     * - About page banner title & 4 Key Pillars of Action
     * - Page header banners (Projects, Campaigns, Blog, Gallery, Donate, Contact)
     * - Donate page MFS step-by-step instructions (bKash, Nagad, Rocket)
     * - Header/Footer logo paths and footer website URL
     */
    public function up(): void
    {
        $settings = [
            // General & Branding
            [
                'key' => 'site_logo',
                'label' => 'Header Logo URL / Path',
                'group' => 'general',
                'type' => 'text',
                'value' => '/images/website_logo.png',
                'value_bn' => null,
            ],
            [
                'key' => 'footer_logo',
                'label' => 'Footer Logo URL / Path',
                'group' => 'general',
                'type' => 'text',
                'value' => '/images/footer.png',
                'value_bn' => null,
            ],
            [
                'key' => 'footer_website_url',
                'label' => 'Footer Website URL',
                'group' => 'general',
                'type' => 'text',
                'value' => 'https://abhedyafoundation.org',
                'value_bn' => null,
            ],

            // About Page (Banner Title + Key Pillars)
            [
                'key' => 'about_banner_title',
                'label' => 'About Page Banner Title',
                'group' => 'about',
                'type' => 'text',
                'value' => 'About Abhedya Foundation',
                'value_bn' => 'অভেদ্য ফাউন্ডেশন সম্পর্কে',
            ],
            [
                'key' => 'about_pillars_title',
                'label' => 'About Pillars Section Heading',
                'group' => 'about',
                'type' => 'text',
                'value' => 'Key Pillars of Action',
                'value_bn' => 'কর্মপরিকল্পনার মূল স্তম্ভসমূহ',
            ],
            [
                'key' => 'about_pillar_1',
                'label' => 'About Pillar 1 (Use "—" to separate title & description)',
                'group' => 'about',
                'type' => 'textarea',
                'value' => 'Education & Digital Literacy — Modernizing rural classrooms, solar power integration, and merit-based secondary scholarships.',
                'value_bn' => 'শিক্ষা ও ডিজিটাল সাক্ষরতা — গ্রামীণ শ্রেণিকক্ষ আধুনিকায়ন, সৌরবিদ্যুৎ সংযোগ এবং মেধাবী মাধ্যমিক শিক্ষার্থীদের শিক্ষাবৃত্তি।',
            ],
            [
                'key' => 'about_pillar_2',
                'label' => 'About Pillar 2 (Use "—" to separate title & description)',
                'group' => 'about',
                'type' => 'textarea',
                'value' => 'Healthcare & Hygiene — Mobile diagnostic camps, free doctor visits, maternal healthcare counseling, and clean drinking water tubewells.',
                'value_bn' => 'স্বাস্থ্যসেবা ও পরিচ্ছন্নতা — ভ্রাম্যমাণ ডায়াগনস্টিক ক্যাম্প, বিনামূল্যে চিকিৎসা সেবা, মাতৃত্বকালীন স্বাস্থ্য সচেতনতা ও নিরাপদ পানির নলকূপ।',
            ],
            [
                'key' => 'about_pillar_3',
                'label' => 'About Pillar 3 (Use "—" to separate title & description)',
                'group' => 'about',
                'type' => 'textarea',
                'value' => 'Disaster & Winter Relief — Rapid emergency distribution of dry rations, water purifiers, shelter kits, and winter thermal clothing.',
                'value_bn' => 'দুর্যোগ ও শীতবস্ত্র বিতরণ — জরুরি শুকনো খাবার বিতরণ, পানি বিশুদ্ধকরণ কিট, অস্থায়ী আশ্রয় সামগ্রী ও শীতকালে কম্বল বিতরণ।',
            ],
            [
                'key' => 'about_pillar_4',
                'label' => 'About Pillar 4 (Use "—" to separate title & description)',
                'group' => 'about',
                'type' => 'textarea',
                'value' => 'Livelihood & Skills — Tailoring and vocational trade boot camps equipping widows and low-income families with tools to earn independently.',
                'value_bn' => 'জীবিকা ও দক্ষতা উন্নয়ন — বিধবা ও অসচ্ছল পরিবারের সদস্যদের সেলাই ও কারিগরি প্রশিক্ষণ দিয়ে স্বাবলম্বী করা।',
            ],

            // Page Banners
            [
                'key' => 'projects_banner_title',
                'label' => 'Projects Page Banner Title',
                'group' => 'banners',
                'type' => 'text',
                'value' => 'Projects & Activities',
                'value_bn' => 'প্রকল্প ও কার্যক্রম',
            ],
            [
                'key' => 'projects_banner_subtitle',
                'label' => 'Projects Page Banner Subtitle',
                'group' => 'banners',
                'type' => 'textarea',
                'value' => 'Explore our ground initiatives designed to create sustainable, long-term impact across vulnerable and remote rural areas.',
                'value_bn' => 'প্রত্যন্ত ও সুবিধাবঞ্চিত অঞ্চলে দীর্ঘমেয়াদী এবং টেকসই উন্নয়নের লক্ষ্যে আমাদের তৃণমূল পর্যায়ের কার্যক্রমগুলো জানুন।',
            ],
            [
                'key' => 'campaigns_banner_title',
                'label' => 'Campaigns Page Banner Title',
                'group' => 'banners',
                'type' => 'text',
                'value' => 'Fundraising Campaigns',
                'value_bn' => 'তহবিল সংগ্রহ ক্যাম্পেইন',
            ],
            [
                'key' => 'campaigns_banner_subtitle',
                'label' => 'Campaigns Page Banner Subtitle',
                'group' => 'banners',
                'type' => 'textarea',
                'value' => '100% verified donation accounting. Track real-time verified fundraising progress directly tied to field operations and emergency responses.',
                'value_bn' => '১০০% যাচাইকৃত অনুদানের স্বচ্ছ হিসাব। মাঠপর্যায়ের কার্যক্রম ও জরুরি সেবার সাথে সরাসরি যুক্ত অনুদানের অগ্রগতি পর্যবেক্ষণ করুন।',
            ],
            [
                'key' => 'blog_banner_title',
                'label' => 'News & Blog Page Banner Title',
                'group' => 'banners',
                'type' => 'text',
                'value' => 'News & Foundation Updates',
                'value_bn' => 'সংবাদ ও ফাউন্ডেশন আপডেট',
            ],
            [
                'key' => 'blog_banner_subtitle',
                'label' => 'News & Blog Page Banner Subtitle',
                'group' => 'banners',
                'type' => 'textarea',
                'value' => 'Insights from the ground: how your support creates lasting educational and humanitarian impact across Bangladesh.',
                'value_bn' => 'মাঠপর্যায়ের বাস্তব চিত্র: কীভাবে আপনার অনুদান দেশজুড়ে শিক্ষা ও মানবিক ক্ষেত্রে টেকসই প্রভাব রাখছে।',
            ],
            [
                'key' => 'gallery_banner_title',
                'label' => 'Gallery Page Banner Title',
                'group' => 'banners',
                'type' => 'text',
                'value' => 'Photo Gallery',
                'value_bn' => 'ফটোগ্যালারি',
            ],
            [
                'key' => 'gallery_banner_subtitle',
                'label' => 'Gallery Page Banner Subtitle',
                'group' => 'banners',
                'type' => 'textarea',
                'value' => 'Witness authentic moments of courage, education, and humanitarian relief across Bangladesh.',
                'value_bn' => 'সারাদেশে শিক্ষা, স্বাস্থ্যসেবা ও মানবিক সহায়তার বাস্তব মুহূর্তগুলোর সাক্ষী হোন।',
            ],
            [
                'key' => 'donate_banner_title',
                'label' => 'Donate Page Banner Title',
                'group' => 'banners',
                'type' => 'text',
                'value' => 'Donate to Abhedya Foundation',
                'value_bn' => 'অভেদ্য ফাউন্ডেশনে অনুদান দিন',
            ],
            [
                'key' => 'donate_banner_subtitle',
                'label' => 'Donate Page Banner Subtitle',
                'group' => 'banners',
                'type' => 'textarea',
                'value' => 'Transparent, accountable humanitarian aid. Every contribution empowers rural education, delivers life-saving flood relief, and sustains emergency healthcare.',
                'value_bn' => 'স্বচ্ছ ও জবাবদিহিতামূলক মানবিক সাহায্য। আপনার প্রতিটি অনুদান গ্রামীণ শিক্ষা, বন্যা মোকাবিলা ও চিকিৎসাসেবায় সরাসরি ভূমিকা রাখে।',
            ],
            [
                'key' => 'contact_banner_title',
                'label' => 'Contact Page Banner Title',
                'group' => 'banners',
                'type' => 'text',
                'value' => 'Contact Abhedya Foundation',
                'value_bn' => 'অভেদ্য ফাউন্ডেশনের সাথে যোগাযোগ',
            ],
            [
                'key' => 'contact_banner_subtitle',
                'label' => 'Contact Page Banner Subtitle',
                'group' => 'banners',
                'type' => 'textarea',
                'value' => 'Have questions regarding our ongoing campaigns, volunteer partnerships, or organizational donations? Our team is ready to assist you.',
                'value_bn' => 'আমাদের ক্যাম্পেইন, স্বেচ্ছাসেবা বা অনুদান সংক্রান্ত যেকোনো তথ্যের জন্য আমাদের টিম সার্বক্ষণিক সহায়তায় প্রস্তুত।',
            ],

            // Donation Step-by-Step Instructions (one step per line)
            [
                'key' => 'donation_bkash_steps',
                'label' => 'bKash Payment Steps (One step per line)',
                'group' => 'donation',
                'type' => 'textarea',
                'value' => "Open your bKash App or dial *247#.\nSelect Send Money or Make Payment.\nEnter the foundation number above and your contribution amount.\nUse your name or campaign name as the Reference.\nSave the Transaction ID (TrxID) from the confirmation SMS to complete the report form below.",
                'value_bn' => "আপনার বিকাশ অ্যাপ খুলুন অথবা *২৪৭# ডায়াল করুন।\nSend Money অথবা Make Payment নির্বাচন করুন।\nউপরের ফাউন্ডেশন নম্বর এবং আপনার অনুদানের পরিমাণ লিখুন।\nরেফারেন্সে আপনার নাম বা ক্যাম্পেইনের নাম লিখুন।\nকনফার্মেশন এসএমএস থেকে ট্রানজেকশন আইডি (TrxID) সংরক্ষণ করে নিচের ফর্মে জমা দিন।",
            ],
            [
                'key' => 'donation_nagad_steps',
                'label' => 'Nagad Payment Steps (One step per line)',
                'group' => 'donation',
                'type' => 'textarea',
                'value' => "Open your Nagad App or dial *167#.\nSelect Send Money.\nEnter the number above and your amount.\nSave the generated Transaction ID for the verification form.",
                'value_bn' => "আপনার নগদ অ্যাপ খুলুন অথবা *১৬৭# ডায়াল করুন।\nSend Money নির্বাচন করুন।\nউপরের নম্বর এবং আপনার অনুদানের পরিমাণ লিখুন।\nউৎপন্ন ট্রানজেকশন আইডিটি সংরক্ষণ করে ভেরিফিকেশন ফর্মে জমা দিন।",
            ],
            [
                'key' => 'donation_rocket_steps',
                'label' => 'Rocket Payment Steps (Optional - One step per line)',
                'group' => 'donation',
                'type' => 'textarea',
                'value' => '',
                'value_bn' => '',
            ],
        ];

        foreach ($settings as $setting) {
            SiteSetting::withoutEvents(function () use ($setting) {
                SiteSetting::firstOrCreate(
                    ['key' => $setting['key']],
                    $setting
                );
            });
            Cache::forget("site_setting_{$setting['key']}");
            Cache::forget("site_setting_{$setting['key']}_bn");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $keys = [
            'site_logo',
            'footer_logo',
            'footer_website_url',
            'about_banner_title',
            'about_pillars_title',
            'about_pillar_1',
            'about_pillar_2',
            'about_pillar_3',
            'about_pillar_4',
            'projects_banner_title',
            'projects_banner_subtitle',
            'campaigns_banner_title',
            'campaigns_banner_subtitle',
            'blog_banner_title',
            'blog_banner_subtitle',
            'gallery_banner_title',
            'gallery_banner_subtitle',
            'donate_banner_title',
            'donate_banner_subtitle',
            'contact_banner_title',
            'contact_banner_subtitle',
            'donation_bkash_steps',
            'donation_nagad_steps',
            'donation_rocket_steps',
        ];

        SiteSetting::whereIn('key', $keys)->delete();
    }
};
