import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { ActivatedRoute, Router } from '@angular/router';
import { WorkflowService } from '../services/workflow.services';
import { Workflow } from '../models/workflow.models';

@Component({
  selector: 'app-workflow-edit',
  standalone: true,
  imports: [CommonModule, FormsModule],
  templateUrl: './workflow-edit.html',
  styleUrls: ['./workflow-edit.css']
})
export class WorkflowEdit implements OnInit {
  workflow: Workflow | null = null;
  workflowId!: number;
  isSubmitting = false;

  constructor(
    private route: ActivatedRoute,
    private router: Router,
    private workflowService: WorkflowService
  ) { }

  ngOnInit(): void {
    this.workflowId = parseInt(this.route.snapshot.paramMap.get('id') || '0');
    if (this.workflowId) {
      this.workflowService.getWorkflowById(this.workflowId).subscribe(workflow => {
        this.workflow = workflow || null;
      });
    }
  }

  onSubmit(): void {
    if (this.workflow && this.workflowId) {
      this.isSubmitting = true;
      this.workflowService.updateWorkflow(this.workflowId, this.workflow).subscribe(success => {
        this.isSubmitting = false;
        if (success) {
          this.router.navigate(['/workflows', this.workflowId]);
        }
      });
    }
  }

  onCancel(): void {
    this.router.navigate(['/workflows', this.workflowId]);
  }
}
