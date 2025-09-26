<?php

namespace App\Controllers\Api\V1;

use App\Libraries\CollectionRequestService;
use App\Models\CollectionRequestModel;
use App\Validation\CollectionRequestValidation;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class UserCollectionsRequestsController extends ResourceController
{
    protected $modelName = CollectionRequestModel::class;
    protected $format = 'json';

    /**
     * Return an array of resource objects, themselves in array format.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        $collectionRequestService = new CollectionRequestService();


        return $this->respond(
            data: $collectionRequestService->allFromUser(),
            status: ResponseInterface::HTTP_OK
        );
    }

    /**
     * Return the properties of a resource object.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function show($id = null)
    {
        $collectionRequestService = new CollectionRequestService();

        $collection = $collectionRequestService->getByIdFromUser($id);

        if ($collection === null) {

            return $this->failNotFound(code: ResponseInterface::HTTP_NOT_FOUND);
        }

        return $this->respond(data: $collection, status: ResponseInterface::HTTP_OK);
    }

    /**
     * Return a new resource object, with default properties.
     *
     * @return ResponseInterface
     */
    public function new()
    {
        //
    }

    /**
     * Create a new resource object, from "posted" parameters.
     *
     * @return ResponseInterface
     */
    public function create()
    {
        $rules = (new CollectionRequestValidation)->getRules();

        unset($rules['status'], $rules['company_id']);

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $inputRequest = esc($this->request->getJSON(assoc: true));

        $id = $this->model->insert($inputRequest);

        $collectionRequestService = new CollectionRequestService();

        $collection = $collectionRequestService->getByIdFromUser($id);

        return $this->respondCreated(data: $collection);
    }

    /**
     * Return the editable properties of a resource object.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function edit($id = null)
    {
        //
    }

    /**
     * Add or update a model resource, from "posted" properties.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function update($id = null)
    {
        $rules = (new CollectionRequestValidation)->getRules();

        unset($rules['status'], $rules['company_id']);

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $inputRequest = esc($this->request->getJSON(assoc: true));

        $this->model->where('user_id', auth()->user()->id)->update($id, $inputRequest);

        $collectionRequestService = new CollectionRequestService();

        $collection = $collectionRequestService->getByIdFromUser($id);

        return $this->respondUpdated(data: $collection);
    }

    /**
     * Delete the designated resource object from the model.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function delete($id = null)
    {
        $collection = $this->model->where('user_id', auth()->user()->id)->find($id);

        if ($collection === null) {
            return $this->failNotFound(code: ResponseInterface::HTTP_NOT_FOUND);
        }

        $this->model->delete($id);

        return $this->respondDeleted();
    }
}
