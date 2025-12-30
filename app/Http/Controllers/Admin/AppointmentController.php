<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    /**
     * Display a listing of appointments.
     */
    public function index(Request $request)
    {
        $query = Appointment::with(['client', 'staff.user', 'service']);

        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        if ($request->has('date')) {
            $query->whereDate('appointment_time', $request->date);
        }

        $appointments = $query->latest()->paginate(10);

        return view('admin.appointments.index', compact('appointments'));
    }

    /**
     * Update status.
     */
    public function update(Request $request, Appointment $appointment)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled',
        ]);

        $appointment->update(['status' => $request->status]);

        return back()->with('success', 'Appointment status updated.');
    }

    /**
     * Delete appointment.
     */
    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return back()->with('success', 'Appointment deleted.');
    }

    /**
     * Show Calendar View.
     */
    public function calendar()
    {
        return view('admin.appointments.calendar');
    }

    /**
     * JSON for FullCalendar.
     */
    public function events()
    {
        $appointments = Appointment::with(['client', 'service', 'staff.user'])->get();

        $events = $appointments->map(function ($app) {
            $end = \Carbon\Carbon::parse($app->appointment_time)->addMinutes($app->service->duration_minutes);
            
            $color = '#3788d8'; // Default blue
            if ($app->status === 'confirmed') $color = '#10b981'; // Green
            if ($app->status === 'cancelled') $color = '#ef4444'; // Red
            if ($app->status === 'completed') $color = '#6b7280'; // Gray

            return [
                'id' => $app->id,
                'title' => ($app->client->name ?? 'Unknown') . ' - ' . ($app->service->name ?? 'Unknown'),
                'start' => $app->appointment_time,
                'end' => $end->toDateTimeString(),
                'color' => $color,
                'extendedProps' => [
                    'staff' => $app->staff->user->name ?? 'Any',
                    'status' => $app->status
                ]
            ];
        });

        return response()->json($events);
    }
}
