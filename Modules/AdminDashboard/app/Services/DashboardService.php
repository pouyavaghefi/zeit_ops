<?php

namespace Modules\AdminDashboard\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardService
{
    public function getStatistics(): array
    {
        return [
            'users' => $this->countTable('users'),

            'pages' => $this->countTable('pages'),

            'posts' => $this->countTable('posts'),

            'visitors' => $this->countTable('website_visits'),

            'messages' => Schema::hasTable('contact_messages')
                ? DB::table('contact_messages')
                    ->whereNull('read_at')
                    ->count()
                : null,

            'media' => $this->countTable('media'),

            'menus' => $this->countTable('menu_items'),

            'footer_menus' => $this->countTable('footer_menu_items'),

            'admins' => $this->countTable('admins'),
        ];
    }

    private function countTable(string $table): ?int
    {
        if (! Schema::hasTable($table)) {
            return null;
        }

        return DB::table($table)->count();
    }

    public function getRecentMessages()
    {
        if (! Schema::hasTable('contact_messages')) {
            return collect();
        }

        return DB::table('contact_messages')
            ->latest('created_at')
            ->limit(5)
            ->get();
    }

    public function getPopularPages()
    {
        if (! Schema::hasTable('website_visits')) {
            return collect();
        }

        return DB::table('website_visits')
            ->select('path')
            ->selectRaw('COUNT(*) as visits')
            ->groupBy('path')
            ->orderByDesc('visits')
            ->limit(5)
            ->get();
    }

    public function getRecentActivity()
    {
        if (! Schema::hasTable('activity_logs')) {
            return collect();
        }

        return DB::table('activity_logs')
            ->latest('created_at')
            ->limit(10)
            ->get();
    }

    public function getTraffic(): array
    {
        $labels = [];
        $values = [];

        $visits = Schema::hasTable('website_visits')
            ? DB::table('website_visits')
                ->selectRaw('DATE(created_at) as visit_date')
                ->selectRaw('COUNT(*) as total')
                ->where('created_at', '>=', now()->subDays(6)->startOfDay())
                ->groupByRaw('DATE(created_at)')
                ->pluck('total', 'visit_date')
            : collect();

        for ($i = 6; $i >= 0; $i--) {

            $date = now()->subDays($i);

            $labels[] = $date->format('D');

            $values[] = (int) $visits->get(
                $date->format('Y-m-d'),
                0
            );
        }

        return [
            'labels' => $labels,
            'values' => $values,
        ];
    }
}
