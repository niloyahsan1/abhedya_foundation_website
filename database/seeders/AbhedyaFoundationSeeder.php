<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\CampaignUpdate;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Donation;
use App\Models\GalleryAlbum;
use App\Models\GalleryImage;
use App\Models\Post;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AbhedyaFoundationSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::first();

        // 1. Site Settings
        $settings = [
            // General & Branding
            ['key' => 'site_name', 'label' => 'Site Name', 'value' => 'Abhedya Foundation', 'value_bn' => 'অভেদ্য ফাউন্ডেশন', 'group' => 'general', 'type' => 'text'],
            ['key' => 'site_logo', 'label' => 'Header Logo URL / Path', 'value' => '/images/website_logo.png', 'group' => 'general', 'type' => 'text'],
            ['key' => 'footer_logo', 'label' => 'Footer Logo URL / Path', 'value' => '/images/footer.png', 'group' => 'general', 'type' => 'text'],
            ['key' => 'footer_about', 'label' => 'Footer About Description', 'value' => 'A non-profit foundation dedicated to education, healthcare, disaster response, and community resilience in Bangladesh. Building long-term human dignity through sustainable action.', 'value_bn' => 'বাংলাদেশে শিক্ষা, স্বাস্থ্যসেবা, দুর্যোগ মোকাবিলা এবং তৃণমূল জনগোষ্ঠীর সক্ষমতা বৃদ্ধিতে নিবেদিত একটি অলাভজনক মানবকল্যাণ সংস্থা। টেকসই কাজের মাধ্যমে দীর্ঘমেয়াদী মানবিক মর্যাদা প্রতিষ্ঠাই আমাদের অঙ্গীকার।', 'group' => 'general', 'type' => 'textarea'],
            ['key' => 'footer_website_url', 'label' => 'Footer Website URL', 'value' => 'https://abhedyafoundation.org', 'group' => 'general', 'type' => 'text'],

            // Home Page
            ['key' => 'hero_title', 'label' => 'Home Hero Headline (Main)', 'value' => 'Transforming Lives with', 'value_bn' => 'জীবন পরিবর্তনের অঙ্গীকার -', 'group' => 'home', 'type' => 'text'],
            ['key' => 'hero_title_highlight', 'label' => 'Home Hero Headline (Highlighted)', 'value' => 'Dignity, Care & Hope', 'value_bn' => 'মর্যাদা, সেবা ও আশার আলো', 'group' => 'home', 'type' => 'text'],
            ['key' => 'hero_description', 'label' => 'Home Hero Subtitle / Description', 'value' => 'Abhedya Foundation builds long-term community resilience through digital classrooms for remote schools, mobile medical camps, emergency flood response, and women-led vocational empowerment.', 'value_bn' => 'অভেদ্য ফাউন্ডেশন দুর্গম অঞ্চলে ডিজিটাল ক্লাসরুম, ভ্রাম্যমাণ স্বাস্থ্যসেবা ক্যাম্প, জরুরি বন্যা মোকাবিলা এবং নারীদের বৃত্তিমূলক প্রশিক্ষণের মাধ্যমে সমাজে দীর্ঘমেয়াদী স্বাবলম্বিতা গড়ে তোলে।', 'group' => 'home', 'type' => 'textarea'],

            // About Page
            ['key' => 'about_banner_title', 'label' => 'About Page Banner Title', 'value' => 'About Abhedya Foundation', 'value_bn' => 'অভেদ্য ফাউন্ডেশন সম্পর্কে', 'group' => 'about', 'type' => 'text'],
            ['key' => 'about_banner_subtitle', 'label' => 'About Page Banner Subtitle', 'value' => 'A grassroots non-profit dedicated to uplifting marginalized communities, expanding educational opportunity, and providing rapid humanitarian aid.', 'value_bn' => 'প্রান্তিক জনগোষ্ঠীর উন্নয়ন, শিক্ষার সুযোগ বিস্তার এবং দ্রুত মানবিক সহায়তা প্রদানে নিবেদিত একটি তৃণমূল অলাভজনক সংস্থা।', 'group' => 'about', 'type' => 'textarea'],
            ['key' => 'about_story_title', 'label' => 'Foundation Story Heading', 'value' => 'Built from Compassion, Sustained by Dedicated Action', 'value_bn' => 'সহমর্মিতা থেকে জন্ম, নিষ্ঠাবান কর্মে অবিচল', 'group' => 'about', 'type' => 'text'],
            ['key' => 'about_story_body', 'label' => 'Foundation Story Content', 'value' => "Abhedya Foundation began with a small group of committed volunteers responding to severe seasonal flooding in remote riverine communities. Seeing first-hand how isolation trapped families in repeated cycles of hardship, we recognized that relief was merely the first step: lasting change requires durable educational infrastructure, preventative healthcare, and self-sustaining livelihood support.\n\nToday, our initiatives span 14 districts across Bangladesh, touching over 35,000 lives through dedicated grassroots networks, volunteer coordinators, and community partnerships.", 'value_bn' => "অভেদ্য ফাউন্ডেশনের যাত্রা শুরু হয়েছিল কয়েকজন নিবেদিতপ্রাণ তরুণ স্বেচ্ছাসেবীর মাধ্যমে, যারা দুর্গম চরাঞ্চলের তীব্র মৌসুমি বন্যায় ত্রাণ নিয়ে এগিয়ে এসেছিলেন। পরিবারের পর পরিবারকে দুর্যোগের কবলে নিঃস্ব হতে দেখে আমরা বুঝতে পারি যে শুধু তাৎক্ষণিক ত্রাণ যথেষ্ট নয়; স্থায়ী পরিবর্তনের জন্য প্রয়োজন মজবুত শিক্ষাব্যবস্থা, প্রাথমিক চিকিৎসাসেবা এবং আত্মনির্ভরশীল জীবিকা।\n\nআজ আমাদের কার্যক্রম বাংলাদেশের ১৪টি জেলায় বিস্তৃত, যেখানে নিবেদিত স্বেচ্ছাসেবী ও স্থানীয় অংশীদারিত্বের মাধ্যমে ৩৫,০০০-এর বেশি মানুষের জীবন আলোকিত হয়েছে।", 'group' => 'about', 'type' => 'textarea'],
            ['key' => 'mission', 'label' => 'Our Mission', 'value' => 'To uplift marginalized communities by delivering high-impact educational initiatives, essential healthcare access, emergency relief, and sustainable livelihood opportunities.', 'value_bn' => 'সুবিধাবঞ্চিত জনগোষ্ঠীর মাঝে মানসম্মত শিক্ষা, জরুরি স্বাস্থ্যসেবা, দুর্যোগে দ্রুত ত্রাণ বিতরণ ও টেকসই জীবিকার সুযোগ সৃষ্টি করে সমাজে তাদের মর্যাদা ফিরিয়ে আনা।', 'group' => 'about', 'type' => 'textarea'],
            ['key' => 'vision', 'label' => 'Our Vision', 'value' => 'A just, compassionate society where every individual has equal opportunities to thrive with self-reliance, security, and human dignity.', 'value_bn' => 'একটি ন্যায়পরায়ণ ও সহানুভূতিশীল সমাজ, যেখানে প্রতিটি মানুষের স্বাবলম্বিতা, নিরাপত্তা ও মর্যাদার সাথে বাঁচার সমান সুযোগ থাকবে।', 'group' => 'about', 'type' => 'textarea'],
            ['key' => 'core_values', 'label' => 'Core Values', 'value' => 'Integrity, rigorous transparency, respect for human dignity, gender inclusion, and unwavering community ownership in every project we undertake.', 'value_bn' => 'সততা, কঠোর আর্থিক স্বচ্ছতা, মানবিক মর্যাদার প্রতি শ্রদ্ধা, নারীর ক্ষমতায়ন এবং প্রতিটি প্রকল্পে স্থানীয় মানুষের সক্রিয় অংশীদারিত্ব।', 'group' => 'about', 'type' => 'textarea'],
            ['key' => 'about_milestones_title', 'label' => 'About Milestones Card Title', 'value' => 'Key Milestones at a Glance', 'value_bn' => 'এক নজরে আমাদের মাইলফলক', 'group' => 'about', 'type' => 'text'],
            ['key' => 'about_milestone_1', 'label' => 'About Milestone 1 (Use "—" to separate bold title)', 'value' => '48 Completed & Active Projects — targeting rural education, water safety, and maternal health.', 'value_bn' => '৪৮ সম্পন্ন ও চলমান প্রকল্প — যা গ্রামীণ শিক্ষা, নিরাপদ পানি ও মা-শিশুর স্বাস্থ্যের উন্নয়নে নিবেদিত।', 'group' => 'about', 'type' => 'textarea'],
            ['key' => 'about_milestone_2', 'label' => 'About Milestone 2 (Use "—" to separate bold title)', 'value' => '35,000+ Verified Beneficiaries — directly supported through transparent aid channels.', 'value_bn' => '৩৫,০০০+ যাচাইকৃত সুবিধাভোগী — যারা সরাসরি ও স্বচ্ছ প্রক্রিয়ায় সেবা গ্রহণ করেছেন।', 'group' => 'about', 'type' => 'textarea'],
            ['key' => 'about_milestone_3', 'label' => 'About Milestone 3 (Use "—" to separate bold title)', 'value' => '14 Districts Reached — across Bangladesh with grassroots volunteer networks.', 'value_bn' => '১৪ আওতাভুক্ত জেলা — সারাদেশে তৃণমূল স্বেচ্ছাসেবী নেটওয়ার্কের মাধ্যমে।', 'group' => 'about', 'type' => 'textarea'],
            ['key' => 'about_milestone_4', 'label' => 'About Milestone 4 (Use "—" to separate bold title)', 'value' => '100% Accountable Record-keeping — with verified receipts and field audit logs.', 'value_bn' => '১০০% স্বচ্ছ ও দায়িত্বশীল হিসাবরক্ষণ — যাচাইকৃত রশিদ ও মাঠপর্যায়ের নিরীক্ষা প্রতিবেদন সহ।', 'group' => 'about', 'type' => 'textarea'],
            ['key' => 'about_pillars_title', 'label' => 'About Pillars Section Heading', 'value' => 'Key Pillars of Action', 'value_bn' => 'কর্মপরিকল্পনার মূল স্তম্ভসমূহ', 'group' => 'about', 'type' => 'text'],
            ['key' => 'about_pillar_1', 'label' => 'About Pillar 1 (Use "—" to separate title & description)', 'value' => 'Education & Digital Literacy — Modernizing rural classrooms, solar power integration, and merit-based secondary scholarships.', 'value_bn' => 'শিক্ষা ও ডিজিটাল সাক্ষরতা — গ্রামীণ শ্রেণিকক্ষ আধুনিকায়ন, সৌরবিদ্যুৎ সংযোগ এবং মেধাবী মাধ্যমিক শিক্ষার্থীদের শিক্ষাবৃত্তি।', 'group' => 'about', 'type' => 'textarea'],
            ['key' => 'about_pillar_2', 'label' => 'About Pillar 2 (Use "—" to separate title & description)', 'value' => 'Healthcare & Hygiene — Mobile diagnostic camps, free doctor visits, maternal healthcare counseling, and clean drinking water tubewells.', 'value_bn' => 'স্বাস্থ্যসেবা ও পরিচ্ছন্নতা — ভ্রাম্যমাণ ডায়াগনস্টিক ক্যাম্প, বিনামূল্যে চিকিৎসা সেবা, মাতৃত্বকালীন স্বাস্থ্য সচেতনতা ও নিরাপদ পানির নলকূপ।', 'group' => 'about', 'type' => 'textarea'],
            ['key' => 'about_pillar_3', 'label' => 'About Pillar 3 (Use "—" to separate title & description)', 'value' => 'Disaster & Winter Relief — Rapid emergency distribution of dry rations, water purifiers, shelter kits, and winter thermal clothing.', 'value_bn' => 'দুর্যোগ ও শীতবস্ত্র বিতরণ — জরুরি শুকনো খাবার বিতরণ, পানি বিশুদ্ধকরণ কিট, অস্থায়ী আশ্রয় সামগ্রী ও শীতকালে কম্বল বিতরণ।', 'group' => 'about', 'type' => 'textarea'],
            ['key' => 'about_pillar_4', 'label' => 'About Pillar 4 (Use "—" to separate title & description)', 'value' => 'Livelihood & Skills — Tailoring and vocational trade boot camps equipping widows and low-income families with tools to earn independently.', 'value_bn' => 'জীবিকা ও দক্ষতা উন্নয়ন — বিধবা ও অসচ্ছল পরিবারের সদস্যদের সেলাই ও কারিগরি প্রশিক্ষণ দিয়ে স্বাবলম্বী করা।', 'group' => 'about', 'type' => 'textarea'],
            ['key' => 'about_cta_title', 'label' => 'About CTA Banner Title', 'value' => 'Partner with Abhedya Foundation', 'value_bn' => 'অভেদ্য ফাউন্ডেশনের সাথে যুক্ত হোন', 'group' => 'about', 'type' => 'text'],
            ['key' => 'about_cta_description', 'label' => 'About CTA Banner Description', 'value' => 'Whether you want to sponsor an educational project, volunteer your professional skills, or support emergency relief, your involvement creates lasting change.', 'value_bn' => 'আপনি শিক্ষার কোনো প্রকল্পে অর্থায়ন করতে চান, স্বেচ্ছাসেবী হতে চান কিংবা জরুরি ত্রাণে অংশ নিতে চান—আপনার প্রতিটি উদ্যোগই স্থায়ী পরিবর্তন এনে দেয়।', 'group' => 'about', 'type' => 'textarea'],

            // Page Banners
            ['key' => 'projects_banner_title', 'label' => 'Projects Page Banner Title', 'value' => 'Projects & Activities', 'value_bn' => 'প্রকল্প ও কার্যক্রম', 'group' => 'banners', 'type' => 'text'],
            ['key' => 'projects_banner_subtitle', 'label' => 'Projects Page Banner Subtitle', 'value' => 'Explore our ground initiatives designed to create sustainable, long-term impact across vulnerable and remote rural areas.', 'value_bn' => 'প্রত্যন্ত ও সুবিধাবঞ্চিত অঞ্চলে দীর্ঘমেয়াদী এবং টেকসই উন্নয়নের লক্ষ্যে আমাদের তৃণমূল পর্যায়ের কার্যক্রমগুলো জানুন।', 'group' => 'banners', 'type' => 'textarea'],
            ['key' => 'campaigns_banner_title', 'label' => 'Campaigns Page Banner Title', 'value' => 'Fundraising Campaigns', 'value_bn' => 'তহবিল সংগ্রহ ক্যাম্পেইন', 'group' => 'banners', 'type' => 'text'],
            ['key' => 'campaigns_banner_subtitle', 'label' => 'Campaigns Page Banner Subtitle', 'value' => '100% verified donation accounting. Track real-time verified fundraising progress directly tied to field operations and emergency responses.', 'value_bn' => '১০০% যাচাইকৃত অনুদানের স্বচ্ছ হিসাব। মাঠপর্যায়ের কার্যক্রম ও জরুরি সেবার সাথে সরাসরি যুক্ত অনুদানের অগ্রগতি পর্যবেক্ষণ করুন।', 'group' => 'banners', 'type' => 'textarea'],
            ['key' => 'blog_banner_title', 'label' => 'News & Blog Page Banner Title', 'value' => 'News & Foundation Updates', 'value_bn' => 'সংবাদ ও ফাউন্ডেশন আপডেট', 'group' => 'banners', 'type' => 'text'],
            ['key' => 'blog_banner_subtitle', 'label' => 'News & Blog Page Banner Subtitle', 'value' => 'Insights from the ground: how your support creates lasting educational and humanitarian impact across Bangladesh.', 'value_bn' => 'মাঠপর্যায়ের বাস্তব চিত্র: কীভাবে আপনার অনুদান দেশজুড়ে শিক্ষা ও মানবিক ক্ষেত্রে টেকসই প্রভাব রাখছে।', 'group' => 'banners', 'type' => 'textarea'],
            ['key' => 'gallery_banner_title', 'label' => 'Gallery Page Banner Title', 'value' => 'Photo Gallery', 'value_bn' => 'ফটোগ্যালারি', 'group' => 'banners', 'type' => 'text'],
            ['key' => 'gallery_banner_subtitle', 'label' => 'Gallery Page Banner Subtitle', 'value' => 'Witness authentic moments of courage, education, and humanitarian relief across Bangladesh.', 'value_bn' => 'সারাদেশে শিক্ষা, স্বাস্থ্যসেবা ও মানবিক সহায়তার বাস্তব মুহূর্তগুলোর সাক্ষী হোন।', 'group' => 'banners', 'type' => 'textarea'],
            ['key' => 'donate_banner_title', 'label' => 'Donate Page Banner Title', 'value' => 'Donate to Abhedya Foundation', 'value_bn' => 'অভেদ্য ফাউন্ডেশনে অনুদান দিন', 'group' => 'banners', 'type' => 'text'],
            ['key' => 'donate_banner_subtitle', 'label' => 'Donate Page Banner Subtitle', 'value' => 'Transparent, accountable humanitarian aid. Every contribution empowers rural education, delivers life-saving flood relief, and sustains emergency healthcare.', 'value_bn' => 'স্বচ্ছ ও জবাবদিহিতামূলক মানবিক সাহায্য। আপনার প্রতিটি অনুদান গ্রামীণ শিক্ষা, বন্যা মোকাবিলা ও চিকিৎসাসেবায় সরাসরি ভূমিকা রাখে।', 'group' => 'banners', 'type' => 'textarea'],
            ['key' => 'contact_banner_title', 'label' => 'Contact Page Banner Title', 'value' => 'Contact Abhedya Foundation', 'value_bn' => 'অভেদ্য ফাউন্ডেশনের সাথে যোগাযোগ', 'group' => 'banners', 'type' => 'text'],
            ['key' => 'contact_banner_subtitle', 'label' => 'Contact Page Banner Subtitle', 'value' => 'Have questions regarding our ongoing campaigns, volunteer partnerships, or organizational donations? Our team is ready to assist you.', 'value_bn' => 'আমাদের ক্যাম্পেইন, স্বেচ্ছাসেবা বা অনুদান সংক্রান্ত যেকোনো তথ্যের জন্য আমাদের টিম সার্বক্ষণিক সহায়তায় প্রস্তুত।', 'group' => 'banners', 'type' => 'textarea'],

            // Contact Information
            ['key' => 'contact_email', 'label' => 'Official Email', 'value' => 'info@abhedyafoundation.org', 'group' => 'contact', 'type' => 'text'],
            ['key' => 'contact_phone', 'label' => 'Contact Telephone', 'value' => '+880 1518-913960', 'group' => 'contact', 'type' => 'text'],
            ['key' => 'contact_address', 'label' => 'Office Address', 'value' => 'House 1, Road 3, Block C, Section 10, Mirpur, Dhaka-1216, Bangladesh', 'group' => 'contact', 'type' => 'textarea'],

            // Social Links
            ['key' => 'social_facebook', 'label' => 'Facebook URL', 'value' => 'https://facebook.com/abhedyafoundation', 'group' => 'social', 'type' => 'text'],
            ['key' => 'social_twitter', 'label' => 'Twitter/X URL', 'value' => 'https://twitter.com/abhedya_bd', 'group' => 'social', 'type' => 'text'],
            ['key' => 'social_linkedin', 'label' => 'LinkedIn URL', 'value' => 'https://linkedin.com/company/abhedyafoundation', 'group' => 'social', 'type' => 'text'],
            ['key' => 'social_youtube', 'label' => 'YouTube Channel', 'value' => 'https://youtube.com/@abhedyafoundation', 'group' => 'social', 'type' => 'text'],

            // Donation Instructions
            ['key' => 'donation_bkash_number', 'label' => 'bKash Merchant/Personal Number', 'value' => '01518913960', 'group' => 'donation', 'type' => 'text'],
            ['key' => 'donation_nagad_number', 'label' => 'Nagad Number', 'value' => '01518913960', 'group' => 'donation', 'type' => 'text'],
            ['key' => 'donation_rocket_number', 'label' => 'Rocket Number', 'value' => '01518913960', 'group' => 'donation', 'type' => 'text'],
            ['key' => 'donation_bank_details', 'label' => 'Bank Transfer Details', 'value' => "Bank Name: BRAC Bank PLC\r\nAccount Name: ABHEDYA FOUNDATION\r\nAccount No: 1054859470001\r\nBranch: MOHAKHALI BRANCH\r\nRouting No: 060261384", 'group' => 'donation', 'type' => 'textarea'],
            ['key' => 'donation_guidelines', 'label' => 'Donor Instructions', 'value' => 'After completing your transfer via bKash, Nagad, Rocket, or Bank, please submit your transaction details below. Our team verifies every record before marking donations confirmed.', 'group' => 'donation', 'type' => 'textarea'],
            ['key' => 'donation_bkash_steps', 'label' => 'bKash Payment Steps (One step per line)', 'value' => "Open your bKash App or dial *247#.\nSelect Send Money or Make Payment.\nEnter the foundation number above and your contribution amount.\nUse your name or campaign name as the Reference.\nSave the Transaction ID (TrxID) from the confirmation SMS to complete the report form below.", 'value_bn' => "আপনার বিকাশ অ্যাপ খুলুন অথবা *২৪৭# ডায়াল করুন।\nSend Money অথবা Make Payment নির্বাচন করুন।\nউপরের ফাউন্ডেশন নম্বর এবং আপনার অনুদানের পরিমাণ লিখুন।\nরেফারেন্সে আপনার নাম বা ক্যাম্পেইনের নাম লিখুন।\nকনফার্মেশন এসএমএস থেকে ট্রানজেকশন আইডি (TrxID) সংরক্ষণ করে নিচের ফর্মে জমা দিন।", 'group' => 'donation', 'type' => 'textarea'],
            ['key' => 'donation_nagad_steps', 'label' => 'Nagad Payment Steps (One step per line)', 'value' => "Open your Nagad App or dial *167#.\nSelect Send Money.\nEnter the number above and your amount.\nSave the generated Transaction ID for the verification form.", 'value_bn' => "আপনার নগদ অ্যাপ খুলুন অথবা *১৬৭# ডায়াল করুন।\nSend Money নির্বাচন করুন।\nউপরের নম্বর এবং আপনার অনুদানের পরিমাণ লিখুন।\nউৎপন্ন ট্রানজেকশন আইডিটি সংরক্ষণ করে ভেরিফিকেশন ফর্মে জমা দিন।", 'group' => 'donation', 'type' => 'textarea'],
            ['key' => 'donation_rocket_steps', 'label' => 'Rocket Payment Steps (Optional - One step per line)', 'value' => '', 'value_bn' => '', 'group' => 'donation', 'type' => 'textarea'],
        ];

        foreach ($settings as $setting) {
            SiteSetting::updateOrCreate(['key' => $setting['key']], $setting);
        }

        // 2. Categories
        $categoriesData = [
            ['name' => 'Education & Literacy', 'description' => 'Programs fostering child education, digital learning, and scholarship stipends.'],
            ['name' => 'Community Healthcare', 'description' => 'Free medical camps, eye screening clinics, and medicine distributions.'],
            ['name' => 'Emergency Relief', 'description' => 'Disaster response, winter clothing distribution, and flood assistance.'],
            ['name' => 'Sustainable Livelihoods', 'description' => 'Vocational training, women empowerment, and small enterprise micro-grants.'],
        ];

        $categories = [];
        foreach ($categoriesData as $c) {
            $categories[$c['name']] = Category::firstOrCreate(
                ['slug' => Str::slug($c['name'])],
                ['name' => $c['name'], 'description' => $c['description']]
            );
        }

        // 3. Tags
        $tagsData = ['Scholarship', 'Flood Relief', 'Winter Drive', 'Free Clinic', 'Women in Tech', 'Clean Water', 'Child Welfare'];
        $tags = [];
        foreach ($tagsData as $t) {
            $tags[$t] = Tag::firstOrCreate(['slug' => Str::slug($t)], ['name' => $t]);
        }

        // 4. Projects
        $projects = [
            [
                'title' => 'Shiksha Alo: Digital Classrooms for Rural Schools',
                'summary' => 'Equipping primary schools in remote riverine islands with solar power, tablets, and interactive multimedia curricula.',
                'description' => 'The Shiksha Alo initiative transforms under-resourced rural schools by introducing solar-powered smart class kits, digital projectors, and curated Bangla digital learning content. Over the past academic year, the program has brought modern education to 1,200 students across 6 remote schools, bridging the digital divide.',
                'status' => 'ongoing',
                'location' => 'Kurigram & Gaibandha Districts',
                'start_date' => '2024-03-01',
                'end_date' => null,
                'is_published' => true,
                'is_featured' => true,
            ],
            [
                'title' => 'Niramoy: Mobile Primary Health Clinics',
                'summary' => 'Delivering doorstep primary medical examinations, maternal healthcare, and free prescribed medicines.',
                'description' => 'Our medical team travels monthly across coastal and isolated villages where formal medical centres are hours away. Each clinic provides vital checkups, blood sugar & pressure diagnostics, child nutrition counseling, and maternal wellness kits.',
                'status' => 'ongoing',
                'location' => 'Satkhira & Khulna Coastal Belt',
                'start_date' => '2023-11-15',
                'end_date' => null,
                'is_published' => true,
                'is_featured' => true,
            ],
            [
                'title' => 'Clean Water Wells & Sanitation Hubs',
                'summary' => 'Installing deep tubewells and hygienic sanitation blocks in arsenic-affected villages.',
                'description' => 'Safe drinking water remains an acute challenge in salinity and arsenic-prone regions. Abhedya Foundation constructed 24 deep arsenic-free tubewells and sanitary facilities serving over 6,000 villagers daily, drastically curbing waterborne diseases.',
                'status' => 'completed',
                'location' => 'Bagerhat & Chandpur',
                'start_date' => '2023-01-10',
                'end_date' => '2024-02-28',
                'is_published' => true,
                'is_featured' => false,
            ],
            [
                'title' => 'Prerona: Vocational Tailoring & Micro-Grants for Widows',
                'summary' => 'Equipping marginalized women with sewing machines and entrepreneurial skills to ensure dignified income.',
                'description' => 'Through an intensive 6-week tailoring and financial literacy boot camp, 80 women received sewing machinery and startup fabric kits. Graduates now generate stable household income through local garment repairs and school uniform orders.',
                'status' => 'completed',
                'location' => 'Bogura & Sirajganj',
                'start_date' => '2023-06-01',
                'end_date' => '2023-12-15',
                'is_published' => true,
                'is_featured' => false,
            ],
        ];

        foreach ($projects as $proj) {
            Project::firstOrCreate(
                ['slug' => Str::slug($proj['title'])],
                array_merge($proj, ['slug' => Str::slug($proj['title'])])
            );
        }

        // 5. Campaigns
        $campaignsData = [
            [
                'title' => 'Emergency Monsoon Flood Relief 2026',
                'short_description' => 'Providing life-saving dry food, drinking water purifiers, and emergency shelter kits to displaced flood survivors.',
                'description' => 'Severe flooding in northeastern Bangladesh has inundated hundreds of homesteads, leaving thousands stranded without access to safe drinking water, dry rations, or sanitation. Abhedya Foundation rescue teams are deploying survival packs containing rice, lentils, oil, oral rehydration salts, water purification tablets, and emergency tarpaulins.',
                'target_amount' => 500000.00,
                'start_date' => '2026-08-01',
                'end_date' => '2026-11-30',
                'status' => 'active',
                'is_featured' => true,
                'is_published' => true,
            ],
            [
                'title' => 'Winter Warmth: Blankets & Thermal Clothing for Elders',
                'short_description' => 'Distributing heavy thermal blankets and woolens to vulnerable elderly villagers and infants in northern districts.',
                'description' => 'During peak winter, cold waves severely threaten destitute families in northern rural areas. This campaign aims to distribute 2,500 heavy-grade thermal blankets and sweaters to elderly individuals and street children living below the poverty line.',
                'target_amount' => 350000.00,
                'start_date' => '2026-10-01',
                'end_date' => '2027-01-31',
                'status' => 'active',
                'is_featured' => true,
                'is_published' => true,
            ],
            [
                'title' => 'Annual Secondary School Scholarship Fund',
                'short_description' => 'Funding tuition fees, books, and uniforms for 150 meritorious underprivileged secondary students.',
                'description' => 'Financial distress forces countless bright pupils to drop out before completing their Secondary School Certificate. This scholarship fund covers annual tuition, uniforms, textbooks, and examination registrations, keeping dreams alive.',
                'target_amount' => 600000.00,
                'start_date' => '2025-01-01',
                'end_date' => '2025-12-31',
                'status' => 'completed',
                'is_featured' => false,
                'is_published' => true,
            ],
        ];

        $campaigns = [];
        foreach ($campaignsData as $c) {
            $campaigns[] = Campaign::firstOrCreate(
                ['slug' => Str::slug($c['title'])],
                array_merge($c, ['slug' => Str::slug($c['title'])])
            );
        }

        // Campaign Updates
        if (! empty($campaigns[0])) {
            CampaignUpdate::firstOrCreate(
                ['title' => 'First Batch of 400 Survival Food Packs Distributed in Sylhet'],
                [
                    'campaign_id' => $campaigns[0]->id,
                    'content' => 'Our volunteer volunteers reached 3 remote unions yesterday by boat, successfully delivering essential dry rations, clean drinking water cans, and water purification tablets directly to 400 families stranded at temporary flood shelters.',
                    'published_at' => now()->subDays(5),
                ]
            );
        }

        // 6. Verified and Pending Donations (Real calculation proof)
        $donations = [
            [
                'campaign_id' => $campaigns[0]->id,
                'donor_name' => 'Mohammad Rahat Hasan',
                'donor_email' => 'rahat.hasan@example.com',
                'donor_phone' => '01711223344',
                'amount' => 15000.00,
                'payment_method' => 'bkash',
                'transaction_id' => 'BKS9X84A12',
                'status' => 'verified',
                'verified_by' => $admin?->id,
                'verified_at' => now()->subDays(3),
                'notes' => 'Verified with bKash statement matching reference.',
            ],
            [
                'campaign_id' => $campaigns[0]->id,
                'donor_name' => 'Farhana Akter',
                'donor_email' => 'farhana.akter@example.com',
                'donor_phone' => '01822334455',
                'amount' => 25000.00,
                'payment_method' => 'nagad',
                'transaction_id' => 'NGD7736BB4',
                'status' => 'verified',
                'verified_by' => $admin?->id,
                'verified_at' => now()->subDays(2),
                'notes' => 'Verified through Nagad merchant terminal.',
            ],
            [
                'campaign_id' => $campaigns[0]->id,
                'donor_name' => 'Anonymous Supporter',
                'donor_email' => null,
                'donor_phone' => '01933445566',
                'amount' => 5000.00,
                'payment_method' => 'rocket',
                'transaction_id' => 'RCK4920811',
                'status' => 'pending',
                'verified_by' => null,
                'verified_at' => null,
                'notes' => 'Awaiting statement reconciliation.',
            ],
            [
                'campaign_id' => $campaigns[1]->id,
                'donor_name' => 'Syed Kamrul Islam',
                'donor_email' => 'kamrul.islam@example.com',
                'donor_phone' => '01655667788',
                'amount' => 50000.00,
                'payment_method' => 'bank_transfer',
                'transaction_id' => 'DBBL-TRF-98231',
                'status' => 'verified',
                'verified_by' => $admin?->id,
                'verified_at' => now()->subDay(),
                'notes' => 'Verified on bank account statement.',
            ],
            [
                'campaign_id' => null, // General Foundation Fund
                'donor_name' => 'Dr. Nusrat Jahan',
                'donor_email' => 'nusrat.jahan@example.com',
                'donor_phone' => '01799887766',
                'amount' => 10000.00,
                'payment_method' => 'bkash',
                'transaction_id' => 'BKS39102FF',
                'status' => 'verified',
                'verified_by' => $admin?->id,
                'verified_at' => now()->subHours(12),
                'notes' => 'General charity donation confirmed.',
            ],
        ];

        foreach ($donations as $don) {
            Donation::firstOrCreate(
                ['transaction_id' => $don['transaction_id']],
                $don
            );
        }

        // 7. Posts (Blog & News)
        $postsData = [
            [
                'title' => 'How Community-Led Education Builds Lasting Social Change',
                'category_id' => $categories['Education & Literacy']->id,
                'summary' => 'An in-depth look at our river island digital learning initiative and how parental involvement transformed student attendance.',
                'content' => "Quality education is the cornerstone of generational mobility. In rural chars (river islands), high school drop-out rates frequently stemmed from inaccessible learning resources and seasonal flooding. \n\nBy engaging local village elders, establishing solar electricity setups, and introducing interactive visual teaching aids, Abhedya Foundation helped foster an inclusive classroom climate where attendance has risen by 42% over twelve months.\n\nInvesting in rural young minds isn't charity; it is the most prudent national investment we can ever make.",
                'is_published' => true,
                'is_featured' => true,
                'published_at' => now()->subDays(7),
            ],
            [
                'title' => 'Responding to the Monsoon Crisis: Voices from the Frontlines',
                'category_id' => $categories['Emergency Relief']->id,
                'summary' => 'Field notes from our emergency disaster relief response team in flooded northeastern villages.',
                'content' => "When heavy runoff overwhelmed the local embankment, over 14 villages woke up submerged under chest-high floodwater. Roads turned into rushing streams, cutting off local food reserves. \n\nOur field coordinators, equipped with community engine boats, worked 18-hour shifts packaging and delivering non-perishable food kits, baby essentials, and chlorine purification tablets. \n\nThanks to transparent community donations, every single taka raised translates directly into life-sustaining aid on the ground.",
                'is_published' => true,
                'is_featured' => true,
                'published_at' => now()->subDays(3),
            ],
            [
                'title' => 'Preventative Healthcare: Why Periodic Village Clinics Matter',
                'category_id' => $categories['Community Healthcare']->id,
                'summary' => 'Preventing chronic ailments before they become life-threatening emergencies through mobile diagnostic camps.',
                'content' => "In remote regions, simple conditions like uncontrolled hypertension or undetected type-2 diabetes routinely evolve into debilitating strokes and kidney failure simply due to a lack of routine testing.\n\nOur Niramoy Mobile Clinics deliver point-of-care diagnostics, prescription medicine, and dietary health literacy directly to villagers' doorsteps, proving that preventative primary healthcare saves both lives and catastrophic medical debt.",
                'is_published' => true,
                'is_featured' => false,
                'published_at' => now()->subDays(12),
            ],
        ];

        foreach ($postsData as $p) {
            $post = Post::firstOrCreate(
                ['slug' => Str::slug($p['title'])],
                array_merge($p, [
                    'slug' => Str::slug($p['title']),
                    'user_id' => $admin?->id,
                ])
            );
            $post->tags()->sync([$tags['Scholarship']->id, $tags['Child Welfare']->id]);
        }

        // 8. Gallery Albums & Images
        $album1 = GalleryAlbum::firstOrCreate(
            ['slug' => 'rural-digital-classrooms'],
            [
                'title' => 'Rural Digital Classrooms in Action',
                'description' => 'Joyful moments of children exploring interactive educational lessons across riverine schools.',
                'order' => 1,
                'is_published' => true,
            ]
        );

        $album2 = GalleryAlbum::firstOrCreate(
            ['slug' => 'flood-relief-distribution-2026'],
            [
                'title' => 'Flood Relief Distribution 2026',
                'description' => 'Emergency response volunteer teams distributing food and clean water in flooded communities.',
                'order' => 2,
                'is_published' => true,
            ]
        );

        $albumImages = [
            [
                'gallery_album_id' => $album1->id,
                'title' => 'Students Engaging with Digital Lessons',
                'image' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1000&q=80',
                'caption' => 'Primary students gathered around interactive tablet lessons in Kurigram.',
                'order' => 1,
            ],
            [
                'gallery_album_id' => $album1->id,
                'title' => 'Solar Powered Class Setup',
                'image' => 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1000&q=80',
                'caption' => 'A refurbished classroom illuminated by sustainable solar energy.',
                'order' => 2,
            ],
            [
                'gallery_album_id' => $album2->id,
                'title' => 'Emergency Food Pack Distribution',
                'image' => 'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&w=1000&q=80',
                'caption' => 'Distributing essential food ration packets to families at high-ground relief centers.',
                'order' => 1,
            ],
            [
                'gallery_album_id' => $album2->id,
                'title' => 'Clean Water Canister Delivery',
                'image' => 'https://images.unsplash.com/photo-1542810634-71277d95dcbb?auto=format&fit=crop&w=1000&q=80',
                'caption' => 'Delivering potable water jugs and chlorine tablets via boat to stranded households.',
                'order' => 2,
            ],
        ];

        foreach ($albumImages as $img) {
            GalleryImage::firstOrCreate(
                ['title' => $img['title']],
                array_merge($img, ['is_published' => true])
            );
        }

        // 9. Contact Inquiries
        ContactMessage::firstOrCreate(
            ['email' => 'tariq.zaman@example.com'],
            [
                'name' => 'Tariq Zaman',
                'email' => 'tariq.zaman@example.com',
                'phone' => '+880 1712-345678',
                'subject' => 'Volunteering for upcoming winter cloth distribution',
                'message' => 'Hello Abhedya Foundation team, I am a university student in Dhaka and would love to join your upcoming winter blanket drive as a field volunteer. Please let me know how I can register.',
                'is_read' => false,
                'ip_address' => '127.0.0.1',
            ]
        );
    }
}
