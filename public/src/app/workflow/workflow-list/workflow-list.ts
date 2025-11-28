import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule } from '@angular/router';
import { WorkflowService } from '../services/workflow.services';
import { Workflow } from '../models/workflow.models';

@Component({
  selector: 'app-workflow-list',
  standalone: true,
  imports: [CommonModule, RouterModule],
  templateUrl: './workflow-list.html',
  styleUrls: ['./workflow-list.css']
})
export class WorkflowList implements OnInit {
  workflows: Workflow[] = [];

  constructor(private workflowService: WorkflowService) { }

  ngOnInit(): void {
    console.log('WorkflowList: ngOnInit called');
    this.workflowService.getWorkflows().subscribe({
      next: (workflows) => {
        console.log('WorkflowList: Received workflows:', workflows);
        this.workflows = workflows;
      },
      error: (error) => {
        console.error('WorkflowList: Error fetching workflows:', error);
      }
    });
  }
}
