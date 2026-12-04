<?php

namespace App\Http\Controllers;



use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Company;
use App\Models\Project;
use App\Models\Proposal;
use App\Notifications\GeneralNotification;
class ProposalController extends Controller
{
    // =====================================
    // CLIENT FUNCTIONS
    // =====================================

    // Get all requests created by this client
    public function index(Request $request)
    {
        $client = $request->user()->client;

        if (!$client) {
            return response()->json([
                'message' => 'Client profile not found'
            ], 404);
        }

        $proposals = Proposal::whereNull('company_id')
            ->whereHas('project', function ($query) use ($client) {
                $query->where('client_id', $client->client_id);
            })
            ->with(['project.house', 'companyOffers.company'])
            ->latest()
            ->get();

        return response()->json([
            'message' => 'Requests retrieved successfully',
            'requests' => $proposals
        ], 200);
    }

    // Get request and company offers for a specific project
    public function show(Request $request, $projectId)
    {
        $client = $request->user()->client;

        if (!$client) {
            return response()->json([
                'message' => 'Client profile not found'
            ], 404);
        }

        $project = $client->projects()->find($projectId);

        if (!$project) {
            return response()->json([
                'message' => 'Project not found'
            ], 404);
        }

        $clientRequest = Proposal::where('project_id', $projectId)
            ->whereNull('company_id')
            ->with('companyOffers.company')
            ->first();

        if (!$clientRequest) {
            return response()->json([
                'message' => 'Request not found'
            ], 404);
        }

        return response()->json([
            'message' => 'Request and offers retrieved successfully',
            'request' => $clientRequest
        ], 200);
    }

    // Create a request for companies to submit offers
    public function store(Request $request, $projectId)
    {
        $client = $request->user()->client;

        if (!$client) {
            return response()->json([
                'message' => 'Client profile not found'
            ], 404);
        }

        $project = $client->projects()->find($projectId);

        if (!$project) {
            return response()->json([
                'message' => 'Project not found'
            ], 404);
        }

        $existingRequest = Proposal::where(
            'project_id',
            $projectId
        )->whereNull('company_id')->exists();

        if ($existingRequest) {
            return response()->json([
                'message' => 'A request already exists for this project'
            ], 409);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $clientRequest = $project->proposals()->create([
            'title' => $request->title,
            'description' => $request->description,
            'publish_date' => now()->toDateString(),
            'status' => 'published',
            'company_id' => null,
            'offered_price' => null,
            'execution_duration' => null,
        ]);

        return response()->json([
            'message' => 'Request published successfully',
            'request' => $clientRequest
        ], 201);
    }

    // Update client's request
    public function update(Request $request, $projectId)
    {
        $client = $request->user()->client;

        if (!$client) {
            return response()->json([
                'message' => 'Client profile not found'
            ], 404);
        }

        $project = $client->projects()->find($projectId);

        if (!$project) {
            return response()->json([
                'message' => 'Project not found'
            ], 404);
        }

        $clientRequest = Proposal::where('project_id', $projectId)
            ->whereNull('company_id')
            ->first();

        if (!$clientRequest) {
            return response()->json([
                'message' => 'Request not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $clientRequest->update($validator->validated());

        return response()->json([
            'message' => 'Request updated successfully',
            'request' => $clientRequest
        ], 200);
    }

    // Delete client's request
    public function destroy(Request $request, $projectId)
    {
        $client = $request->user()->client;

        if (!$client) {
            return response()->json([
                'message' => 'Client profile not found'
            ], 404);
        }

        $project = $client->projects()->find($projectId);

        if (!$project) {
            return response()->json([
                'message' => 'Project not found'
            ], 404);
        }

        $clientRequest = Proposal::where('project_id', $projectId)
            ->whereNull('company_id')
            ->first();

        if (!$clientRequest) {
            return response()->json([
                'message' => 'Request not found'
            ], 404);
        }

        $hasOffers = Proposal::where('project_id', $projectId)
            ->whereNotNull('company_id')
            ->exists();

        if ($hasOffers) {
            return response()->json([
                'message' => 'Cannot delete request because companies have already submitted offers'
            ], 409);
        }

        $clientRequest->delete();

        return response()->json([
            'message' => 'Request deleted successfully'
        ], 200);
    }

// Accept or reject a company offer

public function respondToOffer(Request $request, $proposalId)
{
    $client = $request->user()->client;

    if (!$client) {
        return response()->json([
            'message' => 'Client profile not found'
        ], 404);
    }

    $validator = Validator::make($request->all(), [
        'status' => 'required|in:accepted,rejected',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'message' => 'Validation failed',
            'errors' => $validator->errors()
        ], 422);
    }

    $offer = Proposal::where('proposal_id', $proposalId)
        ->whereNotNull('company_id')
        ->whereHas('project', function ($query) use ($client) {
            $query->where('client_id', $client->client_id);
        })
        ->with('company.user')
        ->first();

    if (!$offer) {
        return response()->json([
            'message' => 'Offer not found'
        ], 404);
    }

    if ($offer->status != 'pending') {
        return response()->json([
            'message' => 'This offer has already been processed'
        ], 409);
    }
if ($request->status == 'accepted') {

    // Get other pending offers before rejecting them
    $otherOffers = Proposal::where('project_id', $offer->project_id)
        ->whereNotNull('company_id')
        ->where('status', 'pending')
        ->where('proposal_id', '!=', $offer->proposal_id)
        ->with('company.user')
        ->get();

    // Reject other offers and notify their companies
    foreach ($otherOffers as $otherOffer) {

        $otherOffer->status = 'rejected';
        $otherOffer->save();

        if ($otherOffer->company && $otherOffer->company->user) {

            $otherOffer->company->user->notify(
                new GeneralNotification(
                    'Another company Selected',
               'The Client Chose another company to execute the project',
                    'offer_rejected',
                    [
                        'project_id' => $otherOffer->project_id,
                        'proposal_id' => $otherOffer->proposal_id,
                        'status' => 'rejected',
                    ]
                )
            );
        }
    }

    // Accept selected offer
    $offer->status = 'accepted';
    $offer->save();

} else {

    $offer->status = 'rejected';
    $offer->save();
}
    


    // Notify the company that owns the selected offer
    if ($offer->company && $offer->company->user) {

    $offer->company->user->notify(
        new GeneralNotification(
            $offer->status == 'accepted'
                ? 'Offer Accepted'
                : 'Offer Rejected',

            $offer->status == 'accepted'
                ? 'The client has accepted your offer.'
                : 'The client has rejected your offer.',

            $offer->status == 'accepted'
                ? 'offer_accepted'
                : 'offer_rejected',

            [
                'project_id' => $offer->project_id,
                'proposal_id' => $offer->proposal_id,
                'status' => $offer->status,
            ]
        )
    );
}

    return response()->json([
        'message' => 'Offer ' . $offer->status . ' successfully',
        'offer' => $offer
    ], 200);
}
    // =====================================
    // COMPANY FUNCTIONS
    // =====================================

    // Get published client requests for companies
    public function companyRequests(Request $request)
    {
        $company = Company::where(
            'user_id',
            $request->user()->user_id
        )->first();

        if (!$company) {
            return response()->json([
                'message' => 'Company profile not found'
            ], 404);
        }

        $requests = Proposal::whereNull('company_id')
            ->where('status', 'published')
            ->with(['project.house', 'project.client.user'])
            ->latest()
            ->get();

        return response()->json([
            'message' => 'Published requests retrieved successfully',
            'requests' => $requests
        ], 200);
    }

    // Get offers submitted by this company
    public function companyIndex(Request $request)
    {
        $company = Company::where(
            'user_id',
            $request->user()->user_id
        )->first();

        if (!$company) {
            return response()->json([
                'message' => 'Company profile not found'
            ], 404);
        }

        $proposals = $company->proposals()
            ->with('project.house')
            ->latest()
            ->get();

        return response()->json([
            'message' => 'Company offers retrieved successfully',
            'proposals' => $proposals
        ], 200);
    }

    // Submit an offer for a client project
public function companyStore(Request $request, $projectId)
{
    $company = Company::where(
        'user_id',
        $request->user()->user_id
    )->first();

    if (!$company) {
        return response()->json([
            'message' => 'Company profile not found'
        ], 404);
    }

    $project = Project::with('client.user')->find($projectId);

    if (!$project) {
        return response()->json([
            'message' => 'Project not found'
        ], 404);
    }

    $clientRequest = Proposal::where('project_id', $projectId)
        ->whereNull('company_id')
        ->where('status', 'published')
        ->first();

    if (!$clientRequest) {
        return response()->json([
            'message' => 'No published request found for this project'
        ], 404);
    }

    $existingOffer = $company->proposals()
        ->where('project_id', $projectId)
        ->exists();

    if ($existingOffer) {
        return response()->json([
            'message' => 'You have already submitted an offer for this project'
        ], 409);
    }

    $validator = Validator::make($request->all(), [
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'offered_price' => 'required|numeric|min:0',
        'execution_duration' => 'required|string|max:100',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'message' => 'Validation failed',
            'errors' => $validator->errors()
        ], 422);
    }

    // Create company offer
    $proposal = $company->proposals()->create([
        'project_id' => $project->project_id,
        'title' => $request->title,
        'description' => $request->description,
        'offered_price' => $request->offered_price,
        'execution_duration' => $request->execution_duration,
        'publish_date' => now()->toDateString(),
        'status' => 'pending',
    ]);

    // Send notification to project owner
   if ($project->client && $project->client->user) {

    $project->client->user->notify(
        new GeneralNotification(
            'New Offer',
            'A new offer has been submitted by company: ' . $company->company_name,
            'new_offer',
            [
                'project_id' => $project->project_id,
                'proposal_id' => $proposal->proposal_id,
                'company_id' => $company->company_id,
            ]
        )
    );
}

    return response()->json([
        'message' => 'Offer submitted successfully',
        'proposal' => $proposal
    ], 201);
}
    
    // Delete an offer submitted by this company
    public function companyDestroy(Request $request, $proposalId)
    {
        $company = Company::where(
            'user_id',
            $request->user()->user_id
        )->first();

        if (!$company) {
            return response()->json([
                'message' => 'Company profile not found'
            ], 404);
        }

        $offer = $company->proposals()->find($proposalId);

        if (!$offer) {
            return response()->json([
                'message' => 'Offer not found'
            ], 404);
        }

        if ($offer->status != 'pending') {
            return response()->json([
                'message' => 'Only pending offers can be deleted'
            ], 409);
        }

        $offer->delete();

        return response()->json([
            'message' => 'Offer deleted successfully'
        ], 200);
    }
    // Update an offer submitted by this company
    public function companyUpdate(Request $request, $proposalId)
    {
        $company = Company::where(
            'user_id',
            $request->user()->user_id
        )->first();

        if (!$company) {
            return response()->json([
                'message' => 'Company profile not found'
            ], 404);
        }

        $offer = $company->proposals()->find($proposalId);

        if (!$offer) {
            return response()->json([
                'message' => 'Offer not found'
            ], 404);
        }

        if ($offer->status != 'pending') {
            return response()->json([
                'message' => 'Only pending offers can be updated'
            ], 409);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'offered_price' => 'sometimes|required|numeric|min:0',
            'execution_duration' => 'sometimes|required|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $offer->update($validator->validated());

        return response()->json([
            'message' => 'Offer updated successfully',
            'offer' => $offer
        ], 200);
    }
}