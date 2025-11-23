<?php
/**
 * this is model layer. what so called Data logic layer
 * classes in this layer shall be extended from relevant classes in Table layer
 * classes in this layer  will be called from controller layer
 */
namespace App\Model;

use App\Table\ProjectTable;
use Gemvc\Http\JsonResponse;
use Gemvc\Http\Response;

class ProjectModel extends ProjectTable
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Create new Project
     * 
     * @return JsonResponse
     */
    public function createModel(): JsonResponse
    {
        $success = $this->insertSingleQuery();
        if ($this->getError()) {
            return Response::internalError("Failed to create Project: " . $this->getError());
        }
        return Response::created($success, 1, "Project created successfully");
    }

    /**
     * Get Project by ID
     * 
     * @return JsonResponse
     */
    public function readModel(): JsonResponse
    {
        $item = $this->selectById($this->id);
        if (!$item) {
            return Response::notFound("Project not found");
        }
        return Response::success($item, 1, "Project retrieved successfully");
    }

    /**
     * Update existing Project
     * 
     * @return JsonResponse
     */
    public function updateModel(): JsonResponse
    {
        $item = $this->selectById($this->id);
        if (!$item) {
            return Response::notFound("Project not found");
        }
        $success = $this->updateSingleQuery();
        if ($this->getError()) {
            return Response::internalError("Failed to update Project: " . $this->getError());
        }
        return Response::updated($success, 1, "Project updated successfully");
    }

    /**
     * Delete Project
     * 
     * @return JsonResponse
     */
    public function deleteModel(): JsonResponse
    {
        $item = $this->selectById($this->id);
        if (!$item) {
            return Response::notFound("Project not found");
        }
        $success = $this->deleteByIdQuery($this->id);
        if ($this->getError()) {
            return Response::internalError("Failed to delete Project: " . $this->getError());
        }
        return Response::deleted($success, 1, "Project deleted successfully");
    }
} 