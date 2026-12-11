<?php
/**
 * LankaTravel - Role Based Access Control
 */

declare(strict_types=1);

/**
 * Permission matrix
 */
function getPermissions(): array
{
    return [
        'super_admin' => [
            'manage_users', 'manage_drivers', 'manage_owners', 'manage_companies',
            'manage_vehicles', 'approve_vehicles', 'manage_routes', 'manage_schedules',
            'manage_bookings', 'manage_complaints',
            'view_analytics', 'manage_settings', 'view_all_data', 'manage_offers',
        ],
        'company_admin' => [
            'manage_company_vehicles', 'manage_company_staff', 'manage_company_schedules',
            'view_company_bookings', 'view_company_reports', 'manage_company_routes',
        ],
        'owner' => [
            'add_vehicle', 'manage_own_vehicles', 'manage_own_drivers', 'manage_own_routes',
            'manage_own_schedules', 'view_own_bookings',
        ],
        'driver' => [
            'view_assigned_trips', 'view_passenger_list',
            'start_stop_trip', 'update_own_profile',
        ],
        'passenger' => [
            'search_vehicles', 'book_tickets', 'select_seats',
            'view_own_bookings', 'cancel_booking', 'download_ticket',
            'write_review', 'update_own_profile', 'view_notifications',
        ],
    ];
}

/**
 * Check if current user has a permission
 */
function can(string $permission): bool
{
    $role = currentRole();
    if (!$role) return false;

    $permissions = getPermissions();
    return in_array($permission, $permissions[$role] ?? [], true);
}

/**
 * Require a permission or abort
 */
function requirePermission(string $permission): void
{
    if (!can($permission)) {
        if (isAjax()) {
            jsonResponse(['success' => false, 'message' => 'Permission denied.'], 403);
        }
        setFlash('error', 'You do not have permission to perform this action.');
        redirect(getDashboardUrl(currentRole()));
    }
}
