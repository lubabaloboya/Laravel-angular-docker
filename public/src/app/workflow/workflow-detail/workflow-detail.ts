import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { ActivatedRoute } from '@angular/router';
import { WorkflowService } from '../services/workflow.services';
import { TaskItem } from '../task-item/task-item';
import { Workflow } from '../models/workflow.models';

@Component({
  selector: 'app-workflow-detail',
  standalone: true,
  imports: [CommonModule, TaskItem],
  templateUrl: './workflow-detail.html',
  styleUrls: ['./workflow-detail.css']
})
export class WorkflowDetail implements OnInit {
  workflow: Workflow | null = null;

  constructor(
    private route: ActivatedRoute,
    private workflowService: WorkflowService
  ) { }

  ngOnInit(): void {
    const id = this.route.snapshot.paramMap.get('id');
    if (id) {
      this.workflowService.getWorkflowById(parseInt(id)).subscribe(workflow => {
        this.workflow = workflow || null;
      });
    }
  }

  updateTaskStatus(taskId: number, status: 'pending' | 'in-progress' | 'completed' | 'blocked'): void {
    console.log('This is where my debug is at');
    console.log(this.workflow);
    if (this.workflow) {
      this.workflowService.updateTaskStatus(this.workflow.id, taskId, status).subscribe(success => {
        if (success && this.workflow) {
          const task = this.workflow.tasks.find(t => t.id === taskId);
          if (task) {
            task.status = status;
          }
        }
      });
    }
  }

  updateStepStatus(taskId: number, stepId: number, status: 'pending' | 'in-progress' | 'completed'): void {
    if (this.workflow) {
      this.workflowService.updateStepStatus(this.workflow.id, taskId, stepId, status).subscribe(success => {
        if (success && this.workflow) {
          const task = this.workflow.tasks.find(t => t.id === taskId);
          if (task) {
            const step = task.steps.find(s => s.id === stepId);
            if (step) {
              step.status = status;
            }
          }
        }
      });
    }
  }
}
