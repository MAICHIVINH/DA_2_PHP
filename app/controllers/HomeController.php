<?php
// app/controllers/HomeController.php

namespace App\Controllers;

use App\Core\Auth;
use App\Models\Room;
use App\Models\Device;
use App\Models\Booking;
use App\Models\Incident;

class HomeController
{
    public function index()
    {
        Auth::requireRole(['admin', 'technician', 'lecturer', 'student']);

        $user = [
            'full_name' => $_SESSION['user_name'] ?? 'Người dùng',
            'username'  => $_SESSION['username'] ?? $_SESSION['user_name'] ?? 'user',
            'role'      => $_SESSION['role'] ?? 'guest'
        ];

        $role = $_SESSION['role'];

        $totalDevices = Device::count();

        if (in_array($role, ['admin', 'lecturer'])) {
            $totalRooms        = Room::count();
            $totalBookings     = Booking::countAll();
            $pendingBookings   = Booking::countByStatus('pending');
            $approvedBookings  = Booking::countByStatus('approved');
            $rejectedBookings  = Booking::countByStatus('rejected');
        }

        if ($role === 'student') {
            $myBookings  = Booking::countByUser($_SESSION['user_id']);
            $myPending   = Booking::countByUserAndStatus($_SESSION['user_id'], 'pending');
            $myApproved  = Booking::countByUserAndStatus($_SESSION['user_id'], 'approved');
        }

        if (in_array($role, ['admin', 'technician'])) {
            $totalIncidents       = Incident::countAll();
            $newIncidents         = Incident::countByStatus('new');
            $inProgressIncidents  = Incident::countByStatus('in_progress');
            $resolvedIncidents    = Incident::countByStatus('resolved');

            if ($role === 'technician') {
                $myAssignedIncidents  = Incident::countByTechnician($_SESSION['user_id']);
                $myResolvedIncidents  = Incident::countResolvedByTechnician($_SESSION['user_id']);
            }
        }

        view('dashboard/index', [
            'user'                  => $user,
            'role'                  => $role,

            // Admin & Lecturer
            'totalRooms'            => $totalRooms ?? null,
            'totalBookings'         => $totalBookings ?? null,
            'pendingBookings'       => $pendingBookings ?? null,
            'approvedBookings'      => $approvedBookings ?? null,
            'rejectedBookings'      => $rejectedBookings ?? null,

            // Student
            'myBookings'            => $myBookings ?? null,
            'myPending'             => $myPending ?? null,
            'myApproved'            => $myApproved ?? null,

            // Technician
            'totalDevices'          => $totalDevices,
            'totalIncidents'        => $totalIncidents ?? null,
            'newIncidents'          => $newIncidents ?? null,
            'inProgressIncidents'   => $inProgressIncidents ?? null,
            'resolvedIncidents'     => $resolvedIncidents ?? null,
            'myAssignedIncidents'   => $myAssignedIncidents ?? null,
            'myResolvedIncidents'   => $myResolvedIncidents ?? null,
        ]);
    }
}
