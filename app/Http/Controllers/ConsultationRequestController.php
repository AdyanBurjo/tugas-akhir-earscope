<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ConsultationRequest;
use App\Models\Schedule;
use App\Models\Diagnosis;

class ConsultationRequestController extends Controller
{
    public function store(Request $request)
    {
        $patient = Auth::user()->patient;

        ConsultationRequest::create([
            'patient_id' => $patient->id,
            'doctor_id' => $request->doctor_id,
            'complaint' => $request->complaint,
        ]);
        return response()->json($patient);
    }
    public function index()
    {
        $doctor = Auth::user()->doctor;

        return ConsultationRequest::with(['patient_user'])
            ->where('doctor_id', $doctor->id)
            ->where('status', 'pending')
            ->get();
    }
    public function setSchedule(Request $request, $id)
    {
        $schedule = Schedule::create([
            'consultation_request_id' => $id,
            'scheduled_date' => $request->date,
            'scheduled_time' => $request->time,
        ]);

        ConsultationRequest::where('id', $id)
            ->update(['status' => 'scheduled']);

        return response()->json($schedule);
    }
    public function storeDiagnosis(Request $request, $id)
    {
        $diagnosis = Diagnosis::create([
            'consultation_request_id' => $id,
            'ai_result' => $request->ai_result,
            'doctor_result' => $request->doctor_result,
            'notes' => $request->notes,
        ]);

        return response()->json($diagnosis);
    }
    public function finalize($id)
    {
        $diagnosis = Diagnosis::where('consultation_request_id', $id)->first();

        $diagnosis->update([
            'status' => 'final'
        ]);

        ConsultationRequest::where('id', $id)
            ->update(['status' => 'completed']);

        return response()->json(['message' => 'Finalized']);
    }
    public function patientResult()
    {
        $patient = Auth::user()->patient;

        return ConsultationRequest::with(['doctor.user', 'diagnosis'])
            ->where('patient_id', $patient->id)
            ->where('status', 'completed')
            ->get();
    }
}
