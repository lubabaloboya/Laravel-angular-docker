<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WorkflowController extends Controller
{
    private $workflows;

    public function __construct()
    {
        $this->workflows = [
            [
                'id' => '1',
                'name' => 'Onboarding Process',
                'description' => 'New employee onboarding workflow',
                'createdAt' => date('c'),
                'updatedAt' => date('c'),
                'tasks' => [
                    [
                        'id' => '1-1',
                        'name' => 'Document Submission',
                        'description' => 'Submit required documents',
                        'status' => 'completed',
                        'steps' => [
                            [ 'id' => '1-1-1', 'name' => 'Upload ID', 'description' => 'Upload government ID', 'status' => 'completed', 'order' => 1 ],
                            [ 'id' => '1-1-2', 'name' => 'Sign Contract', 'description' => 'Sign employment contract', 'status' => 'completed', 'order' => 2 ],
                        ],
                    ],
                    [
                        'id' => '1-2',
                        'name' => 'IT Setup',
                        'description' => 'Set up computer and accounts',
                        'status' => 'in-progress',
                        'steps' => [
                            [ 'id' => '1-2-1', 'name' => 'Create Email', 'description' => 'IT to create company email', 'status' => 'completed', 'order' => 1 ],
                            [ 'id' => '1-2-2', 'name' => 'Configure Laptop', 'description' => 'Set up and deliver laptop', 'status' => 'in-progress', 'order' => 2 ],
                            [ 'id' => '1-2-3', 'name' => 'Access Setup', 'description' => 'Configure system access', 'status' => 'pending', 'order' => 3 ],
                        ],
                    ],
                ],
            ],
            [
                'id' => '2',
                'name' => 'Onboarding Process2',
                'description' => 'New employee onboarding workflow2',
                'createdAt' => date('c'),
                'updatedAt' => date('c'),
                'tasks' => [
                    [
                        'id' => '2-1',
                        'name' => 'Document Submission2',
                        'description' => 'Submit required documents2',
                        'status' => 'completed',
                        'steps' => [
                            [ 'id' => '2-1-1', 'name' => 'Upload ID', 'description' => 'Upload government ID', 'status' => 'completed', 'order' => 1 ],
                            [ 'id' => '2-1-2', 'name' => 'Sign Contract', 'description' => 'Sign employment contract', 'status' => 'completed', 'order' => 2 ],
                        ],
                    ],
                    [
                        'id' => '2-2',
                        'name' => 'IT Setup2',
                        'description' => 'Set up computer and accounts2',
                        'status' => 'in-progress',
                        'steps' => [
                            [ 'id' => '2-2-1', 'name' => 'Create Email', 'description' => 'IT to create company email', 'status' => 'completed', 'order' => 1 ],
                            [ 'id' => '2-2-2', 'name' => 'Configure Laptop', 'description' => 'Set up and deliver laptop', 'status' => 'in-progress', 'order' => 2 ],
                            [ 'id' => '2-2-3', 'name' => 'Access Setup', 'description' => 'Configure system access', 'status' => 'pending', 'order' => 3 ],
                        ],
                    ],
                ],
            ],
        ];
    }

    private function withCors($response)
    {
        $response->headers->set('Access-Control-Allow-Origin', '*');
        $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PUT, PATCH, DELETE, OPTIONS');
        $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Authorization');
        return $response;
    }

    public function options()
    {
        return $this->withCors(response('', 204));
    }

    public function index()
    {
        return $this->withCors(response()->json($this->workflows));
    }

    public function show($id)
    {
        foreach ($this->workflows as $workflow) {
            if ($workflow['id'] === $id) {
                return $this->withCors(response()->json($workflow));
            }
        }
        return $this->withCors(response()->json(['message' => 'Not found'], 404));
    }

    public function store(Request $request)
    {
        $payload = $request->only(['name', 'description', 'tasks']);
        $new = [
            'id' => substr(str_shuffle(str_repeat('0123456789abcdefghijklmnopqrstuvwxyz', 9)), 0, 9),
            'name' => $payload['name'] ?? 'Untitled Workflow',
            'description' => $payload['description'] ?? '',
            'tasks' => $payload['tasks'] ?? [],
            'createdAt' => date('c'),
            'updatedAt' => date('c'),
        ];
        return $this->withCors(response()->json($new, 201));
    }

    public function update($id, Request $request)
    {
        $payload = $request->only(['name', 'description']);
        $updated = array_merge(['id' => $id], $payload);
        return $this->withCors(response()->json($updated));
    }

    public function updateTaskStatus($workflowId, $taskId, Request $request)
    {
        $status = $request->input('status');
        return $this->withCors(response()->json([
            'workflowId' => $workflowId,
            'taskId' => $taskId,
            'status' => $status,
            'ok' => true,
        ]));
    }

    public function updateStepStatus($workflowId, $taskId, $stepId, Request $request)
    {
        $status = $request->input('status');
        return $this->withCors(response()->json([
            'workflowId' => $workflowId,
            'taskId' => $taskId,
            'stepId' => $stepId,
            'status' => $status,
            'ok' => true,
        ]));
    }
}


