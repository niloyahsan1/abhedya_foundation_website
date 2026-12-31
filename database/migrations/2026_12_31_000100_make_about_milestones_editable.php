<?php

use App\Models\SiteSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;

return new class extends Migration
{
    /**
     * Make the About page "Key Milestones at a Glance" heading and all 4 items fully editable.
     */
    public function up(): void
    {
        $milestoneSettings = [
            [
                'key' => 'about_milestones_title',
                'label' => 'About Milestones Card Title',
                'group' => 'about',
                'type' => 'text',
                'value' => 'Key Milestones at a Glance',
                'value_bn' => 'এক নজরে আমাদের মাইলফলক',
            ],
            [
                'key' => 'about_milestone_1',
                'label' => 'About Milestone 1 (Use "—" to separate bold title)',
                'group' => 'about',
                'type' => 'textarea',
                'value' => '48 Completed & Active Projects — targeting rural education, water safety, and maternal health.',
                'value_bn' => '৪৮ সম্পন্ন ও চলমান প্রকল্প — যা গ্রামীণ শিক্ষা, নিরাপদ পানি ও মা-শিশুর স্বাস্থ্যের উন্নয়নে নিবেদিত।',
            ],
            [
                'key' => 'about_milestone_2',
                'label' => 'About Milestone 2 (Use "—" to separate bold title)',
                'group' => 'about',
                'type' => 'textarea',
                'value' => '35,000+ Verified Beneficiaries — directly supported through transparent aid channels.',
                'value_bn' => '৩৫,০০০+ যাচাইকৃত সুবিধাভোগী — যারা সরাসরি ও স্বচ্ছ প্রক্রিয়ায় সেবা গ্রহণ করেছেন।',
            ],
            [
                'key' => 'about_milestone_3',
                'label' => 'About Milestone 3 (Use "—" to separate bold title)',
                'group' => 'about',
                'type' => 'textarea',
                'value' => '14 Districts Reached — across Bangladesh with grassroots volunteer networks.',
                'value_bn' => '১৪ আওতাভুক্ত জেলা — সারাদেশে তৃণমূল স্বেচ্ছাসেবী নেটওয়ার্কের মাধ্যমে।',
            ],
            [
                'key' => 'about_milestone_4',
                'label' => 'About Milestone 4 (Use "—" to separate bold title)',
                'group' => 'about',
                'type' => 'textarea',
                'value' => '100% Accountable Record-keeping — with verified receipts and field audit logs.',
                'value_bn' => '১০০% স্বচ্ছ ও দায়িত্বশীল হিসাবরক্ষণ — যাচাইকৃত রশিদ ও মাঠপর্যায়ের নিরীক্ষা প্রতিবেদন সহ।',
            ],
        ];

        foreach ($milestoneSettings as $setting) {
            SiteSetting::withoutEvents(function () use ($setting) {
                SiteSetting::firstOrCreate(
                    ['key' => $setting['key']],
                    $setting
                );
            });
            Cache::forget("site_setting_{$setting['key']}");
            Cache::forget("site_setting_{$setting['key']}_bn");
        }

        // Remove superseded number-only stat keys so admins don't see duplicate settings
        $oldKeys = ['stat_projects', 'stat_beneficiaries', 'stat_districts'];
        SiteSetting::whereIn('key', $oldKeys)->delete();
        foreach ($oldKeys as $key) {
            Cache::forget("site_setting_{$key}");
            Cache::forget("site_setting_{$key}_bn");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        SiteSetting::whereIn('key', [
            'about_milestones_title',
            'about_milestone_1',
            'about_milestone_2',
            'about_milestone_3',
            'about_milestone_4',
        ])->delete();
    }
};
