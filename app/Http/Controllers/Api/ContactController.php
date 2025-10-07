<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactRequest;
use App\Http\Resources\ContactResource;
use App\Models\Contact;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ContactController extends Controller
{
    use ApiResponse;

    public function index(): JsonResponse
    {
        $contacts = ContactResource::collection(Contact::all());
        return $this->successResponse($contacts);
    }

    public function store(ContactRequest $request): JsonResponse
    {
        $contact = Contact::create($request->validated());
        return $this->successResponse(
            new ContactResource($contact),
            'Contact created successfully',
            201
        );
    }

    public function show($id): JsonResponse
    {
        try {
            $contact = Contact::findOrFail($id);
            return $this->successResponse(
                new ContactResource($contact)
            );
        } catch (ModelNotFoundException $e) {
            return $this->errorResponse('Contact not found', 404);
        }
    }

    public function update(ContactRequest $request, Contact $contact): JsonResponse
    {
        $contact->update($request->validated());
        return $this->successResponse(
            new ContactResource($contact),
            'Contact updated successfully'
        );
    }

    public function destroy($id): JsonResponse
    {
        try {
            $contact = Contact::findOrFail($id);
            $contact->delete();

            return $this->successResponse(null, 'Contact deleted successfully');
        } catch (ModelNotFoundException $e) {
            return $this->errorResponse('Contact not found', 404);
        }
    }
}
