import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormBuilder, FormGroup, Validators, ReactiveFormsModule } from '@angular/forms';
import { MatFormFieldModule } from '@angular/material/form-field';
import { MatInputModule } from '@angular/material/input';
import { MatButtonModule } from '@angular/material/button';
import { WorkflowService } from '../services/workflow.services';
import { Router } from '@angular/router';
import { Workflow } from '../models/workflow.models'

@Component({
  selector: 'app-workflow-create',
  standalone: true,
  imports: [CommonModule, ReactiveFormsModule, MatFormFieldModule, MatInputModule, MatButtonModule],
  templateUrl: './workflow-create.html',
  styleUrls: ['./workflow-create.css']
})
export class WorkflowCreate implements OnInit {
  workflowForm: FormGroup;
  isSubmitting = false;
  errorMessage = '';

  constructor(
    private fb: FormBuilder,
    private workflowService: WorkflowService,
    private router: Router
  ) {
    this.workflowForm = this.fb.group({
      name: ['', [Validators.required, Validators.minLength(3)]],
      description: ['', [Validators.required, Validators.minLength(10)]]
    });
  }

  ngOnInit(): void {}

  onSubmit(): void {
    if (this.workflowForm.invalid) {
      return;
    }

    this.isSubmitting = true;
    this.errorMessage = '';

    const newWorkflow: Partial<Workflow> = {
      name: this.workflowForm.value.name,
      description: this.workflowForm.value.description,
      tasks: [] // Initialize with empty tasks
    };

    // In a real app, you would call your service here
    this.workflowService.createWorkflow(newWorkflow).subscribe({
      next: (createdWorkflow) => {
        this.router.navigate(['/workflows', createdWorkflow.id]);
      },
      error: (error) => {
        this.isSubmitting = false;
        this.errorMessage = 'Failed to create workflow. Please try again.';
        console.error('Error creating workflow:', error);
      }
    });
  }

  onCancel(): void {
    this.router.navigate(['/workflows']);
  }
}
