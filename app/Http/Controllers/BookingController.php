<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Client;
use App\Models\Service;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    /**
     * Display the booking wizard.
     */
    public function index(Request $request)
    {
        $step = $request->session()->get('booking.step', 1);
        $data = $request->session()->get('booking.data', []);

        if ($step == 1) {
            $services = Service::all();
            return view('booking.index', compact('step', 'services', 'data'));
        }
        
        if ($step == 2) {
            // Get staff who perform this service
            // For now, assuming all staff can do all services or just getting all staff
            // Ideally: $staff = Staff::whereHas('services', ...)->get();
            $staff = Staff::with('user')->get();
            $service = Service::find($data['service_id']);
            return view('booking.index', compact('step', 'staff', 'service', 'data'));
        }

        if ($step == 3) {
            // Pick Date Time
            $staff = Staff::find($data['staff_id']);
            return view('booking.index', compact('step', 'staff', 'data'));
        }

        if ($step == 4) {
            // Details & Confirm
            $service = Service::find($data['service_id']);
            $staff = Staff::find($data['staff_id']);
            return view('booking.index', compact('step', 'service', 'staff', 'data'));
        }

        // Completion/Thank You (Step 5)
        return view('booking.success');
    }

    public function processStep1(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
        ]);

        $request->session()->put('booking.data.service_id', $validated['service_id']);
        $request->session()->put('booking.step', 2);

        return redirect()->route('booking.index');
    }

    public function processStep2(Request $request)
    {
        // Allow choosing 'any' staff? For now enforce specific staff
        $validated = $request->validate([
            'staff_id' => 'required|exists:staff,id',
        ]);

        $request->session()->put('booking.data.staff_id', $validated['staff_id']);
        $request->session()->put('booking.step', 3);

        return redirect()->route('booking.index');
    }

    public function processStep3(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required', // Needs better validation in real app
        ]);

        $appointment_time = $validated['date'] . ' ' . $validated['time'] . ':00';

        // Check availability (Basic)
        $isBooked = Appointment::where('staff_id', $request->session()->get('booking.data.staff_id'))
            ->where('appointment_time', $appointment_time)
            ->exists();

        if ($isBooked) {
             return back()->withErrors(['time' => 'This slot is already booked. Please choose another.']);
        }

        $request->session()->put('booking.data.appointment_time', $appointment_time);
        $request->session()->put('booking.step', 4);

        return redirect()->route('booking.index');
    }

    public function processStep4(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated, $request) {
            // Find or Create Client
            $client = Client::firstOrCreate(
                ['email' => $validated['email']],
                [
                    'name' => $validated['name'],
                    'phone' => $validated['phone'] ?? null,
                ]
            );

            $data = $request->session()->get('booking.data');

            Appointment::create([
                'user_id' => $client->id,
                'staff_id' => $data['staff_id'],
                'service_id' => $data['service_id'],
                'appointment_time' => $data['appointment_time'],
                'status' => 'pending',
                'notes' => 'Booked online',
            ]);
        });

        $request->session()->forget('booking');
        $request->session()->put('booking.step', 5);

        return redirect()->route('booking.index');
    }
    
    public function restart(Request $request) {
        $request->session()->forget('booking');
        return redirect()->route('booking.index');
    }
}
