<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Plan;
use App\Repositories\UserRepository;
use App\Services\SubscriptionService;
use App\Services\FingerprintService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserController extends Controller
{
    protected $userRepository;
    protected $subscriptionService;
    protected $fingerprintService;

    public function __construct(UserRepository $userRepository, SubscriptionService $subscriptionService, FingerprintService $fingerprintService)
    {
        $this->userRepository = $userRepository;
        $this->subscriptionService = $subscriptionService;
        $this->fingerprintService = $fingerprintService;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['search', 'status']);
        $users = $this->userRepository->getAllMembers($filters);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $plans = Plan::all();
        return view('admin.users.create', compact('plans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => ['required', 'string', 'regex:/^[0-9]{10}$/', 'unique:users,phone'],
            'email' => 'nullable|email|unique:users,email',
            'address' => 'nullable|string',
            'dob' => 'nullable|date',
            'experience' => 'nullable|string',
            'fingerprint_id' => 'nullable|string|unique:users,fingerprint_id',
            'plan_id' => 'required|exists:plans,id',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->only(['name', 'phone', 'email', 'address', 'fingerprint_id', 'dob', 'experience']);
        $data['role'] = 'Member';
        $data['status'] = 'Active';
        $data['password'] = Hash::make($request->phone); // Default password is phone

        if ($request->hasFile('profile_photo')) {
            $fileName = time() . '.' . $request->profile_photo->extension();
            $request->profile_photo->move(public_path('uploads/profiles'), $fileName);
            $data['profile_photo'] = 'uploads/profiles/' . $fileName;
        }

        $user = $this->userRepository->create($data);

        // Create subscription
        $plan = Plan::find($request->plan_id);
        $this->subscriptionService->subscribe($user, $plan);

        return redirect()->route('admin.users.index')->with('success', 'User admitted successfully. Default password is the mobile number.');
    }

    public function show(User $user)
    {
        $user->load(['subscriptions.plan', 'payments', 'attendances']);
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => ['required', 'string', 'regex:/^[0-9]{10}$/', 'unique:users,phone,' . $user->id],
            'email' => 'nullable|email|unique:users,email,' . $user->id,
        ]);

        $data = $request->only(['name', 'phone', 'email', 'address', 'fingerprint_id', 'status', 'dob', 'experience']);
        
        if ($request->hasFile('profile_photo')) {
            $fileName = time() . '.' . $request->profile_photo->extension();
            $request->profile_photo->move(public_path('uploads/profiles'), $fileName);
            $data['profile_photo'] = 'uploads/profiles/' . $fileName;
        }

        $user->update($data);

        // Sync with fingerprint machine if status changed
        if ($user->status === 'Active') {
            $this->fingerprintService->enableUser($user);
        } else {
            $this->fingerprintService->disableUser($user);
        }

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    public function renew(Request $request, User $user)
    {
        $request->validate(['plan_id' => 'required|exists:plans,id']);
        $plan = Plan::find($request->plan_id);
        
        $this->subscriptionService->subscribe($user, $plan, $request->payment_mode ?? 'Cash');

        return back()->with('success', 'Subscription renewed successfully.');
    }

    public function toggleStatus(User $user)
    {
        $user->status = ($user->status === 'Active') ? 'Inactive' : 'Active';
        $user->save();

        if ($user->status === 'Active') {
            $this->fingerprintService->enableUser($user);
        } else {
            $this->fingerprintService->disableUser($user);
        }

        return back()->with('success', 'User status updated and fingerprint machine synced.');
    }

    /**
     * Public admission form for self-registration.
     */
    public function publicCreate(Request $request)
    {
        $plans = Plan::all();
        $ref = $request->query('ref');
        return view('admission.create', compact('plans', 'ref'));
    }

    /**
     * Handle self-registration from the public form.
     */
    public function publicStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => ['required', 'string', 'regex:/^[0-9]{10}$/', 'unique:users,phone'],
            'email' => 'nullable|email|unique:users,email',
            'address' => 'nullable|string',
            'dob' => 'nullable|date',
            'experience' => 'nullable|string',
            'plan_id' => 'required|exists:plans,id',
        ]);

        $data = $request->only(['name', 'phone', 'email', 'address', 'dob', 'experience']);
        
        // Handle referral
        if ($request->filled('ref')) {
            $referrer = User::where('referral_code', $request->ref)->first();
            if ($referrer) {
                $data['referred_by'] = $referrer->id;
            }
        }

        $data['role'] = 'Member';
        $data['status'] = 'Inactive'; // Admins must activate after payment
        $data['password'] = Hash::make($request->phone);

        $user = $this->userRepository->create($data);
        $plan = Plan::find($request->plan_id);
        
        // Create initial subscription
        $startDate = \Carbon\Carbon::now();
        $expiryDate = $startDate->copy()->addMonths($plan->duration_months);
        
        $subscription = \App\Models\Subscription::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'start_date' => $startDate->toDateString(),
            'expiry_date' => $expiryDate->toDateString(),
            'status' => 'Active',
        ]);

        // Store in session for persistence across refreshes
        session([
            'payment_user_id' => $user->id,
            'payment_plan_id' => $plan->id
        ]);

        return redirect()->route('public.success');
    }

    public function publicSuccess(Request $request)
    {
        $user_id = session('payment_user_id');
        $plan_id = session('payment_plan_id');

        if (!$user_id || !$plan_id) {
            return redirect()->route('public.join');
        }

        $user = User::findOrFail($user_id);
        $plan = Plan::findOrFail($plan_id);
        $upi_id = \App\Models\Setting::get('upi_id', 'gym@upi');
        
        $pa = $upi_id;
        $pn = rawurlencode('Zym Gym');
        $am = number_format($plan->price, 2, '.', '');
        $tn = rawurlencode("Admission {$user->phone}");
        $cu = 'INR';
        $mode = '02'; // Static QR mode

        // Generate robust UPI URL
        $upiUrl = "upi://pay?pa={$pa}&pn={$pn}&am={$am}&cu={$cu}&tn={$tn}&mode={$mode}";

        return view('admission.success', compact('user', 'plan', 'upiUrl'));
    }

    /**
     * Export members to Excel/CSV.
     */
    public function export()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\MembersExport, 'members.xlsx');
    }

    /**
     * Import members from CSV/Excel.
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,xlsx,xls'
        ]);

        \Maatwebsite\Excel\Facades\Excel::import(new \App\Imports\MembersImport, $request->file('file'));

        return back()->with('success', 'Members imported successfully (Duplicates skipped).');
    }

    /**
     * Download the import template.
     */
    public function downloadTemplate()
    {
        $headers = ['Name', 'Phone', 'Email', 'Address', 'DOB', 'Experience'];
        $callback = function() use ($headers) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $headers);
            fclose($handle);
        };

        return response()->stream($callback, 200, [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=member_import_template.csv",
        ]);
    }
}
