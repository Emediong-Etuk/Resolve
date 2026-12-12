<?php

namespace App\Http\Controllers\Customer;

use App\Actions\Customer\AddCustomer;
use App\Actions\Customer\AddNotes;
use App\Actions\Customer\DeleteCustomer;
use App\Actions\Customer\UpdateCustomer;
use App\Actions\Customer\ViewComplaints;
use App\Actions\Customer\ViewCustomers;
use App\Http\Controllers\Controller;
use App\Http\Requests\AddNotesRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Http\JsonResponse;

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
}
