<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Employee;
use App\Models\JobOrder;
use App\Models\Service;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class JobOrderController extends Controller
{
    public function index()
    {
        $jobOrders = JobOrder::with(['customer', 'vehicle', 'employee', 'payment'])
            ->latest(JobOrder::dateColumn())
            ->paginate(10);

        return view('job-orders.index', compact('jobOrders'));
    }

    public function create()
    {
        $customers = Customer::orderBy('first_name')->orderBy('last_name')->get();
        $employees = Employee::orderBy('first_name')->orderBy('last_name')->get();
        $services = Service::orderBy('category')->orderBy('name')->get();

        return view('job-orders.create', compact('customers', 'employees', 'services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'employee_id' => 'required|exists:employees,id',
            'job_order_date' => 'required|date',
            'status' => 'required|in:received,in_progress,waiting_parts,completed,released',
            'problem_description' => 'required|string',
            'services' => 'required|array|min:1',
            'services.*' => 'exists:services,id',
            'labor_total' => 'nullable|numeric|min:0',
            'parts_total' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $this->ensureVehicleBelongsToCustomer($validated['customer_id'], $validated['vehicle_id']);

        $jobOrder = JobOrder::create([
            'reference_number' => $this->nextReferenceNumber(),
            'customer_id' => $validated['customer_id'],
            'vehicle_id' => $validated['vehicle_id'],
            'employee_id' => $validated['employee_id'],
            'job_order_date' => $validated['job_order_date'],
            'status' => $validated['status'],
            'problem_description' => $validated['problem_description'],
            'labor_total' => $validated['labor_total'] ?? 0,
            'parts_total' => $validated['parts_total'] ?? 0,
            'notes' => $validated['notes'] ?? null,
        ]);

        $serviceTotal = $this->syncServices($jobOrder, $validated['services']);
        $jobOrder->update([
            'total_cost' => $serviceTotal + $jobOrder->labor_total + $jobOrder->parts_total,
        ]);

        return redirect()->route('job-orders.index')->with('success', 'Job order created successfully.');
    }

    public function show(JobOrder $jobOrder)
    {
        $jobOrder->load(['customer', 'vehicle', 'employee', 'services', 'payment']);

        return view('job-orders.show', compact('jobOrder'));
    }

    public function edit(JobOrder $jobOrder)
    {
        $customers = Customer::orderBy('first_name')->orderBy('last_name')->get();
        $employees = Employee::orderBy('first_name')->orderBy('last_name')->get();
        $services = Service::orderBy('category')->orderBy('name')->get();
        $vehicles = Vehicle::where('customer_id', $jobOrder->customer_id)->orderByDesc('year')->get();
        $jobOrder->load('services');

        return view('job-orders.edit', compact('jobOrder', 'customers', 'employees', 'services', 'vehicles'));
    }

    public function update(Request $request, JobOrder $jobOrder)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'employee_id' => 'required|exists:employees,id',
            'job_order_date' => 'required|date',
            'status' => 'required|in:received,in_progress,waiting_parts,completed,released',
            'problem_description' => 'required|string',
            'services' => 'required|array|min:1',
            'services.*' => 'exists:services,id',
            'labor_total' => 'nullable|numeric|min:0',
            'parts_total' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $this->ensureVehicleBelongsToCustomer($validated['customer_id'], $validated['vehicle_id']);

        $jobOrder->update([
            'customer_id' => $validated['customer_id'],
            'vehicle_id' => $validated['vehicle_id'],
            'employee_id' => $validated['employee_id'],
            'job_order_date' => $validated['job_order_date'],
            'status' => $validated['status'],
            'problem_description' => $validated['problem_description'],
            'labor_total' => $validated['labor_total'] ?? 0,
            'parts_total' => $validated['parts_total'] ?? 0,
            'notes' => $validated['notes'] ?? null,
        ]);

        $serviceTotal = $this->syncServices($jobOrder, $validated['services']);
        $jobOrder->update([
            'total_cost' => $serviceTotal + $jobOrder->labor_total + $jobOrder->parts_total,
        ]);

        return redirect()->route('job-orders.index')->with('success', 'Job order updated successfully.');
    }

    public function destroy(JobOrder $jobOrder)
    {
        $jobOrder->services()->detach();
        $jobOrder->delete();

        return redirect()->route('job-orders.index')->with('success', 'Job order removed successfully.');
    }

    public function vehicles(Customer $customer)
    {
        return response()->json(
            $customer->vehicles()
                ->orderByDesc('year')
                ->get(['id', 'make', 'model', 'year', 'license_plate'])
        );
    }

    private function syncServices(JobOrder $jobOrder, array $serviceIds): float
    {
        $services = Service::whereIn('id', $serviceIds)->get();
        $payload = $services->mapWithKeys(fn (Service $service) => [
            $service->id => ['price' => $service->price],
        ])->all();

        $jobOrder->services()->sync($payload);

        return (float) $services->sum('price');
    }

    private function ensureVehicleBelongsToCustomer(int $customerId, int $vehicleId): void
    {
        abort_unless(
            Vehicle::whereKey($vehicleId)->where('customer_id', $customerId)->exists(),
            422,
            'The selected vehicle does not belong to the selected customer.'
        );
    }

    private function nextReferenceNumber(): string
    {
        $latestId = (JobOrder::withTrashed()->max('id') ?? 0) + 1;

        return 'JO-' . now()->format('Y') . '-' . str_pad((string) $latestId, 4, '0', STR_PAD_LEFT);
    }
}
