<?php
namespace App\Api;

use App\Controller\ProjectController;
use Gemvc\Core\ApiService;
use Gemvc\Http\Request;
use Gemvc\Http\JsonResponse;

class Project extends ApiService
{
    /**
     * Constructor
     * 
     * @param Request \$request The HTTP request object
     */
    public function __construct(Request $request)
    {
        parent::__construct($request);
    }

    /**
     * Create new Project
     * 
     * @return JsonResponse
     * @http POST
     * @description Create new Project in database
     * @example /api/Project/create
     */
    public function create(): JsonResponse
    {
        if(!$this->request->definePostSchema([
            'name' => 'string',
            'description' => 'string'
        ])) {
            return $this->request->returnResponse();
        }
        return (new ProjectController($this->request))->create();
    }

    /**
     * Read Project by ID
     * 
     * @return JsonResponse
     * @http GET
     * @description Get Project by id from database
     * @example /api/Project/read/?id=1
     */
    public function read(): JsonResponse
    {
        // Validate GET parameters
        if(!$this->request->defineGetSchema(["id" => "int"])) {
            return $this->request->returnResponse();
        }
        
        //get the id from the url and if not exist or not type of int return 400 die()
        $id = $this->request->intValueGet("id");
        if(!$id) {
            return $this->request->returnResponse();
        }
        
        //manually set the id to the post request
        $this->request->post['id'] = $id;
        return (new ProjectController($this->request))->read();
    }

    /**
     * Update Project
     * 
     * @return JsonResponse
     * @http POST
     * @description Update existing Project in database
     * @example /api/Project/update
     */
    public function update(): JsonResponse
    {
        if(!$this->request->definePostSchema([
            'id' => 'int',
            '?name' => 'string',
            '?description' => 'string'
        ])) {
            return $this->request->returnResponse();
        }
        return (new ProjectController($this->request))->update();
    }

    /**
     * Delete Project
     * 
     * @return JsonResponse
     * @http POST
     * @description Delete Project from database
     * @example /api/Project/delete
     */
    public function delete(): JsonResponse
    {
        if(!$this->request->definePostSchema([
            'id' => 'int',
        ])) {
            return $this->request->returnResponse();
        }
        return (new ProjectController($this->request))->delete();
    }

    /**
     * List all Projects
     * 
     * @return JsonResponse
     * @http GET
     * @description Get list of all Projects with filtering and sorting
     * @example /api/Project/list/?sort_by=name&find_like=name=test
     */
    public function list(): JsonResponse
    {
        // Define searchable fields and their types
        $this->request->findable([
            'name' => 'string',
            'description' => 'string'
        ]);

        // Define sortable fields
        $this->request->sortable([
            'id',
            'name',
            'description'
        ]);
        
        return (new ProjectController($this->request))->list();
    }

    /**
     * Generates mock responses for API documentation
     * 
     * @param string \$method The API method name
     * @return array<mixed> Example response data for the specified method
     * @hidden
     */
    public static function mockResponse(string $method): array
    {
        return match($method) {
            'create' => [
                'response_code' => 201,
                'message' => 'created',
                'count' => 1,
                'service_message' => 'Project created successfully',
                'data' => [
                    'id' => 1,
                    'name' => 'Sample Project',
                    'description' => 'Project description'
                ]
            ],
            'read' => [
                'response_code' => 200,
                'message' => 'OK',
                'count' => 1,
                'service_message' => 'Project retrieved successfully',
                'data' => [
                    'id' => 1,
                    'name' => 'Sample Project',
                    'description' => 'Project description'
                ]
            ],
            'update' => [
                'response_code' => 209,
                'message' => 'updated',
                'count' => 1,
                'service_message' => 'Project updated successfully',
                'data' => [
                    'id' => 1,
                    'name' => 'Updated Project',
                    'description' => 'Updated description'
                ]
            ],
            'delete' => [
                'response_code' => 210,
                'message' => 'deleted',
                'count' => 1,
                'service_message' => 'Project deleted successfully',
                'data' => null
            ],
            'list' => [
                'response_code' => 200,
                'message' => 'OK',
                'count' => 2,
                'service_message' => 'Projects retrieved successfully',
                'data' => [
                    [
                        'id' => 1,
                        'name' => 'Project 1',
                        'description' => 'Description 1'
                    ],
                    [
                        'id' => 2,
                        'name' => 'Project 2',
                        'description' => 'Description 2'
                    ]
                ]
            ],
            default => [
                'success' => false,
                'message' => 'Unknown method'
            ]
        };
    }
} 