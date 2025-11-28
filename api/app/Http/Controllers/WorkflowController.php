<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Workflow;
use App\Task;
use App\Step;

class WorkflowController extends Controller
{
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
        $workflows = Workflow::with(['tasks.steps'])->get();
        return $this->withCors(response()->json($workflows));
    }

    public function show($id)
    {
        $workflow = Workflow::with(['tasks.steps'])->find($id);
        if ($workflow) {
            return $this->withCors(response()->json($workflow));
        }
        return $this->withCors(response()->json(['message' => 'Not found'], 404));
    }

    public function store(Request $request)
    {
        $workflow = Workflow::create([
            'name' => $request->input('name', 'Untitled Workflow'),
            'description' => $request->input('description', '')
        ]);

        if ($request->has('tasks')) {
            foreach ($request->input('tasks', []) as $taskData) {
                $task = $workflow->tasks()->create([
                    'name' => isset($taskData['name']) ? $taskData['name'] : 'Untitled Task',
                    'description' => isset($taskData['description']) ? $taskData['description'] : '',
                    'status' => isset($taskData['status']) ? $taskData['status'] : 'pending'
                ]);

                if (isset($taskData['steps'])) {
                    foreach ($taskData['steps'] as $stepData) {
                        $task->steps()->create([
                            'name' => isset($stepData['name']) ? $stepData['name'] : 'Untitled Step',
                            'description' => isset($stepData['description']) ? $stepData['description'] : '',
                            'status' => isset($stepData['status']) ? $stepData['status'] : 'pending',
                            'order' => isset($stepData['order']) ? $stepData['order'] : 1
                        ]);
                    }
                }
            }
        }

        $workflow->load(['tasks.steps']);
        return $this->withCors(response()->json($workflow, 201));
    }

    public function update($id, Request $request)
    {
        $workflow = Workflow::find($id);
        if ($workflow) {
            $workflow->update($request->only(['name', 'description']));
            return $this->withCors(response()->json($workflow));
        }
        return $this->withCors(response()->json(['message' => 'Not found'], 404));
    }

    public function updateTaskStatus($workflowId, $taskId, Request $request)
    {
        $task = Task::where('workflow_id', $workflowId)->where('id', $taskId)->first();
        if ($task) {
            $task->update(['status' => $request->input('status')]);
            return $this->withCors(response()->json(['ok' => true]));
        }
        return $this->withCors(response()->json(['message' => 'Task not found'], 404));
    }

    public function updateStepStatus($workflowId, $taskId, $stepId, Request $request)
    {
        $step = Step::whereHas('task', function($query) use ($workflowId) {
            $query->where('workflow_id', $workflowId);
        })->where('id', $stepId)->first();
        
        if ($step) {
            $step->update(['status' => $request->input('status')]);
            return $this->withCors(response()->json(['ok' => true]));
        }
        return $this->withCors(response()->json(['message' => 'Step not found'], 404));
    }
}


