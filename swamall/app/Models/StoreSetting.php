<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

class StoreSetting
{
    public static function getsettings()
    {
        $rows = DB::select("SELECT setting_key, setting_value FROM store_settings");

        $settings = [];

        foreach ($rows as $row) {
            $settings[$row->setting_key] = $row->setting_value;
        }

        return $settings;
    }

    public static function savesettings(array $data, $group)
    {
        foreach ($data as $key => $value) {
            $exists = DB::selectOne(
                "SELECT id FROM store_settings WHERE setting_key = ? LIMIT 1",
                [$key]
            );

            if ($exists) {
                DB::update(
                    "UPDATE store_settings
                     SET setting_value = ?, setting_group = ?, updated_at = NOW()
                     WHERE setting_key = ?",
                    [$value, $group, $key]
                );
            } else {
                DB::insert(
                    "INSERT INTO store_settings
                     (setting_key, setting_value, setting_group, created_at, updated_at)
                     VALUES (?, ?, ?, NOW(), NOW())",
                    [$key, $value, $group]
                );
            }
        }

        return true;
    }

    public static function getoperatinghours()
    {
        return DB::select("
            SELECT *
            FROM operating_hours
            ORDER BY day_of_week ASC
        ");
    }

    public static function saveoperatinghours(array $hours)
    {
        foreach ($hours as $day => $data) {
            $exists = DB::selectOne(
                "SELECT id FROM operating_hours WHERE day_of_week = ? LIMIT 1",
                [$day]
            );

            $isOpen = !empty($data['is_open']) ? 1 : 0;
            $openTime = $isOpen ? ($data['open_time'] ?? null) : null;
            $closeTime = $isOpen ? ($data['close_time'] ?? null) : null;

            if ($exists) {
                DB::update("
                    UPDATE operating_hours
                    SET is_open = ?, open_time = ?, close_time = ?, updated_at = NOW()
                    WHERE day_of_week = ?
                ", [$isOpen, $openTime, $closeTime, $day]);
            } else {
                DB::insert("
                    INSERT INTO operating_hours
                    (day_of_week, is_open, open_time, close_time, created_at, updated_at)
                    VALUES (?, ?, ?, ?, NOW(), NOW())
                ", [$day, $isOpen, $openTime, $closeTime]);
            }
        }

        return true;
    }

    public static function getactivitylogs($limit = 20, $offset = 0)
    {
        return DB::select("
            SELECT
                l.*,
                u.name AS admin_name
            FROM admin_activity_logs l
            LEFT JOIN users u ON u.id = l.user_id
            ORDER BY l.created_at DESC, l.id DESC
            LIMIT ? OFFSET ?
        ", [(int) $limit, (int) $offset]);
    }

    public static function countactivitylogs()
    {
        $result = DB::selectOne(
            "SELECT COUNT(*) AS total FROM admin_activity_logs"
        );

        return (int) $result->total;
    }

    public static function insertactivitylog($userId, $action, $module, $description)
    {
        return DB::insert("
            INSERT INTO admin_activity_logs
            (user_id, action, module, description, ip_address, user_agent, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())
        ", [
            $userId,
            $action,
            $module,
            $description,
            request()->ip(),
            substr((string) request()->userAgent(), 0, 1000)
        ]);
    }
}
