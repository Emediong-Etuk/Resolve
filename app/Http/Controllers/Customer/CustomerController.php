<?php

namespace App\Http\Controllers\Customer;

use App\Actions\Customer\AddCustomer;
use App\Actions\Customer\AddNotes;
use App\Actions\Customer\DeleteCustomer;
use App\Actions\Customer\ExportCustomer;
use App\Actions\Customer\ImportCustomers;
use App\Actions\Customer\SearchandFilterCustomer;
use App\Actions\Customer\UpdateCustomer;
use App\Actions\Customer\ViewComplaints;
use App\Actions\Customer\ViewCustomers;
use App\Http\Controllers\Controller;
use App\Http\Requests\AddNotesRequest;
use App\Http\Requests\CustomerQueryRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CustomerController extends Controller
{
    //
    public function addCustomer(Workspace $workspace, User $user, AddCustomer $action): JsonResponse
    {
        $this->authorize('update',$workspace);

        $customer=$action->execute($user->id, $workspace->id);

        return response()->json([
            'customer'=>$customer
        ]);
    }

    public function updateCustomerDetails(Workspace $workspace, User $user, UpdateCustomer $action, UpdateCustomerRequest $request):JsonResponse
    {
        $data=$request->validated();

        $complaint=$data['complaints'] ?? '';

        $updatedCustomer=$action->execute($user->id,$workspace->id,$data, $complaint);

        return response()->json([
            'customer'=>$updatedCustomer
        ]);
    }

    public function viewCustomers(Workspace $workspace, ViewCustomers $action):JsonResponse
    {
        $this->authorize('view',$workspace);

        $customers=$action->execute();

        return response()->json([
            'customers'=>$customers
        ]);
    }

    public function importCustomers(Workspace $workspace, Request $request, ImportCustomers $action): JsonResponse
    {
        $this->authorize('update', $workspace);

        $validated = $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ]);

        $result = $action->execute($workspace, $validated['file']);

        return response()->json($result);
    }

    public function exportCustomer(Workspace $workspace, User $user, ExportCustomer $action): StreamedResponse
    {
        $this->authorize('view', $workspace);

        $csv = $action->execute($workspace, $user);

        return response()->streamDownload(
            function () use ($csv): void {
                echo $csv;
            },
            'customer.csv',
            ['Content-Type' => 'text/csv; charset=UTF-8']
        );
    }

    public function removeCustomer(Workspace $workspace, User $user, DeleteCustomer $action):JsonResponse
    {
        $this->authorize('update',$workspace);

        $action->execute($user->id);

        return response()->json([
            'message'=>'Customer removed successfully'
        ]);
    }

    public function viewCustomerComplaints(Workspace $workspace,User $user, ViewComplaints $action):JsonResponse
    {
        $this->authorize('view',$workspace);
        
        $complaints=$action->execute($user->id);

        return response()->json([
            'complaints'=>$complaints
        ]);
    }

    public function addNotesToComplaint(Workspace $workspace, string $complaintId, AddNotesRequest $request, AddNotes $action):JsonResponse
    {
        $this->authorize('update',$workspace);

        $complaint=$action->execute($complaintId,$request->notes);

        return response()->json([
            'message'=>'Notes added successfully',
            'complaint'=>$complaint
        ]);
    }

    public function searchAndFilterCustomers(Workspace $workspace, CustomerQueryRequest $request, SearchandFilterCustomer $action):JsonResponse
    {
        $this->authorize('view',$workspace);

        $customers=$action->execute($request->search_term, $request->filter_criteria);

        return response()->json([
            'customers'=>$customers
        ]);
    }
}
