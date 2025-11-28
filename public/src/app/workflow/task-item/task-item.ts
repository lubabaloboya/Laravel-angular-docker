import { Component, Input, Output, EventEmitter } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { StepItem } from '../step-item/step-item';
import { Task } from '../models/workflow.models';

@Component({
  selector: 'app-task-item',
  standalone: true,
  imports: [CommonModule, FormsModule, StepItem],
  templateUrl: './task-item.html',
  styleUrls: ['./task-item.css']
})
export class TaskItem {
  @Input() task!: Task;
  @Input() workflowId!: number;
  @Output() taskStatusChange = new EventEmitter<{taskId: number, status: 'pending' | 'in-progress' | 'completed' | 'blocked'}>();
  @Output() stepStatusChange = new EventEmitter<{stepId: number, status: 'pending' | 'in-progress' | 'completed'}>();

  onTaskStatusChange(status: 'pending' | 'in-progress' | 'completed' | 'blocked'): void {
    this.taskStatusChange.emit({ taskId: this.task.id, status });
  }

  onStepStatusChange(stepId: number, status: 'pending' | 'in-progress' | 'completed'): void {
    this.stepStatusChange.emit({ stepId, status });
  }
}
